<?php
/**
 * DEDICATORIA: en el carrito, cada libro tiene un campo "¿A quién se lo dedicamos?".
 * Sin suplemento de precio. El nombre se guarda en la línea del carrito, se ve en el resumen del pago
 * y pasa al pedido como dato de la línea ("Dedicado a"), que sale en el aviso de nuevo pedido y en el administrador.
 */

// Guarda (o borra) el nombre de una línea del carrito. $nombre vacío = libro sin dedicar.
function er_dedicatoria_guardar( $clave, $nombre ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	$clave  = sanitize_text_field( (string) $clave );
	$nombre = trim( preg_replace( '/\s+/u', ' ', sanitize_text_field( (string) $nombre ) ) );
	$nombre = function_exists( 'mb_substr' ) ? mb_substr( $nombre, 0, 60 ) : substr( $nombre, 0, 60 );
	$cart   = WC()->cart;
	if ( '' === $clave || ! isset( $cart->cart_contents[ $clave ] ) ) {
		return false;
	}
	if ( '' === $nombre ) {
		unset( $cart->cart_contents[ $clave ]['er_dedicatoria'] );
	} else {
		$cart->cart_contents[ $clave ]['er_dedicatoria'] = $nombre;
	}
	$cart->set_session();
	return true;
}

// Registro en la API del carrito de bloques (la usa el campo del carrito para guardar y para leer el valor).
// Nota: cuando el tema carga (after_setup_theme) la acción "woocommerce_blocks_loaded" de WooCommerce ya
// se ha disparado (sucede durante plugins_loaded), así que hay que registrar directamente en vez de
// enganchar a esa acción, o el registro llega tarde y la API devuelve "no such namespace registered".
call_user_func( function () {
	if ( function_exists( 'woocommerce_store_api_register_update_callback' ) ) {
		woocommerce_store_api_register_update_callback( array(
			'namespace' => 'er-dedicatoria',
			'callback'  => function ( $datos ) {
				$datos = is_array( $datos ) ? $datos : array();
				er_dedicatoria_guardar( isset( $datos['key'] ) ? $datos['key'] : '', isset( $datos['nombre'] ) ? $datos['nombre'] : '' );
			},
		) );
	}
	if ( function_exists( 'woocommerce_store_api_register_endpoint_data' ) && class_exists( '\Automattic\WooCommerce\StoreApi\Schemas\V1\CartItemSchema' ) ) {
		woocommerce_store_api_register_endpoint_data( array(
			'endpoint'        => \Automattic\WooCommerce\StoreApi\Schemas\V1\CartItemSchema::IDENTIFIER,
			'namespace'       => 'er-dedicatoria',
			'data_callback'   => function ( $item_carrito ) {
				return array( 'nombre' => isset( $item_carrito['er_dedicatoria'] ) ? (string) $item_carrito['er_dedicatoria'] : '' );
			},
			'schema_callback' => function () {
				return array(
					'nombre' => array(
						'type'     => 'string',
						'context'  => array( 'view', 'edit' ),
						'readonly' => true,
					),
				);
			},
			'schema_type'     => ARRAY_A,
		) );
	}
} );

// Se muestra en el resumen del pago.
add_filter( 'woocommerce_get_item_data', function ( $datos, $item_carrito ) {
	if ( ! empty( $item_carrito['er_dedicatoria'] ) ) {
		$datos[] = array( 'key' => 'Dedicado a', 'value' => $item_carrito['er_dedicatoria'] );
	}
	return $datos;
}, 10, 2 );

// Pasa al pedido: dato de la línea del libro.
add_action( 'woocommerce_checkout_create_order_line_item', function ( $linea, $clave, $valores ) {
	if ( ! empty( $valores['er_dedicatoria'] ) ) {
		$linea->add_meta_data( 'Dedicado a', $valores['er_dedicatoria'] );
	}
}, 10, 3 );

// Campo en cada línea del carrito (bloque de carrito de WooCommerce): una fila ancha, justo antes
// de la cantidad y la papelera.
add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}
	$css = <<<'CSS'
.er-dedic { display:block; width:100%; margin:10px 0; font-family:inherit; }
.er-dedic__etiqueta { display:block; font-size:14px; font-weight:700; line-height:1.4; color:#333; margin:0 0 6px; }
.er-dedic__etiqueta small { display:block; font-weight:400; font-size:13px; color:#666; }
.er-dedic__campo { display:block; width:100%; box-sizing:border-box; height:auto; min-height:56px; resize:none; padding:8px 12px; font:inherit; font-size:15px; line-height:1.4; color:#333; background:#fff; border:1px solid #9aa0a6; border-radius:3px; }
.er-dedic__campo::placeholder { color:#8a9096; font-style:italic; font-size:13px; opacity:1; }
.er-dedic__campo:focus::placeholder { color:transparent; }
.er-dedic__campo:focus { outline:3px solid rgba(162,96,229,.35); border-color:#a260e5; }
.er-dedic__estado { display:block; min-height:18px; margin-top:4px; font-size:13px; color:#0d6b68; }
.er-dedic__estado.es-error { color:#b3261e; }
CSS;
	$js = <<<'JS'
(function () {
	var NS = 'er-dedicatoria', MAX = 60, guardado = {}, escrito = {}, cola = [], n = 0;
	function tienda() { try { return window.wp.data.select('wc/store/cart'); } catch (e) { return null; } }
	function lineas() { var t = tienda(); if (!t) { return []; } var c = t.getCartData(); return (c && c.items) || []; }
	function valorDe(it) { var e = it.extensions && it.extensions[NS]; return (e && e.nombre) || ''; }
	function aviso(clave, texto, error) {
		var campo = document.querySelector('.er-dedic[data-key="' + clave + '"] .er-dedic__estado');
		if (campo) { campo.textContent = texto; campo.className = 'er-dedic__estado' + (error ? ' es-error' : ''); }
	}
	function guardar(clave, nombre) {
		nombre = nombre.replace(/\s+/g, ' ').trim().slice(0, MAX);
		if (guardado[clave] === nombre) { return Promise.resolve(); }
		aviso(clave, 'Guardando…');
		var datos = { key: clave, nombre: nombre }, p;
		if (window.wc && window.wc.blocksCheckout && window.wc.blocksCheckout.extensionCartUpdate) {
			p = window.wc.blocksCheckout.extensionCartUpdate({ namespace: NS, data: datos });
		} else {
			p = window.wp.apiFetch({ path: '/wc/store/v1/cart/extensions', method: 'POST', data: { namespace: NS, data: datos } }).then(function (c) { window.wp.data.dispatch('wc/store/cart').receiveCart(c); });
		}
		p = Promise.resolve(p).then(function () {
			guardado[clave] = nombre;
			aviso(clave, nombre ? 'Guardado: el libro irá firmado para ' + nombre : 'Sin dedicatoria');
		}, function () { aviso(clave, 'No se ha podido guardar. Inténtalo de nuevo.', true); });
		cola.push(p);
		return p;
	}
	function pintar() {
		var filas = document.querySelectorAll('.wc-block-cart-items__row'), its = lineas();
		filas.forEach(function (fila, i) {
			var it = its[i], wrap = fila.querySelector('.wc-block-cart-item__wrap'), qty = fila.querySelector('.wc-block-cart-item__quantity');
			if (!it || !wrap || !qty) { return; }
			var cajas = wrap.querySelectorAll('.er-dedic');
			for (var j = 1; j < cajas.length; j++) { cajas[j].remove(); } // por si una carrera insertó más de una
			var caja = cajas[0];
			if (caja && caja.getAttribute('data-key') === it.key) { return; }
			if (caja) { caja.remove(); }
			if (!(it.key in guardado)) { guardado[it.key] = valorDe(it); }
			var id = 'er-dedic-' + (++n);
			caja = document.createElement('div');
			caja.className = 'er-dedic';
			caja.setAttribute('data-key', it.key);
			caja.innerHTML = '<label class="er-dedic__etiqueta" for="' + id + '">¿Lo quieres firmado?<small>Escribe a quién se lo dedica la autora (opcional). Los ejemplares dedicados no admiten devolución.</small></label>' +
				'<textarea class="er-dedic__campo" id="' + id + '" rows="2" maxlength="' + MAX + '" autocomplete="off" placeholder="Nombre. Si hay más de una dedicatoria, separa los nombres con comas"></textarea>' +
				'<span class="er-dedic__estado" role="status" aria-live="polite"></span>';
			var campo = caja.querySelector('.er-dedic__campo');
			campo.value = (it.key in escrito) ? escrito[it.key] : guardado[it.key];
			campo.addEventListener('input', function () { escrito[it.key] = campo.value; });
			campo.addEventListener('change', function () { guardar(it.key, campo.value); });
			campo.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); guardar(it.key, campo.value); } });
			wrap.insertBefore(caja, qty);
		});
	}
	// Al pulsar "Finalizar compra" se espera a que termine de guardarse lo escrito.
	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('.wc-block-cart__submit-button') : null;
		if (!a) { return; }
		var pendientes = [];
		document.querySelectorAll('.er-dedic').forEach(function (caja) {
			pendientes.push(guardar(caja.getAttribute('data-key'), caja.querySelector('.er-dedic__campo').value));
		});
		if (!cola.length) { return; }
		e.preventDefault(); e.stopPropagation();
		var destino = a.href;
		Promise.all(cola.concat(pendientes)).then(function () { if (destino) { window.location.href = destino; } });
	}, true);
	var plan = null;
	new MutationObserver(function () { if (!plan) { plan = window.requestAnimationFrame(function () { plan = null; pintar(); }); } }).observe(document.body, { childList: true, subtree: true });
	try { window.wp.data.subscribe(function () { if (!plan) { plan = window.requestAnimationFrame(function () { plan = null; pintar(); }); } }); } catch (e) {}
	window.setInterval(pintar, 700);
	pintar();
})();
JS;
	wp_register_style( 'er-dedicatoria', false, array(), '1.0.0' );
	wp_enqueue_style( 'er-dedicatoria' );
	wp_add_inline_style( 'er-dedicatoria', $css );
	wp_register_script( 'er-dedicatoria', '', array( 'wp-data', 'wp-api-fetch' ), '1.0.0', true );
	wp_enqueue_script( 'er-dedicatoria' );
	wp_add_inline_script( 'er-dedicatoria', $js );
}, 31 );
