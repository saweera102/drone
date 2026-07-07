<?php
session_start();

$client_id = "2010532627";

$redirect_uri =
"https://unengaged-owl-dexterous.ngrok-free.dev/drone-system/callback.php";

$state = md5(uniqid());

$_SESSION['state']=$state;

$url =
"https://access.line.me/oauth2/v2.1/authorize?"
."response_type=code"
."&client_id=".$client_id
."&redirect_uri=".urlencode($redirect_uri)
."&state=".$state
."&scope=profile";

header("Location:".$url);
exit();