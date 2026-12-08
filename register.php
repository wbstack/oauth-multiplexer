<?php

//
// register.php -- web API for registering new sites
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
	$oauthClientId = $_POST['client_id'] ?? null;
	if ( $oauthClientId === null ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing client_id on register.' );
	}
	if ( $oauthClientId !== $multiplexer->getClientId() ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Invalid client_id on register.' );
	}

	$registrationKey = $_POST['registration_key'] ?? null;
	if ( $registrationKey === null ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing registration_key on register.' );
	}
	if ( $registrationKey !== $multiplexer->getRegistrationKey() ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Invalid registration_key on register.' );
	}

	$redirectUri = $_POST['redirect_uri'] ?? null;
	if ( $redirectUri === null ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Missing redirect_uri on register.' );
	}
	if ( $redirectUri == '' ) {
		$multiplexer->errorPage( 403, 'Forbidden', 'Empty redirect_uri on register.' );
	}


	$multiplexClientId = $multiplexer->registerRedirectUri( $redirectUri );

	header( 'Content-Type: application/json' );
	$data = [
		'authorizeUrl' => $multiplexer->getAuthorizeUri( $multiplexClientId )
	];
	echo json_encode( $data );
	exit;
} catch ( Exception $e ) {
	$multiplexer->errorPage( 500, 'Internal Server Error', $e->getMessage() );
}
