jQuery(function ($) {
	// Photo pickers
	$('.sc-pick').each(function () {
		var box = $(this), field = box.find('input[type=hidden]'), list = box.find('ul'), frame;
		function save() {
			field.val(list.children().map(function () { return $(this).data('id'); }).get().join(','));
		}
		list.sortable({ update: save });
		list.on('click', 'button', function () { $(this).parent().remove(); save(); });
		box.find('.sc-add').on('click', function () {
			if (!frame) {
				frame = wp.media({ title: 'Choose photos', button: { text: 'Add these photos' }, library: { type: 'image' }, multiple: 'add' });
				frame.on('select', function () {
					var have = field.val().split(',');
					frame.state().get('selection').each(function (a) {
						if (have.indexOf(String(a.id)) > -1) { return; }
						var s = a.get('sizes'), src = s && s.medium ? s.medium.url : a.get('url');
						$('<li>').attr('data-id', a.id).append($('<img alt="">').attr('src', src), '<button type="button" aria-label="Remove photo">&times;</button>').appendTo(list);
					});
					save();
				});
			}
			frame.open();
		});
	});
	// Price and package rows
	var n = Date.now();
	$('.sc-row').on('click', function () {
		var p = $(this).parent(), html = p.next('template').html().replace(/__i__/g, n++);
		p.prev('table').find('tbody').append(html);
	});
	$(document).on('click', '.sc-del', function () { $(this).closest('tr').remove(); });
	// First-time setup
	$('#sc-setup').on('click', function () {
		var b = $(this).prop('disabled', true), out = $('#sc-setup-out'), bar = $('.sc-bar i');
		(function step(i) {
			$.post(ajaxurl, { action: 'sc_setup', step: i, _wpnonce: b.data('nonce') }).done(function (r) {
				if (!r.success) { out.text(r.data || 'Setup stopped.'); b.prop('disabled', false); return; }
				bar.css('width', Math.round(100 * r.data.done / r.data.total) + '%');
				out.text(r.data.label);
				if (r.data.done < r.data.total) { step(r.data.done); } else { location.href = b.data('home'); }
			}).fail(function () { out.text('The server did not answer. Press the button again to continue.'); b.prop('disabled', false); });
		})(0);
	});
});
