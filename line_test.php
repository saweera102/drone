<?php

$token = "TOKENใหม่ของคุณ";
$userId = "U3f75eb41853a6f8b7ff050c51980512c";

$data = [
    "to" => $userId,
    "messages" => [
        [
            "type" => "text",
            "text" => "ทดสอบ Drone System"
        ]
    ]
];

$ch = curl_init("https://api.line.me/v2/bot/message/push");

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer ".$token
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$result = curl_exec($ch);

echo "<pre>";
print_r($result);
echo "</pre>";