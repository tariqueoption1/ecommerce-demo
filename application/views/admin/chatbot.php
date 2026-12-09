<?php
$s   = $settings;
$val = function ($key) use ($s) {
	return e($this->input->method() === 'post' && $this->input->post($key) !== NULL ? $this->input->post($key) : $s[$key]);
};
$on = function ($key) use ($s) {
	return ($this->input->method() === 'post' ? (bool) $this->input->post($key) : $s[$key] === '1') ? 'checked' : '';
};
?>
<div class="row">
	<div class="col-lg-7">
		<form method="post" action="<?= site_url('admin/chatbot') ?>" class="adm-card">
			<?= csrf_field() ?>
			<div class="adm-card-head">
				<h3><i class="fa fa-sliders"></i> Widget settings</h3>
				<label class="switch-label"><input type="checkbox" name="enabled" value="1" <?= $on('enabled') ?>> Show chat on the store</label>
			</div>
			<div class="adm-card-body">
				<div class="row">
					<div class="col-sm-6 form-group">
						<label for="bot_name">Bot name *</label>
						<input type="text" class="form-control" id="bot_name" name="bot_name" maxlength="60" required value="<?= $val('bot_name') ?>">
					</div>
					<div class="col-sm-6 form-group">
						<label for="subtitle">Subtitle</label>
						<input type="text" class="form-control" id="subtitle" name="subtitle" maxlength="100" value="<?= $val('subtitle') ?>">
					</div>
				</div>
				<div class="form-group">
					<label for="welcome_message">Welcome message *</label>
					<textarea class="form-control" id="welcome_message" name="welcome_message" rows="3" maxlength="1000" required><?= $val('welcome_message') ?></textarea>
					<span class="help-block text-muted-sm">The first message every visitor sees.</span>
				</div>
				<div class="form-group">
					<label for="quick_replies">Quick reply buttons</label>
					<textarea class="form-control" id="quick_replies" name="quick_replies" rows="4" maxlength="1000"><?= $val('quick_replies') ?></textarea>
					<span class="help-block text-muted-sm">One per line. Shown under the welcome message so visitors can tap instead of typing.</span>
				</div>
				<div class="form-group">
					<label for="fallback_message">When the bot has no answer *</label>
					<textarea class="form-control" id="fallback_message" name="fallback_message" rows="2" maxlength="1000" required><?= $val('fallback_message') ?></textarea>
					<span class="help-block text-muted-sm">The chat is then marked <span class="pill pill-red">Needs reply</span> in Live chat.</span>
				</div>
				<div class="form-group">
					<label for="handoff_message">When the visitor asks for a person *</label>
					<textarea class="form-control" id="handoff_message" name="handoff_message" rows="2" maxlength="1000" required><?= $val('handoff_message') ?></textarea>
				</div>

				<div class="row">
					<div class="col-sm-4 form-group">
						<label for="primary_color">Main colour</label>
						<input type="color" class="form-control input-color" id="primary_color" name="primary_color" value="<?= $val('primary_color') ?>">
					</div>
					<div class="col-sm-4 form-group">
						<label for="text_color">Text on main colour</label>
						<input type="color" class="form-control input-color" id="text_color" name="text_color" value="<?= $val('text_color') ?>">
					</div>
					<div class="col-sm-4 form-group">
						<label for="position">Position</label>
						<select class="form-control" id="position" name="position">
							<option value="right" <?= $val('position') === 'right' ? 'selected' : '' ?>>Bottom right</option>
							<option value="left" <?= $val('position') === 'left' ? 'selected' : '' ?>>Bottom left</option>
						</select>
					</div>
				</div>

				<div class="form-group">
					<label>Bot skills</label>
					<div class="check-list">
						<label><input type="checkbox" name="product_search" value="1" <?= $on('product_search') ?>> Search products and show prices <span class="text-muted-sm">("price of iPhone 11")</span></label>
						<label><input type="checkbox" name="order_lookup" value="1" <?= $on('order_lookup') ?>> Look up order status from an order ID <span class="text-muted-sm">("OM2010...")</span></label>
						<label><input type="checkbox" name="ask_contact" value="1" <?= $on('ask_contact') ?>> Ask for name &amp; email when handing a chat to the team</label>
					</div>
				</div>
				<div class="form-group" style="max-width:320px">
					<label for="human_timeout">Hand back to the bot after</label>
					<div class="input-group">
						<input type="number" class="form-control" id="human_timeout" name="human_timeout" min="1" max="1440" value="<?= $val('human_timeout') ?>">
						<span class="input-group-addon">minutes</span>
					</div>
					<span class="help-block text-muted-sm">After you reply, the bot stays quiet so you can talk. If you don't reply for this long, the bot answers again.</span>
				</div>

				<button type="submit" class="btn btn-accent"><i class="fa fa-save"></i> Save settings</button>
			</div>
		</form>
	</div>

	<div class="col-lg-5">
		<div class="adm-card">
			<div class="adm-card-head"><h3><i class="fa fa-flask"></i> Test the bot</h3></div>
			<div class="adm-card-body">
				<p class="text-muted-sm" style="margin-top:0">Type what a customer might ask and see what the bot would reply. Nothing is saved.</p>
				<form id="bot-test" class="bot-test-form">
					<?= csrf_field() ?>
					<input type="text" name="message" class="form-control" placeholder="e.g. what is the delivery charge?" maxlength="1000" autocomplete="off">
					<button type="submit" class="btn btn-default"><i class="fa fa-paper-plane"></i></button>
				</form>
				<div id="bot-test-out" class="bot-test-out"></div>
			</div>
		</div>

		<div class="adm-card">
			<div class="adm-card-head"><h3><i class="fa fa-lightbulb-o"></i> How the bot answers</h3></div>
			<div class="adm-card-body text-muted-sm how-list">
				<ol>
					<li>An <strong>order ID</strong> in the message: shows that order's status.</li>
					<li>Asks for a <strong>person</strong> ("talk to someone"): hands the chat to you.</li>
					<li>Matches one of your <strong>answers</strong> below by its keywords.</li>
					<li>Names a <strong>product</strong>: shows matching products with live prices.</li>
					<li>Otherwise: sends the "no answer" message and the chat appears in <a href="<?= site_url('admin/chat?filter=waiting') ?>">Live chat</a> for you to reply.</li>
				</ol>
			</div>
		</div>
	</div>
</div>

<div class="row" id="faqs">
	<div class="col-lg-4">
		<div class="adm-card">
			<div class="adm-card-head"><h3><?= $edit ? 'Edit answer' : 'Add an answer' ?></h3></div>
			<div class="adm-card-body">
				<form method="post" action="<?= site_url('admin/chatbot_faq'.($edit ? '/'.$edit->id : '')) ?>">
					<?= csrf_field() ?>
					<div class="form-group">
						<label for="faq_question">Question / title *</label>
						<input type="text" class="form-control" id="faq_question" name="question" maxlength="255" required value="<?= e($edit ? $edit->question : '') ?>" placeholder="e.g. Do you offer EMI?">
					</div>
					<div class="form-group">
						<label for="faq_keywords">Keywords</label>
						<textarea class="form-control" id="faq_keywords" name="keywords" rows="2" maxlength="500" placeholder="emi, instalment, monthly payment"><?= e($edit ? $edit->keywords : '') ?></textarea>
						<span class="help-block text-muted-sm">Comma separated words or phrases. If a visitor's message contains one, the bot replies with this answer. Longer phrases win over single words.</span>
					</div>
					<div class="form-group">
						<label for="faq_answer">Answer *</label>
						<textarea class="form-control" id="faq_answer" name="answer" rows="5" maxlength="2000" required><?= e($edit ? $edit->answer : '') ?></textarea>
						<span class="help-block text-muted-sm">Plain text. Links (https://...) become clickable.</span>
					</div>
					<div class="row">
						<div class="col-xs-6 form-group">
							<label for="faq_sort">Order</label>
							<input type="number" class="form-control" id="faq_sort" name="sort_order" value="<?= (int) ($edit ? $edit->sort_order : count($faqs) + 1) ?>">
						</div>
						<div class="col-xs-6 form-group">
							<label>&nbsp;</label>
							<div class="checkbox" style="margin-top:6px"><label><input type="checkbox" name="is_active" value="1" <?= ! $edit || $edit->is_active ? 'checked' : '' ?>> Active</label></div>
						</div>
					</div>
					<button type="submit" class="btn btn-accent"><i class="fa fa-save"></i> <?= $edit ? 'Save answer' : 'Add answer' ?></button>
					<?php if ($edit): ?><a href="<?= site_url('admin/chatbot#faqs') ?>" class="btn btn-link">Cancel</a><?php endif; ?>
				</form>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="adm-card">
			<div class="adm-card-head">
				<h3><?= count($faqs) ?> answers</h3>
				<input type="search" class="form-control input-sm" style="max-width:220px" placeholder="Filter..." data-filter="#faq-table">
			</div>
			<?php if (empty($faqs)): ?>
				<div class="empty"><i class="fa fa-comment-o"></i>No answers yet. Add the questions your customers ask most.</div>
			<?php else: ?>
			<div class="table-responsive">
			<table class="table table-hover" id="faq-table">
				<thead><tr><th>#</th><th>Question &amp; answer</th><th>Keywords</th><th class="text-center">Used</th><th></th></tr></thead>
				<tbody>
				<?php foreach ($faqs as $f): ?>
					<tr class="<?= $f->is_active ? '' : 'text-muted' ?><?= $edit && $edit->id == $f->id ? ' info' : '' ?>">
						<td style="width:40px"><?= (int) $f->sort_order ?></td>
						<td>
							<strong><?= e($f->question) ?></strong>
							<?php if ( ! $f->is_active): ?> <span class="pill pill-gray">Off</span><?php endif; ?>
							<div class="faq-answer"><?= nl2br(e(mb_strimwidth($f->answer, 0, 180, '...'))) ?></div>
						</td>
						<td class="faq-keywords">
							<?php foreach (array_filter(array_map('trim', explode(',', $f->keywords)), 'strlen') as $k): ?><span class="kw"><?= e($k) ?></span><?php endforeach; ?>
						</td>
						<td class="text-center"><?= (int) $f->hits ?></td>
						<td class="text-right" style="white-space:nowrap">
							<a href="<?= site_url('admin/chatbot?faq='.$f->id.'#faqs') ?>" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i> Edit</a>
							<form class="inline-form" method="post" action="<?= site_url('admin/chatbot_faq_toggle/'.$f->id) ?>"><?= csrf_field() ?>
								<button class="btn btn-xs btn-default" title="<?= $f->is_active ? 'Turn off' : 'Turn on' ?>"><i class="fa <?= $f->is_active ? 'fa-toggle-on text-success' : 'fa-toggle-off' ?>"></i></button>
							</form>
							<form class="inline-form" method="post" action="<?= site_url('admin/chatbot_faq_delete/'.$f->id) ?>" data-confirm="Delete the answer &quot;<?= e($f->question) ?>&quot;?"><?= csrf_field() ?>
								<button class="btn btn-xs btn-default text-danger" title="Delete"><i class="fa fa-trash"></i></button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<script>
(function ($) {
	function esc(s) { return $('<div>').text(s == null ? '' : String(s)).html(); }
	$('#bot-test').on('submit', function (e) {
		e.preventDefault();
		var $f = $(this), q = $.trim($f.find('[name=message]').val()), $out = $('#bot-test-out');
		if (!q) return;
		$out.html('<div class="text-muted-sm"><i class="fa fa-spinner fa-spin"></i> Thinking...</div>');
		$.post('<?= site_url('admin/chatbot_test') ?>', $f.serialize(), null, 'json').done(function (r) {
			var html = '<div class="msg msg-visitor"><div class="msg-bubble">' + esc(q) + '</div></div>';
			$.each(r.replies || [], function (_, rep) {
				var meta = rep.meta || {};
				html += '<div class="msg msg-bot"><div class="msg-bubble">' + esc(rep.body).replace(/\n/g, '<br>');
				if (meta.products) {
					html += '<div class="msg-products">';
					$.each(meta.products, function (_, p) { html += '<a href="' + esc(p.url) + '" target="_blank"><img src="' + esc(p.image) + '" alt=""><span>' + esc(p.name) + '<b>' + esc(p.price) + '</b></span></a>'; });
					html += '</div>';
				}
				if (meta.link) html += '<div><a href="' + esc(meta.link.url) + '" target="_blank">' + esc(meta.link.label) + ' &rarr;</a></div>';
				html += '</div><div class="msg-meta">' + (meta.faq ? 'Matched an answer' : meta.products ? 'Product search' : meta.handoff ? '<span class="text-danger">Handed to your team</span>' : 'Built-in reply') + '</div></div>';
			});
			$out.html(html);
		}).fail(function () { $out.html('<div class="text-danger">Request failed. Reload the page and try again.</div>'); });
	});
})(jQuery);
</script>
