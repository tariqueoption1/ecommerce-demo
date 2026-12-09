<?php if (empty($conversations)): ?>
	<div class="empty"><i class="fa fa-comments-o"></i>No conversations here.</div>
<?php else: ?>
	<?php foreach ($conversations as $c):
		$name = $c->visitor_name !== '' ? $c->visitor_name : 'Visitor #'.$c->id;
		$when = strtotime($c->last_message_at);
		$time = date('Y-m-d', $when) === date('Y-m-d') ? date('H:i', $when) : date('j M', $when);
	?>
		<a href="<?= site_url('admin/chat/'.$c->id.'?filter='.$filter) ?>" class="chat-item<?= $c->id == $current_id ? ' active' : '' ?><?= $c->admin_unread ? ' unread' : '' ?>">
			<span class="chat-avatar"><?= e(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
			<span class="chat-item-body">
				<span class="chat-item-top">
					<strong><?= e($name) ?></strong>
					<span class="chat-time"><?= $time ?></span>
				</span>
				<span class="chat-snippet"><?= e($c->last_message) ?></span>
				<span class="chat-tags">
					<?php if ($c->needs_human && $c->status === 'open'): ?><span class="pill pill-red">Needs reply</span><?php endif; ?>
					<?php if ($c->mode === 'human' && $c->status === 'open'): ?><span class="pill pill-blue">With team</span><?php endif; ?>
					<?php if ($c->status === 'closed'): ?><span class="pill pill-gray">Closed</span><?php endif; ?>
					<?php if ($c->user_id): ?><span class="pill pill-green">Customer</span><?php endif; ?>
				</span>
			</span>
			<?php if ($c->admin_unread): ?><span class="chat-unread"><?= (int) $c->admin_unread ?></span><?php endif; ?>
		</a>
	<?php endforeach; ?>
<?php endif; ?>
