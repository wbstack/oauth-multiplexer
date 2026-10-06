<?php

/**
 * Config.php -- Configuration logic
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

/**
 * Configuration logic
 *
 * @category  OAuth
 * @package   OAuthMultiplexer
 * @author    Brooke Vibber <bvibber@pobox.com>
 * @copyright 2026 by Wikimedia Deutschland
 * @license   MIT
 * @link      https://example.com/
 */
class Config {
	private array $data = [];

	/**
	 * Constructor.
	 *
	 * @param string $filename PHP file path to load config from
	 */
	public function __construct( string $filename ) {
		if ( file_exists( $filename ) ) {
			$data = require $filename;
			if ( is_array( $data ) ) {
				$this->data = $data;
			} else {
				throw new Exception( "Invalid configuration data; must be an array." );
			}
		} else {
			throw new Exception( "Missing configuration file $filename" );
		}
	}

	public function getClientId(): string {
		$val = $this->data['clientId'] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: clientId must be set to a string" );
		}
	}

	public function getRedirectUri(): string {
		$val = $this->data['redirectUri'] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: redirectUri must be set to a string" );
		}
	}

	public function getUpstreamRestUri(): string {
		$val = $this->data['upstreamRestUri'] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: upstreamRestUri must be set to a string URI" );
		}
	}

	public function getAuthorizeUri(): string {
		return "{$this->getUpstreamRestUri()}/oauth2/authorize";
	}

	public function getAccessTokenUri(): string {
		return "{$this->getUpstreamRestUri()}/oauth2/access_token";
	}

	public function getAccessProfileUri(): string {
		return "{$this->getUpstreamRestUri()}/oauth2/resource/profile";
	}

	public function getDbHost(): string {
		$val = $this->data['dbHost'] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: dbHost must be set to a string" );
		}
	}

	public function getDbUser(): string {
		$val = $this->data['dbUser'] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: dbUser must be set to a string" );
		}
	}

	public function getDbPassword(): string {
		$val = $this->data['dbPassword'] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: dbPassword must be set to a string" );
		}
	}

	public function getDbName(): string {
		$val = $this->data['dbName'] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: dbName must be set to a string" );
		}
	}
}
