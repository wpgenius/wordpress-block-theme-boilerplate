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

const validators = new Map();
async function validatorFor( url ) {
	if ( ! validators.has( url ) ) {
		const res = await fetch( url );
		if ( ! res.ok ) {
			throw new Error( `Could not download the schema ${ url } (HTTP ${ res.status })` );
		}
		const schema = await res.json();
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
