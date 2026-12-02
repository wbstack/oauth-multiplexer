<?php

//
// autload.php -- autoloader setup
//
// oauth-multiplexer
// Copyright 2026 by Wikimedia Deutschland
// @author Brooke Vibber <bvibber@pobox.com>
//

$loader = require 'vendor/autoload.php';
$loader->addPsr4( 'OAuth2Multiplexer', __DIR__ . '/src/' );
