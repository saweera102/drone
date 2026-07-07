<?php

function sendLineMessage($message)
{
    $token = "PI6IeR+4DXi88CXq8SN7Jt+jWeSb6za/0RnpnubkZjI5nWvrjGqHKuirelyaqSckS7cQ5ct42akIO0M0iK4zLSNa8NakoRnz/bfEWvFkr2axQMTz3zV1XM1dB3J4tPUFtEnwatYDlz3kbNlAb6RsSgdB04t89/1O/w1cDnyilFU=";

    $userId = "U3f75eb41853a6f8b7ff050c51980512c";

    $data = [
        "to" => $userId,
        "messages" => [
            [
                "type" => "text",
                "text" => $message
            ]
        ]
    ];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://api.line.me/v2/bot/message/push");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer ".$token
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $result = curl_exec($ch);

    curl_close($ch);

    return $result;
}
?>