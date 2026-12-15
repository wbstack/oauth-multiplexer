<?php

//
// register.php -- web API for registering new sites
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
	// Validate the OAuth client ID parameter. We are just double-checking that this is us.
	$oauthClientId = $_POST['client_id'] ?? null;
	if ( $oauthClientId === null ) {
		throw new Exception( 'Missing client_id on register.' );
	}
	if ( $oauthClientId !== $multiplexer->getClientId() ) {
		throw new Exception( 'Invalid client_id on register.' );
	}

	$registrationKey = $_POST['registration_key'] ?? null;
	if ( $registrationKey === null ) {
		throw new Exception( 'Missing registration_key on register.' );
	}
	if ( $registrationKey !== $multiplexer->getRegistrationKey() ) {
		throw new Exception( 'Invalid registration_key on register.' );
	}

	$redirectUri = $_POST['redirect_uri'] ?? null;
	if ( $redirectUri === null ) {
		throw new Exception( 'Missing redirect_uri on register.' );
	}
	if ( $redirectUri == '' ) {
		throw new Exception( 'Empty redirect_uri on register.' );
	}

	$multiplexClientId = $multiplexer->registerRedirectUri( $redirectUri );

	$multiplexer->outputJson( [
		'authorizeUrl' => $multiplexer->getAuthorizeUri( $multiplexClientId )
	] );
} catch ( Throwable $e ) {
	$multiplexer->errorJson( 500, 'Internal Server Error', $e->getMessage() );
}
