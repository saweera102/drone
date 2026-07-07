<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "drone_system";

$conn = mysqli_connect(
    $host,
    $user,
    $pass,
    $dbname
);

if (!$conn)
{
    die("❌ เชื่อมต่อฐานข้อมูลไม่สำเร็จ : " . mysqli_connect_error());
}

/* รองรับภาษาไทย */
mysqli_set_charset($conn, "utf8mb4");

/* ตั้ง Timezone ประเทศไทย */
date_default_timezone_set("Asia/Bangkok");

?>