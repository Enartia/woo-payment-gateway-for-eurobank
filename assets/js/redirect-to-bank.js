/* global jQuery */
( function ( $ ) {
	'use strict';

	$( function () {
		var $form = $( 'form[data-eurobank-redirect-message]' ).first();

		if ( ! $form.length ) {
			return;
		}

		if ( typeof $.blockUI === 'function' ) {
			$.blockUI( {
				// Text node in a span: blockUI appends a string as HTML, and a translation may hold markup.
				message: $( '<span/>' ).text( $form.attr( 'data-eurobank-redirect-message' ) ),
				baseZ: 99999,
				overlayCSS: { background: '#fff', opacity: 0.6 },
				css: {
					padding: '20px',
					zindex: '9999999',
					textAlign: 'center',
					color: '#555',
					border: '3px solid #aaa',
					backgroundColor: '#fff',
					cursor: 'wait',
					lineHeight: '24px'
				}
			} );
		}

		$( '.payment_buttons' ).hide();
		$form.trigger( 'submit' );
	} );
}( jQuery ) );
