<?php
session_start();
require 'db.php';
$type = $_POST['type'] ?? '';
$name = $_POST['name'] ?? '';
$password = $_POST['password'] ?? '';
if ($type === 'fm') {
    $sql = "SELECT * FROM LoginFM WHERE name=? AND password=?";
} else if ($type === 'mechanic') {
    $sql = "SELECT * FROM LoginMechanic WHERE name=? AND password=?";
} else {
    header("Location: login.php?msg=ประเภทผู้ใช้ไม่ถูกต้อง");
    exit();
}
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $name, $password);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $_SESSION['user'] = $row['name'];
    $_SESSION['role'] = $type;
    header("Location: index.php");
    exit();
} else {
    header("Location: login.php?msg=ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง");
    exit();
}
?>
