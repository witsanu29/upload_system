<?php
session_start();
if (isset($_SESSION['admin'])) header('Location: ../admin/dashboard.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  include '../config/db.php';
  $u = $_POST['username'];
  $p = sha1($_POST['password']); // 🔴 แนะนำเปลี่ยนเป็น password_hash() ในอนาคตเพื่อความปลอดภัย

  $r = $conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");
  if ($r->num_rows) {
    $_SESSION['admin'] = $u;
    header('Location: ../admin/dashboard.php');
  } else {
    $err = '❌ ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
  }
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เข้าสู่ระบบ Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #e9ecef);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box {
      background: #fff;
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 0 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 420px;
    }
    .dev-note {
      font-size: 0.9rem;
      color: #6c757d;
      text-align: center;
      margin-top: 1rem;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h3 class="text-center mb-4">🔐 เข้าสู่ระบบผู้ดูแล (Admin)</h3>

    <?php if (isset($err)): ?>
      <div class="alert alert-danger"><?= $err ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">ชื่อผู้ใช้</label>
        <input type="text" name="username" class="form-control" placeholder="ชื่อผู้ใช้" required>
      </div>
      <div class="mb-3">
        <label class="form-label">รหัสผ่าน</label>
        <input type="password" name="password" class="form-control" placeholder="รหัสผ่าน" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
    </form>

    <div class="dev-note mt-4">
      <hr>
      <div>ระบบอัพโหลดเไฟล์ข้อมูล</div>
      <div>พัฒนาโดย: คุณวิษณุ เเสาะสาย</div>
      <div>เวอร์ชัน: 1.0 | พัฒนาเมื่อ: 2025-06-18</div>
    </div>
  </div>
</body>
</html>
 