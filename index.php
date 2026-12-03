<?php

//
// index.php -- entry point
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

$multiplexer->errorPage( 200, 'OAuth2 multiplexer',
	"Put 'authorizeUrl' => '{$multiplexer->getAuthorizeUri()}' in your " .
	"PluggableAuth config and register client sites."
);
