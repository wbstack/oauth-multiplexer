<?php

//
// redirect.php -- the redirector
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
	// Our common 'redirect_uri' endpoint is passed to the upstream 'authorize' endpoint,
	// and we need to look up the previously-saved 'state' code to find the original
	// caller's real 'redirect_uri':

	$state = $_GET['state'] ?? null;
	if ( !$state ) {
		// This runs in the browser so is a user-visible page.
		// Return an HTML-formatted error page, even if a basic one.
		throw new Exception( 'Missing state on callback redirect.' );
	}

	$redirectUri = $multiplexer->getRedirectForState( $state );
	if ( !$redirectUri ) {
		throw new Exception( 'Unrecognized state on callback redirect.' );
	}

	// Restore the original state string without prepended random bytes.
	$args = array_merge( $_GET, [
		'state' => $multiplexer->collapseState( $state )
	] );
	$multiplexer->redirect( $redirectUri, $args );
} catch ( Throwable $e ) {
	$multiplexer->errorPage( 500, 'Internal Server Error', $e->getMessage() );
}
