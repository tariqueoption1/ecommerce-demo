<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	private $payment_methods = array(
		'cod'    => 'Cash on delivery',
		'bank'   => 'Direct bank transfer',
		'cheque' => 'Cheque payment',
	);

	public function __construct()
	{
		parent::__construct();
		// Allow product names with commas, quotes, brackets, etc. in the cart
		$this->cart->product_name_safe = FALSE;
		$this->load->vars($this->_layout_data());
	}

	/* ================================================================== *
	 * Pages
	 * ================================================================== */

	public function index()
	{
		$base = function () {
			return $this->db->select('brands.brand_name, products.*')
			                ->from('products')
			                ->join('brands', 'brands.id = products.brand_id', 'left')
			                ->where('products.is_active', 1);
		};

		$data['products']               = $this->db->where('is_active', 1)->order_by('id', 'desc')->get('products')->result();
		$data['top_products']           = $base()->where('top_pdt', 'yes')->order_by('products.id', 'desc')->get()->result();
		$data['featured_products']      = $base()->where('featured_pdt', 'yes')->order_by('products.id', 'desc')->get()->result();
		$data['special_offer_products'] = $base()->where('spl_offer_pdt', 'yes')->order_by('products.id', 'desc')->get()->result();
		$data['best_selling']           = $base()->where('best_selling_pdt', 'yes')->order_by('products.id', 'desc')->get()->result();
		$data['top_twenty_products']    = $base()->where('top_twenty_pdt', 'yes')->order_by('products.id', 'desc')->limit(20)->get()->result();
		$data['recently_added']         = $base()->order_by('products.id', 'desc')->limit(20)->get()->result();
		$data['product_details']        = $data['recently_added'];

		$this->load->template('welcome/home', $data);
	}

	public function shop()
	{
		$this->load->model('search_product_model');

		$data['product_details'] = $this->db->select('brands.brand_name, products.*')
		                                    ->from('products')
		                                    ->join('brands', 'brands.id = products.brand_id', 'left')
		                                    ->where('products.is_active', 1)->where('products.spl_offer_pdt', 'yes')
		                                    ->order_by('products.id', 'desc')->get()->result();
		$data['filter_by_brand'] = $this->search_product_model->facet('brand');
		$data['filter_by_color'] = $this->search_product_model->facet('pdt_color');
		$data['recently_added']  = $this->db->where('is_active', 1)->order_by('id', 'desc')->limit(5)->get('products')->result();
		$data['initial']         = array(
			'q'     => (string) $this->input->get('q'),
			'brand' => (string) $this->input->get('brand'),
			'color' => (string) $this->input->get('color'),
			'sort'  => (string) $this->input->get('sort'),
		);

		$data['body_class'] = 'left-sidebar';
		$data['page_title'] = $data['initial']['brand'] !== '' ? $data['initial']['brand'] : 'Shop';
		$this->load->template('welcome/shop', $data);
	}

	/** AJAX: product grid for the shop page. */
	public function fetch()
	{
		$this->load->model('search_product_model');
		$filters = array(
			'q'     => trim((string) ($this->input->post('q') ?: $this->input->post('query'))),
			'brand' => trim((string) $this->input->post('brand')),
			'color' => trim((string) $this->input->post('color')),
			'sort'  => (string) $this->input->post('sort'),
		);
		$products = $this->search_product_model->products($filters);
		$this->load->view('elements/product_grid', array('products' => $products, 'columns' => 3));
	}

	public function single_product($pdt_id = NULL)
	{
		$product = $this->db->select('brands.brand_name, products.*')
		                    ->from('products')
		                    ->join('brands', 'brands.id = products.brand_id', 'left')
		                    ->where('products.is_active', 1)
		                    ->where('products.id', (int) $pdt_id)
		                    ->get()->row();
		if ( ! $product)
		{
			return $this->error();
		}

		$images = $this->db->where('pdt_id', $product->id)->order_by('id', 'asc')->get('multi_image')->result();
		$colors = array();
		if ($product->pdt_color) $colors[] = $product->pdt_color;
		foreach ($images as $img)
		{
			if ($img->pdt_color && ! in_array($img->pdt_color, $colors, TRUE)) $colors[] = $img->pdt_color;
		}

		$data['single_product']  = $product;
		$data['multiple_images'] = $images;
		$data['colors']          = $colors;
		$data['related_pdts']    = $this->db->select('brands.brand_name, products.*')
		                                    ->from('products')
		                                    ->join('brands', 'brands.id = products.brand_id', 'left')
		                                    ->where('products.is_active', 1)
		                                    ->where('products.id !=', $product->id)
		                                    ->order_by('products.brand_id = '.(int) $product->brand_id, 'DESC', FALSE)
		                                    ->order_by('products.id', 'DESC')
		                                    ->limit(5)->get()->result();

		$data['body_class'] = 'single-product full-width extended';
		$data['page_title'] = $product->pdt_name;
		$this->load->template('welcome/single_product', $data);
	}

	public function search_products()
	{
		$this->load->model('search_product_model');

		$keyword  = trim((string) $this->input->get('keyword'));
		$brand_id = (int) $this->input->get('product_cat');
		$brand    = $brand_id ? $this->db->where('id', $brand_id)->get('brands')->row() : NULL;

		$data['keyword']  = $keyword;
		$data['category'] = $brand;
		$data['products'] = $this->search_product_model->products(array(
			'q'        => $keyword,
			'brand_id' => $brand ? $brand->id : NULL,
		));

		$this->load->template('welcome/search_products', $data);
	}

	public function get_products_api()
	{
		$rows = $this->db->select('id, brand_id, pdt_sku, pdt_name, pdt_specification, old_pdt_cost, new_pdt_cost, pdt_color, pdt_stk, pdt_image')
		                 ->where('is_active', 1)->get('products')->result();
		$this->_json($rows);
	}

	public function error()
	{
		$this->output->set_status_header(404);
		$this->load->template('welcome/error_404');
	}

	/* ================================================================== *
	 * Cart & checkout
	 * ================================================================== */

	public function addToCart()
	{
		$product = $this->_active_product($this->input->post('product_id'));
		$qty     = max(1, (int) ($this->input->post('quantity') ?: 1));

		if ( ! $product)
		{
			return $this->_respond(FALSE, 'This product is no longer available.', 'welcome/cart');
		}

		$result = $this->_add_to_cart($product, $qty);
		return $this->_respond($result === TRUE, $result === TRUE ? '"'.$product->pdt_name.'" added to your cart.' : $result, 'welcome/cart', array(
			'cart_count' => $this->cart->total_items(),
			'cart_total' => $this->cart->total(),
		));
	}

	public function addToCart_wishItems($pdt_id)
	{
		$user_id = $this->_require_login();
		$product = $this->_active_product($pdt_id);

		if ( ! $product)
		{
			$this->_flash('danger', 'This product is no longer available.');
			redirect('welcome/wishlist');
		}

		$result = $this->_add_to_cart($product, 1);
		if ($result === TRUE)
		{
			$this->db->where('user_id', $user_id)->where('pdt_id', $product->id)->update('wishlist', array('is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')));
			$this->_flash('success', '"'.$product->pdt_name.'" moved to your cart.');
		}
		else
		{
			$this->_flash('danger', $result);
		}
		redirect('welcome/wishlist');
	}

	public function cart()
	{
		$this->_refresh_cart();
		$this->load->template('welcome/cart', array(
			'cartItems' => $this->cart->contents(),
			'shipping'  => $this->_shipping_fee(),
		));
	}

	public function removeCartItem($rowid = NULL)
	{
		if ($rowid && $this->cart->get_item($rowid))
		{
			$this->cart->remove($rowid);
		}
		if ($this->input->is_ajax_request())
		{
			return $this->_json(array('ok' => TRUE, 'cart_count' => $this->cart->total_items(), 'cart_total' => $this->cart->total()));
		}
		redirect('welcome/cart');
	}

	/** Cart form submit: update quantities, then continue to checkout (or back to cart). */
	public function order()
	{
		if ($this->input->method() === 'post')
		{
			$rowids = (array) $this->input->post('rowid');
			$qtys   = (array) $this->input->post('pdt_qty');
			$capped = FALSE;

			foreach ($rowids as $i => $rowid)
			{
				$item = $this->cart->get_item($rowid);
				if ( ! $item) continue;

				$qty     = isset($qtys[$i]) ? max(0, (int) $qtys[$i]) : $item['qty'];
				$product = $this->_active_product($item['id']);
				$stock   = $product ? (int) $product->pdt_stk : 0;
				if ($qty > $stock) { $qty = $stock; $capped = TRUE; }

				$this->cart->update(array('rowid' => $rowid, 'qty' => $qty));
			}

			if ($capped) $this->_flash('warning', 'Some quantities were reduced to the available stock.');

			if ($this->input->post('update_cart') !== NULL || $capped)
			{
				if ( ! $capped) $this->_flash('success', 'Cart updated.');
				redirect('welcome/cart');
			}
		}
		redirect('welcome/checkout');
	}

	public function checkout()
	{
		$this->_refresh_cart();
		if ( ! $this->cart->total_items())
		{
			$this->_flash('warning', 'Your cart is empty.');
			redirect('welcome/cart');
		}

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters('<li>', '</li>');
			$this->form_validation->set_rules('billing_first_name', 'First name', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('billing_last_name', 'Last name', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('billing_email', 'Email', 'trim|required|valid_email');
			$this->form_validation->set_rules('billing_phone', 'Phone', 'trim|required|regex_match[/^[0-9 +()\-]{7,20}$/]', array('regex_match' => 'Please enter a valid phone number.'));
			$this->form_validation->set_rules('billing_address_1', 'Address', 'trim|required|max_length[255]');
			$this->form_validation->set_rules('billing_address_2', 'Address line 2', 'trim|max_length[255]');
			$this->form_validation->set_rules('billing_city', 'Town / City', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('billing_state', 'State', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('billing_postcode', 'Postcode', 'trim|required|max_length[20]');
			$this->form_validation->set_rules('payment_method', 'Payment method', 'required|in_list['.implode(',', array_keys($this->payment_methods)).']');
			$this->form_validation->set_rules('note', 'Order notes', 'trim|max_length[255]');

			if ($this->form_validation->run())
			{
				$this->load->model('order_model');
				$order_id = $this->order_model->create(
					array_values($this->cart->contents()),
					array(
						'first_name'   => $this->input->post('billing_first_name'),
						'last_name'    => $this->input->post('billing_last_name'),
						'email'        => $this->input->post('billing_email'),
						'phone'        => $this->input->post('billing_phone'),
						'addressline1' => $this->input->post('billing_address_1'),
						'addressline2' => (string) $this->input->post('billing_address_2'),
						'city'         => $this->input->post('billing_city'),
						'state'        => $this->input->post('billing_state'),
						'zipcode'      => $this->input->post('billing_postcode'),
					),
					$this->input->post('payment_method'),
					(string) $this->input->post('note'),
					$this->_shipping_fee()
				);

				if ($order_id)
				{
					$this->cart->destroy();
					$this->_send_order_email($order_id);
					$this->session->set_flashdata('order_placed', $order_id);
					redirect('welcome/track_order?orderid='.rawurlencode($order_id));
				}
				$this->load->vars(array('checkout_error' => 'Sorry, we could not place your order. Please try again.'));
			}
		}

		// Pre-fill the form for signed-in customers from their last order.
		$prefill = array();
		if ($email = $this->session->userdata('email'))
		{
			$last = $this->db->where('email', $email)->order_by('id', 'desc')->get('customers')->row();
			$prefill = array(
				'billing_first_name' => $this->session->userdata('first_name'),
				'billing_last_name'  => $this->session->userdata('last_name'),
				'billing_email'      => $email,
				'billing_phone'      => $last ? $last->phone : '',
				'billing_address_1'  => $last ? $last->addressline1 : '',
				'billing_address_2'  => $last ? $last->addressline2 : '',
				'billing_city'       => $last ? $last->city : '',
				'billing_state'      => $last ? $last->state : '',
				'billing_postcode'   => $last ? $last->zipcode : '',
			);
		}

		$this->load->template('welcome/checkout', array(
			'orders'          => $this->cart->contents(),
			'shipping'        => $this->_shipping_fee(),
			'payment_methods' => $this->payment_methods,
			'prefill'         => $prefill,
		));
	}

	/** Kept for old links: orders are now completed by checkout(). */
	public function complete_order()
	{
		redirect('welcome/track_order');
	}

	public function track_order($code = NULL)
	{
		$order_id = '';
		if ($code !== NULL)
		{
			$order_id = (string) base64_decode(strtr($code, '-_', '+/'), TRUE);
		}
		elseif ($this->input->get('orderid') !== NULL)
		{
			$order_id = trim((string) $this->input->get('orderid'));
		}

		$data = array('orders' => NULL, 'searched' => $order_id !== '' || $code !== NULL);
		if ($order_id !== '')
		{
			$order = $this->db->where('order_id', $order_id)->get('orders')->row();
			if ($order)
			{
				$this->load->model('order_model');
				$data['orders']       = $order;
				$data['items']        = $this->order_model->items($order);
				$data['customers']    = $this->db->where('email', $order->email)->order_by('id', 'desc')->get('customers')->row();
				$data['just_placed']  = $this->session->flashdata('order_placed') === $order->order_id;
				$data['payment_label'] = isset($this->payment_methods[$order->payment_mode]) ? $this->payment_methods[$order->payment_mode] : strtoupper($order->payment_mode);
			}
		}
		$data['searched_id'] = $order_id;

		$this->load->template('welcome/track_order', $data);
	}

	/* ================================================================== *
	 * Account
	 * ================================================================== */

	public function signUp()
	{
		if ($this->_user_id()) redirect('welcome/user_account');

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters('<li>', '</li>');
			$this->form_validation->set_rules('first_name', 'First name', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('last_name', 'Last name', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|is_unique[users.email_id]', array('is_unique' => 'An account with this email already exists. Please sign in.'));
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

			if ($this->form_validation->run())
			{
				$row = array(
					'first_name' => $this->input->post('first_name'),
					'last_name'  => $this->input->post('last_name'),
					'email_id'   => strtolower($this->input->post('email')),
					'password'   => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'is_active'  => 1,
					'created_at' => date('Y-m-d H:i:s'),
				);
				$this->db->insert('users', $row);
				$row['id'] = $this->db->insert_id();
				$this->_login_user((object) $row);
				$this->_flash('success', 'Welcome, '.$row['first_name'].'! Your account has been created.');
				redirect($this->_after_login_url());
			}
		}
		$this->load->template('welcome/signUp');
	}

	public function signIn()
	{
		if ($this->_user_id()) redirect('welcome/user_account');

		$data = array();
		if ($this->input->method() === 'post')
		{
			$email    = strtolower(trim((string) $this->input->post('email')));
			$password = (string) $this->input->post('password');
			$user     = $email !== '' ? $this->db->where('email_id', $email)->get('users')->row() : NULL;

			if ($user && $user->is_active !== '0' && $this->_check_password($user, $password))
			{
				$this->_login_user($user);
				redirect($this->_after_login_url());
			}
			$data['login_error'] = 'Incorrect email or password.';
		}
		$this->load->template('welcome/signIn', $data);
	}

	public function user_account()
	{
		$user_id = $this->_require_login();
		$user    = $this->db->where('id', $user_id)->get('users')->row();
		if ( ! $user)
		{
			$this->user_logout();
			return;
		}

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters('<li>', '</li>');
			$this->form_validation->set_rules('first_name', 'First name', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('last_name', 'Last name', 'trim|required|max_length[100]');
			$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|callback__email_free['.$user_id.']');
			$this->form_validation->set_rules('password', 'New password', 'min_length[6]');

			if ($this->form_validation->run())
			{
				$update = array(
					'first_name' => $this->input->post('first_name'),
					'last_name'  => $this->input->post('last_name'),
					'email_id'   => strtolower($this->input->post('email')),
					'updated_at' => date('Y-m-d H:i:s'),
				);
				if ((string) $this->input->post('password') !== '')
				{
					$update['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
				}
				$this->db->where('id', $user_id)->update('users', $update);
				$this->session->set_userdata(array('first_name' => $update['first_name'], 'last_name' => $update['last_name'], 'email' => $update['email_id']));
				$this->_flash('success', 'Your account has been updated.');
				redirect('welcome/user_account');
			}
		}

		$data['user']   = $user;
		$data['orders'] = $this->db->where('email', $user->email_id)->order_by('id', 'desc')->limit(10)->get('orders')->result();
		$this->load->template('welcome/user_account', $data);
	}

	/** form_validation callback: email not used by another account. */
	public function _email_free($email, $user_id)
	{
		$taken = $this->db->where('email_id', strtolower($email))->where('id !=', (int) $user_id)->count_all_results('users');
		if ($taken)
		{
			$this->form_validation->set_message('_email_free', 'This email is already used by another account.');
			return FALSE;
		}
		return TRUE;
	}

	public function user_logout()
	{
		$this->session->unset_userdata(array('id', 'email', 'first_name', 'last_name', 'authenticate'));
		redirect('welcome/index');
	}

	/* ================================================================== *
	 * Wishlist & compare
	 * ================================================================== */

	public function addWishlist()
	{
		$this->_add_to_list('wishlist', 'wishlist');
	}

	public function wishlist()
	{
		$this->_require_login();
		$this->load->template('welcome/wishlist');
	}

	public function remove_wishlist($pdt_id)
	{
		$user_id = $this->_require_login();
		$this->db->where('user_id', $user_id)->where('pdt_id', (int) $pdt_id)->update('wishlist', array('is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')));
		redirect('welcome/wishlist');
	}

	public function compare()
	{
		if ($this->input->method() === 'post')
		{
			return $this->_add_to_list('compare', 'compare list');
		}
		$this->_require_login();
		$this->load->template('welcome/compare');
	}

	public function remove_compare($pdt_id)
	{
		$user_id = $this->_require_login();
		$this->db->where('user_id', $user_id)->where('pdt_id', (int) $pdt_id)->update('compare', array('is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')));
		redirect('welcome/compare');
	}

	/* ================================================================== *
	 * Helpers
	 * ================================================================== */

	private function _layout_data()
	{
		$user_id = $this->_user_id();
		return array(
			'cartItems'    => $this->cart->contents(),
			'wishItems'    => $user_id ? $this->db->where('user_id', $user_id)->where('is_active', 1)->order_by('id', 'desc')->get('wishlist')->result() : array(),
			'compareItems' => $user_id ? $this->db->where('user_id', $user_id)->where('is_active', 1)->order_by('id', 'asc')->get('compare')->result() : array(),
			'brands'       => $this->db->where('is_active', 1)->order_by('id', 'desc')->get('brands')->result(),
			'shipping'     => $this->_shipping_fee(),
		);
	}

	private function _user_id()
	{
		$id = (int) $this->session->userdata('id');
		return $id > 0 ? $id : NULL;
	}

	/** Redirect guests to sign in (or return a JSON hint for AJAX). Returns the user id. */
	private function _require_login()
	{
		$user_id = $this->_user_id();
		if ($user_id) return $user_id;

		if ($this->input->is_ajax_request())
		{
			$this->_json(array('ok' => FALSE, 'login' => site_url('welcome/signIn'), 'message' => 'Please sign in first.'));
			$this->output->_display();
			exit;
		}
		$this->session->set_userdata('after_login', uri_string());
		redirect('welcome/signIn');
	}

	private function _after_login_url()
	{
		$url = (string) $this->session->userdata('after_login');
		$this->session->unset_userdata('after_login');
		return preg_match('#^welcome/[A-Za-z_]+(/[\w-]*)?$#', $url) ? $url : 'welcome/index';
	}

	private function _login_user($user)
	{
		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata(array(
			'id'           => (int) $user->id,
			'email'        => $user->email_id,
			'first_name'   => $user->first_name,
			'last_name'    => $user->last_name,
			'authenticate' => TRUE,
		));
	}

	/** Verify a password; transparently upgrades legacy plain-text passwords to a hash. */
	private function _check_password($user, $password)
	{
		$stored = (string) $user->password;
		$info   = password_get_info($stored);

		if ( ! empty($info['algo']))
		{
			if ( ! password_verify($password, $stored)) return FALSE;
			if (password_needs_rehash($stored, PASSWORD_DEFAULT))
			{
				$this->db->where('id', $user->id)->update('users', array('password' => password_hash($password, PASSWORD_DEFAULT)));
			}
			return TRUE;
		}

		// legacy plain-text password
		if ($stored !== '' && hash_equals($stored, $password))
		{
			$this->db->where('id', $user->id)->update('users', array('password' => password_hash($password, PASSWORD_DEFAULT)));
			return TRUE;
		}
		return FALSE;
	}

	private function _active_product($id)
	{
		$id = (int) $id;
		return $id > 0 ? $this->db->where('id', $id)->where('is_active', 1)->get('products')->row() : NULL;
	}

	/** @return TRUE|string  TRUE on success, otherwise an error message */
	private function _add_to_cart($product, $qty)
	{
		$stock   = (int) $product->pdt_stk;
		$in_cart = 0;
		$rowid   = NULL;
		foreach ($this->cart->contents() as $item)
		{
			if ((int) $item['id'] === (int) $product->id) { $in_cart = (int) $item['qty']; $rowid = $item['rowid']; }
		}

		if ($stock <= 0) return 'Sorry, "'.$product->pdt_name.'" is out of stock.';
		if ($in_cart + $qty > $stock)
		{
			return 'Only '.$stock.' unit(s) of "'.$product->pdt_name.'" available'.($in_cart ? ' and you already have '.$in_cart.' in your cart' : '').'.';
		}

		if ($rowid)
		{
			$this->cart->update(array('rowid' => $rowid, 'qty' => $in_cart + $qty, 'price' => to_price($product->new_pdt_cost)));
		}
		else
		{
			$this->cart->insert(array(
				'id'    => $product->id,
				'qty'   => $qty,
				'price' => to_price($product->new_pdt_cost),
				'name'  => trim($product->pdt_name),
				'image' => $product->pdt_image,
			));
		}
		return TRUE;
	}

	/** Re-sync cart prices/stock with the database (products may have changed). */
	private function _refresh_cart()
	{
		$changed = FALSE;
		foreach ($this->cart->contents() as $item)
		{
			$product = $this->_active_product($item['id']);
			if ( ! $product || (int) $product->pdt_stk <= 0)
			{
				$this->cart->remove($item['rowid']);
				$this->_flash('warning', '"'.$item['name'].'" is no longer available and was removed from your cart.');
				$changed = TRUE;
				continue;
			}
			$price = to_price($product->new_pdt_cost);
			$qty   = min((int) $item['qty'], (int) $product->pdt_stk);
			if ($price != $item['price'] || $qty != $item['qty'])
			{
				$this->cart->update(array('rowid' => $item['rowid'], 'qty' => $qty, 'price' => $price));
				$changed = TRUE;
			}
		}
		if ($changed) $this->load->vars(array('cartItems' => $this->cart->contents()));
	}

	private function _add_to_list($table, $label)
	{
		$user_id = $this->_require_login();
		$product = $this->_active_product($this->input->post('product_id'));
		if ( ! $product)
		{
			return $this->_respond(FALSE, 'This product is no longer available.', 'welcome/'.$table);
		}

		$exists = $this->db->where('user_id', $user_id)->where('pdt_id', $product->id)->where('is_active', 1)->count_all_results($table);
		if ($exists)
		{
			return $this->_respond(TRUE, '"'.$product->pdt_name.'" is already in your '.$label.'.', 'welcome/'.$table);
		}

		if ($table === 'compare' && $this->db->where('user_id', $user_id)->where('is_active', 1)->count_all_results('compare') >= 4)
		{
			return $this->_respond(FALSE, 'You can compare up to 4 products. Remove one first.', 'welcome/compare');
		}

		$row = array(
			'user_id'    => $user_id,
			'pdt_id'     => $product->id,
			'pdt_qty'    => 1,
			'pdt_cost'   => trim($product->new_pdt_cost),
			'pdt_name'   => $product->pdt_name,
			'pdt_image'  => $product->pdt_image,
			'is_active'  => 1,
			'created_at' => date('Y-m-d H:i:s'),
		);
		if ($table === 'compare') $row['pdt_specification'] = $product->pdt_specification;
		$this->db->insert($table, $row);

		return $this->_respond(TRUE, '"'.$product->pdt_name.'" added to your '.$label.'.', 'welcome/'.$table);
	}

	private function _shipping_fee()
	{
		return (float) $this->config->item('shipping_fee');
	}

	private function _flash($type, $message)
	{
		$messages   = (array) $this->session->flashdata('store_messages');
		$messages[] = array('type' => $type, 'text' => $message);
		$this->session->set_flashdata('store_messages', $messages);
	}

	/** JSON for AJAX callers, otherwise flash + redirect. */
	private function _respond($ok, $message, $redirect, array $extra = array())
	{
		if ($this->input->is_ajax_request())
		{
			return $this->_json(array_merge(array('ok' => (bool) $ok, 'message' => $message), $extra));
		}
		$this->_flash($ok ? 'success' : 'danger', $message);
		redirect($redirect);
	}

	private function _json($data)
	{
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}

	private function _send_order_email($order_id)
	{
		if ( ! $this->config->item('mail_enabled')) return;

		try
		{
			$order    = $this->db->where('order_id', $order_id)->get('orders')->row();
			$customer = $this->db->where('email', $order->email)->order_by('id', 'desc')->get('customers')->row();
			$this->load->model('order_model');
			$items    = $this->order_model->items($order);

			$rows = '';
			foreach ($items as $it)
			{
				$rows .= '<tr><td>'.e($it->name).'</td><td align="center">'.(int) $it->qty.'</td><td align="right">'.money($it->subtotal).'</td></tr>';
			}
			$link = site_url('welcome/track_order?orderid='.rawurlencode($order->order_id));
			$body = '<div style="font-family:Arial,sans-serif">'
			      .'<p>Hello '.e($customer->first_name.' '.$customer->last_name).',</p>'
			      .'<p>Thank you for your order! Your order ID is <strong>'.e($order->order_id).'</strong>.</p>'
			      .'<table cellpadding="6" style="border-collapse:collapse" border="1"><tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr>'.$rows
			      .'<tr><td colspan="2" align="right"><strong>Total</strong></td><td align="right"><strong>'.money($order->amount_payable).'</strong></td></tr></table>'
			      .'<p>Payment: '.e(isset($this->payment_methods[$order->payment_mode]) ? $this->payment_methods[$order->payment_mode] : $order->payment_mode).'</p>'
			      .'<p>Shipping to: '.e($customer->addressline1.', '.$customer->addressline2.', '.$customer->city.', '.$customer->state.' '.$customer->zipcode).'</p>'
			      .'<p><a href="'.e($link).'">Track your order</a></p></div>';

			require_once FCPATH.'assets/phpmailer/class.phpmailer.php';
			require_once FCPATH.'assets/phpmailer/class.smtp.php';
			$mail = new PHPMailer;
			$mail->isSMTP();
			$mail->Host       = $this->config->item('smtp_host');
			$mail->Port       = (int) $this->config->item('smtp_port');
			$mail->SMTPAuth   = TRUE;
			$mail->SMTPSecure = $this->config->item('smtp_secure');
			$mail->Username   = $this->config->item('smtp_user');
			$mail->Password   = $this->config->item('smtp_pass');
			$mail->Timeout    = 10;
			$mail->CharSet    = 'UTF-8';
			$mail->setFrom($this->config->item('mail_from') ?: $this->config->item('smtp_user'), $this->config->item('mail_from_name'));
			$mail->addAddress($order->email);
			$mail->isHTML(TRUE);
			$mail->Subject = 'Your order '.$order->order_id;
			$mail->Body    = $body;
			if ( ! $mail->send())
			{
				log_message('error', 'Order email failed for '.$order_id.': '.$mail->ErrorInfo);
			}
		}
		catch (Throwable $ex)
		{
			log_message('error', 'Order email failed for '.$order_id.': '.$ex->getMessage());
		}
	}
}
