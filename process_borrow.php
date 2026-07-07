<?php
include("config.php");

// ใส่ Access Token และ User ID ของคุณที่ได้มาจากหน้า LINE Messaging API
$accessToken = 'J55NFKsOuR3rtWlG0k02qa5Lt1zubKrvWheYelttirMTqlA4eSudse+rBNj7dzeiS7cQ5ct42akIO0M0iK4zLSNa8NakoRnz/bfEWvFkr2Zjacd+f25/rfmNPI3CBDUnBUXzbTjNm3hbLG6x+IBleAdB04t89/1O/w1cDnyilFU='; 
$userId = 'U3f75eb41853a6f8b7ff050c51980512c'; 

if(isset($_POST['submit_borrow'])) {
    $id = intval($_POST['b_drone_id']);
    $name = mysqli_real_escape_string($conn, $_POST['borrower_name']);
    $task = mysqli_real_escape_string($conn, $_POST['task']);

    // อัปเดตสถานะในฐานข้อมูล
    mysqli_query($conn, "UPDATE drones SET status = 'borrowed' WHERE id = $id");
    mysqli_query($conn, "INSERT INTO logs (drone_id, borrower_name, task, action, action_date) VALUES ($id, '$name', '$task', 'borrow', NOW())");

    // ส่งข้อความแจ้งเตือนผ่าน Messaging API
    $msg = "🚁 ยืมโดรนสำเร็จ!\nผู้ยืม: $name\nภารกิจ: $task";
    $ch = curl_init('https://api.line.me/v2/bot/message/push');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['to' => $userId, 'messages' => [['type' => 'text', 'text' => $msg]]]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Authorization: Bearer ' . $accessToken]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);

    echo "<script>alert('ยืมสำเร็จ!'); window.location='dashboard.php?type_id=".$_GET['type_id']."';</script>";
}
?>