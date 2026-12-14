<?php
/*
SimpleAuth is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/simple-auth/blob/main/LICENSE
*/
declare(strict_types=1);

require_once('../../HealDocument/lib/autoload.php'); // https://github.com/trp-solutions/HealDocument
require_once('design.php');
require_once('../lib/autoload.php');

$db = new mysqli(
	'localhost',  // host
	'simpleauth', // username
	'mysqlnimda', // password
	'simpleauth', // database
);

if ($db->connect_error) {
	throw new RuntimeException(
		'Database connection failed: ' . $db->connect_error
	);
}

\TRP\SimpleAuth\Config::configure(
	db_conn: $db,
	db_pfix: "auth_",
	on_login: function(){\TRP\SimpleAuth\Session::add_access('other');},
);
