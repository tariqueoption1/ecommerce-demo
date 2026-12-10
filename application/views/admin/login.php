<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sign in | <?= e($this->config->item('shop_name')) ?> Admin</title>
	<link rel="shortcut icon" href="<?= asset_url() ?>images/it_logo.png">
	<link rel="stylesheet" href="<?= admin_asset_url() ?>css/bootstrap.min.css">
	<link rel="stylesheet" href="<?= admin_asset_url() ?>css/font-awesome.css">
	<link rel="stylesheet" href="<?= admin_asset_url() ?>css/admin.css?v=2">
</head>
<body class="adm">
<div class="adm-login">
	<form class="adm-login-card" method="post" action="<?= site_url('admin/login') ?>">
		<?= csrf_field() ?>
		<img src="<?= asset_url() ?>images/it_logo.png" alt="">
		<h2><?= e($this->config->item('shop_name')) ?> Admin</h2>
		<p class="sub">Sign in to manage your store</p>

		<?php if ( ! empty($error)): ?>
			<div class="alert alert-danger"><?= e($error) ?></div>
		<?php endif; ?>

		<div class="form-group">
			<label for="username">Username or e-mail</label>
			<input type="text" class="form-control input-lg" id="username" name="username" value="<?= e($this->input->post('username')) ?>" required autofocus autocomplete="username">
		</div>
		<div class="form-group">
			<label for="password">Password</label>
			<input type="password" class="form-control input-lg" id="password" name="password" required autocomplete="current-password">
		</div>
		<button type="submit" class="btn btn-accent btn-lg btn-block"><i class="fa fa-sign-in"></i> Sign in</button>
		<p class="text-center" style="margin-top:16px"><a href="<?= base_url() ?>">&larr; Back to store</a></p>
	</form>
</div>
</body>
</html>
