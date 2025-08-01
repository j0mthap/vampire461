<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';
// ...existing code...
$name = $_SESSION['user'];
$role = $_SESSION['role'] ?? '';
// หมายเลข บ. ทั้งหมด
$aircraft_numbers = ['','151','153','154','155','156','157','158','159'];
$search_no = $_GET['aircraft_no'] ?? '';
$search_problem = $_GET['problem'] ?? '';
$sql = "SELECT * FROM Record WHERE 1";
$params = [];
$types = '';
if ($search_no) {
    $sql .= " AND aircraft_no=?";
    $params[] = $search_no;
    $types .= 's';
}
if ($search_problem) {
    $sql .= " AND problem LIKE ?";
    $params[] = "%$search_problem%";
    $types .= 's';
}
$sql .= " ORDER BY date DESC";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการซ่อม</title>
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
    <h2 style="text-align:center;margin-top:30px;">ประวัติการซ่อม</h2>
    <form method="get" style="display:flex;gap:10px;justify-content:center;align-items:center;margin-bottom:20px;flex-wrap:nowrap;">
        <select name="aircraft_no" style="min-width:120px;">
            <option value="">เลือกหมายเลข บ.</option>
            <?php foreach($aircraft_numbers as $no): if($no=='') continue; ?>
                <option value="<?php echo $no; ?>" <?php if($search_no==$no) echo 'selected'; ?>><?php echo $no; ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="problem" placeholder="ค้นหาข้อขัดข้อง" value="<?php echo htmlspecialchars($search_problem); ?>" style="min-width:180px;">
        <button class="btn" type="submit">ค้นหา</button>
    </form>
    <?php if($search_no || $search_problem): ?>
    <table class="table">
        <tr>
            <th>วันเดือนปี</th>
            <th>หมายเลข บ.</th>
            <th>ข้อขัดข้อง</th>
            <th>การเเก้ไข</th>
            <th>ผู้แก้ไข</th>
            <th>หมายเหตุ</th>
            <?php if($role=="mechanic"): ?><th>แก้ไข</th><?php endif; ?>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['date']); ?></td>
            <td><?php echo htmlspecialchars($row['aircraft_no']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['problem'])); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['solution'])); ?></td>
            <td><?php echo htmlspecialchars($row['mechanic_name']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['note'])); ?></td>
            <?php if($role=="mechanic"): ?>
            <td>
                <button class="btn" onclick='showEditModal(<?php echo json_encode($row["id"]); ?>, <?php echo json_encode($row["problem"]); ?>, <?php echo json_encode($row["solution"]); ?>, <?php echo json_encode($row["note"]); ?>)'>แก้ไข</button>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>
    <!-- Modal สำหรับ mechanic แก้ไขข้อมูลใน Record -->
    <?php if($role=="mechanic"): ?>
    <div id="editModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.2);align-items:center;justify-content:center;z-index:10;">
        <div style="background:#fff;padding:30px 20px;border-radius:10px;min-width:260px;max-width:90vw;">
            <form method="post" action="edit_record.php">
                <input type="hidden" name="id" id="editId">
                <div class="form-group">
                    <label>ข้อขัดข้อง</label>
                    <textarea name="problem" id="editProblem" required></textarea>
                </div>
                <div class="form-group">
                    <label>การเเก้ไข</label>
                    <textarea name="solution" id="editSolution" required></textarea>
                </div>
                <div class="form-group">
                    <label>หมายเหตุ</label>
                    <textarea name="note" id="editNote"></textarea>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">บันทึก</button>
                    <button class="btn" type="button" onclick="closeEditModal()">ยกเลิก</button>
                </div>
            </form>
        </div>
    </div>
    <script>
    function showEditModal(id, problem, solution, note) {
        // ป้องกัน XSS และปัญหา escape string
        function decode(str) {
            var txt = document.createElement('textarea');
            txt.innerHTML = str;
            return txt.value;
        }
        document.getElementById('editId').value = id;
        document.getElementById('editProblem').value = decode(problem);
        document.getElementById('editSolution').value = decode(solution);
        document.getElementById('editNote').value = decode(note);
        var modal = document.getElementById('editModal');
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
    }
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    </script>
    <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>
