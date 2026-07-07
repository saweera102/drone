<?php

session_start();
include("config.php");
include("line_api.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$msg = "";

if(isset($_POST['submit_borrow']))
{
    $drone_id = intval($_POST['drone_id']);

    $borrower_name = mysqli_real_escape_string(
        $conn,
        $_POST['borrower_name']
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    $department = mysqli_real_escape_string(
        $conn,
        $_POST['department']
    );

    $mission = mysqli_real_escape_string(
        $conn,
        $_POST['mission']
    );

    $check = mysqli_query(
        $conn,
        "SELECT *
         FROM drones
         WHERE id='$drone_id'
         AND status='available'"
    );

    if(mysqli_num_rows($check) > 0)
    {
        mysqli_query(
            $conn,
            "UPDATE drones
             SET status='borrowed'
             WHERE id='$drone_id'"
        );

        mysqli_query(
            $conn,
            "INSERT INTO logs
            (
                drone_id,
                borrower_name,
                phone,
                department,
                mission,
                action,
                action_date
            )
            VALUES
            (
                '$drone_id',
                '$borrower_name',
                '$phone',
                '$department',
                '$mission',
                'borrow',
                NOW()
            )"
        );

        $drone_info = mysqli_query(
            $conn,
            "SELECT *
             FROM drones
             WHERE id='$drone_id'"
        );

        $drone_info = mysqli_fetch_assoc($drone_info);

        $message =
        "🚁 มีการยืมโดรน\n\n".
        "🛩️ ชื่อเครื่อง : ".$drone_info['drone_name']."\n".
        "🔖 รหัสเครื่อง : ".$drone_info['drone_code']."\n\n".
        "👤 ผู้ยืม : ".$borrower_name."\n".
        "📞 เบอร์โทร : ".$phone."\n".
        "🏢 หน่วยงาน : ".$department."\n".
        "🎯 ภารกิจ : ".$mission."\n\n".
        "🕒 ".date("d/m/Y H:i");

        sendLineMessage($message);

        echo "
        <script>
        alert('🎉 บันทึกการยืมโดรนสำเร็จ');
        window.location='dashboard.php';
        </script>
        ";
        exit();
    }
    else
    {
        $msg = '❌ โดรนลำนี้ถูกยืมไปแล้ว';
    }
}

$drone_id = isset($_GET['drone_id'])
? intval($_GET['drone_id'])
: 0;

$drone = mysqli_query(
    $conn,
    "SELECT *
     FROM drones
     WHERE id='$drone_id'"
);

$drone = mysqli_fetch_assoc($drone);

?>

<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>ยืมโดรน</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h3 class="mb-0">
🚁 ฟอร์มยืมโดรน
</h3>

</div>

<div class="card-body">

<?php if($msg!=""){ ?>

<div class="alert alert-danger">
<?php echo $msg; ?>
</div>

<?php } ?>

<?php if($drone){ ?>

<div class="alert alert-info">

<h5>
🛩️ ชื่อเครื่อง :
<?php echo htmlspecialchars($drone['drone_name']); ?>
</h5>

<p class="mb-0">
🔖 รหัส :
<?php echo htmlspecialchars($drone['drone_code']); ?>
</p>

</div>

<form method="POST">

<input
type="hidden"
name="drone_id"
value="<?php echo $drone['id']; ?>"
>

<div class="mb-3">

<label class="form-label fw-bold">
👤 ชื่อ-นามสกุลผู้ยืม
</label>

<input
type="text"
name="borrower_name"
class="form-control"
required
>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
📞 เบอร์โทรศัพท์
</label>

<input
type="tel"
name="phone"
class="form-control"
pattern="[0-9]{10}"
maxlength="10"
required
>

<small class="text-muted">
กรอกเบอร์ 10 หลัก เช่น 0812345678
</small>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
🏢 หน่วยงาน
</label>

<input
type="text"
name="department"
class="form-control"
required
>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
🎯 ภารกิจ
</label>

<textarea
name="mission"
class="form-control"
rows="4"
required
></textarea>

</div>

<button
type="submit"
name="submit_borrow"
class="btn btn-success btn-lg w-100"
>
🚀 ยืนยันการยืมโดรน
</button>

</form>

<div class="mt-3">
<a href="dashboard.php" class="btn btn-secondary">
⬅ กลับ Dashboard
</a>
</div>

<?php } else { ?>

<div class="alert alert-danger">
❌ ไม่พบข้อมูลโดรน
</div>

<a href="dashboard.php"
class="btn btn-primary">
กลับ Dashboard
</a>

<?php } ?>

</div>

</div>

</div>

</div>

</div>

</body>
</html>