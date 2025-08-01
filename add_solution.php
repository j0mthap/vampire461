<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='mechanic') {
    header("Location: index.php");
    exit();
}
require 'db.php';
$name = $_SESSION['user'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id = $_POST['id'];
    $solution = $_POST['solution'];
    $note = $_POST['note'];
    // ดึงข้อมูลจาก Data
    $stmt = $conn->prepare("SELECT * FROM Data WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $date = $row['date'];
        $aircraft_no = $row['aircraft_no'];
        $problem = $row['problem'];
        // update Data
        $stmt2 = $conn->prepare("UPDATE Data SET solution=?, note=? WHERE id=?");
        $stmt2->bind_param("ssi", $solution, $note, $id);
        $stmt2->execute();
        // insert Record
        $stmt3 = $conn->prepare("INSERT INTO Record (date, aircraft_no, problem, solution, mechanic_name, note) VALUES (?,?,?,?,?,?)");
        $stmt3->bind_param("ssssss", $date, $aircraft_no, $problem, $solution, $name, $note);
        $stmt3->execute();
    }
    header("Location: index.php");
    exit();
}
?>
