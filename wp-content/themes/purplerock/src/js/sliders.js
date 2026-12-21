import { isRtl, onSwipe, twoDigits } from './utils.js';

/**
 * Returns the controls shared by every slider.
 *
 * @param {HTMLElement} root Slider element.
 */
const getParts = ( root ) => ( {
	slides: [ ...root.querySelectorAll( '[data-slide]' ) ],
	previous: root.querySelector( '[data-slider-prev]' ),
	next: root.querySelector( '[data-slider-next]' ),
	counter: root.querySelector( '[data-slider-current]' ),
} );

/**
 * Track slider with a start and an end. In "grow" mode the active card is
 * wider, so every card can become active; otherwise the slider stops when the
 * last card is in view.
 *
 * @param {HTMLElement} root   Slider element.
 * @param {boolean}     isGrow Whether the active card grows.
 */
function createTrackSlider( root, isGrow ) {
	const { slides, previous, next, counter } = getParts( root );
	const viewport = root.querySelector( '.slider__viewport' );
	const track = root.querySelector( '.slider__track' );
	let index = 0;

	const render = () => {
		const visible = parseFloat( getComputedStyle( root ).getPropertyValue( '--visible' ) ) || 1;
		const lastPosition = Math.max( 0, slides.length - visible );
		const lastIndex = isGrow ? slides.length - 1 : Math.ceil( lastPosition );

		index = Math.min( Math.max( index, 0 ), lastIndex );

		const position = Math.min( index, lastPosition );

		root.style.setProperty( '--position', position );
		slides.forEach( ( slide, i ) => {
			slide.classList.toggle( 'is-active', i === index );
			slide.inert = i < Math.floor( position ) || i >= position + visible;
		} );

		previous.disabled = 0 === index;
		next.disabled = index === lastIndex;
		counter.textContent = twoDigits( index === lastIndex ? slides.length : index + 1 );
	};

	const go = ( step ) => {
		index += step;
		render();
	};

	previous.addEventListener( 'click', () => go( -1 ) );
	next.addEventListener( 'click', () => go( 1 ) );

	onSwipe( viewport, {
		move: ( distance ) => track.style.setProperty( '--drag', `${ distance }px` ),
		end: ( step ) => {
			track.style.removeProperty( '--drag' );
			go( step );
		},
	} );

	window.addEventListener( 'resize', render );
	render();
}

/**
 * Endless slider. Each card stores its distance from the active card, and
 * the stylesheet turns that distance into a position.
 *
 * @param {HTMLElement} root Slider element.
 */
function createLoopSlider( root ) {
	const { slides, previous, next } = getParts( root );

	if ( slides.length < 2 ) {
		previous.hidden = true;
		next.hidden = true;
		return;
	}

	// Enough copies to fill a wide screen on both sides of the active card.
	const original = slides.length;
	while ( slides.length < 8 ) {
		slides.slice( 0, original ).forEach( ( slide ) => {
			const copy = slide.cloneNode( true );
			copy.setAttribute( 'aria-hidden', 'true' );
			slide.parentNode.append( copy );
			slides.push( copy );
		} );
	}

	const total = slides.length;
	const half = Math.floor( total / 2 );
	let index = 0;

	const render = () => {
		slides.forEach( ( slide, i ) => {
			const offset = ( ( ( i - index + half ) % total ) + total ) % total - half;
			const before = Number( slide.style.getPropertyValue( '--offset' ) );

			// Cards that move from one end to the other must not cross the screen.
			slide.classList.toggle( 'is-jumping', Math.abs( offset - before ) > 1 );
			slide.style.setProperty( '--offset', offset );
			slide.style.setProperty( '--before', offset < 0 ? 1 : 0 );
			slide.style.setProperty( '--after', offset > 0 ? 1 : 0 );
			slide.classList.toggle( 'is-active', 0 === offset );
		} );
	};

	const go = ( step ) => {
		index = ( index + step + total ) % total;
		render();
	};

	previous.addEventListener( 'click', () => go( -1 ) );
	next.addEventListener( 'click', () => go( 1 ) );
	onSwipe( root, { end: go } );

	root.addEventListener( 'click', ( event ) => {
		const slide = event.target.closest( '[data-slide]' );
		const offset = slide ? Number( slide.style.getPropertyValue( '--offset' ) ) : 0;

		if ( offset ) {
			go( Math.sign( offset ) );
		}
	} );

	render();
}

/**
 * Slider that cross-fades between items.
 *
 * @param {HTMLElement} root Slider element.
 */
function createFadeSlider( root ) {
	const { slides, previous, next } = getParts( root );
	let index = 0;

	const go = ( step ) => {
		index = ( index + step + slides.length ) % slides.length;
		slides.forEach( ( slide, i ) => slide.classList.toggle( 'is-active', i === index ) );
	};

	previous.addEventListener( 'click', () => go( -1 ) );
	next.addEventListener( 'click', () => go( 1 ) );
	onSwipe( slides[ 0 ].parentElement, { end: go } );
}

const sliders = {
	grow: ( root ) => createTrackSlider( root, true ),
	track: ( root ) => createTrackSlider( root, false ),
	loop: createLoopSlider,
	fade: createFadeSlider,
};

/**
 * Starts every slider on the page and adds arrow-key support.
 */
export function initSliders() {
	document.querySelectorAll( '[data-slider]' ).forEach( ( root ) => {
		sliders[ root.dataset.slider ]?.( root );

		root.addEventListener( 'keydown', ( event ) => {
			if ( 'ArrowLeft' !== event.key && 'ArrowRight' !== event.key ) {
				return;
			}

			const isNext = ( 'ArrowRight' === event.key ) !== isRtl();
			root.querySelector( isNext ? '[data-slider-next]' : '[data-slider-prev]' )?.click();
		} );
	} );
}
