import { onSwipe, twoDigits } from './utils.js';

/**
 * Case studies: one large case and two small ones. Choosing a small case
 * moves it to the large position.
 */
export function initCaseStudies() {
	document.querySelectorAll( '[data-cases]' ).forEach( ( root ) => {
		const cases = [ ...root.querySelectorAll( '[data-case]' ) ];
		const counter = root.querySelector( '[data-slider-current]' );

		if ( cases.length < 2 ) {
			return;
		}

		const show = ( index ) => {
			const active = ( index + cases.length ) % cases.length;

			cases.forEach( ( item, i ) => {
				const slot = ( i - active + cases.length ) % cases.length;
				item.dataset.slot = slot < 3 ? slot : 'hidden';
			} );

			counter.textContent = twoDigits( active + 1 );
		};

		const current = () => cases.findIndex( ( item ) => '0' === item.dataset.slot );

		cases.forEach( ( item, i ) => {
			item.querySelector( '[data-case-select]' ).addEventListener( 'click', () => {
				show( i );
				item.querySelector( 'a' )?.focus( { preventScroll: true } );
			} );

			onSwipe( item, {
				end: ( step ) => {
					if ( step ) {
						show( current() + step );
					}
				},
			} );
		} );
	} );
}
