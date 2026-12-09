<?php
$nav   = isset($nav) ? $nav : '';
$title = isset($title) ? $title : 'Admin';
$menu  = array(
	'dashboard' => array('admin/dashboard',       'fa-tachometer', 'Dashboard'),
	'orders'    => array('admin/orders',          'fa-shopping-bag', 'Orders'),
	'products'  => array('admin/upload_products', 'fa-mobile',     'Products'),
	'brands'    => array('admin/upload_brands',   'fa-tags',       'Brands'),
	'images'    => array('admin/multi_images',    'fa-picture-o',  'Product images'),
	'chat'      => array('admin/chat',            'fa-comments',   'Live chat'),
	'chatbot'   => array('admin/chatbot',         'fa-magic',      'Chatbot'),
);
// conversations waiting for a reply (badge on "Live chat")
$chat_waiting = 0;
if ($this->db->table_exists('chat_conversations'))
{
	$chat_waiting = $this->db->where('status', 'open')->group_start()->where('needs_human', 1)->or_where('admin_unread >', 0)->group_end()->count_all_results('chat_conversations');
}
$messages = (array) $this->session->flashdata('admin_messages');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title) ?> | <?= e($this->config->item('shop_name')) ?> Admin</title>
	<link rel="shortcut icon" href="<?= asset_url() ?>images/it_logo.png">
	<link rel="stylesheet" href="<?= admin_asset_url() ?>css/bootstrap.min.css">
	<link rel="stylesheet" href="<?= admin_asset_url() ?>css/font-awesome.css">
	<link rel="stylesheet" href="<?= admin_asset_url() ?>css/admin.css?v=3">
	<script src="<?= admin_asset_url() ?>js/jquery-2.1.4.min.js"></script>
</head>
<body class="adm">

<aside class="adm-sidebar" id="adm-sidebar">
	<a class="adm-brand" href="<?= site_url('admin/dashboard') ?>">
		<img src="<?= asset_url() ?>images/it_logo.png" alt="">
		<span><?= e($this->config->item('shop_name')) ?></span>
	</a>
	<nav>
		<?php foreach ($menu as $key => $item): ?>
			<a href="<?= site_url($item[0]) ?>" class="<?= $nav === $key ? 'active' : '' ?>">
				<i class="fa <?= $item[1] ?> fa-fw"></i> <?= $item[2] ?>
				<?php if ($key === 'chat' && $chat_waiting): ?><span class="nav-badge"><?= (int) $chat_waiting ?></span><?php endif; ?>
			</a>
		<?php endforeach; ?>
	</nav>
	<div class="adm-sidebar-foot">
		<a href="<?= base_url() ?>" target="_blank"><i class="fa fa-external-link fa-fw"></i> View store</a>
		<a href="<?= site_url('admin/logout') ?>"><i class="fa fa-sign-out fa-fw"></i> Log out</a>
	</div>
</aside>

<div class="adm-main">
	<header class="adm-topbar">
		<button type="button" class="adm-menu-btn" onclick="document.body.classList.toggle('adm-open')"><i class="fa fa-bars"></i></button>
		<h1><?= e($title) ?></h1>
		<div class="adm-user"><i class="fa fa-user-circle-o"></i> <?= e($this->session->userdata('admin_username')) ?></div>
	</header>

	<div class="adm-content">
		<?php foreach ($messages as $m): if (empty($m['text'])) continue; ?>
			<div class="alert alert-<?= e($m['type']) ?> alert-dismissible">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				<?= e($m['text']) ?>
			</div>
		<?php endforeach; ?>
		<?php if ( ! empty($form_error)): ?>
			<div class="alert alert-danger"><?= e($form_error) ?></div>
		<?php endif; ?>
		<?php if (validation_errors()): ?>
			<div class="alert alert-danger"><?= validation_errors() ?></div>
		<?php endif; ?>
