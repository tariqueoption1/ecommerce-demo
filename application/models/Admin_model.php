<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin accounts (table `admins`).
 *
 * The table is created automatically the first time it is needed and seeded
 * with the username / password hash from application/config/shop.php, so the
 * existing login keeps working. After that the profile page is the source of
 * truth and the config values are no longer used.
 */
class Admin_model extends CI_Model {

	const AVATAR_DIR = 'assets/images/admins';

	public function __construct()
	{
		parent::__construct();
		$this->ensure_table();
	}

	public function ensure_table()
	{
		if ($this->db->table_exists('admins')) return;

		$this->db->query("CREATE TABLE IF NOT EXISTS `admins` (
			`id`            int NOT NULL AUTO_INCREMENT,
			`username`      varchar(60)  NOT NULL,
			`name`          varchar(120) NOT NULL DEFAULT '',
			`email`         varchar(190) NOT NULL DEFAULT '',
			`phone`         varchar(30)  NOT NULL DEFAULT '',
			`password_hash` varchar(255) NOT NULL,
			`avatar`        varchar(255) NOT NULL DEFAULT '',
			`last_login_at` datetime NULL DEFAULT NULL,
			`created_at`    datetime NOT NULL,
			`updated_at`    datetime NOT NULL,
			PRIMARY KEY (`id`),
			UNIQUE KEY `admins_username` (`username`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

		$now = date('Y-m-d H:i:s');
		$this->db->insert('admins', array(
			'username'      => (string) $this->config->item('admin_username') ?: 'admin',
			'name'          => 'Administrator',
			'password_hash' => (string) $this->config->item('admin_password_hash'),
			'created_at'    => $now,
			'updated_at'    => $now,
		));
	}

	public function get($id)
	{
		return $this->db->where('id', (int) $id)->get('admins')->row();
	}

	public function find_by_login($login)
	{
		$login = trim((string) $login);
		if ($login === '') return NULL;
		$admin = $this->db->where('username', $login)->get('admins')->row();
		if ( ! $admin && strpos($login, '@') !== FALSE)
		{
			$admin = $this->db->where('email', $login)->limit(1)->get('admins')->row();
		}
		return $admin;
	}

	/** @return object|null the admin row when username/e-mail and password match */
	public function verify($login, $password)
	{
		$admin = $this->find_by_login($login);
		if ( ! $admin || ! password_verify((string) $password, $admin->password_hash)) return NULL;

		$update = array('last_login_at' => date('Y-m-d H:i:s'));
		if (password_needs_rehash($admin->password_hash, PASSWORD_DEFAULT))
		{
			$update['password_hash'] = password_hash((string) $password, PASSWORD_DEFAULT);
		}
		$this->db->where('id', $admin->id)->update('admins', $update);
		return $admin;
	}

	public function username_taken($username, $except_id)
	{
		return $this->db->where('username', $username)->where('id !=', (int) $except_id)->count_all_results('admins') > 0;
	}

	public function email_taken($email, $except_id)
	{
		return $email !== '' && $this->db->where('email', $email)->where('id !=', (int) $except_id)->count_all_results('admins') > 0;
	}

	public function update($id, array $row)
	{
		$row['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where('id', (int) $id)->update('admins', $row);
	}

	public function set_password($id, $password)
	{
		$this->update($id, array('password_hash' => password_hash((string) $password, PASSWORD_DEFAULT)));
	}

	public function avatar_url($admin)
	{
		if ($admin && $admin->avatar !== '' && is_file(FCPATH.self::AVATAR_DIR.'/'.basename($admin->avatar)))
		{
			return base_url(self::AVATAR_DIR.'/'.rawurlencode(basename($admin->avatar)));
		}
		return NULL;
	}
}
