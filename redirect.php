<?php

//
// redirect.php -- the redirector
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

$clientId = $_GET['client_id'] ?? null;
if ( !$clientId ) {
	$multiplexer->errorPage( 403, 'Forbidden', 'Missing client_id on callback redirect.' );
}
if ( $clientId !== $multiplexer->getClientId() ) {
	$multiplexer->errorPage( 403, 'Forbidden', 'Invalid client_id on callback redirect.' );
}

// Our common 'redirect_uri' endpoint is passed to the upstream 'authorize' endpoint,
// and we need to look up the previously-saved 'state' code to find the original
// caller's real 'redirect_uri':

$state = $_GET['state'] ?? null;
if ( !$state ) {
	$multiplexer->errorPage( 403, 'Forbidden', 'Missing state on callback redirect.' );
	exit;
}

$redirectUri = $multiplexer->store->getRedirectForState( $state );
if ( !$redirectUri ) {
	$multiplexer->errorPage( 403, 'Forbidden', 'Unrecognized state on callback redirect.' );
	exit;
}

// Restore the original state string without prepended random bytes.
$args = array_merge( $_GET, [
	'state' => $multiplexer->collapseState( $state )
] );

$multiplexer->redirect( $requestUri, $_GET );
exit;
