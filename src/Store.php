<?php

/**
 * Store.php -- Session data store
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
 * Session store
 *
 * @category  OAuth
 * @package   OAuthMultiplexer
 * @author    Brooke Vibber <bvibber@pobox.com>
 * @copyright 2026 by Wikimedia Deutschland
 * @license   MIT
 * @link      https://example.com/
 */
class Store {

	private mysqli $mysqli;

	public function __construct( Config $config ) {
		$this->mysqli = new mysqli(
			$config->getDbHost(),
			$config->getDbUser(),
			$config->getDbPassword(),
			$config->getDbName()
		);
	}
}
