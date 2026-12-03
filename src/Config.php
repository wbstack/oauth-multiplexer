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

namespace MediaWiki\OAuth2Multiplexer;

use Exception;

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

	public function getString( string $key ): string {
		$val = $this->data[ $key ] ?? null;
		if ( is_string( $val ) ) {
			return $val;
		} else {
			throw new Exception( "Config error: $key must be set to a string" );
		}
	}
}
