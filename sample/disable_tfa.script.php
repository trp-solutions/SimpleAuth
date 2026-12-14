<?php
/*
SimpleAuth is licensed under the Apache License 2.0 license
https://github.com/trp-solutions/simple-auth/blob/main/LICENSE
*/
declare(strict_types=1);
require_once('include.php');

\TRP\SimpleAuth\TfaService::delete_tfa(new \TRP\SimpleAuth\Management(\TRP\SimpleAuth\Session::user_id()));
header('location:.');
