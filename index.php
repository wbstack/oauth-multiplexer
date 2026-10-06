<?php

//
// index.php -- entry point
//
// oauth-multiplexer
// Copyright 2026 by Wikimedia Deutschland
// @author Brooke Vibber <bvibber@pobox.com>
//

// @fixme set up the autoloader to do this
require __DIR__ . "/src/Config.php";
require __DIR__ . "/src/Multiplexer.php";
require __DIR__ . "/src/Store.php";

use OAuth2Multiplexer\Config;
use OAuth2Multiplexer\Multiplexer;

$config = new Config( __DIR__ . "/LocalSettings.php" );
$multiplexer = new Multiplexer( $config );
