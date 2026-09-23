( function () {
	'use strict';

	/**
	 * Tells the customer how long the stay is and what it costs, before they add it
	 * to the cart. The shop stays the authority: the same rules are checked again
	 * on the server.
	 */
	function bind( container ) {
		var start = container.querySelector( '#abfw_start' );
		var end = container.querySelector( '#abfw_end' );
		var summary = container.querySelector( '.abfw-summary' );
		var price = parseFloat( container.getAttribute( 'data-price' ) ) || 0;
		var mode = container.getAttribute( 'data-mode' );
		var texts = window.abfwStrings || {};

		function update() {
			if ( ! start || ! start.value ) {
				summary.textContent = '';
				return;
			}

			var from = new Date( start.value );
			var to = end && end.value ? new Date( end.value ) : from;

			if ( to < from ) {
				summary.textContent = texts.reversed || '';
				return;
			}

			var nights = Math.round( ( to - from ) / 86400000 );
			var units = mode === 'days' ? nights + 1 : nights;

			if ( units < 1 ) {
				summary.textContent = '';
				return;
			}

			var label = units + ' ' + ( mode === 'days' ? ( texts.days || 'days' ) : ( texts.nights || 'nights' ) );
			summary.textContent = price ? label + ' — ' + formatPrice( units * price ) : label;
		}

		function formatPrice( amount ) {
			var settings = window.abfwStrings || {};
			var value = amount.toFixed( settings.decimals === undefined ? 2 : settings.decimals );

			return settings.currency ? settings.currency.replace( '%s', value ) : value;
		}

		if ( start ) {
			start.addEventListener( 'change', update );
		}

		if ( end ) {
			end.addEventListener( 'change', update );
		}

		update();
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var containers = document.querySelectorAll( '.abfw-booking' );

		for ( var i = 0; i < containers.length; i++ ) {
			bind( containers[ i ] );
		}
	} );
}() );
