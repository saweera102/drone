<?php
include("config.php");

/* =========================
   คืนโดรน
========================= */
if(isset($_GET['id']))
{
    $drone_id = intval($_GET['id']);

    // ดึงข้อมูลผู้ยืมล่าสุด
    $sqlInfo = "
    SELECT
        l.*,
        d.drone_name,
        d.drone_code
    FROM logs l
    LEFT JOIN drones d
        ON l.drone_id=d.id
    WHERE l.drone_id='$drone_id'
    AND l.return_date IS NULL
    LIMIT 1
    ";

    $qInfo = mysqli_query($conn,$sqlInfo);

    if(mysqli_num_rows($qInfo)>0)
    {
        $info = mysqli_fetch_assoc($qInfo);

        // อัปเดตสถานะโดรน
        mysqli_query($conn,"
        UPDATE drones
        SET status='available'
        WHERE id='$drone_id'
        ");

        // บันทึกวันคืน
        mysqli_query($conn,"
        UPDATE logs
        SET return_date=NOW()
        WHERE drone_id='$drone_id'
        AND return_date IS NULL
        ");

        // ข้อความแจ้งเตือน LINE
        $message =
        "🔄 คืนโดรนสำเร็จ\n\n".
        "🚁 ชื่อเครื่อง : ".$info['drone_name']."\n".
        "🏷 รหัส : ".$info['drone_code']."\n\n".
        "👤 ผู้ยืม : ".$info['borrower_name']."\n".
        "📞 โทร : ".$info['phone']."\n".
        "🏢 หน่วยงาน : ".$info['department']."\n\n".
        "📅 วันที่คืน : ".date("d/m/Y H:i:s");

        $data = [
            "to" => "U3f75eb41853a6f8b7ff050c51980512c",
            "messages" => [
                [
                    "type" => "text",
                    "text" => $message
                ]
            ]
        ];

        $ch = curl_init();

        curl_setopt_array($ch,[
            CURLOPT_URL => "https://api.line.me/v2/bot/message/push",
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: Bearer g47g7yUQNdNmOyl2r/eFKUTHKM7fC1YV/uYbXeN+kfHJJlip0IviyyHTzR81Fr93S7cQ5ct42akIO0M0iK4zLSNa8NakoRnz/bfEWvFkr2bdvi+fYRx/cw9JQI76LZhZd+UL3gULXlWSxH/fgi7LYAdB04t89/1O/w1cDnyilFU="
            ],
            CURLOPT_POSTFIELDS => json_encode($data)
        ]);

        curl_exec($ch);
        curl_close($ch);

        echo "
        <script>
            alert('คืนโดรนสำเร็จ');
            window.location='return.php';
        </script>
        ";
        exit();
    }
}
?>

<!DOCTYPE html>

<html lang="th">
<head>
<meta charset="utf-8">
<title>คืนโดรน</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
.card{
    border:none;
    border-radius:20px;
}
.table th{
    white-space:nowrap;
}
</style>

</head>
<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-success text-white">
<h3 class="mb-0">🔄 คืนโดรน</h3>
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">
<tr>
<th>ชื่อโดรน</th>
<th>รหัส</th>
<th>ผู้ยืม</th>
<th>โทร</th>
<th>หน่วยงาน</th>
<th>ภารกิจ</th>
<th>วันที่ยืม</th>
<th>สถานะ</th>
<th>จัดการ</th>
</tr>
</thead>

<tbody>

<?php

$sql = "
SELECT
    l.*,
    d.drone_name,
    d.drone_code
FROM logs l
LEFT JOIN drones d
ON l.drone_id=d.id
WHERE
    l.return_date IS NULL
AND d.status='borrowed'
ORDER BY l.id DESC
";

$q = mysqli_query($conn,$sql);

if(mysqli_num_rows($q)>0)
{
    while($row=mysqli_fetch_assoc($q))
    {
?>

<tr>

<td><?php echo htmlspecialchars($row['drone_name']); ?></td>

<td><?php echo htmlspecialchars($row['drone_code']); ?></td>

<td><?php echo htmlspecialchars($row['borrower_name']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo htmlspecialchars($row['department']); ?></td>

<td><?php echo htmlspecialchars($row['mission']); ?></td>

<td>
<?php echo date("d/m/Y H:i",strtotime($row['action_date'])); ?>
</td>

<td>
<span class="badge bg-danger">
กำลังยืม
</span>
</td>

<td>

<a
href="return.php?id=<?php echo $row['drone_id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('ยืนยันการคืนโดรน ?');"

>

คืนโดรน </a>

</td>

</tr>

<?php
    }
}
else
{
?>

<tr>
<td colspan="9" class="text-center text-muted">
ไม่มีรายการที่กำลังยืม
</td>
</tr>

<?php
}
?>

</tbody>

</table>

</div>

<div class="mt-3">

<a href="dashboard.php" class="btn btn-secondary">
⬅ กลับ Dashboard
</a>

</div>

</div>

</div>

</div>

</body>
</html>
