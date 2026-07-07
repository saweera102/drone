<?php
include("config.php");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>ประวัติการยืมโดรน</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-4">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">
<h3 class="mb-0">📜 ประวัติการยืม-คืนโดรน</h3>
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">
<tr>
<th>วันที่ยืม</th>
<th>วันที่คืน</th>
<th>ชื่อเครื่อง</th>
<th>รหัสเครื่อง</th>
<th>ผู้ยืม</th>
<th>เบอร์โทร</th>
<th>หน่วยงาน</th>
<th>ภารกิจ</th>
<th>สถานะ</th>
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

WHERE l.action='borrow'

ORDER BY l.id DESC

";

$q = mysqli_query($conn,$sql);

if(mysqli_num_rows($q)>0)
{
    while($row=mysqli_fetch_assoc($q))
    {
?>

<tr>

<td>
<?php echo date("d/m/Y H:i",strtotime($row['action_date'])); ?>
</td>

<td>
<?php
if(!empty($row['return_date']))
{
    echo date("d/m/Y H:i",strtotime($row['return_date']));
}
else
{
    echo "-";
}
?>
</td>

<td>
<?php echo htmlspecialchars($row['drone_name']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['drone_code']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['borrower_name']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['phone']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['department']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['mission']); ?>
</td>

<td>

<?php
if(empty($row['return_date']))
{
    echo '<span class="badge bg-danger">🔴 กำลังยืม</span>';
}
else
{
    echo '<span class="badge bg-success">🟢 คืนแล้ว</span>';
}
?>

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
ยังไม่มีประวัติการยืมโดรน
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