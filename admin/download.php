<?php
include '../config/db.php';
$id = intval($_GET['id'] ?? 0);
$file = $conn->query("SELECT * FROM files WHERE id=$id")->fetch_assoc();

if ($file) {
  $filepath = '../uploads/' . $file['filename'];
  if (file_exists($filepath)) {
    // บันทึก log
    $stmt = $conn->prepare("INSERT INTO download_logs (file_id, downloaded_by) VALUES (?, ?)");
    $stmt->bind_param("is", $id, $_SERVER['REMOTE_ADDR']);
    $stmt->execute();

    // ส่งไฟล์
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
    header('Content-Length: ' . filesize($filepath));
    readfile($filepath);
    exit;
  } else {
    echo "❌ ไฟล์ไม่พบ!";
  }
} else {
  echo "❌ ไม่มีข้อมูลไฟล์นี้";
}
