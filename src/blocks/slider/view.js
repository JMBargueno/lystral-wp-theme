/**
 * Glass slider: arrows, dots, keyboard, swipe (native scrolling) and auto rotation.
 */
const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

function init( root ) {
	const track = root.querySelector(
		':scope > .wp-block-lystral-slider__track'
	);
	const slides = track ? Array.from( track.children ) : [];

	if ( slides.length < 2 ) {
		return;
	}

	const fade = root.dataset.transition === 'fade';
	const interval = Math.max( 2, Number( root.dataset.interval ) || 5 ) * 1000;
	const dotsBox = root.querySelector( '.wp-block-lystral-slider__dots' );
	const toggle = root.querySelector( '.wp-block-lystral-slider__toggle' );
	const format = ( template, first, second ) =>
		( template || '' )
			.replace( '%1$d', first )
			.replace( '%2$d', second )
			.replace( '%d', first );

	let index = 0;
	let timer = 0;
	// Rotation runs only while none of these hold it back.
	let stopped = root.dataset.autoplay !== '1' || reduceMotion.matches;
	let hovered = false;
	let focused = false;
	let onScreen = true;

	const dots = slides.map( ( slide, i ) => {
		slide.setAttribute( 'role', 'group' );
		slide.setAttribute(
			'aria-roledescription',
			root.dataset.labelRole || 'slide'
		);
		slide.setAttribute(
			'aria-label',
			format( root.dataset.labelSlide, i + 1, slides.length )
		);

		if ( ! dotsBox ) {
			return null;
		}

		const dot = document.createElement( 'button' );
		dot.type = 'button';
		dot.className = 'wp-block-lystral-slider__dot';
		dot.setAttribute(
			'aria-label',
			format( root.dataset.labelGoto, i + 1 )
		);
		dot.addEventListener( 'click', () => go( i ) );
		dotsBox.append( dot );
		return dot;
	} );

	function render() {
		slides.forEach( ( slide, i ) => {
			const active = i === index;
			slide.classList.toggle( 'is-active', active );
			slide.inert = ! active;

			slide.querySelectorAll( 'video' ).forEach( ( video ) => {
				if ( ! active ) {
					video.pause();
				} else if ( video.autoplay ) {
					video.play().catch( () => {} );
				}
			} );

			if ( dots[ i ] ) {
				dots[ i ].classList.toggle( 'is-active', active );
				if ( active ) {
					dots[ i ].setAttribute( 'aria-current', 'true' );
				} else {
					dots[ i ].removeAttribute( 'aria-current' );
				}
			}
		} );
	}

	function schedule() {
		window.clearTimeout( timer );

		if ( stopped ) {
			return;
		}

		timer = window.setTimeout( () => {
			const video = slides[ index ].querySelector( 'video' );
			const playing =
				video && ! video.paused && ! video.ended && ! video.loop;

			if (
				! hovered &&
				! focused &&
				onScreen &&
				! document.hidden &&
				! playing
			) {
				go( index + 1 );
			} else {
				schedule();
			}
		}, interval );
	}

	function go( next ) {
		index = ( next + slides.length ) % slides.length;

		if ( ! fade ) {
			track.scrollTo( {
				left: slides[ index ].offsetLeft,
				behavior: reduceMotion.matches ? 'auto' : 'smooth',
			} );
		}

		render();
		schedule();
	}

	function setStopped( value ) {
		stopped = value;
		root.classList.toggle( 'is-paused', stopped );

		if ( toggle ) {
			toggle.setAttribute(
				'aria-label',
				stopped ? root.dataset.labelPlay : root.dataset.labelPause
			);
		}

		schedule();
	}

	root.querySelector( '.is-prev' )?.addEventListener( 'click', () =>
		go( index - 1 )
	);
	root.querySelector( '.is-next' )?.addEventListener( 'click', () =>
		go( index + 1 )
	);
	toggle?.addEventListener( 'click', () => setStopped( ! stopped ) );

	root.addEventListener( 'keydown', ( event ) => {
		if ( event.target.closest( 'input, textarea, select, video' ) ) {
			return;
		}

		if ( event.key === 'ArrowLeft' ) {
			go( index - 1 );
		} else if ( event.key === 'ArrowRight' ) {
			go( index + 1 );
		}
	} );

	root.addEventListener( 'pointerenter', () => ( hovered = true ) );
	root.addEventListener( 'pointerleave', () => ( hovered = false ) );
	root.addEventListener( 'focusin', () => ( focused = true ) );
	root.addEventListener( 'focusout', () => ( focused = false ) );

	if ( ! fade ) {
		// Keep the state in step with swipes and trackpad scrolling.
		let settle = 0;
		track.addEventListener(
			'scroll',
			() => {
				window.clearTimeout( settle );
				settle = window.setTimeout( () => {
					const current = Math.round(
						track.scrollLeft / track.clientWidth
					);

					if ( current !== index && slides[ current ] ) {
						index = current;
						render();
						schedule();
					}
				}, 120 );
			},
			{ passive: true }
		);
	}

	if ( 'IntersectionObserver' in window ) {
		new window.IntersectionObserver(
			( [ entry ] ) => ( onScreen = entry.isIntersecting ),
			{ threshold: 0.25 }
		).observe( root );
	}

	root.querySelectorAll( '[hidden]' ).forEach( ( element ) => {
		element.hidden = false;
	} );
	root.classList.add( 'is-ready' );
	root.classList.toggle( 'is-fade', fade );
	setStopped( stopped );
	render();
}

function boot() {
	document.querySelectorAll( '.wp-block-lystral-slider' ).forEach( init );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', boot );
} else {
	boot();
}
