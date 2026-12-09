<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Store settings
|--------------------------------------------------------------------------
*/
$config['shop_name']     = 'OutlookMobiles';
$config['shop_phone']    = '+91 7979773914';
$config['shop_address']  = 'Shop No-17, Bartand, Dhanbad, Jharkhand (India)';
$config['currency']      = '₹';
$config['shipping_fee']  = 100;   // flat shipping charge added at checkout
$config['low_stock_at']  = 5;     // admin dashboard "low stock" threshold

/*
|--------------------------------------------------------------------------
| Admin login
|--------------------------------------------------------------------------
| Store only a password HASH here. To change the password run:
|   docker exec docker_web php -r "echo password_hash('NEW-PASSWORD', PASSWORD_DEFAULT);"
| and paste the output into admin_password_hash.
*/
$config['admin_username']      = 'admin';
$config['admin_password_hash'] = '$2y$12$rn39MefCkmwYYcOc8/8iZe.317EiAAws7R0Zrb6QH1PkKporpZe9W';

/*
|--------------------------------------------------------------------------
| Order confirmation e-mail (SMTP)
|--------------------------------------------------------------------------
| Disabled by default. For Gmail you must use an "App password", not the
| normal account password.
*/
$config['mail_enabled']   = FALSE;
$config['smtp_host']      = 'smtp.gmail.com';
$config['smtp_port']      = 587;
$config['smtp_secure']    = 'tls';
$config['smtp_user']      = '';
$config['smtp_pass']      = '';
$config['mail_from']      = '';
$config['mail_from_name'] = 'OutlookMobiles';
