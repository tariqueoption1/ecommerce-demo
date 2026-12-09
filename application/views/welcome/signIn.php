<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Sign In</nav>
		<div id="primary" class="content-area">
			<main id="main" class="site-main">
				<div class="auth-card">
					<h1 class="entry-title" style="margin-top:0">Sign In</h1>
					<p>Welcome back! Sign in to see your wishlist, compare products and check out faster.</p>

					<?php if ( ! empty($login_error)): ?>
						<div class="store-alert store-alert-danger"><?= e($login_error) ?></div>
					<?php endif; ?>

					<form action="<?= base_url('welcome/signIn') ?>" method="post">
						<p class="form-row">
							<label for="email">Email *</label>
							<input type="email" id="email" name="email" value="<?= e($this->input->post('email')) ?>" class="input-text" required autofocus autocomplete="email">
						</p>
						<p class="form-row">
							<label for="password">Password *</label>
							<input type="password" id="password" name="password" class="input-text" required autocomplete="current-password">
						</p>
						<p class="form-row">
							<button type="submit" class="button">Sign In</button>
						</p>
					</form>
					<hr>
					<p style="margin:0">New here? <a href="<?= base_url('welcome/signUp') ?>">Create an account</a></p>
				</div>
			</main>
		</div>
	</div>
</div>
