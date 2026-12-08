#!/usr/bin/env bash
set -e

MULTIPLEX_URI="$1"
WIKI_URI="$2"
CLIENT_ID="$3"
REGISTRATION_KEY="$4"

if [ "x$REGISTRATION_KEY" == "x" ]
then
	echo "Usage:"
	echo "  ./register.sh <https://oauth2-multiplex.example.com> <https://wiki.example.com/w> <oauth2 client id> <registration key>"
	echo ""
	echo "Registers the given wiki's redirect URI on the oauth2-multiplex server,"
	echo "given a matching the resigrationKey config string. This is required as"
	echo "registration time for security but not at runtime."
	echo ""
	echo "Returns the JSON payload from the registration on success, which will"
	echo "contain the 'authorizeUrl' key to use in the 'extensionData' of config"
	echo "for the WSOAuth2 extension to MediaWiki."
	exit 1
else
	curl \
		--data-urlencode "client_id=$CLIENT_ID" \
		--data-urlencode "registration_key=$REGISTRATION_KEY" \
		--data-urlencode "redirect_uri=$WIKI_URI/index.php?title=Special:PluggableAuthLogin" \
		-X POST \
		"$MULTIPLEX_URI/register.php"
fi
