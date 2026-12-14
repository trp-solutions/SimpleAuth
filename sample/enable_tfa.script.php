<?php
/*
SimpleAuth is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/simple-auth/blob/main/LICENSE
*/
declare(strict_types=1);
require_once('include.php');

try {
	$qr = \TRP\SimpleAuth\TfaService::create_tfa(new \TRP\SimpleAuth\Management(\TRP\SimpleAuth\Session::user_id()));
	header('location:qr.php?qr='.urlencode($qr));
}
catch(\Exception $e) {
	$msg = \TRP\SimpleAuth\ErrorHandler::error_string($e->getMessage());
	header('location:.?error='.urlencode($msg));
}
