<?php

/**
 * Multiplexer.php -- Core logic
 * php version 8.5
 *
 * @category  OAuth
 * @package   OAuthMultiplexer
 * @author    Brooke Vibber <bvibber@pobox.com>
 * @copyright 2026 by Wikimedia Deutschland
 * @license   MIT
 * @link      https://example.com/
 */

namespace OAuth2Multiplexer;

use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use League\OAuth2\Client\Provider\GenericProvider;

/**
 * High-level core logic class for the OAuth multiplexer
 *
 * @category  OAuth
 * @package   OAuthMultiplexer
 * @author    Brooke Vibber <bvibber@pobox.com>
 * @copyright 2026 by Wikimedia Deutschland
 * @license   MIT
 * @link      https://example.com/
 */
class Multiplexer {
	private GenericProvider $provider;

	public function __construct( Config $config ) {
		$this->provider = new GenericProvider( [
			'clientId'                => $config->getClientId(),
			// 'clientSecret'            => 'XXXXXX',    // No secret; PKCE
			'redirectUri'             => $config->getRedirectUri(),
			'urlAuthorize'            => $config->getAuthorizeUri(),
			'urlAccessToken'          => $config->getAccessTokenUri(),
			'urlResourceOwnerDetails' => $config->getResourceUri(),
			'pkceMethod' => GenericProvider::PKCE_METHOD_S256
		] );
	}

	public function connect() {
		session_start();

		// If we don't have an authorization code then get one
		if ( !isset( $_GET['code'] ) ) {

			// Fetch the authorization URL from the provider; this returns the
			// urlAuthorize option and generates and applies any necessary parameters
			// (e.g. state).
			$authorizationUrl = $this->provider->getAuthorizationUrl();
			// Store the PKCE code after the `getAuthorizationUrl()` call.
			$_SESSION['oauth2pkceCode'] = $this->provider->getPkceCode();

			// Get the state generated for you and store it to the session.
			$_SESSION['oauth2state'] = $this->provider->getState();

			// Optional, only required when PKCE is enabled.
			// Get the PKCE code generated for you and store it to the session.
			$_SESSION['oauth2pkceCode'] = $this->provider->getPkceCode();

			// Redirect the user to the authorization URL.
			header( 'Location: ' . $authorizationUrl );
			exit;

		// Check given state against previously stored one to mitigate CSRF attack
		} elseif ( empty( $_GET['state'] ) || empty( $_SESSION['oauth2state'] )
			|| $_GET['state'] !== $_SESSION['oauth2state'] ) {

			if ( isset( $_SESSION['oauth2state'] ) ) {
				unset( $_SESSION['oauth2state'] );
			}

			exit( 'Invalid state' );

		} else {

			try {

				// Optional, only required when PKCE is enabled.
				// Restore the PKCE code stored in the session.
				$provider->setPkceCode( $_SESSION['oauth2pkceCode'] );

				// ...
				// Restore the PKCE code before the `getAccessToken()` call.
				$provider->setPkceCode( $_SESSION['oauth2pkceCode'] );
				// Try to get an access token using the authorization code grant.
				$tokens = $this->provider->getAccessToken( 'authorization_code', [
					'code' => $_GET['code']
				] );

				// We have an access token, which we may use in authenticated
				// requests against the service provider's API.
				echo 'Access Token: ' . $tokens->getToken() . "<br>";
				echo 'Refresh Token: ' . $tokens->getRefreshToken() . "<br>";
				echo 'Expired in: ' . $tokens->getExpires() . "<br>";
				echo 'Already expired? ' . ( $tokens->hasExpired() ? 'expired' : 'not expired' ) . "<br>";

				// Using the access token, we may look up details about the
				// resource owner.
				$resourceOwner = $this->provider->getResourceOwner( $accessToken );

				var_export( $resourceOwner->toArray() );

				// The provider provides a way to get an authenticated API request for
				// the service, using the access token; it returns an object conforming
				// to Psr\Http\Message\RequestInterface.
				$request = $this->provider->getAuthenticatedRequest(
					'GET',
					'https://service.example.com/resource',
					$accessToken
				);

			} catch ( IdentityProviderException $e ) {

				// Failed to get the access token or user details.
				exit( $e->getMessage() );

			}

		}
	}

	public function refresh() {
		$existingAccessToken = getAccessTokenFromYourDataStore();
		$existingRefreshToken = getRefreshTokenFromYourDataStore();

		if ( $existingAccessToken->hasExpired() ) {
			$tokens = $this->provider->getAccessToken( 'refresh_token', [
				'refresh_token' => $existingRefreshToken
			] );

			// Purge old tokens and store new ones to your data store.
			saveNewAccessTokenToYourDataStore( $tokens->getToken() );
			saveNewRefreshTokenToYourDataStore( $tokens->getRefreshToken() );
		}
	}
}
