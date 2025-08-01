<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='mechanic') {
    header("Location: index.php");
    exit();
}
require 'db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id = $_POST['id'];
    $problem = $_POST['problem'];
    $solution = $_POST['solution'];
    $note = $_POST['note'];
    $stmt = $conn->prepare("UPDATE Record SET problem=?, solution=?, note=? WHERE id=?");
    $stmt->bind_param("sssi", $problem, $solution, $note, $id);
    $stmt->execute();
}
header("Location: record.php");
exit();
?>
