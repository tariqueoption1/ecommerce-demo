<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Orders are stored one row per order with the line items as
 * comma-separated lists (pdt_id, qty, price, subtotal, name, image).
 */
class Order_model extends CI_Model
{
	/** Return the order's line items as an array of objects. */
	public function items($order)
	{
		$ids    = $this->_split($order->pdt_id);
		$qtys   = $this->_split($order->qty);
		$prices = $this->_split($order->price);
		$images = $this->_split($order->image);
		$names  = $this->_split($order->name);

		$products = array();
		$valid_ids = array_filter(array_map('intval', $ids));
		if ($valid_ids)
		{
			foreach ($this->db->where_in('id', $valid_ids)->get('products')->result() as $p)
			{
				$products[$p->id] = $p;
			}
		}

		$items = array();
		foreach ($ids as $i => $id)
		{
			$id    = (int) $id;
			$qty   = isset($qtys[$i]) ? (int) $qtys[$i] : 1;
			$price = isset($prices[$i]) ? to_price($prices[$i]) : 0;
			$p     = isset($products[$id]) ? $products[$id] : NULL;

			// Names may themselves contain commas, so prefer the product table.
			$name = $p ? $p->pdt_name : ((count($names) === count($ids) && isset($names[$i])) ? $names[$i] : 'Product #'.$id);

			$items[] = (object) array(
				'id'       => $id,
				'name'     => $name,
				'image'    => $p ? $p->pdt_image : (isset($images[$i]) ? $images[$i] : ''),
				'qty'      => $qty,
				'price'    => $price,
				'subtotal' => $qty * $price,
			);
		}
		return $items;
	}

	/**
	 * Create an order from the cart contents.
	 * Prices are taken from the cart, which is filled from the database.
	 */
	public function create(array $cart_items, array $customer, $payment_method, $note, $shipping)
	{
		$ids = $qtys = $prices = $subtotals = $names = $images = array();
		$total = 0;
		foreach ($cart_items as $item)
		{
			$line        = $item['qty'] * $item['price'];
			$total      += $line;
			$ids[]       = $item['id'];
			$qtys[]      = $item['qty'];
			$prices[]    = $item['price'];
			$subtotals[] = $line;
			$names[]     = $item['name'];
			$images[]    = isset($item['image']) ? $item['image'] : '';
		}
		$total += $shipping;

		$order_id = 'OM'.date('ymdHis').strtoupper(bin2hex(random_bytes(3)));

		$this->db->trans_start();

		$this->db->insert('customers', array(
			'first_name'   => $customer['first_name'],
			'last_name'    => $customer['last_name'],
			'email'        => $customer['email'],
			'phone'        => $customer['phone'],
			'addressline1' => $customer['addressline1'],
			'addressline2' => $customer['addressline2'],
			'city'         => $customer['city'],
			'state'        => $customer['state'],
			'zipcode'      => $customer['zipcode'],
			'created_at'   => date('Y-m-d H:i:s'),
		));

		$this->db->insert('orders', array(
			'order_id'        => $order_id,
			'name'            => implode(',', $names),
			'qty'             => implode(',', $qtys),
			'image'           => implode(',', $images),
			'pdt_id'          => implode(',', $ids),
			'price'           => implode(',', $prices),
			'subtotal'        => implode(',', $subtotals),
			'email'           => $customer['email'],
			'phone'           => $customer['phone'],
			'amount_payable'  => $total,
			'payment_mode'    => $payment_method,
			'payment_status'  => 'pending',
			'shipment_status' => 'processing',
			'note'            => $note,
			'is_active'       => 1,
			'created_at'      => date('Y-m-d H:i:s'),
		));

		// reduce stock
		foreach ($cart_items as $item)
		{
			$this->db->set('pdt_stk', 'GREATEST(pdt_stk - '.(int) $item['qty'].', 0)', FALSE)
			         ->where('id', (int) $item['id'])->update('products');
		}

		$this->db->trans_complete();

		return $this->db->trans_status() ? $order_id : FALSE;
	}

	private function _split($value)
	{
		return ($value === NULL || $value === '') ? array() : array_map('trim', explode(',', $value));
	}
}
