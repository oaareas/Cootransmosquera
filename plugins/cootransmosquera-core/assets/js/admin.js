/* Cootransmosquera · panel: selector de imágenes y botones de copiar */
(function ($) {
	'use strict';
	$(document).on('click', '[data-cm-media-pick]', function (e) {
		e.preventDefault();
		var box = $(this).closest('[data-cm-media]');
		var frame = wp.media({ title: 'Elegir imagen', button: { text: 'Usar esta imagen' }, library: { type: 'image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			var url = (a.sizes && a.sizes.medium) ? a.sizes.medium.url : a.url;
			box.find('input[type=hidden]').val(a.id);
			box.find('.cm-media__prev').html('<img src="' + url + '" alt="">');
		});
		frame.open();
	});
	$(document).on('click', '[data-cm-media-clear]', function (e) {
		e.preventDefault();
		var box = $(this).closest('[data-cm-media]');
		box.find('input[type=hidden]').val('0');
		var res = $('<em>').text('(' + (box.data('res') || '') + ')');
		box.find('.cm-media__prev').empty().append($('<span>').text('Usando la imagen predeterminada').append('<br>').append(res));
	});
	function copiar(texto, btn) {
		var ok = function () { var t = btn.text(); btn.text('¡Copiado!'); setTimeout(function () { btn.text(t); }, 1600); };
		if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(texto).then(ok); }
		else { var ta = $('<textarea>').val(texto).appendTo('body').select(); document.execCommand('copy'); ta.remove(); ok(); }
	}
	$(document).on('click', '[data-cm-copy]', function () { copiar($($(this).data('cm-copy')).val(), $(this)); });
	$(document).on('click', '[data-cm-copy-text]', function () { copiar($(this).data('cm-copy-text'), $(this)); });
	// Mostrar solo las claves del servicio anti-spam elegido.
	function captcha() {
		var v = $('#cm-captcha_tipo').val();
		if (!v) { return; }
		$('#cm-turnstile_site, #cm-turnstile_secret').closest('.cm-admin__field').toggle(v === 'turnstile');
		$('#cm-recaptcha_site, #cm-recaptcha_secret').closest('.cm-admin__field').toggle(v === 'recaptcha_v2' || v === 'recaptcha_v3');
		$('#cm-recaptcha_umbral').closest('.cm-admin__field').toggle(v === 'recaptcha_v3');
	}
	$(document).on('change', '#cm-captcha_tipo', captcha);
	$(captcha);
	$(document).on('change', '.cm-switch input', function () {
		this.parentNode.lastChild.textContent = this.checked ? ' Activado' : ' Desactivado';
	});
})(jQuery);
