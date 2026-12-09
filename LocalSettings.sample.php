<?php

return [
	// The OAuth client ID for the upstream site's registration of the multiplexer's
	// redirect target. Outgoing hits through authorize.php must match this client ID,
	// and attempts to register new redirect targets must verify it too.
	//
	// Note the redirect URI for this client regstration must be to the multiplexer's
	// redirect.php, and it must be configured as non-confidential (using PKCE).
	//
	// Do not use this fake number! It's an example and won't match your registration.
	'clientId' => '23b124e641dc56b3267f33cdeaf7f6c4',

	// Registration-time secret key; hits to register.php to register a new redirect
	// endpoint will require this key as well as the OAuth client id. This does not
	// need to be part of the individual client's configurations or runtime images,
	// it is only used when hitting register.php with a new redirect URI.
	//
	// Do not use this fake example number! It'll appear in public search engines.
	// It can be any string, but random binary junk is probably good.
	'registrationKey' => '6081298b314b89fa1e579a72f5de7e2b810c8275',

	// Pointer to the base URL of this multiplexer, with no trailing slash.
	//   $base/authorize.php/<client.id> - Override for the upstream provider's
	//                                     authorize endpoint, for client config.
	//   $base/index.php - Placeholder.
	//   $base/redirect.php - The multiplexer's redirect callback endpoint,
	//                        which forwards on to the downstream clients.
	//   $base/register.php - The new client registration API.
	'base' => 'https://oauth2-multiplex.example.com',

	// Actual OAuth 2 authorize endpoint for the upstream site.
	// Our authorize.php will record state information for the subsequent
	// hit to redirect.php so we can send the browser back to the right
	// client site's actual redirect handler URI.
	//
	// For Wikimedia production sites, replace the hostname in the example
	// below with meta.wikimedia.org.
	'upstream' => 'https://wiki-instance.example.com/w/rest.php/oauth2/authorize',

	// MariaDB or MySQL database host configuration.
	// The database should have tables initialized from `sql/tables.sql`.
	// Only basic SELECT, INSERT, and DELETE privileges on the contained
	// tables should be required.
	//
	// The `client` table lists downstream client ID numbers and their
	// associated redirect URIs, while the `redirect_state` table stores
	// the seen client IDs and `state` args for incoming `authorize.php`
	// hits, so they can be re-associated on the subsequent hit to
	// `redirect.php`.
	//
	// This is done using a database rather than the PHP session store
	// to ensure this can be used in a scalable environment where multiple
	// bare-metal or VM server instances might be handling requests for the
	// whole wiki farm including the multiplexer.
	'dbHost' => 'localhost',
	'dbUser' => 'mydbuser',
	'dbPassword' => 'mydbpass',
	'dbName' => 'multiplex',
];
