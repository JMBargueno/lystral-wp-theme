// Takes the README screenshots from the local Playground demo (npm run playground).
// Needs a Chrome or Edge install; set CHROME_PATH if it is not in a usual place.
import { existsSync, mkdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import puppeteer from 'puppeteer-core';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const out = join( root, 'docs', 'screenshots' );
const base = process.env.DEMO_URL || 'http://127.0.0.1:9400';

const chrome = [
	process.env.CHROME_PATH,
	'C:/Program Files/Google/Chrome/Application/chrome.exe',
	'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
	'/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
	'/usr/bin/google-chrome',
	'/usr/bin/chromium',
].find( ( path ) => path && existsSync( path ) );

if ( ! chrome ) {
	throw new Error( 'No Chrome or Edge found. Set CHROME_PATH.' );
}

mkdirSync( out, { recursive: true } );

const browser = await puppeteer.launch( { executablePath: chrome, headless: true } );
const page = await browser.newPage();
// Leaving the editor with unsaved blocks asks for confirmation.
page.on( 'dialog', ( dialog ) => dialog.accept() );
const wait = ( ms ) => new Promise( ( resolve ) => setTimeout( resolve, ms ) );

// The demo logs every visitor in; hide the admin bar so shots look like the public site.
const HIDE_ADMIN_BAR =
	'#wpadminbar{display:none!important}html{margin-top:0!important;--wp-admin--admin-bar--height:0px!important}';

async function open( path, { width = 1440, height = 900, scale = 1.5, mobile = false } = {} ) {
	await page.setViewport( { width, height, deviceScaleFactor: scale, isMobile: mobile, hasTouch: mobile } );
	await page.goto( base + path, { waitUntil: 'networkidle0' } );
	await page.addStyleTag( { content: HIDE_ADMIN_BAR } );
	await page.evaluate( () => document.fonts.ready );
	await wait( 600 );
}

async function shot( name ) {
	await page.screenshot( { path: join( out, name ), type: 'jpeg', quality: 86 } );
	console.log( name );
}

// Scrolls so the element sits `offset` px below the top of the viewport.
async function scrollTo( selector, offset = 110 ) {
	await page.evaluate(
		( sel, off ) => {
			const el = document.querySelector( sel );
			const top = el.getBoundingClientRect().top + window.scrollY - off;
			window.scrollTo( { top, behavior: 'instant' } );
		},
		selector,
		offset
	);
	await wait( 900 );
}

async function rest( path, options = {} ) {
	return page.evaluate(
		async ( p, o ) => {
			const nonce = await fetch( '/wp-admin/admin-ajax.php?action=rest-nonce' ).then( ( r ) => r.text() );
			const response = await fetch( '/wp-json' + p, {
				method: o.method || 'GET',
				headers: { 'X-WP-Nonce': nonce, 'Content-Type': 'application/json' },
				body: o.body ? JSON.stringify( o.body ) : undefined,
			} );
			return response.json();
		},
		path,
		options
	);
}

// The demo runs in Spanish; the screenshots are taken in English (an empty language) and the language is put back.
await open( '/' );
const { language } = await rest( '/wp/v2/settings' );
await rest( '/wp/v2/settings', { method: 'POST', body: { language: '' } } );

try {
// ---- dark (default) ----
await open( '/' );
await shot( 'home-hero.jpg' );

// The theme's own preview, shown in Appearance > Themes (1200x900).
await open( '/', { width: 1200, height: 900, scale: 1 } );
await page.screenshot( { path: join( root, 'lystral', 'screenshot.jpg' ), type: 'jpeg', quality: 88 } );
console.log( 'lystral/screenshot.jpg' );
await open( '/' );

await scrollTo( '.wp-block-lystral-glass-card' );
await shot( 'glass-cards.jpg' );

await scrollTo( '.wp-block-lystral-slider', 260 );
await shot( 'slider.jpg' );

await scrollTo( '.wp-block-quote.is-style-glass', 300 );
await shot( 'testimonials.jpg' );

await scrollTo( '.wp-block-details.is-style-glass', 300 );
await shot( 'faq.jpg' );

await page.evaluate( () => window.scrollTo( { top: document.body.scrollHeight, behavior: 'instant' } ) );
await wait( 900 );
await shot( 'cta-footer.jpg' );

await open( '/kitchen-sink/' );
await scrollTo( '.wp-block-button.is-style-glass', 200 );
await shot( 'core-blocks.jpg' );

await open( '/', { width: 390, height: 844, scale: 2, mobile: true } );
await shot( 'mobile.jpg' );
await page.click( '.wp-block-navigation__responsive-container-open' );
await wait( 700 );
await shot( 'mobile-menu.jpg' );

// ---- editor ----
await open( '/wp-admin/post-new.php?post_type=page', { height: 960 } );
await page.evaluate( async () => {
	const { dispatch } = window.wp.data;
	dispatch( 'core/preferences' ).set( 'core/edit-post', 'welcomeGuide', false );
	dispatch( 'core/editor' ).editPost( { title: 'Lystral' } );
	const patterns = await window.wp.apiFetch( { path: '/wp/v2/block-patterns/patterns' } );
	const pattern = patterns.find( ( item ) => item.name === 'lystral/hero-split' );
	const blocks = window.wp.blocks.parse( pattern.content );
	dispatch( 'core/block-editor' ).resetBlocks( blocks );
	const find = ( list ) =>
		list.flatMap( ( block ) => [ block, ...find( block.innerBlocks ) ] );
	const card = find( blocks ).find( ( block ) => block.name === 'lystral/glass-card' );
	dispatch( 'core/block-editor' ).selectBlock( card.clientId );
	dispatch( 'core/edit-post' ).openGeneralSidebar( 'edit-post/block' );
} );
await wait( 2500 );
await shot( 'editor.jpg' );

// ---- light variation ----
await open( '/' );
const [ theme ] = await rest( '/wp/v2/themes?status=active' );
const stylesId = theme._links[ 'wp:user-global-styles' ][ 0 ].href.split( '/' ).pop();
const variations = await rest( `/wp/v2/global-styles/themes/${ theme.stylesheet }/variations` );
const light = variations.find( ( variation ) => /light|clar/i.test( variation.title ) );

await rest( `/wp/v2/global-styles/${ stylesId }`, {
	method: 'POST',
	body: { settings: light.settings, styles: light.styles },
} );

try {
	await open( '/' );
	await shot( 'light-hero.jpg' );
	await scrollTo( '.wp-block-lystral-glass-card' );
	await shot( 'light-glass-cards.jpg' );
} finally {
	await rest( `/wp/v2/global-styles/${ stylesId }`, {
		method: 'POST',
		body: { settings: {}, styles: {} },
	} );
}

} finally {
	await open( '/' );
	await rest( '/wp/v2/settings', { method: 'POST', body: { language } } );
	await browser.close();
}
