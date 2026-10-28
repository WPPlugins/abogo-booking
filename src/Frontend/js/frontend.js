( function () {
	'use strict';

	/**
	 * Tells the customer how long the stay is and what it costs, before they add it
	 * to the cart. The shop stays the authority: the same rules are checked again
	 * on the server.
	 */
	function bind( container ) {
		// Inside a group, each field name carries the product it books.
		var start = container.querySelector( '[name^="abfw_start"]' );
		var end = container.querySelector( '[name^="abfw_end"]' );
		var title = start ? container.querySelector( 'label[for="' + start.id + '"]' ) : null;
		var summary = container.querySelector( '.abfw-summary' );
		var texts = window.abfwStrings || {};
		var own = {
			price: parseFloat( container.getAttribute( 'data-price' ) ) || 0,
			mode: container.getAttribute( 'data-mode' ),
			dates: container.getAttribute( 'data-dates' ),
			duration: parseInt( container.getAttribute( 'data-duration' ), 10 ) || 1,
			min: parseInt( container.getAttribute( 'data-min' ), 10 ) || 0,
			max: parseInt( container.getAttribute( 'data-max' ), 10 ) || 0
		};
		var rules = own;
		var variationId = 0;
		var form = container.closest( '.variations_form' );
		var opening = end ? end.min : '';
		var closing = end ? end.max : '';

		// Only a departure giving an allowed length can be picked, so a wrong stay is caught before the cart.
		function limitDeparture( keep ) {
			if ( ! end ) {
				return;
			}

			if ( ! start || ! start.value || rules.dates !== 'two' ) {
				end.min = opening;
				end.max = closing;
				end.removeAttribute( 'step' );
				return;
			}

			var block = Math.max( 1, rules.duration );
			// A stay counted in days includes its last day, so it ends one day sooner than in nights.
			var shift = rules.mode === 'days' ? -1 : 0;

			end.min = addDays( start.value, Math.max( 1, rules.min ) * block + shift );
			end.max = earlier( rules.max > 0 ? addDays( start.value, rules.max * block + shift ) : '', closing );
			end.step = block;

			if ( ! keep && end.value && ! end.validity.valid ) {
				end.value = '';
			}
		}

		function update() {
			var two = rules.dates === 'two';

			if ( end ) {
				end.parentNode.hidden = ! two;
			}

			if ( title ) {
				title.textContent = ( two ? texts.arrival : texts.date ) || title.textContent;
			}

			if ( ! start || ! start.value ) {
				summary.textContent = '';
				announce( null );
				return;
			}

			var from = new Date( start.value );
			var to = two && end && end.value ? new Date( end.value ) : from;

			if ( to < from ) {
				summary.textContent = texts.reversed || '';
				announce( null );
				return;
			}

			var nights = Math.round( ( to - from ) / 86400000 );
			var units = rules.mode === 'days' ? nights + 1 : nights;

			if ( units < 1 ) {
				summary.textContent = '';
				announce( null );
				return;
			}

			var length = units + ' ' + ( rules.mode === 'days' ? ( texts.days || 'days' ) : ( texts.nights || 'nights' ) );
			summary.textContent = rules.price ? length + ' — ' + formatPrice( units * rules.price ) : length;
			announce( { start: start.value, end: two && end ? end.value : '', units: units, length: length, variation: variationId } );
		}

		// Tells an extension the stay just shown, or null once there is none, so it can price it its own way.
		function announce( stay ) {
			container.dispatchEvent( new CustomEvent( 'abfw:summary', { detail: stay } ) );
		}

		function formatPrice( amount ) {
			var settings = window.abfwStrings || {};
			var value = amount.toFixed( settings.decimals === undefined ? 2 : settings.decimals );

			return settings.currency ? settings.currency.replace( '%s', value ) : value;
		}

		if ( start ) {
			start.addEventListener( 'change', function () {
				limitDeparture();
				update();
			} );
		}

		if ( end ) {
			end.addEventListener( 'change', update );
		}

		// A variation may have its own price and rules, and the cart charges those.
		if ( form && window.jQuery ) {
			window.jQuery( form )
				.on( 'found_variation', function ( event, variation ) {
					var picked = variation.abfw || own;

					variationId = variation.variation_id || 0;
					rules = {
						price: parseFloat( variation.display_price ) || 0,
						mode: picked.mode,
						dates: picked.dates,
						duration: parseInt( picked.duration, 10 ) || 1,
						min: parseInt( picked.min, 10 ) || 0,
						max: parseInt( picked.max, 10 ) || 0
					};
					limitDeparture();
					update();
				} )
				.on( 'reset_data', function () {
					variationId = 0;
					rules = own;
					limitDeparture();
					update();
				} );
		}

		// Dates kept after a refused submission are not cleared before the variation is known.
		limitDeparture( true );
		update();
	}

	function addDays( date, days ) {
		var moved = new Date( date + 'T00:00:00Z' );

		moved.setUTCDate( moved.getUTCDate() + days );

		return moved.toISOString().slice( 0, 10 );
	}

	function earlier( one, other ) {
		if ( ! one || ! other ) {
			return one || other;
		}

		return one < other ? one : other;
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var containers = document.querySelectorAll( '.abfw-booking' );

		for ( var i = 0; i < containers.length; i++ ) {
			bind( containers[ i ] );
		}
	} );
}() );
