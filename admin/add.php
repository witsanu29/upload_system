<?php
include '../auth/check_login.php'; 
include '../config/db.php';

if ($_POST) {
  $fn = $conn->real_escape_string($_POST['first_name']);
  $ln = $conn->real_escape_string($_POST['last_name']);
  $file = $_FILES['file'];
  $fname = time() . '_' . $file['name'];
  move_uploaded_file($file['tmp_name'], '../uploads/' . $fname);
  $conn->query("INSERT INTO files(first_name, last_name, filename) VALUES('$fn', '$ln', '$fname')");
  header('Location: dashboard.php');
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เพิ่มข้อมูลผู้ใช้</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    footer {
      font-size: 0.9rem;
      color: #666;
      margin-top: 20px;
      text-align: center;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4">
        <h3 class="text-center text-primary mb-4">📄 เพิ่มข้อมูลผู้ใช้งาน</h3>
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">ชื่อ</label>
            <input name="first_name" class="form-control" placeholder="กรอกชื่อ" required>
          </div>
          <div class="mb-3">
            <label class="form-label">นามสกุล</label>
            <input name="last_name" class="form-control" placeholder="กรอกนามสกุล" required>
          </div>
          <div class="mb-3">
            <label class="form-label">อัปโหลดไฟล์</label>
            <input type="file" name="file" class="form-control" required>
          </div>
          <div class="d-flex justify-content-between">
            <button class="btn btn-success">💾 บันทึก</button>
            <a href="dashboard.php" class="btn btn-secondary">❌ ยกเลิก</a>
          </div>
        </form>
        <footer class="mt-4">
		<div>ระบบอัพโหลดเไฟล์ข้อมูล</div>
		<div>พัฒนาโดย: คุณวิษณูุ เสาะสาย</div>
		<div>เวอร์ชัน: 1.0 | พัฒนาเมื่อ: 2025-06-18</div>
        </footer>
      </div>
    </div>
  </div>
</div>
</body>
</html>
