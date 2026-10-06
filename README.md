# oauth2-multiplex

Helper proxy for consolidating multiple oauth2 sub-clients through a single PKCE-compatible client registration.

## Background and problem statement

This was created to let multiple MediaWiki/Wikibase sites on Wikibase Cloud use a common client registration to manage oauth2 logins from Wikimedia's central login system via meta.wikimedia.org.

Oauth2 logins require a client registration with either a callback URL or a non-URL secure communications channel for mobile apps. In this case non-URL channels are not available, but a fixed URL is not sufficient to handle a large number of sites on subdomains or custom domains.

The oauth2-multiplex proxy provides compatible clients a central point to receive their callbacks from, passing state back internally.

It's meant to be used along with MediaWiki's PluggableAuth and WSOAuth extensions, which are being modified as necessary to support the proxy transparently.

## History

Project began October 1, 2026 by Brooke Vibber <bvibber@pobox.com> under contract for Wikimedia Deutschland.

## Repo and bug reports

* TODO: where is the repo living? (Wikimedia gitlab or something else?)
* TODO: which bug tracker? (Wikimedia phab or something else?)

## Installation and usage

* TODO: install instructions
* TODO: notes about configuration and usage
  * you have to make a single registration on the upstream site (eg meta.wikimedia.org for the Wikibase Cloud case)
    * TODO: details
  * individual client sites must register
    * TODO: details

## Internals notes

* LAMP stack (PHP + MySQL/MariaDB) to fit alongside MediaWiki comfortably
* HTTPS APIs for the proxy setup and calls
* OAuth2 callback URL endpoint

## Copyright and license

oauth2-multiplex is copyright 2026 by Wikimedia Deutschland

* TODO: double-check specs and pick suitable license
