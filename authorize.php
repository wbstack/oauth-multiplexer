<?php

//
// authorize.php -- the outgoing redirector
//
// oauth-multiplexer
// Copyright 2026 by Wikimedia Deutschland
// @author Brooke Vibber <bvibber@pobox.com>
//

require __DIR__ . '/autoload.php';

use MediaWiki\OAuth2Multiplexer\Config;
use MediaWiki\OAuth2Multiplexer\Multiplexer;

$config = new Config( __DIR__ . "/LocalSettings.php" );
$multiplexer = new Multiplexer( $config );

try {
	// Validate the OAuth client ID parameter. We are just double-checking that this is us.
	$oauthClientId = $_GET['client_id'] ?? null;
	if ( !$oauthClientId ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing client_id on authorize redirect.' );
	}
	if ( $oauthClientId !== $multiplexer->getClientId() ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Invalid client_id on authorize redirect.' );
	}

	// The calling site sends the browser to our 'authorize' endpoint, which
	// recognizes the calling site from the client ID number listed after the
	// authorize.php in the PATH_INFO data:
	$bits = explode( "/", $_SERVER['PATH_INFO'] ?? '/' );
	$multiplexClientId = intval( $bits[1] ?? null );
	if ( !$multiplexClientId ) {
		$multiplexer->errorPage(
			403,
			'Forbidden',
			'Missing multiplexer client ID on authorize redirect (expected eg: .../authorize.php/1234).'
		);
		exit;
	}

	// We'll forward them to the actual site's authorize endpoint, with the 'state'
	// data armored with a random code to recognize them by, which we'll store.
	$state = $_GET['state'] ?? null;
	if ( !$state ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing state on authorize redirect.' );
		exit;
	}
	// Prepend some random hex bytes to the state code to ensure no two
	// clients will have the same state unexpectedly.
	$state = $multiplexer->expandState( $state );
	$multiplexer->registerState( $state, $multiplexClientId );

	$requestUri = $multiplexer->getUpstream();
	$args = array_merge( $_GET, [
		'state' => $state,
	] );

	$multiplexer->redirect( $requestUri, $args );
	exit;
} catch ( Exception $e ) {
	$multiplexer->errorPage( 500, 'Internal Server Error', $e->getMessage() );
}
