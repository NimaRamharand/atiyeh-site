/**
 * پیشخوان ← محتوای سایت: repeater rows (add / remove / reorder) and media-library image pickers.
 */
(function ($) {
	'use strict';

	function renumber($rep) {
		$rep.find('> .atiyeh-repeater__rows > .atiyeh-row').each(function (i) {
			$(this).find('> .atiyeh-row__tools .atiyeh-row__n').text('ردیف ' + (i + 1).toLocaleString('fa-IR'));
		});
		var max = parseInt($rep.data('max'), 10) || 0;
		$rep.find('> .atiyeh-repeater__add').prop('disabled', max > 0 && $rep.find('> .atiyeh-repeater__rows > .atiyeh-row').length >= max);
	}

	$('.atiyeh-repeater').each(function () { renumber($(this)); });

	$(document).on('click', '.atiyeh-repeater__add', function () {
		var $rep = $(this).closest('.atiyeh-repeater');
		var html = $rep.find('> .atiyeh-repeater__template').html().replace(/__i__/g, 'n' + Date.now());
		var $row = $(html).appendTo($rep.find('> .atiyeh-repeater__rows'));
		renumber($rep);
		$row.find('input, textarea').first().trigger('focus');
	});

	$(document).on('click', '.atiyeh-row__remove', function () {
		var $rep = $(this).closest('.atiyeh-repeater');
		if (window.confirm('این ردیف حذف شود؟ (تا «ذخیره» را نزنید، چیزی پاک نمی‌شود)')) {
			$(this).closest('.atiyeh-row').remove();
			renumber($rep);
		}
	});

	$(document).on('click', '.atiyeh-row__up, .atiyeh-row__down', function () {
		var $row = $(this).closest('.atiyeh-row');
		if ($(this).hasClass('atiyeh-row__up')) { $row.prev('.atiyeh-row').before($row); } else { $row.next('.atiyeh-row').after($row); }
		renumber($row.closest('.atiyeh-repeater'));
	});

	$(document).on('click', '.atiyeh-image__pick', function (e) {
		e.preventDefault();
		var $box = $(this).closest('.atiyeh-image');
		var frame = wp.media({ title: 'انتخاب تصویر', button: { text: 'استفاده از این تصویر' }, library: { type: 'image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			var url = (a.sizes && (a.sizes.medium || a.sizes.full) || a).url;
			$box.find('input[type=hidden]').val(a.id);
			$box.find('.atiyeh-image__preview').html($('<img alt="">').attr('src', url));
		});
		frame.open();
	});

	$(document).on('click', '.atiyeh-image__clear', function () {
		var $box = $(this).closest('.atiyeh-image');
		$box.find('input[type=hidden]').val('');
		$box.find('.atiyeh-image__preview').html('<em>تصویر پیش‌فرض</em>');
	});

	$(document).on('change', '.atiyeh-subfield--icon select, .atiyeh-field--icon select', function () {
		$(this).siblings('.atiyeh-icon-preview').css('opacity', 0.35);
	});

	$(document).on('click', '.atiyeh-reset', function (e) {
		if (!window.confirm($(this).data('confirm'))) e.preventDefault();
	});
})(jQuery);
