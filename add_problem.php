<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role']!=='fm') {
    header("Location: index.php");
    exit();
}
require 'db.php';
$name = $_SESSION['user'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $date = $_POST['date'];
    $aircraft_no = $_POST['aircraft_no'];
    $problem = $_POST['problem'];
    $note = $_POST['note'];
    // ตรวจสอบว่ามีหมายเลข บ. นี้อยู่แล้วหรือไม่
    $stmt = $conn->prepare("SELECT id FROM Data WHERE aircraft_no=?");
    $stmt->bind_param("s", $aircraft_no);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        // อัปเดตข้อมูลเดิม
        $stmt2 = $conn->prepare("UPDATE Data SET date=?, problem=?, fm_name=?, note=?, solution=NULL WHERE aircraft_no=?");
        $stmt2->bind_param("sssss", $date, $problem, $name, $note, $aircraft_no);
        $stmt2->execute();
    } else {
        // เพิ่มข้อมูลใหม่
        $stmt2 = $conn->prepare("INSERT INTO Data (date, aircraft_no, problem, fm_name, note) VALUES (?,?,?,?,?)");
        $stmt2->bind_param("sssss", $date, $aircraft_no, $problem, $name, $note);
        $stmt2->execute();
    }
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มข้อขัดข้อง</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <div class="navbar">
        <div class="left"><a href="index.php" style="color:#fff;text-decoration:none;">หน้าแรก</a></div>
        <div class="right">
            <span>สวัสดี <?php echo htmlspecialchars($name); ?></span>
            <a href="logout.php" class="btn">ออกจากระบบ</a>
        </div>
    </div>
    <h2 style="text-align:center;margin-top:30px;">เพิ่มข้อขัดข้อง</h2>
    <form method="post">
        <div class="form-group">
            <label>วันเดือนปี</label>
            <input type="date" name="date" required>
        </div>
        <div class="form-group">
            <label>หมายเลข บ.</label>
            <select name="aircraft_no" required>
                <option value="">--เลือก--</option>
                <option value="151">151</option>
                <option value="153">153</option>
                <option value="154">154</option>
                <option value="155">155</option>
                <option value="156">156</option>
                <option value="157">157</option>
                <option value="158">158</option>
                <option value="159">159</option>
            </select>
        </div>
        <div class="form-group">
            <label>ข้อขัดข้อง</label>
            <textarea name="problem" required></textarea>
        </div>
        <div class="form-group">
            <label>F/M</label>
            <input type="text" value="<?php echo htmlspecialchars($name); ?>" readonly>
        </div>
        <div class="form-group">
            <label>หมายเหตุ</label>
            <textarea name="note"></textarea>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">บันทึก</button>
            <a href="index.php" class="btn">กลับ</a>
        </div>
    </form>
</div>
</body>
</html>
