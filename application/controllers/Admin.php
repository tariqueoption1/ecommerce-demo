<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	/** Product flags that can be toggled from the product list (column => label). */
	private $product_flags = array(
		'is_active'        => 'Active',
		'featured_pdt'     => 'Featured',
		'best_selling_pdt' => 'Best selling',
		'spl_offer_pdt'    => 'Special offer',
		'top_pdt'          => 'Banner',
		'top_twenty_pdt'   => 'Top 20',
	);

	private $order_payment_statuses  = array('pending', 'succeeded', 'failed', 'refunded');
	private $order_shipment_statuses = array('processing', 'shipped', 'delivered', 'cancelled');

	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<div>', '</div>');

		$public = array('login');
		if ( ! in_array($this->router->fetch_method(), $public, TRUE) && ! $this->session->userdata('admin_logged_in'))
		{
			redirect('admin/login');
		}

		if ($this->session->userdata('admin_logged_in') && $this->router->fetch_method() !== 'logout')
		{
			$admin = $this->_current_admin();
			$this->load->vars(array(
				'current_admin'        => $admin,
				'current_admin_avatar' => $this->admin_model->avatar_url($admin),
			));
		}
	}

	/* ------------------------------------------------------------------ *
	 * Auth
	 * ------------------------------------------------------------------ */

	public function login()
	{
		if ($this->session->userdata('admin_logged_in'))
		{
			redirect('admin/dashboard');
		}

		$data = array('error' => NULL);

		if ($this->input->method() === 'post')
		{
			$this->load->model('admin_model');
			$admin = $this->admin_model->verify($this->input->post('username'), (string) $this->input->post('password'));

			if ($admin)
			{
				$this->session->sess_regenerate(TRUE);
				$this->session->set_userdata(array(
					'admin_logged_in' => TRUE,
					'admin_id'        => (int) $admin->id,
					'admin_username'  => $admin->username,
				));
				redirect('admin/dashboard');
			}
			$data['error'] = 'Invalid username or password.';
		}

		$this->load->view('admin/login', $data);
	}

	public function logout()
	{
		$this->session->unset_userdata(array('admin_logged_in', 'admin_id', 'admin_username'));
		redirect('admin/login');
	}

	/* ------------------------------------------------------------------ *
	 * My profile
	 * ------------------------------------------------------------------ */

	public function profile()
	{
		$admin = $this->_current_admin();

		if ($this->input->method() === 'post')
		{
			if ($this->input->post('section') === 'password')
			{
				$this->_save_password($admin);
			}
			else
			{
				$this->_save_profile($admin);
			}
			$admin = $this->_current_admin();
		}

		$data = array(
			'title'      => 'My profile',
			'nav'        => 'profile',
			'admin'      => $admin,
			'avatar_url' => $this->admin_model->avatar_url($admin),
			'section'    => $this->input->post('section'),
		);
		$this->load->adminTemplate('admin/profile', $data);
	}

	private function _save_profile($admin)
	{
		$this->form_validation->set_rules('name', 'Full name', 'trim|required|max_length[120]');
		$this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[3]|max_length[60]|alpha_dash');
		$this->form_validation->set_rules('email', 'E-mail', 'trim|valid_email|max_length[190]');
		$this->form_validation->set_rules('phone', 'Phone', 'trim|max_length[30]');
		if ( ! $this->form_validation->run()) return;

		$row = array(
			'name'     => (string) $this->input->post('name'),
			'username' => (string) $this->input->post('username'),
			'email'    => strtolower((string) $this->input->post('email')),
			'phone'    => (string) $this->input->post('phone'),
		);
		if ($this->admin_model->username_taken($row['username'], $admin->id))
		{
			$this->_flash_now('That username is already used by another admin.');
			return;
		}
		if ($this->admin_model->email_taken($row['email'], $admin->id))
		{
			$this->_flash_now('That e-mail is already used by another admin.');
			return;
		}

		if ($this->input->post('remove_avatar'))
		{
			$row['avatar'] = '';
		}
		$avatar = $this->_upload_image('avatar', Admin_model::AVATAR_DIR, FALSE);
		if ($avatar === FALSE) return;
		if ($avatar !== NULL) $row['avatar'] = $avatar;

		// delete the previous picture file when it is replaced or removed
		if (isset($row['avatar']) && $admin->avatar !== '' && $admin->avatar !== $row['avatar'])
		{
			$old = FCPATH.Admin_model::AVATAR_DIR.'/'.basename($admin->avatar);
			if (is_file($old)) @unlink($old);
		}

		$this->admin_model->update($admin->id, $row);
		$this->session->set_userdata('admin_username', $row['username']);
		$this->_flash('success', 'Profile updated.');
		redirect('admin/profile');
	}

	private function _save_password($admin)
	{
		$this->form_validation->set_rules('current_password', 'Current password', 'required');
		$this->form_validation->set_rules('new_password', 'New password', 'required|min_length[8]|max_length[72]');
		$this->form_validation->set_rules('confirm_password', 'Confirm new password', 'required|matches[new_password]');
		if ( ! $this->form_validation->run()) return;

		if ( ! password_verify((string) $this->input->post('current_password'), $admin->password_hash))
		{
			$this->_flash_now('Your current password is not correct.');
			return;
		}

		$this->admin_model->set_password($admin->id, (string) $this->input->post('new_password'));
		$this->session->sess_regenerate(TRUE);
		$this->_flash('success', 'Password changed.');
		redirect('admin/profile');
	}

	/** The logged-in admin row (also upgrades sessions created before the admins table existed). */
	private function _current_admin()
	{
		$this->load->model('admin_model');
		$admin = $this->admin_model->get($this->session->userdata('admin_id'));
		if ( ! $admin)
		{
			$admin = $this->admin_model->find_by_login($this->session->userdata('admin_username'));
			if ( ! $admin)
			{
				$this->logout();
				return NULL;
			}
			$this->session->set_userdata('admin_id', (int) $admin->id);
		}
		return $admin;
	}

	/* ------------------------------------------------------------------ *
	 * Dashboard
	 * ------------------------------------------------------------------ */

	public function index()
	{
		redirect('admin/dashboard');
	}

	public function dashboard()
	{
		$low = (int) $this->config->item('low_stock_at');

		$revenue = 0;
		foreach ($this->db->select('amount_payable')->get('orders')->result() as $o)
		{
			$revenue += to_price($o->amount_payable);
		}

		$this->load->model('customer_model');
		$customers = $this->customer_model->all();

		$data = array(
			'title'          => 'Dashboard',
			'nav'            => 'dashboard',
			'stats'          => array(
				'products'  => $this->db->where('is_active', 1)->count_all_results('products'),
				'brands'    => $this->db->where('is_active', 1)->count_all_results('brands'),
				'orders'    => $this->db->count_all('orders'),
				'customers'  => count($customers),
				'registered' => $this->db->count_all('users'),
				'revenue'   => $revenue,
				'pending'   => $this->db->where('payment_status', 'pending')->count_all_results('orders'),
			),
			'recent_orders'  => $this->db->order_by('id', 'desc')->limit(6)->get('orders')->result(),
			'low_stock'      => $this->db->where('is_active', 1)->where('pdt_stk <=', $low)->order_by('pdt_stk', 'asc')->limit(6)->get('products')->result(),
			'low_stock_at'   => $low,
			'recent_customers' => array_slice($customers, 0, 5),
		);

		$this->load->adminTemplate('admin/dashboard', $data);
	}

	/* ------------------------------------------------------------------ *
	 * Brands
	 * ------------------------------------------------------------------ */

	public function upload_brands($brand_id = NULL)
	{
		$edit = NULL;
		if ($brand_id !== NULL)
		{
			$edit = $this->db->where('id', (int) $brand_id)->get('brands')->row();
			if ( ! $edit) show_404();
		}

		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules('brand_name', 'Brand name', 'trim|required|max_length[255]');

			if ($this->form_validation->run())
			{
				$row = array('brand_name' => $this->input->post('brand_name'));

				$image = $this->_upload_image('brand_image', 'assets/images/brands', $edit === NULL);
				if ($image === FALSE)
				{
					// upload error already set as flash; re-render the form
				}
				else
				{
					if ($image !== NULL) $row['brand_image'] = $image;

					if ($edit)
					{
						$row['updated_at'] = date('Y-m-d H:i:s');
						$this->db->where('id', $edit->id)->update('brands', $row);
						// keep the denormalised brand name on products in sync
						$this->db->where('brand_id', $edit->id)->update('products', array('brand' => $row['brand_name']));
						$this->_flash('success', 'Brand updated.');
					}
					else
					{
						$row['created_at'] = date('Y-m-d H:i:s');
						$row['is_active']  = 1;
						$this->db->insert('brands', $row);
						$this->_flash('success', 'Brand added.');
					}
					redirect('admin/upload_brands');
				}
			}
		}

		$data = array(
			'title'  => $edit ? 'Edit brand' : 'Brands',
			'nav'    => 'brands',
			'edit'   => $edit,
			'brands' => $this->db->select('brands.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = brands.id AND p.is_active = 1) AS product_count', FALSE)
			                     ->order_by('is_active', 'desc')->order_by('brand_name', 'asc')->get('brands')->result(),
		);
		$this->load->adminTemplate('admin/brands', $data);
	}

	public function brand_toggle($brand_id)
	{
		$this->_require_post();
		$brand = $this->db->where('id', (int) $brand_id)->get('brands')->row();
		if ( ! $brand) show_404();

		$this->db->where('id', $brand->id)->update('brands', array('is_active' => $brand->is_active ? 0 : 1, 'updated_at' => date('Y-m-d H:i:s')));
		$this->_flash('success', 'Brand "'.$brand->brand_name.'" '.($brand->is_active ? 'deactivated' : 'activated').'.');
		redirect('admin/upload_brands');
	}

	/* ------------------------------------------------------------------ *
	 * Products
	 * ------------------------------------------------------------------ */

	public function upload_products()
	{
		$data = array(
			'title'    => 'Products',
			'nav'      => 'products',
			'flags'    => $this->product_flags,
			'products' => $this->db->select('products.*, brands.brand_name')
			                       ->from('products')
			                       ->join('brands', 'brands.id = products.brand_id', 'left')
			                       ->order_by('products.id', 'desc')->get()->result(),
		);
		$this->load->adminTemplate('admin/products', $data);
	}

	public function product_form($product_id = NULL)
	{
		$product = NULL;
		if ($product_id !== NULL)
		{
			$product = $this->db->where('id', (int) $product_id)->get('products')->row();
			if ( ! $product) show_404();
		}

		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules('brand_id', 'Brand', 'required|integer');
			$this->form_validation->set_rules('pdt_name', 'Product name', 'trim|required|max_length[255]');
			$this->form_validation->set_rules('pdt_sku', 'SKU', 'trim|required|max_length[255]');
			$this->form_validation->set_rules('new_pdt_cost', 'Selling price', 'trim|required|numeric|greater_than[0]');
			$this->form_validation->set_rules('old_pdt_cost', 'MRP', 'trim|numeric');
			$this->form_validation->set_rules('pdt_stk', 'Stock', 'trim|required|is_natural');
			$this->form_validation->set_rules('pdt_color', 'Colour', 'trim|max_length[255]');
			$this->form_validation->set_rules('pdt_specification', 'Specification', 'trim');
			$this->form_validation->set_rules('pdt_desc', 'Description', 'trim');

			if ($this->form_validation->run())
			{
				$brand = $this->db->where('id', (int) $this->input->post('brand_id'))->get('brands')->row();
				$row = array(
					'brand_id'          => $brand ? $brand->id : NULL,
					'brand'             => $brand ? $brand->brand_name : '',
					'pdt_name'          => $this->input->post('pdt_name'),
					'pdt_sku'           => $this->input->post('pdt_sku'),
					'new_pdt_cost'      => $this->input->post('new_pdt_cost'),
					'old_pdt_cost'      => $this->input->post('old_pdt_cost') !== '' ? $this->input->post('old_pdt_cost') : $this->input->post('new_pdt_cost'),
					'pdt_stk'           => (int) $this->input->post('pdt_stk'),
					'pdt_color'         => $this->input->post('pdt_color'),
					'pdt_specification' => $this->input->post('pdt_specification'),
					'pdt_desc'          => $this->input->post('pdt_desc'),
				);
				foreach ($this->product_flags as $flag => $label)
				{
					if ($flag === 'is_active')
					{
						$row['is_active'] = $this->input->post('is_active') ? 1 : 0;
					}
					else
					{
						$row[$flag] = $this->input->post($flag) ? 'yes' : 'no';
					}
				}

				$image = $this->_upload_image('pdt_image', 'assets/images/products', $product === NULL);
				if ($image !== FALSE)
				{
					if ($image !== NULL) $row['pdt_image'] = $image;

					if ($product)
					{
						$row['updated_at'] = date('Y-m-d H:i:s');
						$this->db->where('id', $product->id)->update('products', $row);
						$this->_flash('success', 'Product updated.');
					}
					else
					{
						$row['created_at'] = date('Y-m-d H:i:s');
						$this->db->insert('products', $row);
						$this->_flash('success', 'Product added.');
					}
					redirect('admin/upload_products');
				}
			}
		}

		$data = array(
			'title'   => $product ? 'Edit product' : 'Add product',
			'nav'     => 'products',
			'product' => $product,
			'flags'   => $this->product_flags,
			'brands'  => $this->db->order_by('brand_name', 'asc')->get('brands')->result(),
		);
		$this->load->adminTemplate('admin/product_form', $data);
	}

	public function product_toggle($product_id, $flag)
	{
		$this->_require_post();
		if ( ! isset($this->product_flags[$flag])) show_404();

		$product = $this->db->where('id', (int) $product_id)->get('products')->row();
		if ( ! $product) show_404();

		if ($flag === 'is_active')
		{
			$value = $product->is_active ? 0 : 1;
		}
		else
		{
			$value = ($product->$flag === 'yes') ? 'no' : 'yes';
		}
		$this->db->where('id', $product->id)->update('products', array($flag => $value, 'updated_at' => date('Y-m-d H:i:s')));

		$on = ($value === 1 || $value === 'yes');
		$this->_flash('success', '"'.$product->pdt_name.'": '.$this->product_flags[$flag].' '.($on ? 'on' : 'off').'.');
		redirect('admin/upload_products');
	}

	/* ------------------------------------------------------------------ *
	 * Product gallery images
	 * ------------------------------------------------------------------ */

	public function multi_images()
	{
		if ($this->input->method() === 'post')
		{
			$product = $this->db->where('id', (int) $this->input->post('product'))->get('products')->row();
			$color   = trim((string) $this->input->post('color'));

			if ( ! $product)
			{
				$this->_flash('danger', 'Please choose a product.');
			}
			elseif (empty($_FILES['files']['name']) || count(array_filter((array) $_FILES['files']['name'])) === 0)
			{
				$this->_flash('danger', 'Please select one or more images to upload.');
			}
			else
			{
				$this->load->library('upload');
				$uploaded = 0;
				$failed   = array();
				$files    = $_FILES['files'];

				for ($i = 0, $n = count($files['name']); $i < $n; $i++)
				{
					if ($files['name'][$i] === '') continue;
					$_FILES['gallery_file'] = array(
						'name'     => $files['name'][$i],
						'type'     => $files['type'][$i],
						'tmp_name' => $files['tmp_name'][$i],
						'error'    => $files['error'][$i],
						'size'     => $files['size'][$i],
					);
					$this->upload->initialize($this->_upload_config('assets/images/products'));

					if ($this->upload->do_upload('gallery_file'))
					{
						$this->db->insert('multi_image', array(
							'brand_id'        => $product->brand_id,
							'pdt_id'          => $product->id,
							'pdt_color'       => $color !== '' ? $color : $product->pdt_color,
							'multi_pdt_image' => $this->upload->data('file_name'),
						));
						$uploaded++;
					}
					else
					{
						$failed[] = $files['name'][$i].' ('.strip_tags($this->upload->display_errors('', '')).')';
					}
				}

				if ($uploaded) $this->_flash('success', $uploaded.' image(s) uploaded for "'.$product->pdt_name.'".');
				if ($failed)   $this->_flash('danger', 'Not uploaded: '.implode('; ', $failed));
			}
			redirect('admin/multi_images'.($product ? '?product='.$product->id : ''));
		}

		$selected = (int) $this->input->get('product');
		$products = $this->db->select('id, pdt_name, pdt_color, is_active')->order_by('pdt_name', 'asc')->get('products')->result();

		$this->db->select('multi_image.*, products.pdt_name')
		         ->from('multi_image')
		         ->join('products', 'products.id = multi_image.pdt_id', 'left');
		if ($selected) $this->db->where('multi_image.pdt_id', $selected);
		$images = $this->db->order_by('multi_image.pdt_id', 'desc')->order_by('multi_image.id', 'desc')->get()->result();

		$data = array(
			'title'    => 'Product images',
			'nav'      => 'images',
			'selected' => $selected,
			'products' => $products,
			'images'   => $images,
		);
		$this->load->adminTemplate('admin/multi_images', $data);
	}

	public function delete_image($image_id)
	{
		$this->_require_post();
		$image = $this->db->where('id', (int) $image_id)->get('multi_image')->row();
		if ( ! $image) show_404();

		$this->db->where('id', $image->id)->delete('multi_image');
		$path = FCPATH.'assets/images/products/'.basename($image->multi_pdt_image);
		// only remove the file if nothing else (e.g. a product's main image) uses it
		$in_use = $this->db->where('pdt_image', $image->multi_pdt_image)->count_all_results('products')
		        + $this->db->where('multi_pdt_image', $image->multi_pdt_image)->count_all_results('multi_image');
		if ( ! $in_use && is_file($path)) @unlink($path);

		$this->_flash('success', 'Image removed.');
		redirect('admin/multi_images'.($this->input->post('product') ? '?product='.(int) $this->input->post('product') : ''));
	}

	/* ------------------------------------------------------------------ *
	 * Orders
	 * ------------------------------------------------------------------ */

	public function orders()
	{
		$data = array(
			'title'  => 'Orders',
			'nav'    => 'orders',
			'orders' => $this->db->order_by('id', 'desc')->get('orders')->result(),
		);
		$this->load->adminTemplate('admin/orders', $data);
	}

	public function order($order_id)
	{
		$order = $this->db->where('id', (int) $order_id)->get('orders')->row();
		if ( ! $order) show_404();

		if ($this->input->method() === 'post')
		{
			$payment  = $this->input->post('payment_status');
			$shipment = $this->input->post('shipment_status');
			$update   = array();
			if (in_array($payment, $this->order_payment_statuses, TRUE))   $update['payment_status']  = $payment;
			if (in_array($shipment, $this->order_shipment_statuses, TRUE)) $update['shipment_status'] = $shipment;
			if ($update)
			{
				$this->db->where('id', $order->id)->update('orders', $update);
				$this->_flash('success', 'Order '.$order->order_id.' updated.');
			}
			redirect('admin/order/'.$order->id);
		}

		$this->load->model('order_model');
		$customer = $this->db->where('email', $order->email)->order_by('id', 'desc')->get('customers')->row();
		$user     = $this->db->select('id')->where('LOWER(email_id)', strtolower(trim($order->email)))->get('users')->row();
		$data = array(
			'title'     => 'Order '.$order->order_id,
			'nav'       => 'orders',
			'order'     => $order,
			'items'     => $this->order_model->items($order),
			'customer'  => $customer,
			'customer_key' => $user ? 'u'.$user->id : ($customer ? 'g'.$customer->id : 'o'.$order->id),
			'payment_statuses'  => $this->order_payment_statuses,
			'shipment_statuses' => $this->order_shipment_statuses,
		);
		$this->load->adminTemplate('admin/order_view', $data);
	}

	/* ------------------------------------------------------------------ *
	 * Customers
	 * ------------------------------------------------------------------ */

	public function customers()
	{
		$this->load->model('customer_model');
		$customers = $this->customer_model->all();

		$data = array(
			'title'     => 'Customers',
			'nav'       => 'customers',
			'customers' => $customers,
			'totals'    => array(
				'all'        => count($customers),
				'registered' => count(array_filter($customers, function ($c) { return $c->user !== NULL; })),
				'guests'     => count(array_filter($customers, function ($c) { return $c->user === NULL; })),
				'buyers'     => count(array_filter($customers, function ($c) { return $c->orders > 0; })),
			),
		);
		$this->load->adminTemplate('admin/customers', $data);
	}

	public function customer($key = NULL)
	{
		$this->load->model('customer_model');
		$customer = $this->customer_model->find($key);
		if ( ! $customer) show_404();

		$data = array(
			'title'    => $customer->name,
			'nav'      => 'customers',
			'customer' => $customer,
		);
		$this->load->adminTemplate('admin/customer_view', $data);
	}

	public function customer_toggle($user_id)
	{
		$this->_require_post();
		$user = $this->db->where('id', (int) $user_id)->get('users')->row();
		if ( ! $user) show_404();

		$this->load->model('customer_model');
		$this->customer_model->set_active($user->id, ! $user->is_active);
		$this->_flash('success', 'Account '.($user->is_active ? 'deactivated: the customer can no longer sign in.' : 'reactivated: the customer can sign in again.'));
		redirect('admin/customer/u'.$user->id);
	}

	/* ------------------------------------------------------------------ *
	 * Live chat inbox
	 * ------------------------------------------------------------------ */

	public function chat($conversation_id = NULL)
	{
		$this->_require_chat();
		$filter  = $this->_chat_filter();
		$current = NULL;
		if ($conversation_id !== NULL)
		{
			$current = $this->chat_model->get($conversation_id);
			if ( ! $current) show_404();
			$this->chat_model->update($current->id, array('admin_unread' => 0));
		}

		$data = array(
			'title'         => 'Live chat',
			'nav'           => 'chat',
			'filter'        => $filter,
			'counts'        => $this->chat_model->inbox_counts(),
			'conversations' => $this->chat_model->inbox($filter),
			'current'       => $current,
			'messages'      => $current ? $this->chat_model->messages($current->id) : array(),
		);
		$this->load->adminTemplate('admin/chat', $data);
	}

	/** AJAX: refreshed conversation list + new messages for the open conversation. */
	public function chat_poll($conversation_id = 0)
	{
		$this->_require_chat();
		$out = array('ok' => TRUE, 'messages' => array());

		if ($conversation_id && ($current = $this->chat_model->get($conversation_id)))
		{
			$out['messages'] = $this->chat_model->messages($current->id, (int) $this->input->get('after'));
			if ($out['messages']) $this->chat_model->update($current->id, array('admin_unread' => 0));
			$out['visitor'] = array('name' => $current->visitor_name, 'email' => $current->visitor_email);
		}
		$filter = $this->_chat_filter();
		$out['list'] = $this->load->view('admin/chat_list', array(
			'conversations' => $this->chat_model->inbox($filter),
			'current_id'    => (int) $conversation_id,
			'filter'        => $filter,
		), TRUE);
		$out['counts'] = $this->chat_model->inbox_counts();
		$this->_json($out);
	}

	public function chat_reply($conversation_id)
	{
		$this->_require_post();
		$this->_require_chat();
		$current = $this->chat_model->get($conversation_id);
		if ( ! $current) show_404();

		$body = trim(str_replace(array("\r\n", "\r"), "\n", (string) $this->input->post('body')));
		if ($body !== '')
		{
			$this->chat_model->add_message($current, 'admin', mb_substr($body, 0, 2000));
			// a person is now handling it: the bot stays quiet for a while
			$this->chat_model->update($current->id, array('mode' => 'human', 'needs_human' => 0, 'status' => 'open', 'admin_unread' => 0));
		}

		if ($this->input->is_ajax_request())
		{
			$this->_json(array('ok' => $body !== '', 'messages' => $this->chat_model->messages($current->id, (int) $this->input->post('after'))));
			return;
		}
		redirect('admin/chat/'.$current->id);
	}

	public function chat_action($conversation_id)
	{
		$this->_require_post();
		$this->_require_chat();
		$current = $this->chat_model->get($conversation_id);
		if ( ! $current) show_404();

		switch ($this->input->post('action'))
		{
			case 'close':
				$this->chat_model->update($current->id, array('status' => 'closed', 'needs_human' => 0, 'mode' => 'bot', 'admin_unread' => 0));
				$this->_flash('success', 'Conversation closed.');
				break;
			case 'reopen':
				$this->chat_model->update($current->id, array('status' => 'open'));
				break;
			case 'bot':
				$this->chat_model->update($current->id, array('mode' => 'bot', 'needs_human' => 0));
				$this->_flash('success', 'The chatbot will answer this visitor again.');
				break;
			case 'delete':
				$this->chat_model->delete($current->id);
				$this->_flash('success', 'Conversation deleted.');
				redirect('admin/chat');
				break;
		}
		redirect('admin/chat/'.$current->id);
	}

	/* ------------------------------------------------------------------ *
	 * Chatbot settings + FAQ answers
	 * ------------------------------------------------------------------ */

	public function chatbot()
	{
		$this->_require_chat();

		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules('bot_name', 'Bot name', 'trim|required|max_length[60]');
			$this->form_validation->set_rules('subtitle', 'Subtitle', 'trim|max_length[100]');
			$this->form_validation->set_rules('welcome_message', 'Welcome message', 'trim|required|max_length[1000]');
			$this->form_validation->set_rules('fallback_message', 'Fallback message', 'trim|required|max_length[1000]');
			$this->form_validation->set_rules('handoff_message', 'Hand-off message', 'trim|required|max_length[1000]');
			$this->form_validation->set_rules('quick_replies', 'Quick replies', 'trim|max_length[1000]');
			$this->form_validation->set_rules('primary_color', 'Main colour', array('trim', 'required', 'regex_match[/^#[0-9a-fA-F]{6}$/]'));
			$this->form_validation->set_rules('text_color', 'Text colour', array('trim', 'required', 'regex_match[/^#[0-9a-fA-F]{6}$/]'));
			$this->form_validation->set_rules('position', 'Position', 'required|in_list[left,right]');
			$this->form_validation->set_rules('human_timeout', 'Hand-back time', 'required|is_natural_no_zero|less_than_equal_to[1440]');

			if ($this->form_validation->run())
			{
				$values = array();
				foreach (array('bot_name', 'subtitle', 'welcome_message', 'fallback_message', 'handoff_message', 'quick_replies', 'primary_color', 'text_color', 'position', 'human_timeout') as $field)
				{
					$values[$field] = (string) $this->input->post($field);
				}
				foreach (array('enabled', 'product_search', 'order_lookup', 'ask_contact') as $flag)
				{
					$values[$flag] = $this->input->post($flag) ? '1' : '0';
				}
				$this->chat_model->save_settings($values);
				$this->_flash('success', 'Chatbot settings saved.');
				redirect('admin/chatbot');
			}
		}

		$edit = NULL;
		if ($this->input->get('faq'))
		{
			$edit = $this->db->where('id', (int) $this->input->get('faq'))->get('chat_faqs')->row();
		}

		$data = array(
			'title'    => 'Chatbot',
			'nav'      => 'chatbot',
			'settings' => $this->chat_model->settings(),
			'faqs'     => $this->db->order_by('sort_order', 'asc')->order_by('id', 'asc')->get('chat_faqs')->result(),
			'edit'     => $edit,
		);
		$this->load->adminTemplate('admin/chatbot', $data);
	}

	public function chatbot_faq($faq_id = NULL)
	{
		$this->_require_post();
		$this->_require_chat();

		$faq = NULL;
		if ($faq_id !== NULL)
		{
			$faq = $this->db->where('id', (int) $faq_id)->get('chat_faqs')->row();
			if ( ! $faq) show_404();
		}

		$question = trim((string) $this->input->post('question'));
		$answer   = trim(str_replace(array("\r\n", "\r"), "\n", (string) $this->input->post('answer')));
		$keywords = implode(', ', array_filter(array_map('trim', explode(',', str_replace("\n", ',', (string) $this->input->post('keywords')))), 'strlen'));

		if ($question === '' || $answer === '' || mb_strlen($question) > 255 || mb_strlen($answer) > 2000 || mb_strlen($keywords) > 500)
		{
			$this->_flash('danger', 'Please enter a question (max 255 characters) and an answer (max 2000 characters).');
			redirect('admin/chatbot'.($faq ? '?faq='.$faq->id : '').'#faqs');
		}

		$row = array(
			'question'   => $question,
			'keywords'   => $keywords,
			'answer'     => $answer,
			'sort_order' => (int) $this->input->post('sort_order'),
			'is_active'  => $this->input->post('is_active') ? 1 : 0,
			'updated_at' => date('Y-m-d H:i:s'),
		);
		if ($faq)
		{
			$this->db->where('id', $faq->id)->update('chat_faqs', $row);
			$this->_flash('success', 'Answer updated.');
		}
		else
		{
			$row['created_at'] = $row['updated_at'];
			$this->db->insert('chat_faqs', $row);
			$this->_flash('success', 'Answer added.');
		}
		redirect('admin/chatbot#faqs');
	}

	public function chatbot_faq_toggle($faq_id)
	{
		$this->_require_post();
		$this->_require_chat();
		$faq = $this->db->where('id', (int) $faq_id)->get('chat_faqs')->row();
		if ( ! $faq) show_404();
		$this->db->where('id', $faq->id)->update('chat_faqs', array('is_active' => $faq->is_active ? 0 : 1, 'updated_at' => date('Y-m-d H:i:s')));
		redirect('admin/chatbot#faqs');
	}

	public function chatbot_faq_delete($faq_id)
	{
		$this->_require_post();
		$this->_require_chat();
		$this->db->where('id', (int) $faq_id)->delete('chat_faqs');
		$this->_flash('success', 'Answer deleted.');
		redirect('admin/chatbot#faqs');
	}

	/** AJAX: what would the bot reply? (nothing is saved) */
	public function chatbot_test()
	{
		$this->_require_post();
		$this->_require_chat();
		$text = trim((string) $this->input->post('message'));
		$this->_json(array('ok' => TRUE, 'replies' => $text === '' ? array() : $this->chat_model->bot_reply(mb_substr($text, 0, 1000), NULL)));
	}

	/* ------------------------------------------------------------------ *
	 * Helpers
	 * ------------------------------------------------------------------ */

	private function _require_chat()
	{
		$this->load->model('chat_model');
		if ( ! $this->chat_model->ready())
		{
			show_error('The chat tables are missing. Import <code>chatbot.sql</code> into the database first.', 500, 'Chatbot not installed');
		}
	}

	private function _chat_filter()
	{
		$filter = $this->input->get('filter');
		return in_array($filter, array('waiting', 'open', 'closed', 'all'), TRUE) ? $filter : 'open';
	}

	private function _json($data)
	{
		$this->output->set_content_type('application/json')->set_header('Cache-Control: no-store')->set_output(json_encode($data));
	}

	private function _require_post()
	{
		if ($this->input->method() !== 'post') show_error('Method not allowed', 405);
	}

	private function _flash($type, $message)
	{
		$messages   = (array) $this->session->flashdata('admin_messages');
		$messages[] = array('type' => $type, 'text' => $message);
		$this->session->set_flashdata('admin_messages', $messages);
	}

	private function _upload_config($path)
	{
		return array(
			'upload_path'   => FCPATH.$path,
			'allowed_types' => 'gif|jpg|jpeg|png|webp',
			'max_size'      => 5120,
			'encrypt_name'  => TRUE,
		);
	}

	/**
	 * Upload a single image field.
	 * @return string|null|false  file name, NULL if no file was sent (and none required), FALSE on error
	 */
	private function _upload_image($field, $path, $required)
	{
		if (empty($_FILES[$field]['name']))
		{
			if ($required)
			{
				$this->_flash_now('Please choose an image.');
				return FALSE;
			}
			return NULL;
		}

		$this->load->library('upload');
		$this->upload->initialize($this->_upload_config($path));
		if ( ! $this->upload->do_upload($field))
		{
			$this->_flash_now(strip_tags($this->upload->display_errors('', '')));
			return FALSE;
		}
		return $this->upload->data('file_name');
	}

	/** Message shown on the current request (form re-render), not after a redirect. */
	private function _flash_now($text)
	{
		$this->load->vars(array('form_error' => $text));
	}
}
