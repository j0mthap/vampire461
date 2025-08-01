<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';
$role = $_SESSION['role'];
$name = $_SESSION['user'];
// ดึงข้อมูล Data
// เตรียมหมายเลข บ. ทุกเครื่อง
$aircraft_numbers = ['151','153','154','155','156','157','158','159'];
$data_map = [];
$result = $conn->query("SELECT * FROM Data ORDER BY id DESC");
while($row = $result->fetch_assoc()) {
    $data_map[$row['aircraft_no']] = $row;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สถานะ บ. ตรวจซ่อม</title>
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
    <h2 style="text-align:center;margin-top:30px;">สภาพ บ. ตรวจซ่อม</h2>
    <div style="text-align:center;font-weight:bold;">บล.2ก (BT-67)</div>
    <div style="display:flex;justify-content:space-between;margin:20px 0;">
        <?php if($role=="fm"): ?>
        <a href="add_problem.php" class="btn">เพิ่มข้อขัดข้อง</a>
        <?php else: ?><span></span><?php endif; ?>
        <a href="record.php" class="btn">ประวัติการซ่อม</a>
    </div>
    <table class="table">
        <tr>
            <th>วันเดือนปี</th>
            <th>หมายเลข บ.</th>
            <th>ข้อขัดข้อง</th>
            <th>F/M</th>
            <th>การเเก้ไข</th>
            <th>หมายเหตุ</th>
            <th>ลบ</th>
            <?php if($role=="mechanic"): ?><th>เพิ่มการแก้ไข</th><?php endif; ?>
        </tr>
        <?php foreach($aircraft_numbers as $no): ?>
        <tr>
            <?php if(isset($data_map[$no])): $row = $data_map[$no]; ?>
                <td><?php echo htmlspecialchars($row['date']); ?></td>
                <td><?php echo htmlspecialchars($row['aircraft_no']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row['problem'])); ?></td>
                <td><?php echo htmlspecialchars($row['fm_name']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row['solution'])); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row['note'])); ?></td>
                <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('ยืนยันการลบ?');">ลบ</a></td>
                <?php if($role=="mechanic"): ?>
                <td><button class="btn" onclick="showEditModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars(addslashes($row['date'])); ?>', '<?php echo htmlspecialchars(addslashes($row['aircraft_no'])); ?>', '<?php echo htmlspecialchars(addslashes($row['problem'])); ?>')">เพิ่มการแก้ไข</button></td>
                <?php endif; ?>
            <?php else: ?>
                <td></td>
                <td><?php echo $no; ?></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <?php if($role=="mechanic"): ?><td></td><?php endif; ?>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<!-- Modal สำหรับ mechanic เพิ่มการแก้ไข -->
<div id="editModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.2);align-items:center;justify-content:center;z-index:10;">
    <div style="background:#fff;padding:30px 20px;border-radius:10px;min-width:260px;max-width:90vw;">
        <form method="post" action="add_solution.php">
            <input type="hidden" name="id" id="editId">
            <div class="form-group">
                <label>วันเดือนปี</label>
                <input type="text" name="date" id="editDate" readonly>
            </div>
            <div class="form-group">
                <label>หมายเลข บ.</label>
                <input type="text" name="aircraft_no" id="editAircraft" readonly>
            </div>
            <div class="form-group">
                <label>ข้อขัดข้อง</label>
                <textarea name="problem" id="editProblem" readonly></textarea>
            </div>
            <div class="form-group">
                <label>การเเก้ไข</label>
                <textarea name="solution" required></textarea>
            </div>
            <div class="form-group">
                <label>หมายเหตุ</label>
                <textarea name="note"></textarea>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">บันทึก</button>
                <button class="btn" type="button" onclick="closeEditModal()">กลับ</button>
            </div>
        </form>
    </div>
</div>
<script>
function showEditModal(id, date, aircraft, problem) {
    document.getElementById('editId').value = id;
    document.getElementById('editDate').value = date;
    document.getElementById('editAircraft').value = aircraft;
    document.getElementById('editProblem').value = problem;
    document.getElementById('editModal').style.display = 'flex';
}
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>
<script>
// ป้องกันการ back กลับไปหน้า login ถ้ายัง login อยู่
if (window.history && window.history.pushState) {
    window.history.pushState(null, '', window.location.href);
    window.onpopstate = function() {
        if (document.referrer && document.referrer.indexOf('login.php') !== -1) {
            window.location.replace('index.php');
        } else {
            window.history.pushState(null, '', window.location.href);
        }
    };
}
</script>
</body>
</html>
