<?php
include '../auth/check_login.php'; 
include '../config/db.php';

$sql = "SELECT * FROM files ORDER BY uploaded_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>📁 รายการไฟล์ทั้งหมด</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(to right, #e8f0fe, #ffffff);
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .btn-custom {
      border-radius: 25px;
      padding: 8px 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: 0.2s;
    }
    .btn-custom:hover {
      transform: scale(1.05);
    }
    .table thead {
      background-color: #f1f1f1;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="card p-4">
    <h3 class="text-center text-primary mb-4">📁 รายการไฟล์ที่ถูกอัปโหลดทั้งหมด</h3>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle table-striped">
        <thead class="text-center">
          <tr>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>ชื่อไฟล์</th>
            <th>ขนาด</th>
            <th>วันที่อัปโหลด</th>
            <th class="text-center">การจัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php
          while ($row = $result->fetch_assoc()):
            $filepath = '../uploads/' . $row['filename'];
            $filesize = file_exists($filepath) ? round(filesize($filepath) / 1024 / 1024, 2) : 0;
          ?>
            <tr class="text-center">
              <td><?= $row['first_name'] ?></td>
              <td><?= $row['last_name'] ?></td>
              <td><a href="<?= $filepath ?>" target="_blank"><?= $row['filename'] ?></a></td>
              <td><?= $filesize ?> MB</td>
              <td><?= $row['uploaded_at'] ?></td>
              <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm btn-custom">✏️ แก้ไข</a>
                <a href="download.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm btn-custom">⬇️ ดาวน์โหลด</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm btn-custom"
                   onclick="return confirm('คุณต้องการลบไฟล์นี้หรือไม่?')">🗑️ ลบ</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="text-center mt-4">
      <a href="dashboard.php" class="btn btn-secondary btn-lg btn-custom">🔙 กลับหน้าหลัก</a>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
