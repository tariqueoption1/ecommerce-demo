<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * One "customer" per e-mail address, merged from:
 *   users      - registered storefront accounts
 *   customers  - name / phone / address entered at checkout (one row per checkout)
 *   orders     - order history
 *
 * Customers are addressed by a key: "u<users.id>" for registered accounts,
 * "g<customers.id>" for guests (people who ordered without an account) and
 * "o<orders.id>" for an order e-mail that has no checkout details at all.
 */
class Customer_model extends CI_Model {

	/** Payment statuses that do not count towards a customer's order value. */
	private $not_counted = array('failed', 'refunded');

	/** @return array of customer objects, most recently active first */
	public function all()
	{
		$people = array();

		foreach ($this->db->order_by('id', 'asc')->get('users')->result() as $u)
		{
			$email = $this->_norm($u->email_id);
			if ($email === '') continue;
			$people[$email] = $this->_blank($email, 'u'.$u->id);
			$people[$email]->user       = $u;
			$people[$email]->name       = trim($u->first_name.' '.$u->last_name);
			$people[$email]->joined_at  = $u->created_at;
			$people[$email]->is_active  = (int) $u->is_active;
		}

		// latest checkout details per e-mail (rows are ordered oldest -> newest)
		foreach ($this->db->order_by('id', 'asc')->get('customers')->result() as $c)
		{
			$email = $this->_norm($c->email);
			if ($email === '') continue;
			if ( ! isset($people[$email]))
			{
				$people[$email] = $this->_blank($email, 'g'.$c->id);
				$people[$email]->joined_at = $c->created_at;
			}
			$p = $people[$email];
			if ($p->name === '') $p->name = trim($c->first_name.' '.$c->last_name);
			$p->phone = $c->phone;
			$p->city  = trim($c->city.($c->state !== '' ? ', '.$c->state : ''), ', ');
		}

		foreach ($this->db->select('id, email, phone, amount_payable, payment_status, created_at')->order_by('id', 'asc')->get('orders')->result() as $o)
		{
			$email = $this->_norm($o->email);
			if ($email === '') continue;
			if ( ! isset($people[$email]))
			{
				// order without a customers row (should not happen, but keep it visible)
				$people[$email] = $this->_blank($email, 'o'.$o->id);
				$people[$email]->joined_at = $o->created_at;
			}
			$p = $people[$email];
			$p->orders++;
			if ( ! in_array($o->payment_status, $this->not_counted, TRUE)) $p->spent += to_price($o->amount_payable);
			if ($p->last_order_at === NULL || $o->created_at > $p->last_order_at) $p->last_order_at = $o->created_at;
			if ($p->phone === '') $p->phone = $o->phone;
		}

		foreach ($people as $p)
		{
			if ($p->name === '') $p->name = strstr($p->email, '@', TRUE);
			$p->last_seen_at = max((string) $p->last_order_at, (string) $p->joined_at);
		}

		$people = array_values($people);
		usort($people, function ($a, $b) { return strcmp($b->last_seen_at, $a->last_seen_at); });
		return $people;
	}

	/** @return object|null full customer record with addresses, orders and wishlist */
	public function find($key)
	{
		if ( ! preg_match('/^([ugo])(\d+)$/', (string) $key, $m)) return NULL;

		$source = array('u' => array('users', 'email_id'), 'g' => array('customers', 'email'), 'o' => array('orders', 'email'));
		list($table, $column) = $source[$m[1]];
		$row   = $this->db->select($column)->where('id', (int) $m[2])->get($table)->row();
		$email = $row ? $row->$column : '';
		$email = $this->_norm($email);
		if ($email === '') return NULL;

		$customer = NULL;
		foreach ($this->all() as $p)
		{
			if ($p->email === $email) { $customer = $p; break; }
		}
		if ( ! $customer) return NULL;

		$customer->orders_list = $this->db->where('LOWER(email)', $email)->order_by('id', 'desc')->get('orders')->result();

		// distinct saved addresses, newest first
		$customer->addresses = array();
		foreach ($this->db->where('LOWER(email)', $email)->order_by('id', 'desc')->get('customers')->result() as $c)
		{
			$sig = strtolower(implode('|', array($c->addressline1, $c->addressline2, $c->city, $c->zipcode, $c->phone)));
			if ( ! isset($customer->addresses[$sig])) $customer->addresses[$sig] = $c;
		}
		$customer->addresses = array_values($customer->addresses);

		$customer->wishlist = $customer->user
			? $this->db->where('user_id', $customer->user->id)->where('is_active', 1)->order_by('id', 'desc')->get('wishlist')->result()
			: array();

		return $customer;
	}

	/** Number of distinct customers (registered + guests). */
	public function count()
	{
		return count($this->all());
	}

	public function set_active($user_id, $active)
	{
		$this->db->where('id', (int) $user_id)->update('users', array('is_active' => $active ? 1 : 0, 'updated_at' => date('Y-m-d H:i:s')));
	}

	private function _blank($email, $key)
	{
		return (object) array(
			'key'           => $key,
			'email'         => $email,
			'name'          => '',
			'phone'         => '',
			'city'          => '',
			'user'          => NULL,
			'is_active'     => 1,
			'orders'        => 0,
			'spent'         => 0,
			'joined_at'     => NULL,
			'last_order_at' => NULL,
			'last_seen_at'  => NULL,
		);
	}

	private function _norm($email)
	{
		return strtolower(trim((string) $email));
	}
}
