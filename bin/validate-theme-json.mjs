#!/usr/bin/env node
// Validates theme.json and every styles/*.json against the theme.json schema
// each file names in "$schema" (e.g. https://schemas.wp.org/wp/6.6/theme.json,
// the "Requires at least" version), or trunk when it names none.
// Usage: npm run validate:theme-json  (needs the network for the schema)
import { readFileSync, readdirSync, existsSync } from 'node:fs';
import Ajv from 'ajv-draft-04';
import Ajv7 from 'ajv';

const TRUNK = 'https://schemas.wp.org/trunk/theme.json';
const files = [ 'theme.json' ];
if ( existsSync( 'styles' ) ) {
	for ( const f of readdirSync( 'styles' ).sort() ) {
		if ( f.endsWith( '.json' ) ) {
			files.push( `styles/${ f }` );
		}
	}
}

// schemas.wp.org is sometimes briefly unavailable: network errors, HTTP 429
// and 5xx are retried, waiting 2, 4 and 8 seconds (SCHEMA_RETRIES attempts
// after the first, default 3).
const RETRIES = Number( process.env.SCHEMA_RETRIES ?? 3 );
const sleep = ( ms ) => new Promise( ( resolve ) => setTimeout( resolve, ms ) );
async function download( url ) {
	for ( let attempt = 0; ; attempt++ ) {
		let problem;
		try {
			const res = await fetch( url );
			if ( res.ok ) {
				return await res.json();
			}
			problem = `HTTP ${ res.status }`;
			if ( res.status !== 429 && res.status < 500 ) {
				throw new Error( `Could not download the schema ${ url } (${ problem })` );
			}
		} catch ( e ) {
			if ( e.message.startsWith( 'Could not download' ) ) {
				throw e;
			}
			problem = problem || e.message;
		}
		if ( attempt >= RETRIES ) {
			throw new Error( `Could not download the schema ${ url } (${ problem }, after ${ attempt + 1 } attempts)` );
		}
		const wait = 2000 * 2 ** attempt;
		console.warn( `Schema download failed (${ problem }); retrying in ${ wait / 1000 }s: ${ url }` );
		await sleep( wait );
	}
}

const validators = new Map();
async function validatorFor( url ) {
	if ( ! validators.has( url ) ) {
		const schema = await download( url );
		const draft4 = String( schema.$schema || '' ).includes( 'draft-04' );
		const AjvClass = draft4 ? Ajv : Ajv7;
		const ajv = new AjvClass( { allErrors: true, strict: false } );
		validators.set( url, ajv.compile( schema ) );
	}
	return validators.get( url );
}

let failed = 0;
for ( const file of files ) {
	let data;
	try {
		data = JSON.parse( readFileSync( file, 'utf8' ) );
	} catch ( e ) {
		console.error( `::error file=${ file }::not valid JSON: ${ e.message }` );
		failed++;
		continue;
	}
	const url = data.$schema || TRUNK;
	const validate = await validatorFor( url );
	if ( validate( data ) ) {
		console.log( `ok      ${ file }  (${ url })` );
	} else {
		failed++;
		console.error( `failed  ${ file }  (${ url })` );
		for ( const err of validate.errors ) {
			console.error( `::error file=${ file }::${ err.instancePath || '/' } ${ err.message }${ err.params ? ' ' + JSON.stringify( err.params ) : '' }` );
		}
	}
}
process.exit( failed ? 1 : 0 );
