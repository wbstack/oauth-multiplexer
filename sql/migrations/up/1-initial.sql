CREATE TABLE client (
	id INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
	registration_timestamp DATETIME NOT NULL,
	redirect_uri VARCHAR(255) NOT NULL,

	UNIQUE INDEX redirect_uri_key(redirect_uri)
);

CREATE TABLE redirect_state (
	redirect_timestamp DATETIME NOT NULL,
	state_code VARCHAR(255) NOT NULL UNIQUE KEY,
	client_id INT NOT NULL REFERENCES client(id) ON DELETE CASCADE,

	INDEX redirect_timestamp_key (redirect_timestamp),
	UNIQUE INDEX state_code_key (state_code)
);
