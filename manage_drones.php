<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

$msg = "";
$msg_class = "";

// ==================== [ ส่วนจัดการข้อมูล (POST Actions) ] ====================

// 1. เพิ่มชนิด/รุ่นโดรน + อัปโหลดรูปภาพ
if (isset($_POST['add_drone_type'])) {
    $category_id = intval($_POST['category_id']);
    $type_name = mysqli_real_escape_string($conn, $_POST['type_name']);
    $type_image = "default_type.png";

    if (isset($_FILES['type_image']) && $_FILES['type_image']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["type_image"]["name"], PATHINFO_EXTENSION);
        $new_file_name = "type_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $new_file_name;

        $allowed_types = array("jpg", "jpeg", "png", "gif");
        if (in_array(strtolower($file_extension), $allowed_types)) {
            if (move_uploaded_file($_FILES["type_image"]["tmp_name"], $target_file)) {
                $type_image = $new_file_name;
            }
        }
    }

    $sql = "INSERT INTO drone_types (category_id, type_name, type_image) VALUES ($category_id, '$type_name', '$type_image')";
    if (mysqli_query($conn, $sql)) {
        $msg = "🎉 เพิ่มชนิดโดรนและบันทึกรูปภาพสำเร็จ!";
        $msg_class = "alert-success";
    } else {
        $msg = "❌ เกิดข้อผิดพลาด: " . mysqli_error($conn);
        $msg_class = "alert-danger";
    }
}

// 2. เพิ่มรหัสเครื่องโดรนรายตัว
if (isset($_POST['add_drone_code'])) {
    $type_id = intval($_POST['type_id']);
    $drone_code = mysqli_real_escape_string($conn, $_POST['drone_code']);

    $check = mysqli_query($conn, "SELECT id FROM drones WHERE drone_code = '$drone_code'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "❌ รหัสโดรนนี้มีอยู่ในระบบแล้ว";
        $msg_class = "alert-danger";
    } else {
        $sql = "INSERT INTO drones (type_id, drone_code, status) VALUES ($type_id, '$drone_code', 'available')";
        if (mysqli_query($conn, $sql)) {
            $msg = "🎉 เพิ่มรหัสเครื่องโดรนเรียบร้อย!";
            $msg_class = "alert-success";
        }
    }
}

// 3. ลบรหัสเครื่องโดรน
if (isset($_GET['delete_drone_id'])) {
    $delete_id = intval($_GET['delete_drone_id']);
    if(mysqli_query($conn, "DELETE FROM drones WHERE id = $delete_id")) {
        echo "<script>alert('🗑️ ลบรหัสเครื่องเรียบร้อย'); window.location='manage_drones.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการโดรน - Drone Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .sidebar { min-height: 100vh; box-shadow: 2px 0 5px rgba(0,0,0,0.05); }
        .nav-link { color: #333; transition: all 0.2s; border-radius: 5px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background-color: #0d6efd; color: white !important; }
        .nav-link i { margin-right: 10px; }
        .drone-thumb { width: 60px; height: 45px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 col-lg-2 p-3 bg-white sidebar">
            <div class="d-flex align-items-center mb-4 text-decoration-none text-dark">
                <span class="fs-4 fw-bold">🚁 DroneSystem</span>
            </div>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="manage_drones.php" class="nav-link active"><i class="bi bi-airplane"></i> จัดการโดรน</a></li>
                <li><a href="borrow.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> ยืมโดรน</a></li>
                <li><a href="return.php" class="nav-link"><i class="bi bi-box-arrow-in-left"></i> คืนโดรน</a></li>
                <li><a href="history.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> ประวัติการยืม</a></li>
            </ul>
            <hr class="mt-5">
            <a href="logout.php" class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-box-arrow-left"></i> ออกจากระบบ</a>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="mb-4">⚙️ หน้าควบคุมและจัดการโดรนทั้งหมด</h2>

            <?php if(!empty($msg)): ?>
                <div class="alert <?php echo $msg_class; ?> alert-dismissible fade show"><?php echo $msg; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="d-flex gap-2 mb-4">
                <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#formType"><i class="bi bi-plus-circle"></i> 📸 เพิ่มชนิดโดรน + อัปโหลดรูป</button>
                <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formCode"><i class="bi bi-plus-square"></i> 🔢 เพิ่มรหัสเครื่องโดรน</button>
            </div>

            <div class="collapse mb-4" id="formType">
                <div class="card border-success shadow-sm">
                    <div class="card-header bg-success text-white">📸 ฟอร์มเพิ่มชนิด/รุ่นโดรน และอัปโหลดรูปภาพ</div>
                    <div class="card-body">
                        <form action="manage_drones.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">เลือกหมวดหมู่หลัก</label>
                                    <select name="category_id" class="form-select" required>
                                        <?php 
                                        $cats = mysqli_query($conn, "SELECT * FROM drone_categories");
                                        while($c = mysqli_fetch_assoc($cats)) { echo "<option value='{$c['id']}'>{$c['category_name']}</option>"; }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">ชื่อชนิด/รุ่นโดรน</label>
                                    <input type="text" name="type_name" class="form-control" placeholder="เช่น DJI Mavic 3 Pro" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">ถ่ายภาพ / เลือกรูปภาพชนิดโดรน</label>
                                    <input type="file" name="type_image" class="form-control" accept="image/*" required>
                                </div>
                            </div>
                            <button type="submit" name="add_drone_type" class="btn btn-success w-100">💾 บันทึกชนิดโดรนใหม่</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="collapse mb-4" id="formCode">
                <div class="card border-primary shadow-sm">
                    <div class="card-header bg-primary text-white">🔢 ฟอร์มเพิ่มรหัสเครื่องโดรนรายตัว</div>
                    <div class="card-body">
                        <form action="manage_drones.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">เลือกชนิด/รุ่นของโดรน</label>
                                    <select name="type_id" class="form-select" required>
                                        <?php 
                                        $types = mysqli_query($conn, "SELECT * FROM drone_types");
                                        while($t = mysqli_fetch_assoc($types)) { echo "<option value='{$t['id']}'>{$t['type_name']}</option>"; }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ระบุรหัสเครื่อง (Drone Code)</label>
                                    <input type="text" name="drone_code" class="form-control" placeholder="เช่น MVC-003" required>
                                </div>
                            </div>
                            <button type="submit" name="add_drone_code" class="btn btn-primary w-100">💾 บันทึกรหัสเครื่อง</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-list-stars"></i> รายการควบคุมสถานะเครื่องโดรนและการยืม-คืน</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>รูปภาพชนิด</th>
                                    <th>ชนิด/รุ่นโดรน</th>
                                    <th>รหัสเครื่อง</th>
                                    <th>สถานะปัจจุบัน</th>
                                    <th class="text-center" style="width: 280px;">การจัดการ / ยืม-คืน</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_list = "SELECT d.id AS drone_id, d.drone_code, d.status, t.type_name, t.type_image 
                                             FROM drones d
                                             JOIN drone_types t ON d.type_id = t.id
                                             ORDER BY d.id DESC";
                                $result_list = mysqli_query($conn, $sql_list);
                                while($row = mysqli_fetch_assoc($result_list)){
                                    $img_path = "uploads/" . (!empty($row['type_image']) ? $row['type_image'] : 'default_type.png');
                                ?>
                                <tr>
                                    <td><img src="<?php echo $img_path; ?>" onerror="this.src='https://placehold.co/60x45?text=No+Img'" class="drone-thumb"></td>
                                    <td><?php echo htmlspecialchars($row['type_name']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['drone_code']); ?></strong></td>
                                    <td>
                                        <?php echo ($row['status'] == 'available') ? '<span class="badge bg-success">🟢 ว่างพร้อมใช้งาน</span>' : '<span class="badge bg-danger">🔴 ถูกยืมอยู่</span>'; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($row['status'] == 'available'): ?>
                                            <a href="borrow.php?id=<?php echo $row['drone_id']; ?>" class="btn btn-sm btn-outline-success me-1">
                                                <i class="bi bi-box-arrow-right"></i> ยืมเครื่องนี้
                                            </a>
                                        <?php else: ?>
                                            <a href="return.php?id=<?php echo $row['drone_id']; ?>" class="btn btn-sm btn-outline-warning me-1">
                                                <i class="bi bi-box-arrow-in-left"></i> คืนเครื่องนี้
                                            </a>
                                        <?php endif; ?>

                                        <a href="manage_drones.php?delete_drone_id=<?php echo $row['drone_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('คุณแน่ใจใช่ไหมว่าต้องการลบรหัสเครื่องนี้ออก?')">
                                            <i class="bi bi-trash"></i> ลบ
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> 
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>