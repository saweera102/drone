<?php
session_start();
include("config.php");

/* ==========================
   LINE Login
========================== */

$client_id = "2010532627";
$client_secret = "3103bede9710868071da13c44aba3bbb";
$redirect_uri = "https://unengaged-owl-dexterous.ngrok-free.dev/drone-system/callback.php";

/* ==========================
   ตรวจสอบ code
========================== */

if (!isset($_GET['code'])) {
    die("ไม่พบ Authorization Code");
}

$code = $_GET['code'];

/* ==========================
   ขอ Access Token
========================== */

$post = array(
    "grant_type" => "authorization_code",
    "code" => $code,
    "redirect_uri" => $redirect_uri,
    "client_id" => $client_id,
    "client_secret" => $client_secret
);

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api.line.me/oauth2/v2.1/token");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);

if (curl_errno($ch)) {
    die("CURL Error : " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($result, true);

if (!isset($data['access_token'])) {
    echo "<pre>";
    print_r($data);
    exit();
}

$access_token = $data['access_token'];

/* ==========================
   ดึงข้อมูลโปรไฟล์
========================== */

$headers = array(
    "Authorization: Bearer ".$access_token
);

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api.line.me/v2/profile");
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$profile = curl_exec($ch);

if (curl_errno($ch)) {
    die("CURL Error : ".curl_error($ch));
}

curl_close($ch);

$user = json_decode($profile, true);

if (!isset($user['userId'])) {
    echo "<pre>";
    print_r($user);
    exit();
}

/* ==========================
   รับค่าจาก LINE
========================== */

$line_user_id = mysqli_real_escape_string($conn,$user['userId']);
$display_name = mysqli_real_escape_string($conn,$user['displayName']);
$picture_url = mysqli_real_escape_string($conn,$user['pictureUrl']);

/* ==========================
   ตรวจสอบว่ามีผู้ใช้อยู่หรือยัง
========================== */

$check = mysqli_query($conn,
"SELECT id
FROM users
WHERE line_user_id='$line_user_id'");

if (!$check) {
    die("SELECT ERROR : ".mysqli_error($conn));
}

/* ==========================
   เพิ่มสมาชิกใหม่
========================== */

if(mysqli_num_rows($check)==0){

$sql = "
INSERT INTO users
(
line_user_id,
display_name,
picture_url
)

VALUES
(
'$line_user_id',
'$display_name',
'$picture_url'
)
";

if(!mysqli_query($conn,$sql)){
    die("INSERT ERROR : ".mysqli_error($conn));
}

}

/* ==========================
   Login Session
========================== */

$_SESSION['user_id'] = $line_user_id;
$_SESSION['display_name'] = $display_name;
$_SESSION['picture_url'] = $picture_url;

/* ==========================
   ไปหน้า Dashboard
========================== */

header("Location: dashboard.php");
exit();

?>