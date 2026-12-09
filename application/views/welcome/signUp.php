<?php $errors = validation_errors(); ?>
<div id="content" class="site-content" tabindex="-1">
	<div class="container">
		<nav class="woocommerce-breadcrumb"><a href="<?= base_url() ?>">Home</a><span class="delimiter"><i class="fa fa-angle-right"></i></span>Create Account</nav>
		<div id="primary" class="content-area">
			<main id="main" class="site-main">
				<div class="auth-card">
					<h1 class="entry-title" style="margin-top:0">Create an Account</h1>

					<?php if ($errors): ?>
						<div class="store-alert store-alert-danger"><ul class="form-errors"><?= $errors ?></ul></div>
					<?php endif; ?>

					<form action="<?= base_url('welcome/signUp') ?>" method="post">
						<div class="row">
							<p class="form-row col-sm-6">
								<label for="first_name">First name *</label>
								<input type="text" id="first_name" name="first_name" value="<?= e($this->input->post('first_name')) ?>" class="input-text" required autocomplete="given-name">
							</p>
							<p class="form-row col-sm-6">
								<label for="last_name">Last name *</label>
								<input type="text" id="last_name" name="last_name" value="<?= e($this->input->post('last_name')) ?>" class="input-text" required autocomplete="family-name">
							</p>
						</div>
						<p class="form-row">
							<label for="email">Email *</label>
							<input type="email" id="email" name="email" value="<?= e($this->input->post('email')) ?>" class="input-text" required autocomplete="email">
						</p>
						<p class="form-row">
							<label for="password">Password * <small>(at least 6 characters)</small></label>
							<input type="password" id="password" name="password" minlength="6" class="input-text" required autocomplete="new-password">
						</p>
						<p class="form-row"><button type="submit" class="button">Create Account</button></p>
					</form>
					<hr>
					<p style="margin:0">Already have an account? <a href="<?= base_url('welcome/signIn') ?>">Sign in</a></p>
				</div>
			</main>
		</div>
	</div>
</div>
