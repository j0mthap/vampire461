<?php
session_start();
if (isset($_SESSION['user'])) {
    echo '<script>window.location.replace("index.php");</script>';
    exit();
}
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body style="min-height:100vh;margin:0;padding:0;">
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;">
    <div class="container" style="max-width:700px;width:100%;box-shadow:0 4px 24px rgba(33,150,243,0.08);">
        <div style="display:flex;flex-wrap:wrap;min-height:400px;">
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;min-width:180px;">
                <div class="logo-row">
                    <img src="assets/logo1.png" alt="Logo1">
                    <img src="assets/logo2.png" alt="Logo2">
                </div>
            </div>
            <div style="flex:1;display:flex;flex-direction:column;justify-content:center;min-width:220px;">
                <div class="login-section">
                    <div class="login-title">Login สำหรับ F/M</div>
                    <button class="btn" onclick="showLogin('fm')">Login</button>
                </div>
                <div class="login-section">
                    <div class="login-title">Login สำหรับหมวดตรวจซ่อม</div>
                    <button class="btn" onclick="showLogin('mechanic')">Login</button>
                </div>
                <?php if($msg) echo '<div style="color:red;text-align:center;">'.$msg.'</div>'; ?>
            </div>
        </div>
    </div>
</div>
<!-- Modal Login -->
<div id="loginModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.2);align-items:center;justify-content:center;z-index:10;">
    <div style="background:#fff;padding:30px 20px;border-radius:10px;min-width:260px;max-width:90vw;">
        <form method="post" action="login_process.php">
            <input type="hidden" name="type" id="loginType">
            <div class="form-group">
                <label>ชื่อผู้ใช้</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>รหัสผ่าน</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Login</button>
                <button class="btn" type="button" onclick="closeLogin()">ยกเลิก</button>
            </div>
        </form>
    </div>
</div>
<script>
function showLogin(type) {
    document.getElementById('loginModal').style.display = 'flex';
    document.getElementById('loginType').value = type;
}
function closeLogin() {
    document.getElementById('loginModal').style.display = 'none';
}
</script>
<script>
// ป้องกันการย้อนกลับหรือไปข้างหน้า ถ้ายังไม่ได้ login
if (window.history && window.history.pushState) {
    window.history.pushState(null, '', window.location.href);
    window.onpopstate = function() {
        window.history.pushState(null, '', window.location.href);
    };
}
</script>
</body>
</html>
