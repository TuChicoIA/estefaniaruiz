(function () {
    if (typeof erFormularios === 'undefined') return;

    document.querySelectorAll('.er-ajax-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var boton = form.querySelector('button[type="submit"]');
            var msg = form.querySelector('.er-form-msg');
            var textoOriginal = boton ? boton.textContent : '';

            var datos = new FormData(form);
            datos.set('action', form.dataset.accion === 'contacto' ? 'er_contacto' : 'er_suscribir');
            datos.set('nonce', erFormularios.nonce);
            if (form.dataset.origen) {
                datos.set('origen', form.dataset.origen);
            }

            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Enviando...';
            }
            if (msg) {
                msg.textContent = '';
                msg.classList.remove('is-ok', 'is-error');
            }

            fetch(erFormularios.url, { method: 'POST', body: datos, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (msg) {
                        msg.textContent = data.mensaje;
                        msg.classList.add(data.ok ? 'is-ok' : 'is-error');
                    }
                    if (data.ok) {
                        form.reset();
                        form.dispatchEvent(new CustomEvent('er:formulario-ok', { bubbles: true }));
                    }
                })
                .catch(function () {
                    if (msg) {
                        msg.textContent = 'No se ha podido enviar. Inténtalo de nuevo.';
                        msg.classList.add('is-error');
                    }
                })
                .finally(function () {
                    if (boton) {
                        boton.disabled = false;
                        boton.textContent = textoOriginal;
                    }
                });
        });
    });
})();
