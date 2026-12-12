/**
 * Turns each before and after frame into a slider: drag (mouse, pen or touch), click,
 * or use the keyboard to move the divider. The roles and ARIA values are only added
 * here, so without JavaScript the frame does not announce a control that does nothing.
 */
const MIN = 0;
const MAX = 100;

function setup( frame ) {
	if ( frame.dataset.ready ) {
		return;
	}
	frame.dataset.ready = '1';

	let position = Number( frame.dataset.position );
	if ( Number.isNaN( position ) ) {
		position = 50;
	}

	const valueText = frame.dataset.valuetext || '%d%%';

	frame.setAttribute( 'role', 'slider' );
	frame.setAttribute( 'tabindex', '0' );
	frame.setAttribute( 'aria-label', frame.dataset.label || '' );
	frame.setAttribute( 'aria-orientation', 'horizontal' );
	frame.setAttribute( 'aria-valuemin', String( MIN ) );
	frame.setAttribute( 'aria-valuemax', String( MAX ) );

	const set = ( value ) => {
		position =
			Math.round( Math.min( MAX, Math.max( MIN, value ) ) * 10 ) / 10;
		frame.style.setProperty(
			'--lystral-compare-position',
			`${ position }%`
		);
		const rounded = Math.round( position );
		frame.setAttribute( 'aria-valuenow', String( rounded ) );
		frame.setAttribute(
			'aria-valuetext',
			valueText.replace( '%d', rounded ).replace( '%%', '%' )
		);
	};

	const fromPointer = ( event ) => {
		const box = frame.getBoundingClientRect();
		if ( box.width ) {
			set( ( ( event.clientX - box.left ) / box.width ) * 100 );
		}
	};

	let pointer = null;

	frame.addEventListener( 'pointerdown', ( event ) => {
		if ( event.button !== 0 && event.pointerType === 'mouse' ) {
			return;
		}
		pointer = event.pointerId;
		try {
			frame.setPointerCapture( pointer );
		} catch {
			// The pointer is already gone; moves inside the frame still work.
		}
		frame.classList.add( 'is-dragging' );
		// A touch may turn out to be a scroll (the browser then sends pointercancel), so
		// touches only move the divider once they move or lift; mouse and pen jump at once.
		if ( event.pointerType !== 'touch' ) {
			fromPointer( event );
		}
	} );

	frame.addEventListener( 'pointermove', ( event ) => {
		if ( event.pointerId === pointer ) {
			fromPointer( event );
		}
	} );

	frame.addEventListener( 'pointerup', ( event ) => {
		if ( event.pointerId === pointer ) {
			fromPointer( event );
		}
	} );

	const stop = ( event ) => {
		if ( event.pointerId === pointer ) {
			pointer = null;
			frame.classList.remove( 'is-dragging' );
		}
	};
	frame.addEventListener( 'pointerup', stop );
	frame.addEventListener( 'pointercancel', stop );
	frame.addEventListener( 'lostpointercapture', stop );

	frame.addEventListener( 'keydown', ( event ) => {
		const step = event.shiftKey ? 10 : 2;
		const keys = {
			ArrowLeft: position - step,
			ArrowDown: position - step,
			ArrowRight: position + step,
			ArrowUp: position + step,
			PageDown: position - 10,
			PageUp: position + 10,
			Home: MIN,
			End: MAX,
		};
		if ( event.key in keys ) {
			event.preventDefault();
			set( keys[ event.key ] );
		}
	} );

	set( position );
}

function init() {
	document
		.querySelectorAll( '.wp-block-lystral-compare-before-after' )
		.forEach( setup );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', init );
} else {
	init();
}
