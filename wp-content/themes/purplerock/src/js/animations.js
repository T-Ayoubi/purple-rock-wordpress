import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';

gsap.registerPlugin( ScrollTrigger, SplitText );
gsap.defaults( { ease: 'power3.out', duration: 1 } );

/** Scroll position at which an element starts to animate. */
const START = 'top 82%';

/**
 * Hero: title lines rise, the gradient pills slide in, the badges pop up.
 */
function animateHero() {
	const hero = document.querySelector( '.hero' );

	if ( ! hero ) {
		return;
	}

	gsap.timeline()
		.set( '.hero__title', { autoAlpha: 1 } )
		.from( '.hero__line', { yPercent: 60, autoAlpha: 0, duration: 1.1, stagger: 0.1 } )
		.from( '.hero-pill--up', { yPercent: -100, duration: 1.4, ease: 'expo.out' }, 0.35 )
		.from( '.hero-pill--down', { yPercent: 100, duration: 1.4, ease: 'expo.out' }, 0.5 )
		.fromTo(
			'.hero__badge',
			{ autoAlpha: 0, scale: 0.4 },
			{ autoAlpha: 1, scale: 1, duration: 0.9, ease: 'back.out(1.6)', stagger: { each: 0.07, from: 'random' } },
			0.5
		)
		.from( '.hero__network', { autoAlpha: 0, duration: 1.6 }, 0.2 );

	// The badges keep floating, but only while the hero is on screen.
	const float = gsap.to( '.hero__badge', {
		yPercent: 14,
		rotation: 6,
		duration: 3,
		ease: 'sine.inOut',
		repeat: -1,
		yoyo: true,
		stagger: { each: 0.4, from: 'random' },
		delay: 1.6,
	} );

	ScrollTrigger.create( {
		trigger: hero,
		start: 'top bottom',
		end: 'bottom top',
		onToggle: ( { isActive } ) => ( isActive ? float.play() : float.pause() ),
	} );

	gsap.to( '.hero__title', {
		yPercent: 12,
		ease: 'none',
		scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true },
	} );
}

/**
 * Moves the hero background gently with the mouse. Desktop only.
 */
function followPointer() {
	const stage = document.querySelector( '.hero__stage' );

	if ( ! stage ) {
		return;
	}

	const layers = [
		[ '.hero__network', 24 ],
		[ '.hero__badges', -14 ],
	].map( ( [ selector, distance ] ) => ( {
		distance,
		x: gsap.quickTo( selector, 'x', { duration: 1.2 } ),
		y: gsap.quickTo( selector, 'y', { duration: 1.2 } ),
	} ) );

	const onMove = ( event ) => {
		layers.forEach( ( { distance, x, y } ) => {
			x( ( event.clientX / window.innerWidth - 0.5 ) * distance );
			y( ( event.clientY / window.innerHeight - 0.5 ) * distance );
		} );
	};

	stage.addEventListener( 'pointermove', onMove );

	return () => stage.removeEventListener( 'pointermove', onMove );
}

/**
 * Text blocks: headings appear line by line, everything else fades up.
 */
function revealText() {
	document.querySelectorAll( '[data-reveal=""]' ).forEach( ( block ) => {
		const heading = block.querySelector( '.heading' );
		const others = [ ...block.children ].filter( ( child ) => child !== heading );

		gsap.set( block, { autoAlpha: 1 } );

		if ( others.length ) {
			gsap.from( others, {
				y: 32,
				autoAlpha: 0,
				stagger: 0.12,
				delay: 0.15,
				clearProps: 'transform',
				scrollTrigger: { trigger: block, start: START, once: true },
			} );
		}

		if ( heading ) {
			// Lines only: splitting Arabic into letters would break its joined script.
			SplitText.create( heading, {
				type: 'lines',
				mask: 'lines',
				linesClass: 'heading__line',
				autoSplit: true,
				onSplit: ( split ) =>
					gsap.from( split.lines, {
						yPercent: 110,
						duration: 1.1,
						stagger: 0.1,
						scrollTrigger: { trigger: block, start: START, once: true },
						onComplete: () => split.revert(),
					} ),
			} );
		}
	} );
}

/**
 * Large photos: wiped in from the bottom, then a light parallax.
 */
function revealImages() {
	document.querySelectorAll( '[data-reveal="image"]' ).forEach( ( frame ) => {
		const image = frame.querySelector( 'img' );

		gsap.set( frame, { autoAlpha: 1 } );
		gsap.fromTo(
			frame,
			{ clipPath: 'inset(100% 0% 0% 0% round 20px)' },
			{
				clipPath: 'inset(0% 0% 0% 0% round 20px)',
				duration: 1.3,
				ease: 'expo.out',
				clearProps: 'clipPath',
				scrollTrigger: { trigger: frame, start: 'top 75%', once: true },
			}
		);

		if ( image ) {
			gsap.fromTo(
				image,
				{ scale: 1.12, yPercent: -5 },
				{ yPercent: 5, ease: 'none', scrollTrigger: { trigger: frame, scrub: true } }
			);
		}
	} );
}

/**
 * Client bars grow down from the top, each followed by its photo.
 */
function growBars() {
	document.querySelectorAll( '[data-reveal="bars"]' ).forEach( ( bars ) => {
		const items = [ ...bars.children ];

		gsap.timeline( { scrollTrigger: { trigger: bars, start: 'top 75%', once: true } } )
			.set( bars, { autoAlpha: 1 } )
			.from( items, { height: 0, duration: 1.3, ease: 'expo.out', stagger: 0.12, clearProps: 'height' } )
			.from( bars.querySelectorAll( 'img' ), { scale: 0, duration: 0.8, ease: 'back.out(1.5)', stagger: 0.12 }, 0.45 );
	} );
}

/**
 * Statistics: the columns grow, the photos rise and the numbers count up.
 */
function animateStats() {
	document.querySelectorAll( '[data-reveal="stats"]' ).forEach( ( list ) => {
		gsap.set( list, { autoAlpha: 1 } );

		list.querySelectorAll( '.stat' ).forEach( ( stat, i ) => {
			const number = stat.querySelector( '[data-count]' );
			const total = Number( number.dataset.count );
			const counter = { value: 0 };
			const isDesktop = window.matchMedia( '(min-width: 1024px)' ).matches;

			gsap.timeline( {
				delay: isDesktop ? i * 0.12 : 0,
				scrollTrigger: { trigger: isDesktop ? list : stat, start: 'top 65%', once: true },
			} )
				.from( stat, { '--grow': 0, duration: 1.5, ease: 'expo.out' } )
				.from( stat.querySelector( '.stat__media' ), { y: 60, autoAlpha: 0, duration: 1.1 }, 0.3 )
				.from( stat.querySelector( '.stat__text' ), { y: 40, autoAlpha: 0 }, 0.5 )
				.to(
					counter,
					{
						value: total,
						duration: 1.8,
						ease: 'power2.out',
						onStart: () => ( number.textContent = '0' ),
						onUpdate: () => ( number.textContent = Math.round( counter.value ) ),
					},
					0.5
				);
		} );
	} );
}

/**
 * Lists and cards without their own animation fade up one after another.
 */
function revealGroups() {
	const selectors = '.clients__logos li, .certification__item, .link-row, .service-card, .news-card, .contact__block, .footer-column';

	ScrollTrigger.batch( selectors, {
		start: 'top 92%',
		once: true,
		onEnter: ( items ) =>
			gsap.fromTo( items, { opacity: 0, y: 28 }, { opacity: 1, y: 0, stagger: 0.07, clearProps: 'opacity,transform' } ),
	} );
}

/**
 * Starts all animations, unless the visitor prefers reduced motion.
 */
export function initAnimations() {
	const media = gsap.matchMedia();

	media.add( '(prefers-reduced-motion: no-preference)', () => {
		animateHero();
		revealText();
		revealImages();
		growBars();
		animateStats();
		revealGroups();
	} );

	media.add( '(prefers-reduced-motion: no-preference) and (hover: hover) and (min-width: 1024px)', followPointer );

	// Web fonts and lazy images change the page height.
	document.fonts?.ready.then( () => ScrollTrigger.refresh() );
	window.addEventListener( 'load', () => ScrollTrigger.refresh() );
}
