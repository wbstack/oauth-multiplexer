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

namespace MediaWiki\OAuth2Multiplexer;

use bin2hex;
use random_bytes;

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
	private Config $config;
	private Store $store;
	private GenericProvider $provider;

	public function __construct( Config $config ) {
		$this->store = new Store( $config );
		$this->config = $config;
	}

	/// OAuth2 configuration; incoming request must match expected client id key.
	public function getClientId(): string {
		return $this->config->getString( 'clientId' );
	}

	/// Shared secret key for redirect registrations. If set this must be
	/// provided at registration time, but need not be present in the service's
	/// runtime configuration.
	public function getRegistrationKey(): string {
		return $this->config->getString( 'registrationKey' );
	}

	public function getBase(): string {
		return $this->config->getString( 'base' );
	}

	public function getAuthorizeUri( int $clientId ): string {
		return "{$this->getBase()}/authorize.php/$clientId";
	}

	public function getRedirectUri(): string {
		return "{$this->getBase()}/redirect.php";
	}

	public function getUpstream(): string {
		return $this->config->getString( 'upstream' );
	}

	public function getClientForRedirectUri( string $uri ): ?int {
		return $this->store->getClientForRedirectUri( $uri );
	}

	public function registerRedirectUri( string $redirectUri ): int {
		return $this->store->registerRedirectUri( $redirectUri );
	}

	public function getRedirectForClient( int $clientId ): ?string {
		return $this->store->getRedirectForClient( $clientId );
	}

	public function getRedirectForState( string $state ): ?string {
		return $this->store->getRedirectForState( $state );
	}

	public function registerState( string $state, int $clientId ): void {
		$this->store->registerState( $state, $clientId );
	}

	private function errorCode( int $code, string $error ): void {
		header( "HTTP/1.1 $code $error" );
	}

	public function outputJson( mixed $data ): void {
		header( 'Content-Type: application/json' );
		echo json_encode( $data );
	}

	public function errorJson( int $code, string $error, string $message ): void {
		$this->errorCode( $code, $message );
		$this->outputJson( [
			'code' => $code,
			'error' => $error,
			'message' => $message,
		] );
	}

	public function errorPage( int $code, string $error, string $message ): void {
		$this->errorCode( $code, $message );
		print "<h1>" . htmlspecialchars( "$code $error" ) . "</h1>\n";
		if ( $message !== '' ) {
			print "<p>" . htmlspecialchars( $message ) . "</p>\n";
		}
	}

	private function appendQueryArgs( string $uri, ?array $args ): string {
		if ( $args ) {
			$query = http_build_query( $args );
			if ( strpos( $uri, '?' ) !== false ) {
				$uri = "$uri&$query";
			} else {
				$uri = "$uri?$query";
			}
		}
		return $uri;
	}

	public function redirect( string $uri, ?array $args ): void {
		$uri = $this->appendQueryArgs( $uri, $args );
		header( 'Location: ' . $uri );
	}

	/// Prepend some random hex bytes to the given state string.
	public function expandState( string $state ): string {
		$random = random_bytes( 8 );
		$hex = bin2hex( $random );
		return implode( '|', [ $hex, $state ] );
	}

	/// Remove the prepended random bytes from a state string.
	public function collapseState( string $state ): string {
		$bits = explode( '|', $state, 2 );
		return $bits[1] ?? '';
	}

}
