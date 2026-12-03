<?php

//
// autload.php -- autoloader setup
//
// oauth-multiplexer
// Copyright 2026 by Wikimedia Deutschland
// @author Brooke Vibber <bvibber@pobox.com>
//

$loader = require __DIR__ . '/vendor/autoload.php';
$loader->addPsr4( 'MediaWiki\\OAuth2Multiplexer\\', __DIR__ . '/src/' );
