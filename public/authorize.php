<?php

//
// authorize.php -- the outgoing redirector
//
// oauth-multiplexer
// Copyright 2026 by Wikimedia Deutschland
// @author Brooke Vibber <bvibber@pobox.com>
//

require dirname( __DIR__ ) . '/autoload.php';

use MediaWiki\OAuth2Multiplexer\Config;
use MediaWiki\OAuth2Multiplexer\Multiplexer;

$config = new Config( dirname( __DIR__ ) . "/LocalSettings.php" );
$multiplexer = new Multiplexer( $config );

try {
	// Validate the OAuth client ID parameter. We are just double-checking that this is us,
	// because if it isn't we won't get the returning redirect!
	$oauthClientId = $_GET['client_id'] ?? null;
	if ( !$oauthClientId ) {
		throw new Exception( 'Missing client_id on authorize redirect.' );
	}
	if ( $oauthClientId !== $multiplexer->getClientId() ) {
		throw new Exception( 'Invalid client_id on authorize redirect.' );
	}

	// We'll forward them to the actual site's authorize endpoint, with the 'state'
	// data armored with a random code to recognize them by, which we'll store.
	$state = $_GET['state'] ?? null;
	if ( !$state ) {
		throw new Exception( 'Missing state on authorize redirect.' );
	}

	// The calling site sends the browser to our 'authorize.php' endpoint, which
	// recognizes the calling site from the client ID number listed after the
	// authorize.php in the PATH_INFO data:
	$bits = explode( "/", $_SERVER['PATH_INFO'] ?? '/' );
	$multiplexClientId = intval( $bits[1] ?? null );
	if ( !$multiplexClientId ) {
		throw new Exception( 'Missing multiplexer client ID on authorize redirect (eg .../authorize.php/1234).' );
	}

	$redirectUri = $multiplexer->getRedirectForClient( $multiplexClientId );
	if ( !$redirectUri ) {
		throw new Exception( "Unregistered multiplex client ID on authorize redirect" );
	}

	// Prepend some random hex bytes to the state code to ensure no two
	// clients will have the same state unexpectedly.
	$state = $multiplexer->expandState( $state );
	$multiplexer->registerState( $state, $multiplexClientId );

	$args = array_merge( $_GET, [
		'state' => $state,
	] );
	$multiplexer->redirect( $multiplexer->getUpstream(), $args );
} catch ( Throwable $e ) {
	$multiplexer->errorPage( 500, 'Internal Server Error', $e->getMessage() );
}
