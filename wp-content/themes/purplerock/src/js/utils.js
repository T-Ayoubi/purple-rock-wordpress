/** True when the page is laid out right to left. */
export const isRtl = () => 'rtl' === document.documentElement.dir;

/**
 * Formats a slide number with two digits.
 *
 * @param {number} number Slide number, starting at 1.
 */
export const twoDigits = ( number ) => String( number ).padStart( 2, '0' );

/**
 * Listens for horizontal swipes and drags.
 *
 * @param {HTMLElement} element        Element to watch.
 * @param {Object}      handlers       Callbacks.
 * @param {Function}    handlers.move  Called with the drag distance in pixels.
 * @param {Function}    handlers.end   Called with 1 (next), -1 (previous) or 0 (cancelled).
 */
export function onSwipe( element, { move = () => {}, end } ) {
	const threshold = 48;
	let startX = 0;
	let startY = 0;
	let distance = 0;
	let pointer = null;
	let isDragging = false;

	element.addEventListener( 'pointerdown', ( event ) => {
		if ( 0 !== event.button || event.target.closest( 'button' ) ) {
			return;
		}

		pointer = event.pointerId;
		startX = event.clientX;
		startY = event.clientY;
		distance = 0;
		isDragging = false;
	} );

	element.addEventListener( 'pointermove', ( event ) => {
		if ( event.pointerId !== pointer ) {
			return;
		}

		distance = event.clientX - startX;

		if ( ! isDragging && Math.abs( distance ) > 8 && Math.abs( distance ) > Math.abs( event.clientY - startY ) ) {
			isDragging = true;
			element.setPointerCapture( pointer );
			element.classList.add( 'is-dragging' );
		}

		if ( isDragging ) {
			move( distance );
		}
	} );

	const finish = ( event ) => {
		if ( event.pointerId !== pointer ) {
			return;
		}

		pointer = null;
		element.classList.remove( 'is-dragging' );

		if ( ! isDragging ) {
			return;
		}

		const direction = ( distance < 0 ? 1 : -1 ) * ( isRtl() ? -1 : 1 );
		end( 'pointerup' === event.type && Math.abs( distance ) > threshold ? direction : 0 );
	};

	element.addEventListener( 'pointerup', finish );
	element.addEventListener( 'pointercancel', finish );

	// A drag must not open the link under the pointer.
	element.addEventListener(
		'click',
		( event ) => {
			if ( isDragging ) {
				event.preventDefault();
				event.stopPropagation();
				isDragging = false;
			}
		},
		true
	);

	element.addEventListener( 'dragstart', ( event ) => event.preventDefault() );
}
