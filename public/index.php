<?php

//
// index.php -- entry point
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

echo 'OAuth2 multiplexer internals';
