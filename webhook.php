<?php
$input = file_get_contents("php://input");
$events = json_decode($input, true);

foreach ($events["events"] as $event) {

    if ($event["type"] == "message") {
        $userId = $event["source"]["userId"];
        $text = $event["message"]["text"];

        // ตัวอย่างตอบกลับ
        replyMessage($event["replyToken"], "คุณพิมพ์ว่า: " . $text);
    }
}

function replyMessage($replyToken, $text) {

    $url = "https://api.line.me/v2/bot/message/reply";

    $data = [
        "replyToken" => $replyToken,
        "messages" => [
            ["type" => "text", "text" => $text]
        ]
    ];

    $headers = [
        "Content-Type: application/json",
        "Authorization: Bearer " . LINE_CHANNEL_ACCESS_TOKEN
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    curl_exec($ch);
    curl_close($ch);
}
?>