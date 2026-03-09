<?php
include '../auth/check_login.php'; 
include '../config/db.php';

$id = intval($_GET['id']);
$row = $conn->query("SELECT * FROM files WHERE id=$id")->fetch_assoc();

// แยกชื่อและนามสกุลไฟล์
$originalFilename = $row['filename'];
$ext = pathinfo($originalFilename, PATHINFO_EXTENSION);
$nameOnly = pathinfo($originalFilename, PATHINFO_FILENAME);

if ($_POST) {
  $fn = $conn->real_escape_string($_POST['first_name']);
  $ln = $conn->real_escape_string($_POST['last_name']);
  $newFileNameOnly = $conn->real_escape_string($_POST['filename_only']);
  $newFilename = $newFileNameOnly . '.' . $ext;

  if ($_FILES['file']['tmp_name']) {
    unlink('../uploads/' . $originalFilename);
    $uploadedName = time() . '_' . $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], '../uploads/' . $uploadedName);
    $conn->query("UPDATE files SET first_name='$fn', last_name='$ln', filename='$uploadedName' WHERE id=$id");
  } else {
    // เปลี่ยนเฉพาะชื่อไฟล์โดยไม่แก้นามสกุล
    rename("../uploads/$originalFilename", "../uploads/$newFilename");
    $conn->query("UPDATE files SET first_name='$fn', last_name='$ln', filename='$newFilename' WHERE id=$id");
  }

  header('Location: dashboard.php');
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>แก้ไขข้อมูลผู้ใช้งาน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <div class="card p-4">
    <h3 class="text-center text-warning mb-4">✏️ แก้ไขข้อมูลผู้ใช้งาน</h3>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>ชื่อ</label>
        <input name="first_name" class="form-control" required value="<?= htmlspecialchars($row['first_name']) ?>">
      </div>
      <div class="mb-3">
        <label>นามสกุล</label>
        <input name="last_name" class="form-control" required value="<?= htmlspecialchars($row['last_name']) ?>">
      </div>
      <div class="mb-3">
        <label>ชื่อไฟล์ (ห้ามใส่นามสกุล)</label>
        <input name="filename_only" class="form-control" required value="<?= htmlspecialchars($nameOnly) ?>">
        <small class="text-muted">นามสกุล: .<?= $ext ?> (ระบบจะต่อให้เอง)</small>
      </div>
      <div class="mb-3">
        <label>อัปโหลดไฟล์ใหม่ (ถ้ามี)</label>
        <input type="file" name="file" class="form-control">
      </div>
      <div class="d-flex justify-content-between">
        <button class="btn btn-primary">💾 อัปเดต</button>
        <a href="dashboard.php" class="btn btn-secondary">❌ ยกเลิก</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
