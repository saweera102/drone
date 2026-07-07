<?php
session_start();

require_once "line_config.php";

$state = bin2hex(random_bytes(16));
$_SESSION['line_state'] = $state;

$url = "https://access.line.me/oauth2/v2.1/authorize?"
    ."response_type=code"
    ."&client_id=".LINE_CLIENT_ID
    ."&redirect_uri=".urlencode(LINE_CALLBACK_URL)
    ."&state=".$state
    ."&scope=profile%20openid";

header("Location: ".$url);
exit();