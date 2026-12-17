/* ISH: media picker for category / sector image fields. */
jQuery(function ($) {
	$(document).on('click', '[data-ish-pick]', function (e) {
		e.preventDefault();
		var box = $(this).closest('[data-ish-media]');
		var frame = wp.media({ multiple: false, library: { type: 'image' } });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			box.find('input').val(a.id);
			var src = (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url);
			box.find('img').attr('src', src).show();
		});
		frame.open();
	});
	$(document).on('click', '[data-ish-clear]', function (e) {
		e.preventDefault();
		var box = $(this).closest('[data-ish-media]');
		box.find('input').val('');
		box.find('img').attr('src', '').hide();
	});
	// Clear fields after a term is added via AJAX on the list screen.
	$(document).ajaxComplete(function (ev, xhr, opts) {
		if (opts && opts.data && String(opts.data).indexOf('action=add-tag') > -1) {
			$('[data-ish-media] input').val('');
			$('[data-ish-media] img').attr('src', '').hide();
		}
	});
});
