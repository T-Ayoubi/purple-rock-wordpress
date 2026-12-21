/**
 * Mobile menu: opens and closes the panel and keeps keyboard focus sensible.
 */
export function initMenu() {
	const toggle = document.querySelector( '[data-menu-toggle]' );
	const menu = document.querySelector( '[data-menu]' );

	if ( ! toggle || ! menu ) {
		return;
	}

	const desktop = window.matchMedia( '(min-width: 1024px)' );

	const setOpen = ( isOpen ) => {
		toggle.setAttribute( 'aria-expanded', String( isOpen ) );
		menu.classList.toggle( 'is-open', isOpen );
		document.documentElement.classList.toggle( 'menu-is-open', isOpen );
	};

	toggle.addEventListener( 'click', () => setOpen( 'true' !== toggle.getAttribute( 'aria-expanded' ) ) );

	menu.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( 'Escape' === event.key && menu.classList.contains( 'is-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
	} );

	desktop.addEventListener( 'change', () => setOpen( false ) );
}
