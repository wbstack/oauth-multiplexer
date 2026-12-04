# oauth2-multiplex

Helper proxy for consolidating multiple oauth2 sub-clients through a single PKCE-compatible client registration.

## Background and problem statement

This was created to let multiple MediaWiki/Wikibase sites on Wikibase Cloud use a common client registration to manage oauth2 logins from Wikimedia's central login system via meta.wikimedia.org.

Oauth2 logins require a client registration with either a callback URL or a non-URL secure communications channel for mobile apps. In this case non-URL channels are not available, but a fixed URL is not sufficient to handle a large number of sites on subdomains or custom domains.

The oauth2-multiplex proxy provides compatible clients a central point to receive their callbacks from, passing state back internally.

It's meant to be used along with MediaWiki's PluggableAuth and WSOAuth extensions, which are being modified as necessary to support the proxy transparently.

## History

Project began October 1, 2026 by Brooke Vibber <bvibber@pobox.com> under contract for Wikimedia Deutschland.

Current state as of December 2, 2026:

* code mostly worked out but it needs to have a few pieces put into place and fixed, coming shortly
* current state is not yet functional, but most of the pieces are here
    * add the registration CLI bits for client sites
    * actually test and make redirects work in both directions

## Repo and bug reports

* repo: https://gitlab.wikimedia.org/repos/wmde/oauth-multiplexer

## Installation and usage

* drop the target onto a publicly visible HTTPS web site
* register the client on the provider site as an OAuth 2.0 **non-confidential** client
    * use `{base URI}/redirect.php` as the redirect/callback URL
    * provide `{base URI}/authorize.php` as an override to the `authorizeUrl` key in the `WSOAuth` `PluggableAuth` configuration for the MediaWiki client
* for each consumer client wiki with a unique URI, take its redirect URI and register that with the multiplexer
    * eg `{wiki base URI}/w/index.php?title=Special:PluggableAuthLogin`
	* register via CLI:
	    * TODO: FINISH THESE TOOLS


Configuration example:

Multiplexer's `LocalSettings.php`:

```php
<?php

return [
	'clientId' => '................................',
	'base' => 'https://oauth2-multiplex-demo.toolforge.org',
	'upstream' => 'https://meta.wikimedia.org/w/rest.php/oauth2/authorize',
];
```

Configuration needs to list the client ID from the upstream registration of the multiplexer as a client. This needs to be set up as an OAuth 2.0 client in non-confidential (PKCE) mode, meaning the client secret key will not be distributed to the server endpoints. Instead, PKCE validation keeps the redirects intact, and this multiplexer serves as a forwarding endpoint going out (replacing the `authorizeUrl` endpoint in the PluggableAuth WSOAuth2 configuration on the MediaWiki side) and on the way back (forwarding back to the actual site's redirect URI instead of the multiplexer's registration.).

Client MediaWiki's `LocalSettings.php`:

```php
// ...
wfLoadExtension( 'PluggableAuth' );
wfLoadExtension( 'WSOAuth' );
$wgPluggableAuth_Config['wikimedia'] = [
        'plugin' => 'WSOAuth',
        'data' => [
                'type' => 'mediawiki',
                'uri' => 'https://meta.wikimedia.org/w',
                // Client ID for the upstream client registration on meta.wikimedia.org, which specifies
                // the redirect callback https://example.com/redirect.php
                'clientId' => '................................',
                // Client secret is empty, no value used for PKCE non-confidential clients.
                'clientSecret' => '',
                'migrateUsersByUsername' => true,
                'extensionData' => [
                        'version' => 2,
                        // PKCE required for non-confidential registrations, required for the multiplexer:
                        'pkce' => true,
                        // Optional: to enable email address and real name fetching
                        'private' => true,
                        // Override for the authorization URL to point through the multiplexer.
                        // 1234 is the client ID for this wiki when we registered its redirect
                        // callback on the multiplexer, and is required to route properly:
                        'authorizeUrl' => 'https://example.com/authorize.php/1234',
                ],
        ],
];
```

## Internals notes

* LAMP stack (PHP + MySQL/MariaDB) to fit alongside MediaWiki comfortably
* HTTPS APIs for the outgoing setup via the authorize endpoint
* Redirect to the OAuth2 callback URL endpoint

## Copyright and license

oauth2-multiplex is copyright 2026 by Wikimedia Deutschland, under MIT license.
