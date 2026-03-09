<?php 
include '../auth/check_login.php'; 
include '../config/db.php'; 
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>📂 จัดการข้อมูลผู้ใช้งาน</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    .card {
      border-radius: 16px;
      box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    }
  </style>

</head>
<body>
<div class="container mt-5">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="text-primary">📋 รายการข้อมูลผู้ใช้งาน</h4>
      <div>
        <a href="add.php" class="btn btn-success me-2">➕ เพิ่มข้อมูล</a>
		<a href="frequent_files.php" class="btn btn-secondary me-2">📈 ไฟล์ที่อัปโหลดบ่อย</a>
        <a href="../auth/logout.php" class="btn btn-danger">🚪 ออกจากระบบ</a>
      </div>
    </div>
	
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>ชื่อ</th>
          <th>นามสกุล</th>
          <th>ชื่อไฟล์</th>
          <th>ขนาด (MB)</th>
          <th>วันที่อัปโหลด</th>
         
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM files ORDER BY uploaded_at DESC";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
          $filepath = '../uploads/' . $row['filename'];
          $filesize = file_exists($filepath) ? round(filesize($filepath) / 1024 / 1024, 2) : '0.00';
          echo "<tr>
            <td>{$row['first_name']}</td>
            <td>{$row['last_name']}</td>
            <td><a href='{$filepath}' target='_blank'>{$row['filename']}</a></td>
            <td>{$filesize} MB</td>
            <td>{$row['uploaded_at']}</td>
            
          </tr>";
        }
        ?>
      </tbody>
    </table>

    <footer class="text-center mt-3 text-muted small">
		<div>ระบบอัพโหลดเไฟล์ข้อมูล</div>
		<div>พัฒนาโดย: คุณวิษณูุ เสาะสาย</div>
		<div>เวอร์ชัน: 1.0 | พัฒนาเมื่อ: 2025-06-18</div>
    </footer>
  </div>
</div>
</body>
</html>
