	</div><!-- /.adm-content -->
	<footer class="adm-footer">&copy; <?= date('Y') ?> <?= e($this->config->item('shop_name')) ?> &middot; Admin panel</footer>
</div><!-- /.adm-main -->

<script src="<?= admin_asset_url() ?>js/bootstrap.min.js"></script>
<script>
(function ($) {
	// Confirm before destructive actions: <form data-confirm="...">
	$(document).on('submit', 'form[data-confirm]', function () {
		return window.confirm($(this).data('confirm'));
	});

	// Instant table filter: <input data-filter="#tableId">
	$(document).on('input', 'input[data-filter]', function () {
		var q = $(this).val().toLowerCase();
		$($(this).data('filter')).find('tbody tr').each(function () {
			$(this).toggle($(this).text().toLowerCase().indexOf(q) !== -1);
		});
	});

	// Image preview for file inputs: <input type="file" data-preview="#img">
	$(document).on('change', 'input[type=file][data-preview]', function () {
		var target = $($(this).data('preview')), file = this.files && this.files[0];
		if (file) { target.attr('src', URL.createObjectURL(file)).show(); }
	});

	// close mobile sidebar after navigating
	$('.adm-sidebar nav a').on('click', function () { $('body').removeClass('adm-open'); });
})(jQuery);
</script>
</body>
</html>
