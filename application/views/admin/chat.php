<?php
$tabs = array('waiting' => 'Needs reply', 'open' => 'Open', 'closed' => 'Closed', 'all' => 'All');
$last_id = $messages ? end($messages)['id'] : 0;
?>
<div class="chat-inbox<?= $current ? ' has-current' : '' ?>">
	<div class="adm-card chat-side">
		<div class="chat-filters">
			<?php foreach ($tabs as $key => $label): ?>
				<a href="<?= site_url('admin/chat'.($current ? '/'.$current->id : '').'?filter='.$key) ?>" class="<?= $filter === $key ? 'active' : '' ?>">
					<?= $label ?> <span class="count" data-count="<?= $key ?>"><?= (int) $counts[$key] ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="chat-list" id="chat-list">
			<?php $this->load->view('admin/chat_list', array('conversations' => $conversations, 'current_id' => $current ? $current->id : 0, 'filter' => $filter)); ?>
		</div>
	</div>

	<div class="adm-card chat-main">
		<?php if ( ! $current): ?>
			<div class="empty chat-empty">
				<i class="fa fa-comments-o"></i>
				Select a conversation to read and reply.<br>
				<span class="text-muted-sm">The chatbot answers visitors automatically. Chats it can't handle are marked <span class="pill pill-red">Needs reply</span>.</span>
			</div>
		<?php else:
			$name = $current->visitor_name !== '' ? $current->visitor_name : 'Visitor #'.$current->id; ?>
			<div class="chat-head">
				<a href="<?= site_url('admin/chat?filter='.$filter) ?>" class="chat-back" title="Back"><i class="fa fa-arrow-left"></i></a>
				<span class="chat-avatar"><?= e(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
				<div class="chat-head-info">
					<strong id="chat-visitor-name"><?= e($name) ?></strong>
					<span class="text-muted-sm">
						<span id="chat-visitor-email"><?php if ($current->visitor_email !== ''): ?><a href="mailto:<?= e($current->visitor_email) ?>"><?= e($current->visitor_email) ?></a><?php else: ?>No email left<?php endif; ?></span>
						&middot; started <?= date('j M Y, H:i', strtotime($current->created_at)) ?>
						<?php if ($current->page_url !== ''): ?>&middot; on <a href="<?= e(base_url(ltrim($current->page_url, '/'))) ?>" target="_blank">/<?= e(ltrim($current->page_url, '/')) ?></a><?php endif; ?>
					</span>
				</div>
				<div class="chat-actions">
					<?php if ($current->mode === 'human' && $current->status === 'open'): ?>
						<form class="inline-form" method="post" action="<?= site_url('admin/chat_action/'.$current->id) ?>"><?= csrf_field() ?>
							<button name="action" value="bot" class="btn btn-default btn-sm" title="Let the chatbot answer this visitor again"><i class="fa fa-magic"></i> Hand back to bot</button>
						</form>
					<?php endif; ?>
					<form class="inline-form" method="post" action="<?= site_url('admin/chat_action/'.$current->id) ?>"><?= csrf_field() ?>
						<?php if ($current->status === 'open'): ?>
							<button name="action" value="close" class="btn btn-default btn-sm"><i class="fa fa-check"></i> Close</button>
						<?php else: ?>
							<button name="action" value="reopen" class="btn btn-default btn-sm"><i class="fa fa-undo"></i> Reopen</button>
						<?php endif; ?>
					</form>
					<form class="inline-form" method="post" action="<?= site_url('admin/chat_action/'.$current->id) ?>" data-confirm="Delete this conversation and all its messages? This cannot be undone."><?= csrf_field() ?>
						<button name="action" value="delete" class="btn btn-default btn-sm text-danger" title="Delete"><i class="fa fa-trash"></i></button>
					</form>
				</div>
			</div>

			<div class="chat-thread" id="chat-thread"></div>

			<form class="chat-reply" id="chat-reply" method="post" action="<?= site_url('admin/chat_reply/'.$current->id) ?>">
				<?= csrf_field() ?>
				<input type="hidden" name="after" value="<?= (int) $last_id ?>">
				<textarea name="body" rows="2" class="form-control" placeholder="Type your reply... (Enter to send, Shift+Enter for a new line)" required maxlength="2000"></textarea>
				<button type="submit" class="btn btn-accent"><i class="fa fa-paper-plane"></i> Send</button>
			</form>
		<?php endif; ?>
	</div>
</div>

<script>
(function ($) {
	var current  = <?= $current ? (int) $current->id : 0 ?>;
	var filter   = <?= json_encode($filter) ?>;
	var lastId   = <?= (int) $last_id ?>;
	var $thread  = $('#chat-thread');
	var labels   = { visitor: 'Visitor', bot: 'Bot', admin: 'You' };

	function esc(s) { return $('<div>').text(s == null ? '' : String(s)).html(); }
	function fmt(s) {
		return esc(s).replace(/(https?:\/\/[^\s<]+)/g, '<a href="$1" target="_blank" rel="noopener">$1</a>').replace(/\n/g, '<br>');
	}

	function render(m) {
		if ($thread.find('[data-id="' + m.id + '"]').length) return;
		var html = '<div class="msg msg-' + m.sender + '" data-id="' + m.id + '"><div class="msg-bubble">' + fmt(m.body);
		var meta = m.meta || {};
		if (meta.products) {
			html += '<div class="msg-products">';
			$.each(meta.products, function (_, p) {
				html += '<a href="' + esc(p.url) + '" target="_blank"><img src="' + esc(p.image) + '" alt=""><span>' + esc(p.name) + '<b>' + esc(p.price) + '</b></span></a>';
			});
			html += '</div>';
		}
		if (meta.link) html += '<div><a href="' + esc(meta.link.url) + '" target="_blank">' + esc(meta.link.label) + ' &rarr;</a></div>';
		html += '</div><div class="msg-meta">' + labels[m.sender] + ' &middot; ' + esc(m.time);
		if (meta.handoff) html += ' &middot; <span class="text-danger">handed to team</span>';
		if (meta.contact_form) html += ' &middot; asked for contact details';
		html += '</div></div>';
		$thread.append(html);
		lastId = Math.max(lastId, m.id);
		$('#chat-reply [name=after]').val(lastId);
	}

	function scrollDown() { $thread.scrollTop($thread[0] ? $thread[0].scrollHeight : 0); }

	$.each(<?= json_encode($messages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, function (_, m) { render(m); });
	scrollDown();

	// send with AJAX (falls back to a normal POST without JS)
	var $form = $('#chat-reply');
	$form.on('submit', function (e) {
		e.preventDefault();
		var $ta = $form.find('textarea');
		if (!$.trim($ta.val())) return;
		$form.find('button').prop('disabled', true);
		$.ajax({ url: $form.attr('action'), type: 'POST', data: $form.serialize(), dataType: 'json', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
			.done(function (r) { $ta.val(''); $.each(r.messages || [], function (_, m) { render(m); }); scrollDown(); })
			.fail(function () { alert('Could not send the reply. Please reload the page and try again.'); })
			.always(function () { $form.find('button').prop('disabled', false); $ta.focus(); });
	});
	$form.find('textarea').on('keydown', function (e) {
		if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); $form.submit(); }
	});

	// live updates
	function poll() {
		if (document.hidden) return;
		$.getJSON('<?= site_url('admin/chat_poll') ?>/' + current, { after: lastId, filter: filter })
			.done(function (r) {
				if (!r || !r.ok) return;
				$('#chat-list').html(r.list);
				$.each(r.counts || {}, function (k, v) { $('[data-count="' + k + '"]').text(v); });
				var near = $thread[0] && ($thread[0].scrollHeight - $thread.scrollTop() - $thread.outerHeight() < 80);
				$.each(r.messages || [], function (_, m) { render(m); });
				if (r.messages && r.messages.length && near) scrollDown();
				if (r.visitor && r.visitor.name) $('#chat-visitor-name').text(r.visitor.name);
				if (r.visitor && r.visitor.email) $('#chat-visitor-email').html('<a href="mailto:' + esc(r.visitor.email) + '">' + esc(r.visitor.email) + '</a>');
			});
	}
	setInterval(poll, 5000);
})(jQuery);
</script>
