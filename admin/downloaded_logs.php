<?php
include '../auth/check_login.php'; 
include '../config/db.php';

$sql = "SELECT f.filename, f.first_name, f.last_name, l.downloaded_at, l.downloaded_by
        FROM download_logs l
        JOIN files f ON f.id = l.file_id
        ORDER BY l.downloaded_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>📥 รายการดาวน์โหลด</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(to right, #f0f4f8, #ffffff);
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .btn-custom {
      border-radius: 25px;
      padding: 8px 24px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: all 0.2s ease-in-out;
    }
    .btn-custom:hover {
      transform: scale(1.05);
    }
    .table thead {
      background-color: #d1ecf1;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="card p-4">
    <h3 class="text-center text-success mb-4">📥 รายการไฟล์ที่ถูกดาวน์โหลด</h3>

    <div class="table-responsive">
      <table class="table table-bordered table-hover table-striped align-middle">
        <thead class="text-center">
          <tr>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>ชื่อไฟล์</th>
            <th>เวลาที่ดาวน์โหลด</th>
            <th>IP ผู้ดาวน์โหลด</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr class="text-center">
              <td><?= $row['first_name'] ?></td>
              <td><?= $row['last_name'] ?></td>
              <td><?= $row['filename'] ?></td>
              <td><?= $row['downloaded_at'] ?></td>
              <td><?= $row['downloaded_by'] ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="text-center mt-4">
      <a href="dashboard.php" class="btn btn-secondary btn-lg btn-custom">
        🔙 กลับหน้าหลัก
      </a>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
