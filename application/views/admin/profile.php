<?php
$posted   = $this->input->method() === 'post' && $section !== 'password';
$val      = function ($field) use ($posted, $admin) { return $posted ? $this->input->post($field) : $admin->$field; };
$display  = $admin->name !== '' ? $admin->name : $admin->username;
?>
<div class="row">
	<div class="col-lg-4">
		<div class="adm-card">
			<div class="profile-card">
				<?php if ($avatar_url): ?>
					<img class="profile-pic" src="<?= e($avatar_url) ?>" alt="">
				<?php else: ?>
					<span class="profile-pic adm-avatar-initial"><?= e(strtoupper(mb_substr($display, 0, 1))) ?></span>
				<?php endif; ?>
				<h4><?= e($display) ?></h4>
				<div class="text-muted-sm">@<?= e($admin->username) ?> &middot; Administrator</div>

				<ul class="profile-meta">
					<li><span>E-mail</span><span><?= $admin->email !== '' ? e($admin->email) : '<em class="text-muted-sm">not set</em>' ?></span></li>
					<li><span>Phone</span><span><?= $admin->phone !== '' ? e($admin->phone) : '<em class="text-muted-sm">not set</em>' ?></span></li>
					<li><span>Last login</span><span><?= $admin->last_login_at ? e(date('d M Y, H:i', strtotime($admin->last_login_at))) : '&ndash;' ?></span></li>
					<li><span>Profile updated</span><span><?= e(date('d M Y, H:i', strtotime($admin->updated_at))) ?></span></li>
				</ul>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="adm-card">
			<div class="adm-card-head"><h3><i class="fa fa-id-card-o"></i> Profile details</h3></div>
			<div class="adm-card-body">
				<form method="post" enctype="multipart/form-data" action="<?= site_url('admin/profile') ?>">
					<?= csrf_field() ?>
					<input type="hidden" name="section" value="profile">
					<div class="row">
						<div class="col-sm-6 form-group">
							<label for="name">Full name *</label>
							<input type="text" class="form-control" id="name" name="name" required maxlength="120" value="<?= e($val('name')) ?>">
						</div>
						<div class="col-sm-6 form-group">
							<label for="username">Username *</label>
							<input type="text" class="form-control" id="username" name="username" required minlength="3" maxlength="60" pattern="[A-Za-z0-9_\-]+" value="<?= e($val('username')) ?>">
							<span class="help-block text-muted-sm">Used to log in. Letters, numbers, - and _ only.</span>
						</div>
						<div class="col-sm-6 form-group">
							<label for="email">E-mail</label>
							<input type="email" class="form-control" id="email" name="email" maxlength="190" value="<?= e($val('email')) ?>">
							<span class="help-block text-muted-sm">You can also log in with this e-mail.</span>
						</div>
						<div class="col-sm-6 form-group">
							<label for="phone">Phone</label>
							<input type="text" class="form-control" id="phone" name="phone" maxlength="30" value="<?= e($val('phone')) ?>">
						</div>
					</div>

					<div class="form-group">
						<label>Profile picture</label>
						<div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
							<img id="avatar-preview" class="adm-avatar" style="width:64px;height:64px;<?= $avatar_url ? '' : 'display:none' ?>" src="<?= e((string) $avatar_url) ?>" alt="">
							<div style="flex:1;min-width:220px">
								<input type="file" name="avatar" accept="image/*" class="form-control" data-preview="#avatar-preview">
								<span class="help-block text-muted-sm">JPG, PNG, GIF or WEBP, max 5&nbsp;MB. Leave empty to keep the current picture.</span>
								<?php if ($avatar_url): ?>
									<label class="text-muted-sm" style="font-weight:400"><input type="checkbox" name="remove_avatar" value="1"> Remove current picture</label>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<button type="submit" class="btn btn-accent"><i class="fa fa-save"></i> Save profile</button>
				</form>
			</div>
		</div>

		<div class="adm-card" id="password">
			<div class="adm-card-head"><h3><i class="fa fa-lock"></i> Change password</h3></div>
			<div class="adm-card-body">
				<form method="post" action="<?= site_url('admin/profile#password') ?>" autocomplete="off">
					<?= csrf_field() ?>
					<input type="hidden" name="section" value="password">
					<div class="row">
						<div class="col-sm-4 form-group">
							<label for="current_password">Current password *</label>
							<input type="password" class="form-control" id="current_password" name="current_password" required autocomplete="current-password">
						</div>
						<div class="col-sm-4 form-group">
							<label for="new_password">New password *</label>
							<input type="password" class="form-control" id="new_password" name="new_password" required minlength="8" maxlength="72" autocomplete="new-password">
							<span class="help-block text-muted-sm">At least 8 characters.</span>
						</div>
						<div class="col-sm-4 form-group">
							<label for="confirm_password">Confirm new password *</label>
							<input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="8" maxlength="72" autocomplete="new-password">
						</div>
					</div>
					<button type="submit" class="btn btn-default"><i class="fa fa-key"></i> Update password</button>
				</form>
			</div>
		</div>
	</div>
</div>
