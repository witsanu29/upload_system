<?php
include '../auth/check_login.php'; include '../config/db.php';
$id = intval($_GET['id']);
$row = $conn->query("SELECT * FROM files WHERE id=$id")->fetch_assoc();
if($row){
  unlink('../uploads/'.$row['filename']);
  $conn->query("DELETE FROM files WHERE id=$id");
}
header('Location: dashboard.php');
