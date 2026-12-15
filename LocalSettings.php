<?php

return [
	'clientId' => getenv('CLIENT_ID'),
	'registrationKey' => getenv('REGISTRATION_KEY'),
	'base' => getenv('BASE'),
	'upstream' => getenv('UPSTREAM'),
	'dbHost' => getenv('DB_HOST'),
	'dbUser' => getenv('DB_USER'),
	'dbPassword' => getenv('DB_PASSWORD'),
	'dbName' => getenv('DB_NAME'),
];
