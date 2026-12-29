/**
 * Poplienzo - selector de imagen en la página de opciones.
 */
jQuery(function ($) {
	'use strict';

	var $preview = $('#poplienzo-image-preview');
	var $hidden = $('#poplienzo-image-id');
	var $empty = $('#poplienzo-thumb-empty');
	var frame = null;

	function showPreview(url) {
		$preview.attr('src', url).show();
		$empty.hide();
	}

	function hidePreview() {
		$preview.attr('src', '').hide();
		$empty.show();
	}

	$('#poplienzo-select-image').on('click', function (e) {
		e.preventDefault();
		if (frame) {
			frame.open();
			return;
		}
		frame = wp.media({
			title: poplienzoMedia.title,
			library: { type: 'image' },
			multiple: false,
			button: { text: poplienzoMedia.button }
		});
		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$hidden.val(attachment.id);
			showPreview(attachment.url);
		});
		frame.open();
	});

	$('#poplienzo-remove-image').on('click', function (e) {
		e.preventDefault();
		$hidden.val('');
		hidePreview();
	});
});
