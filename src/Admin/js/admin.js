( function () {
	'use strict';

	/**
	 * Keeps the panel beside the settings honest: every rule the shop changes is
	 * shown at once, either on the product page it will produce or on the life of
	 * one booking.
	 */
	function boot() {
		var wrap = document.querySelector( '.abfw-wrap .abfw-columns' );

		if ( ! wrap ) {
			return;
		}

		var texts = window.abfwAdmin || {};
		var price = 100;

		function field( name ) {
			return wrap.querySelector( '[data-abfw="' + name + '"]' );
		}

		function value( name, fallback ) {
			var element = field( name );

			if ( ! element ) {
				var saved = texts.rules || {};

				return undefined === saved[ name ] ? fallback : saved[ name ];
			}

			if ( 'FIELDSET' === element.tagName ) {
				var chosen = element.querySelector( 'input:checked' );

				return chosen ? chosen.value : fallback;
			}

			return 'checkbox' === element.type ? element.checked : element.value;
		}

		function whole( name, fallback ) {
			var raw = parseInt( value( name, fallback ), 10 );

			return isNaN( raw ) ? fallback : Math.max( 0, raw );
		}

		function money( amount ) {
			var formatted = amount.toFixed( texts.decimals === undefined ? 2 : texts.decimals );

			return texts.currency ? texts.currency.replace( '%s', formatted ) : formatted;
		}

		function counted( amount, one, many ) {
			return amount + ' ' + ( 1 === amount ? one : many );
		}

		function fill( name, text ) {
			var element = field( name );

			if ( element ) {
				element.textContent = text;
			}
		}

		// The words of the unit charged, an extension's own for the units it adds.
		function words() {
			var mode = value( 'mode', 'nights' );
			var days = 'days' === mode;
			var own = ( texts.units || {} )[ mode ];

			return own || ( days ? [ texts.day, texts.days ] : [ texts.night, texts.nights ] );
		}

		function windowWords( unit ) {
			return ( texts.units || {} )[ unit ] || [ texts.day, texts.days ];
		}

		function refresh() {
			var days = 'days' === value( 'mode', 'nights' );
			var one = words()[ 0 ];
			var many = words()[ 1 ];
			var dates = value( 'dates', 'two' );

			paintSteps( one, many );
			paintProduct( days, one, many, dates );
			paintRules( many );
		}

		function paintProduct( days, one, many, dates ) {
			var paper = field( 'paper' );

			if ( ! paper ) {
				return;
			}

			var twoDates = 'two' === dates;
			var counted = 'count' === dates;
			var start = new Date( value( 'start', '' ) );
			var end = twoDates ? new Date( value( 'end', '' ) ) : start;
			var nights = Math.max( 0, Math.round( ( end - start ) / 86400000 ) );
			var units = twoDates ? ( days ? nights + 1 : nights ) : ( counted ? whole( 'count', 1 ) : 1 );
			var endField = field( 'end-field' );
			var countField = field( 'count-field' );

			if ( endField ) {
				endField.hidden = ! twoDates;
			}

			if ( countField ) {
				countField.hidden = ! counted;
			}

			fill( 'count-label', many );
			fill( 'start-label', twoDates ? texts.arrival : texts.date );
			fill( 'unit-price', money( price ) + ' ' + texts.per + ' ' + one );
			fill( 'length', units + ' ' + ( 1 === units ? one : many ) );
			fill( 'total', money( units * price ) );

			paper.style.background = value( 'background', '#ffffff' );
			paper.style.color = value( 'text', '#3c434a' );

			var length = field( 'length' );

			if ( length ) {
				length.style.color = value( 'accent', '#1d2327' );
			}
		}

		function paintRules( many ) {
			var min = whole( 'min', 0 );
			var max = whole( 'max', 0 );
			var first = whole( 'first', 0 );
			var last = whole( 'last', 0 );
			var error = field( 'range-error' );
			var broken = max > 0 && min > max;

			if ( error ) {
				error.hidden = ! broken;
			}

			fill( 'unit-word', many );

			var recap = field( 'recap' );

			if ( ! recap ) {
				return;
			}

			var one = words()[ 0 ];
			var length = broken
				? texts.brokenLength
				: ( max > 0
					? min + ' ' + texts.to + ' ' + counted( max, one, many )
					: texts.atLeast + ' ' + counted( Math.max( 1, min ), one, many ) );
			var firstUnit = value( 'first_unit', 'days' );
			var firstWords = windowWords( firstUnit );
			var lastWords = windowWords( value( 'last_unit', 'days' ) );
			var opening = 0 === first ? texts.today : ( 1 === first && 'days' === firstUnit ? texts.tomorrow : texts.ahead.replace( '%s', counted( first, firstWords[ 0 ], firstWords[ 1 ] ) ) );
			var ahead = counted( last, lastWords[ 0 ], lastWords[ 1 ] );

			var ways = { two: texts.twoDates, one: texts.oneDate, count: texts.dateAndLength };

			recap.textContent = texts.recap
				.replace( '%1$s', ways[ value( 'dates', 'two' ) ] || texts.twoDates )
				.replace( '%2$s', one )
				.replace( '%3$s', length )
				.replace( '%4$s', opening )
				.replace( '%5$s', ahead );
		}

		function paintSteps( one, many ) {
			var holder = field( 'steps' );

			if ( ! holder ) {
				return;
			}

			var keepStart = whole( 'keep_start', 0 );
			var keepEnd = whole( 'keep_end', 0 );
			var steps = [
				[ texts.stepBooked, texts.whenPaid, true ],
				[ texts.stepArriving, texts.beforeArrival.replace( '%s', counted( keepStart, texts.day, texts.days ) ), 'automatic' === value( 'set_start', 'automatic' ) ],
				[ texts.stepOut, texts.onArrival, 'automatic' === value( 'set_processing', 'automatic' ) ],
				[ texts.stepBack, texts.afterDeparture.replace( '%s', counted( keepEnd, texts.day, texts.days ) ), 'automatic' === value( 'set_end', 'automatic' ) ],
				[ texts.stepCompleted, texts.nothingLeft, 'automatic' === value( 'set_completed', 'manual' ) ]
			];

			holder.innerHTML = '';

			steps.forEach( function ( step ) {
				var row = document.createElement( 'div' );
				var dot = document.createElement( 'span' );
				var name = document.createElement( 'span' );
				var when = document.createElement( 'span' );

				row.className = 'abfw-step';
				dot.className = 'abfw-step-dot';
				dot.style.background = step[ 2 ] ? '#1d2327' : '#c3c4c7';
				name.className = 'abfw-step-name';
				name.textContent = step[ 0 ];
				when.className = 'abfw-step-when';
				when.textContent = step[ 2 ] ? step[ 1 ] : texts.waitsForYou;

				row.appendChild( dot );
				row.appendChild( name );
				row.appendChild( when );
				holder.appendChild( row );
			} );
		}

		dressChoices( wrap );
		wrap.addEventListener( 'change', refresh );
		wrap.addEventListener( 'input', refresh );
		refresh();
	}


	/**
	 * Dresses every choice on the screen with a list of our own: the browser list
	 * is drawn by the operating system and cannot be made to match the rest.
	 */
	function dressChoices( root ) {
		var selects = root.querySelectorAll( '.form-table select' );

		Array.prototype.forEach.call( selects, function ( select ) {
			dress( select );
		} );
	}

	function dress( select, options ) {
		var settings = options || {};
		var wrap = document.createElement( 'div' );
		var trigger = document.createElement( 'button' );
		var label = document.createElement( 'span' );
		var panel = document.createElement( 'div' );
		var dot = document.createElement( 'span' );
		var valueOnOpen = select.value;

		wrap.className = 'abfw-select' + ( settings.variant ? ' abfw-select--' + settings.variant : '' );
		trigger.type = 'button';
		trigger.className = 'abfw-select-trigger';
		trigger.setAttribute( 'aria-haspopup', 'listbox' );
		trigger.setAttribute( 'aria-expanded', 'false' );
		label.className = 'abfw-select-label';
		panel.className = 'abfw-select-panel';
		panel.setAttribute( 'role', 'listbox' );
		panel.hidden = true;

		if ( settings.dots ) {
			dot.className = 'abfw-status-dot';
			trigger.appendChild( dot );
		}

		trigger.appendChild( label );
		trigger.insertAdjacentHTML( 'beforeend', chevron() );

		select.parentNode.insertBefore( wrap, select );
		wrap.appendChild( select );
		wrap.appendChild( trigger );
		wrap.appendChild( panel );
		select.classList.add( 'abfw-select-native' );

		Array.prototype.forEach.call( select.options, function ( option ) {
			var row = document.createElement( 'button' );

			row.type = 'button';
			row.className = 'abfw-select-option';
			row.setAttribute( 'role', 'option' );
			row.dataset.value = option.value;
			row.innerHTML = tick() +
				( settings.dots ? '<span class="abfw-status-dot" data-status="' + option.value + '"></span>' : '' ) +
				'<span>' + option.textContent + '</span>';
			row.addEventListener( 'click', function () {
				select.value = option.value;
				select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
				paint();
				close();
				trigger.focus();
				picked();
			} );
			panel.appendChild( row );
		} );

		function paint() {
			var chosen = select.options[ select.selectedIndex ];

			label.textContent = chosen ? chosen.textContent : '';
			dot.dataset.status = select.value;

			Array.prototype.forEach.call( panel.children, function ( row ) {
				var on = row.dataset.value === select.value;

				row.classList.toggle( 'is-chosen', on );
				row.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			} );
		}

		function picked() {
			if ( settings.onPick && select.value !== valueOnOpen ) {
				settings.onPick( select.value );
			}
		}

		function open() {
			closeOthers();
			valueOnOpen = select.value;
			panel.hidden = false;
			trigger.setAttribute( 'aria-expanded', 'true' );
		}

		function close() {
			panel.hidden = true;
			trigger.setAttribute( 'aria-expanded', 'false' );
		}

		function closeOthers() {
			var others = document.querySelectorAll( '.abfw-select-panel' );

			Array.prototype.forEach.call( others, function ( other ) {
				if ( other !== panel ) {
					other.hidden = true;
					other.parentNode.querySelector( '.abfw-select-trigger' ).setAttribute( 'aria-expanded', 'false' );
				}
			} );
		}

		function move( step ) {
			var index = select.selectedIndex + step;

			if ( index < 0 || index >= select.options.length ) {
				return;
			}

			select.selectedIndex = index;
			select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			paint();
		}

		trigger.addEventListener( 'click', function () {
			if ( panel.hidden ) {
				open();
			} else {
				close();
			}
		} );

		wrap.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				close();
				trigger.focus();
			}

			if ( 'ArrowDown' === event.key || 'ArrowUp' === event.key ) {
				event.preventDefault();
				move( 'ArrowDown' === event.key ? 1 : -1 );
			}

			if ( 'Enter' === event.key && ! panel.hidden ) {
				event.preventDefault();
				close();
				picked();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! wrap.contains( event.target ) ) {
				close();
			}
		} );

		paint();
	}

	function chevron() {
		return '<svg class="abfw-select-arrow" width="11" height="7" viewBox="0 0 11 7" fill="none" ' +
			'stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' +
			'<path d="M1 1l4.5 4.5L10 1"/></svg>';
	}

	function tick() {
		return '<svg class="abfw-select-tick" width="13" height="10" viewBox="0 0 13 10" fill="none" ' +
			'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' +
			'<path d="M1 5l3.5 3.5L12 1"/></svg>';
	}

	/**
	 * On the list of bookings, choosing another step moves the booking straight away,
	 * so the separate button is only kept for a browser without scripts.
	 */
	function dressStatuses() {
		var forms = document.querySelectorAll( '.abfw-wrap form.abfw-move' );

		Array.prototype.forEach.call( forms, function ( form ) {
			var select = form.querySelector( 'select' );

			if ( ! select ) {
				return;
			}

			form.classList.add( 'is-dressed' );
			dress( select, {
				variant: 'status',
				dots: true,
				onPick: function () {
					form.submit();
				}
			} );
		} );
	}

	/**
	 * An order line is never saved with dates no stay could have: the shop is told
	 * why next to the dates, and nothing is sent.
	 */
	function guardOrderDates( event ) {
		var saving = 'submit' === event.type || ( event.target.closest && event.target.closest( 'button.save-action, button.calculate-action' ) );

		if ( ! saving ) {
			return;
		}

		var boxes = document.querySelectorAll( '.abfw-order-dates' );

		for ( var i = 0; i < boxes.length; i++ ) {
			var reason = refusal( boxes[ i ] );
			var error = boxes[ i ].querySelector( '.abfw-order-error' );

			error.hidden = ! reason;
			error.textContent = reason ? boxes[ i ].getAttribute( 'data-' + reason ) : '';

			if ( reason ) {
				event.preventDefault();
				event.stopPropagation();
				error.scrollIntoView( { block: 'center' } );

				return;
			}
		}
	}

	function refusal( box ) {
		var start = box.querySelector( '[name^="abfw_start"]' );
		var end = box.querySelector( '[name^="abfw_end"]' );

		if ( ! start.value ) {
			return 'no-date';
		}

		if ( ! end ) {
			return '';
		}

		if ( ! end.value ) {
			return 'no-end';
		}

		if ( end.value < start.value ) {
			return 'reversed';
		}

		// A stay counted in nights needs a departure after the arrival day.
		if ( end.value === start.value && 'days' !== box.getAttribute( 'data-mode' ) ) {
			return 'too-short';
		}

		return '';
	}

	document.addEventListener( 'DOMContentLoaded', boot );
	document.addEventListener( 'DOMContentLoaded', dressStatuses );
	// Caught before WooCommerce sends the lines, so a refused save never leaves the page.
	document.addEventListener( 'click', guardOrderDates, true );
	document.addEventListener( 'submit', guardOrderDates, true );
}() );
