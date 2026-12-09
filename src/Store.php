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

namespace MediaWiki\OAuth2Multiplexer;

use Exception;
use mysqli;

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

	private Config $config;
	private mysqli $mysqli;

	public function __construct( Config $config ) {
		$this->config = $config;
		$this->mysqli = new mysqli(
			$config->getString( 'dbHost' ),
			$config->getString( 'dbUser' ),
			$config->getString( 'dbPassword' ),
			$this->config->getString( 'dbName' )
		);
	}

	public function registerRedirectUri( string $redirectUri ): int {
		$statement = $this->mysqli->prepare(
			"INSERT INTO client(registration_timestamp, redirect_uri) VALUES (NOW(), ?)"
		);
		$statement->bind_param( 's', $redirectUri );
		if ( $statement->execute() ) {
			return $this->mysqli->insert_id;
		} else {
			throw new Exception( 'SQL error in client registration' );
		}
	}

	public function getClientForRedirectUri( string $redirectUri ): ?int {
		$statement = $this->mysqli->prepare( "SELECT id FROM client WHERE redirect_uri=?" );
		$statement->bind_param( 's', $redirectUri );
		if ( $statement->execute() ) {
			$result = $statement->get_result();
			return $result->fetch_column( 0 );
		} else {
			throw new Exception( 'SQL error in client registration' );
		}
	}

	public function garbageCollectStates(): void {
		$statement = $this->mysqli->prepare(
			"DELETE FROM redirect_state WHERE DATE_ADD(redirect_timestamp, INTERVAL ? SECOND) < NOW()"
		);
		// 15 minutes
		$timeout = 60 * 15;
		$statement->bind_param( 'i', $timeout );
		$statement->execute();
	}

	public function registerState( string $state, int $clientId ): void {
		$statement = $this->mysqli->prepare(
			"INSERT INTO redirect_state(redirect_timestamp, state_code, client_id) VALUES (NOW(), ?, ?)"
		);
		$statement->bind_param( 'ss', $state, $clientId );
		if ( !$statement->execute() ) {
			throw new Exception( 'SQL error in redirect state registration' );
		}
	}

	public function getRedirectForClient( int $clientId ): ?string {
		$statement = $this->mysqli->prepare(
			"SELECT redirect_uri " .
			"FROM client " .
			"WHERE id=?"
		);
		$statement->bind_param( 'i', $clientId );
		if ( $statement->execute() ) {
			$result = $statement->get_result();
			if ( $result->num_rows ) {
				return $result->fetch_column( 0 );
			} else {
				return null;
			}
		} else {
			throw new Exception( 'SQL error in client lookup' );
		}
	}

	public function getRedirectForState( string $state ): ?string {
		$statement = $this->mysqli->prepare(
			"SELECT redirect_uri " .
			"FROM redirect_state LEFT JOIN client ON client_id=client.id " .
			"WHERE state_code=?"
		);
		$statement->bind_param( 's', $state );
		if ( $statement->execute() ) {
			$result = $statement->get_result();
			if ( $result->num_rows ) {
				return $result->fetch_column( 0 );
			} else {
				return null;
			}
		} else {
			throw new Exception( 'SQL error in client registration' );
		}
	}

}
