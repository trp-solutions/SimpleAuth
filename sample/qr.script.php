<?php
/*
SimpleAuth is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/simple-auth/blob/main/LICENSE
*/
declare(strict_types=1);
require_once('include.php');

try {
	if(!\TRP\SimpleAuth\TfaService::validate_tfa_code(new \TRP\SimpleAuth\Management(\TRP\SimpleAuth\Session::user_id()), (string)$_POST['code'])){
		header('location:qr.php?qr='.urlencode($_POST['qr']));
		return;
	}
	header('location:.');
}
catch(\Exception $e) {
	Ufo::call('alert',\TRP\SimpleAuth\ErrorHandler::error_string($e->getMessage()));
	Ufo::call('dialog_enable','<i class="fas fa-unlock"></i><span>Login</span>');
}
