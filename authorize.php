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
	$clientId = $_GET['client_id'] ?? null;
	if ( !$clientId ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing client_id on authorize redirect.' );
	}
	if ( $clientId !== $multiplexer->getClientId() ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Invalid client_id on authorize redirect.' );
	}

	// The calling site sends the browser to our 'authorize' endpoint, which
	// recognizes the calling site from its 'redirect_uri'.
	$redirectUri = $_GET['redirect_uri'] ?? null;
	if ( !$redirectUri ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing redirect_uri on authorize redirect.' );
		exit;
	}
	$clientId = $multiplexer->getClientForRedirectUri( $redirectUri );
	if ( !$clientId ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Unrecognized redirect_uri on authorize redirect.' );
		exit;
	}

	// We'll forward them to the actual site's authorize endpoint, but with the
	// 'redirect_uri' swapped out for ours. This means we need to recognize the
	// incoming call from the 'state' code, and will store it internally.
	$state = $_GET['state'] ?? null;
	if ( !$state ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing state on authorize redirect.' );
		exit;
	}
	// Prepend some random hex bytes to the state code to ensure no two
	// clients will have the same stuff unexpectedly.
	$state = $multiplexer->expandState( $state );
	$multiplexer->registerState( $state, $clientId );

	$requestUri = $multiplexer->getUpstream();
	$args = array_merge( $_GET, [
		'redirect_uri' => $multiplexer->getRedirectUri(),
		'state' => $state,
	] );

	$multiplexer->redirect( $requestUri, $args );
	exit;
} catch ( Exception $e ) {
	$multiplexer->errorPage( 500, 'Internal Server Error', $e->getMessage() );
}
