<?php
include '../auth/check_login.php';
include '../config/db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ไฟล์ที่ถูกอัปโหลดซ้ำบ่อย</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5.3 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(to right, #e3f2fd, #ffffff);
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .table {
      border-radius: 10px;
      overflow: hidden;
    }
    .btn-custom {
      border-radius: 25px;
      padding: 8px 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: 0.2s ease-in-out;
    }
    .btn-custom:hover {
      transform: scale(1.05);
    }
    .navbar {
      border-radius: 12px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="card p-4">
    <h3 class="text-center text-primary mb-4">📈 ไฟล์ที่ถูกอัปโหลดซ้ำบ่อย</h3>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light px-4">
      <div class="container-fluid">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link btn btn-outline-primary btn-sm me-2 btn-custom" href="file_list.php">📁 รายการไฟล์</a>
          </li>
          <li class="nav-item">
            <a class="nav-link btn btn-outline-success btn-sm btn-custom" href="downloaded_logs.php">⬇️ ไฟล์ที่ถูกดาวน์โหลด</a>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Table -->
    <table class="table table-bordered table-hover table-striped shadow-sm">
      <thead class="table-primary text-center">
        <tr>
          <th>📄 ชื่อไฟล์</th>
          <th>🔁 จำนวนครั้งที่อัปโหลด</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT filename, COUNT(*) AS total_uploads
                FROM files
                GROUP BY filename
                HAVING COUNT(*) > 1
                ORDER BY total_uploads DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            echo "<tr class='text-center'>
                    <td>{$row['filename']}</td>
                    <td><span class='badge bg-info text-dark fs-6'>{$row['total_uploads']} ครั้ง</span></td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='2' class='text-center text-muted'>ไม่มีไฟล์ที่อัปโหลดซ้ำ</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <!-- Back button -->
    <div class="text-center mt-4">
      <a href="dashboard.php" class="btn btn-secondary btn-lg btn-custom">🔙 กลับหน้าหลัก</a>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
