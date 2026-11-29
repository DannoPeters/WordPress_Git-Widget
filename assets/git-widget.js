/* Git Widget: calendar year picker, chart tooltips and analytics events; works for any number of widgets. */
( function () {
	/* Events: every widget view, link click and year choice is announced on document as a "gw:track" DOM event
	   (add-ons listen for it; Git Widget Pro counts them for its Insights). Widgets marked data-gw-track
	   (Settings > Git Widget > Analytics) also send it to the site's own gtag.js or Google Tag Manager; nothing is
	   loaded or sent when neither is on the page. */
	function widgetOf( el ) {
		return el && el.closest ? el.closest( '[data-gw]' ) : null;
	}
	function track( el, name, params ) {
		var w = widgetOf( el );
		if ( ! w ) {
			return;
		}
		var p = { widget_user: w.getAttribute( 'data-gw-user' ) || '' };
		var s = el.closest( '.gw-section' );
		if ( s ) {
			var m = s.className.match( /\bgw-section gw-([\w-]+)/ );
			if ( m ) p.widget_section = m[ 1 ];
		}
		for ( var k in params ) {
			if ( Object.prototype.hasOwnProperty.call( params, k ) ) p[ k ] = params[ k ];
		}
		try {
			document.dispatchEvent( new CustomEvent( 'gw:track', { detail: { name: name, params: p, widget: w } } ) );
		} catch ( err ) {}
		if ( ! w.hasAttribute( 'data-gw-track' ) ) {
			return;
		}
		if ( typeof window.gtag === 'function' ) {
			window.gtag( 'event', name, p );
		} else if ( window.dataLayer && typeof window.dataLayer.push === 'function' ) {
			var d = { event: name };
			for ( var j in p ) {
				if ( Object.prototype.hasOwnProperty.call( p, j ) ) d[ j ] = p[ j ];
			}
			window.dataLayer.push( d );
		}
	}
	function onLink( e ) {
		var a = e.target.closest ? e.target.closest( 'a[href]' ) : null;
		if ( ! a || ( e.type === 'auxclick' && e.button !== 1 ) ) {
			return;
		}
		track( a, 'gw_click', {
			link_url: a.href,
			link_text: ( a.textContent || a.getAttribute( 'aria-label' ) || '' ).replace( /\s+/g, ' ' ).trim().slice( 0, 100 ),
			outbound: a.hostname !== window.location.hostname
		} );
	}
	function watchViews() {
		var ws = document.querySelectorAll( '[data-gw]' );
		if ( ! ws.length || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var io = new IntersectionObserver( function ( es ) {
			es.forEach( function ( e ) {
				if ( e.isIntersecting ) {
					io.unobserve( e.target );
					var secs = [];
					e.target.querySelectorAll( '.gw-section' ).forEach( function ( s ) {
						var m = s.className.match( /\bgw-section gw-([\w-]+)/ );
						if ( m ) secs.push( m[ 1 ] );
					} );
					track( e.target, 'gw_view', { widget_sections: secs.join( ',' ) } );
				}
			} );
		}, { threshold: 0.4 } );
		ws.forEach( function ( w ) {
			if ( ! w.gwSeen ) {
				w.gwSeen = true;
				io.observe( w );
			}
		} );
	}

	/* Chart tooltips: calendar days and trend points carry their text in data-t, and one shared tooltip shows it.
	   That keeps a multi-year calendar's DOM about half the size it was with an SVG <title> per day. */
	var tip = null;
	function tipFor( el ) {
		if ( ! tip ) {
			tip = document.createElement( 'div' );
			tip.className = 'gw-tip';
			tip.setAttribute( 'role', 'tooltip' );
			document.body.appendChild( tip );
		}
		tip.textContent = el.getAttribute( 'data-t' );
		var r = el.getBoundingClientRect();
		tip.style.left = Math.round( r.left + r.width / 2 ) + 'px';
		tip.style.top = Math.round( r.top - 6 ) + 'px';
		tip.className = 'gw-tip gw-tip-on';
	}
	function tipHide() {
		if ( tip ) {
			tip.className = 'gw-tip';
		}
	}
	function onOver( e ) {
		var el = e.target.closest ? e.target.closest( '[data-gw] [data-t]' ) : null;
		if ( el ) {
			tipFor( el );
		} else {
			tipHide();
		}
	}

	function show( root, view ) {
		root.querySelectorAll( '.gw-cal-panel' ).forEach( function ( p ) {
			p.hidden = p.getAttribute( 'data-view' ) !== view;
		} );
		root.querySelectorAll( '[role="tab"]' ).forEach( function ( b ) {
			b.setAttribute( 'aria-selected', b.getAttribute( 'data-view' ) === view ? 'true' : 'false' );
		} );
		// Keep the small-screen dropdown and the year buttons showing the same choice.
		root.querySelectorAll( 'select' ).forEach( function ( s ) {
			s.value = view;
		} );
	}
	function pageYear( view ) {
		if ( view === 'last' ) return 'last';
		if ( view === 'all' ) return 'all';
		return view.charAt( 0 ) === 'y' ? view.slice( 1 ) : view;
	}
	function goToYear( view ) {
		try {
			var url = new URL( window.location.href );
			url.searchParams.set( 'gw_year', pageYear( view ) );
			window.location.href = url.toString();
		} catch ( e ) {
			window.location.search = 'gw_year=' + encodeURIComponent( pageYear( view ) );
		}
	}
	function init( root ) {
		if ( root.gwReady ) {
			return;
		}
		root.gwReady = true;
		root.querySelectorAll( 'select' ).forEach( function ( select ) {
			select.addEventListener( 'change', function () {
				track( root, 'gw_year_select', { year: pageYear( select.value ) } );
				if ( root.hasAttribute( 'data-gw-page' ) ) { goToYear( select.value ); return; }
				show( root, select.value );
			} );
		} );
		var tabs = Array.prototype.slice.call( root.querySelectorAll( '[role="tab"]' ) );
		tabs.forEach( function ( tab, i ) {
			tab.addEventListener( 'click', function () {
				track( root, 'gw_year_select', { year: pageYear( tab.getAttribute( 'data-view' ) ) } );
				if ( root.hasAttribute( 'data-gw-page' ) ) { goToYear( tab.getAttribute( 'data-view' ) ); return; }
				show( root, tab.getAttribute( 'data-view' ) );
				// In a scrolling row, bring the chosen year into view.
				if ( tab.scrollIntoView ) {
					tab.scrollIntoView( { block: 'nearest', inline: 'nearest' } );
				}
			} );
			// Arrow keys move between years, like any tab list.
			tab.addEventListener( 'keydown', function ( e ) {
				var step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[ e.key ];
				if ( step ) {
					e.preventDefault();
					var next = tabs[ ( i + step + tabs.length ) % tabs.length ];
					next.focus();
					next.click();
				}
			} );
		} );
	}
	// Free edition: keep each widget's credit line present and readable.
	var CREDIT = 'Git Widget by <a href="https://dannopeters.ca" target="_blank" rel="noopener">DannoPeters</a>';
	function lum( c ) {
		var v = ( c.match( /[\d.]+/g ) || [ 0, 0, 0 ] ).slice( 0, 3 ).map( function ( x ) {
			x /= 255;
			return x <= 0.03928 ? x / 12.92 : Math.pow( ( x + 0.055 ) / 1.055, 2.4 );
		} );
		return 0.2126 * v[ 0 ] + 0.7152 * v[ 1 ] + 0.0722 * v[ 2 ];
	}
	function background( el ) {
		for ( var e = el; e; e = e.parentElement ) {
			var c = getComputedStyle( e ).backgroundColor;
			if ( c && c !== 'transparent' && ! /rgba\([^)]*,\s*0(\.\d+)?\)$/.test( c ) ) {
				return c;
			}
		}
		return 'rgb(255, 255, 255)';
	}
	function credit( w ) {
		if ( w.getAttribute( 'data-gw-edition' ) !== 'free' ) {
			return;
		}
		var p = w.querySelector( '[data-gw-credit]' );
		if ( ! p || ! p.querySelector( 'a[href*="dannopeters.ca"]' ) ) {
			if ( p ) {
				p.parentNode.removeChild( p );
			}
			p = document.createElement( 'p' );
			p.className = 'gw-credit';
			p.setAttribute( 'data-gw-credit', '' );
			p.innerHTML = CREDIT;
			w.appendChild( p );
		}
		var s = getComputedStyle( p ), box = p.getBoundingClientRect(), op = 1;
		for ( var e = p; e && e !== w.parentElement; e = e.parentElement ) {
			op *= parseFloat( getComputedStyle( e ).opacity );
		}
		var a = lum( s.color ), b = lum( background( p ) );
		var contrast = ( Math.max( a, b ) + 0.05 ) / ( Math.min( a, b ) + 0.05 );
		if ( s.display === 'none' || s.visibility === 'hidden' || op < 0.35 || box.width < 20 || box.height < 6 || parseFloat( s.fontSize ) < 8 || contrast < 1.5 || ( s.clipPath && s.clipPath !== 'none' ) ) {
			var fix = 'display:block!important;visibility:visible!important;opacity:.7!important;position:static!important;transform:none!important;clip-path:none!important;font-size:11px!important;width:auto!important;height:auto!important;overflow:visible!important;margin:.5rem 0 0!important;text-align:right!important;color:' + ( b > 0.4 ? '#57606a' : '#9198a1' ) + '!important;text-indent:0!important';
			p.setAttribute( 'style', fix );
			w.style.setProperty( 'display', 'block', 'important' );
			w.style.setProperty( 'visibility', 'visible', 'important' );
		}
	}
	function run() {
		document.querySelectorAll( '[data-gw-picker]' ).forEach( init );
		document.querySelectorAll( '[data-gw]' ).forEach( credit );
		watchViews();
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', run );
	} else {
		run();
	}
	// Delegated listeners cover every widget, including ones Beaver Builder adds later.
	document.addEventListener( 'click', onLink, true );
	document.addEventListener( 'auxclick', onLink, true );
	document.addEventListener( 'pointerover', onOver );
	window.addEventListener( 'scroll', tipHide, { passive: true } );
	// Beaver Builder re-renders modules while editing.
	if ( window.jQuery ) {
		window.jQuery( document ).on( 'fl-builder.layout-rendered fl-builder.preview-rendered', run );
	}
} )();
