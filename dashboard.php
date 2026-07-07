<?php
include("config.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* =========================================================
   FUNCTION : ส่งข้อความผ่าน LINE OA (Messaging API)
========================================================= */
function sendLineMessage($message) {
    $access_token = 'PI6IeR+4DXi88CXq8SN7Jt+jWeSb6za/0RnpnubkZjI5nWvrjGqHKuirelyaqSckS7cQ5ct42akIO0M0iK4zLSNa8NakoRnz/bfEWvFkr2axQMTz3zV1XM1dB3J4tPUFtEnwatYDlz3kbNlAb6RsSgdB04t89/1O/w1cDnyilFU=';
    $target_id = 'U3f75eb41853a6f8b7ff050c51980512c';

    $data = [
        'to' => $target_id,
        'messages' => [['type' => 'text', 'text' => $message]]
    ];

    $ch = curl_init('https://api.line.me/v2/bot/message/push');
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $access_token
    ]);
    
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}

/* ---------- Dashboard ---------- */
$total_drone = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM drones"))['total'];
$available_drone = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM drones WHERE status='available'"))['total'];
$borrowed_drone = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM drones WHERE status='borrowed'"))['total'];
$today_borrow = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM logs WHERE action='borrow' AND DATE(action_date)=CURDATE()"))['total'];
$borrow_month = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM logs WHERE action='borrow' AND MONTH(action_date)=MONTH(NOW()) AND YEAR(action_date)=YEAR(NOW())"))['total'];

$msg="";
$msg_class="";
$selected_type = isset($_GET['type_id']) ? intval($_GET['type_id']) : 0;

if(!file_exists("uploads")){ mkdir("uploads",0777,true); }

/* =========================================================
   ACTION : เพิ่มรุ่นโดรน
========================================================= */
if(isset($_POST['add_drone_type'])){
    $type_name = mysqli_real_escape_string($conn, $_POST['type_name']);
    $type_image = "default_type.png";
    if(isset($_FILES['type_image']) && $_FILES['type_image']['error']==0){
        $ext = strtolower(pathinfo($_FILES['type_image']['name'], PATHINFO_EXTENSION));
        $allow = ["jpg","jpeg","png","gif","webp"];
        if(in_array($ext,$allow)){
            $type_image = "type_".time().".".$ext;
            move_uploaded_file($_FILES['type_image']['tmp_name'], "uploads/".$type_image);
        }
    }
    mysqli_query($conn, "INSERT INTO drone_types (category_id, type_name, type_image) VALUES (1, '$type_name', '$type_image')");
    $msg="✅ เพิ่มรุ่นโดรนสำเร็จ";
    $msg_class="alert-success";
}

/* =========================================================
   ACTION : เพิ่มเครื่องโดรน
========================================================= */
if(isset($_POST['add_drone_code'])){
    $type_id = intval($_POST['current_type_id']);
    $drone_name = mysqli_real_escape_string($conn, $_POST['drone_name']);
    $drone_code = mysqli_real_escape_string($conn, $_POST['drone_code']);
    
    $check = mysqli_query($conn, "SELECT id FROM drones WHERE drone_code='$drone_code'");
    if(mysqli_num_rows($check)>0){
        $msg="❌ รหัสโดรนนี้มีอยู่แล้ว";
        $msg_class="alert-danger";
    }else{
        mysqli_query($conn, "INSERT INTO drones (type_id, drone_name, drone_code, status) VALUES ('$type_id', '$drone_name', '$drone_code', 'available')");
        sendLineMessage("🚁 เพิ่มโดรนใหม่: $drone_name (Code: $drone_code) สำเร็จ");
        $msg="✅ เพิ่มเครื่องโดรนสำเร็จ";
        $msg_class="alert-success";
    }
}

/* =========================================================
   ACTION : แก้ไขเครื่องโดรน
========================================================= */
if(isset($_POST['update_drone_single'])){
    $id = intval($_POST['edit_drone_id']);
    $drone_name = mysqli_real_escape_string($conn, $_POST['edit_drone_name']);
    $drone_code = mysqli_real_escape_string($conn, $_POST['edit_drone_code']);
    
    mysqli_query($conn, "UPDATE drones SET drone_name='$drone_name', drone_code='$drone_code' WHERE id='$id'");
    sendLineMessage("✏️ แก้ไขข้อมูลโดรน: $drone_name (Code: $drone_code)");
    $msg="✅ แก้ไขข้อมูลสำเร็จ";
    $msg_class="alert-success";
}

// ... (โค้ดส่วนที่เหลือของ HTML และ Dashboard ยังคงเหมือนเดิมครับ)
?>
<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>DroneSystem Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="style.css">

<body>

<div class="container-fluid">

<div class="row">

    <div class="col-lg-2 col-md-3 sidebar p-3">

        <h3 class="text-white text-center mb-4">

            🚁 DroneSystem

        </h3>

        <hr class="text-secondary">

        <ul class="nav flex-column">

            <li class="nav-item mb-2">

                <a href="dashboard.php"

                class="nav-link active">

                    <i class="bi bi-speedometer2"></i>

                    Dashboard

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="manage_drones.php"

                class="nav-link">

                    <i class="bi bi-airplane"></i>

                    จัดการโดรน

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="borrow.php"

                class="nav-link">

                    <i class="bi bi-box-arrow-right"></i>

                    ยืมโดรน

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="return.php"

                class="nav-link">

                    <i class="bi bi-box-arrow-left"></i>

                    คืนโดรน

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="history.php"

                class="nav-link">

                    <i class="bi bi-clock-history"></i>

                    ประวัติ

                </a>

            </li>

        </ul>

    </div>

    <div class="col-lg-10 col-md-9">

        <div class="bg-white shadow-sm p-3 mb-4">

            <div class="d-flex

                        justify-content-between

                        align-items-center">

                <div>

                    <h3 class="fw-bold mb-0">

                        Dashboard

                    </h3>

                    <small class="text-muted">

                        ระบบบริหารจัดการโดรน

                    </small>

                </div>

                <div class="text-end">

                    <div class="fw-bold">

                        <?= $_SESSION['display_name']; ?>

                    </div>

                    <small class="text-muted">

                        Login ด้วย LINE

                    </small>

                </div>

            </div>

        </div>
        <?php

if($msg!=""){

?>

<div class="alert <?= $msg_class ?>">

    <?= $msg ?>

</div>

<?php

}

?>

<div class="row g-4">

    <div class="col-lg-3">

        <div class="card stat-card bg-primary shadow">

            <div class="card-body">

                <h6>

                    🚁 โดรนทั้งหมด

                </h6>

                <div class="stat-number">

                    <?= $total_drone ?>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card stat-card bg-success shadow">

            <div class="card-body">

                <h6>

                    🟢 พร้อมใช้งาน

                </h6>

                <div class="stat-number">

                    <?= $available_drone ?>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card stat-card bg-danger shadow">

            <div class="card-body">

                <h6>

                    🔴 กำลังยืม

                </h6>

                <div class="stat-number">

                    <?= $borrowed_drone ?>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card stat-card bg-dark shadow">

            <div class="card-body">

                <h6>

                    📅 ยืมวันนี้

                </h6>

                <div class="stat-number">

                    <?= $today_borrow ?>

                </div>

            </div>

        </div>

    </div>

</div>
<div class="row mt-4">

    <div class="col-lg-8 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    📊 สถิติการใช้งานโดรน

                </h5>

            </div>

            <div class="card-body">

                <canvas id="droneChart"
                height="110"></canvas>

            </div>

        </div>

    </div>

    <div class="col-lg-4 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    📌 สรุปเดือนนี้

                </h5>

            </div>

            <div class="card-body">

                <h2 class="text-primary">

                    <?= $borrow_month ?>

                </h2>

                <p class="text-muted">

                    ครั้งที่มีการยืมโดรน

                </p>

                <hr>

                <h5>

                    🚁 จำนวนโดรนทั้งหมด

                </h5>

                <h3>

                    <?= $total_drone ?>

                </h3>

            </div>

        </div>

    </div>

</div>
<?php

if($selected_type==0){

?>

<div class="d-flex

justify-content-between

align-items-center

mt-4

mb-3">

    <div>

        <h3 class="fw-bold">

            🚁 รุ่นโดรนทั้งหมด

        </h3>

        <small class="text-muted">

            เลือกรุ่นเพื่อเข้าไปจัดการเครื่อง

        </small>

    </div>

    <button

    class="btn btn-success"

    data-bs-toggle="collapse"

    data-bs-target="#collapseAddType">

        <i class="bi bi-plus-circle"></i>

        เพิ่มรุ่นโดรน

    </button>

</div>
<div

class="collapse"

id="collapseAddType">

<div class="card shadow mb-4">

<div class="card-body">

<form

method="POST"

enctype="multipart/form-data">

<div class="row">

<div class="col-md-5">

<label>

ชื่อรุ่น

</label>

<input

type="text"

name="type_name"

class="form-control"

required>

</div>

<div class="col-md-5">

<label>

รูปภาพ

</label>

<input

type="file"

name="type_image"

class="form-control"

required>

</div>

<div class="col-md-2 d-grid">

<label>

&nbsp;

</label>

<button

class="btn btn-success"

name="add_drone_type">

บันทึก

</button>

</div>

</div>

</form>

</div>

</div>

</div>

<div class="row">

<?php

$type=mysqli_query(

$conn,

"SELECT *

FROM drone_types

ORDER BY id DESC"

);

while(

$t=mysqli_fetch_assoc($type)

){

$count=mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT COUNT(*) total

FROM drones

WHERE type_id=".$t['id']

)

);

?>

<div class="col-lg-4 mb-4">

<div

class="card drone-card shadow h-100">

<img

src="uploads/<?= $t['type_image']?>"

class="card-img-top"

style="height:220px;

object-fit:cover;">

<div class="card-body">

<h4>

<?= $t['type_name'];?>

</h4>

<p>

จำนวน

<b>

<?= $count['total'];?>

</b>

เครื่อง

</p>

<a

href="dashboard.php?type_id=<?=$t['id']?>"

class="btn btn-primary w-100">

จัดการรุ่นนี้

</a>

</div>

</div>

</div>

<?php

}

?>

</div>

<?php } else{

$type_info=mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT *
        FROM drone_types
        WHERE id='$selected_type'"
    )
);

?>
<div class="d-flex

justify-content-between

align-items-center

mt-4

mb-3">

<div>

<h3 class="fw-bold">

🚁 <?= $type_info['type_name']; ?>

</h3>

<small class="text-muted">

จัดการเครื่องโดรนแต่ละลำ

</small>

</div>

<button

class="btn btn-primary"

data-bs-toggle="collapse"

data-bs-target="#addDrone">

<i class="bi bi-plus-circle"></i>

เพิ่มเครื่องโดรน

</button>

</div>
<div

class="collapse"

id="addDrone">

<div class="card shadow mb-4">

<div class="card-body">

<form method="POST">

<input

type="hidden"

name="current_type_id"

value="<?= $selected_type ?>">

<div class="row">

<div class="col-md-5">

<label>

ชื่อเครื่อง

</label>

<input

type="text"

name="drone_name"

class="form-control"

required>

</div>

<div class="col-md-5">

<label>

Drone Code

</label>

<input

type="text"

name="drone_code"

class="form-control"

required>

</div>

<div class="col-md-2 d-grid">

<label>

&nbsp;

</label>

<button

class="btn btn-success"

name="add_drone_code">

บันทึก

</button>

</div>

</div>

</form>

</div>

</div>

</div>

<div class="row">

<?php

$list=mysqli_query(

$conn,

"SELECT *

FROM drones

WHERE type_id='$selected_type'

ORDER BY id ASC"

);

while(

$d=mysqli_fetch_assoc($list)

){

$statusColor=

$d['status']=="available"

?

"success"

:

"danger";

$statusText=

$d['status']=="available"

?

"พร้อมใช้งาน"

:

"กำลังถูกยืม";

?>
<div class="col-lg-4 mb-4">

<div class="card shadow border-0 h-100">

<div class="card-body">

<h5 class="fw-bold">

<?= $d['drone_name'];?>

</h5>

<p class="mb-2">

Drone Code

<br>

<b>

<?= $d['drone_code'];?>

</b>

</p>

<span

class="badge bg-<?= $statusColor ?>">

<?= $statusText ?>

</span>

<hr>
<div class="d-grid gap-2">

<?php

if(

$d['status']=="available"

){

?>

<a

href="borrow.php?drone_id=<?= $d['id'];?>"

class="btn btn-success">

<i class="bi bi-box-arrow-right"></i>

ยืมโดรน

</a>

<?php

}else{

?>

<a

href="return.php?id=<?= $d['id'];?>"

class="btn btn-danger">

<i class="bi bi-box-arrow-left"></i>

คืนโดรน

</a>

<?php

}

?>

<button

class="btn btn-warning"

data-bs-toggle="modal"

data-bs-target="#edit<?= $d['id']?>">

<i class="bi bi-pencil-square"></i>

แก้ไข

</button>

<a

href="dashboard.php?delete_drone_id=<?= $d['id']?>&return_type_id=<?= $selected_type?>"

class="btn btn-outline-danger"

onclick="return confirm('ยืนยันการลบ?')">

<i class="bi bi-trash"></i>

ลบ

</a>

</div>

</div>

</div>

</div>

<div

class="modal fade"

id="edit<?= $d['id']?>"

tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header bg-warning">

<h5 class="modal-title">

แก้ไขข้อมูลเครื่องโดรน

</h5>

<button

type="button"

class="btn-close"

data-bs-dismiss="modal">

</button>

</div>

<form method="POST">

<div class="modal-body">

<input

type="hidden"

name="edit_drone_id"

value="<?= $d['id']?>">

<input

type="hidden"

name="current_type_id"

value="<?= $selected_type?>">

<div class="mb-3">

<label>

ชื่อเครื่อง

</label>

<input

type="text"

class="form-control"

name="edit_drone_name"

value="<?= $d['drone_name']?>"

required>

</div>

<div class="mb-3">

<label>

Drone Code

</label>

<input

type="text"

class="form-control"

name="edit_drone_code"

value="<?= $d['drone_code']?>"

required>

</div>

</div>

<div class="modal-footer">

<button

class="btn btn-warning"

name="update_drone_single">

💾 บันทึก

</button>

</div>

</form>

</div>

</div>

</div>
<?php

}

?>

</div>

<div class="mt-4">

<a

href="dashboard.php"

class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

กลับหน้าหลัก

</a>

</div>

<?php

}

?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx=document.getElementById("droneChart");

if(ctx){

new Chart(ctx,{

type:"bar",

data:{

labels:[

"ทั้งหมด",

"พร้อมใช้งาน",

"กำลังยืม",

"ยืมวันนี้",

"เดือนนี้"

],

datasets:[{

label:"Drone",

data:[

<?= $total_drone ?>,

<?= $available_drone ?>,

<?= $borrowed_drone ?>,

<?= $today_borrow ?>,

<?= $borrow_month ?>

],

backgroundColor:[

"#0d6efd",

"#198754",

"#dc3545",

"#212529",

"#fd7e14"

],

borderRadius:10

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

},

scales:{

y:{

beginAtZero:true

}

}

}

});

}

</script>
</body>

</html>