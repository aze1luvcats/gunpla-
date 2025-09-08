<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก</title>
<link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Kanit', sans-serif;
    background: #fceaf0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.form-box {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    width: 320px;
    text-align: center;
}
.form-box h2 {
    margin-bottom: 20px;
    color: #ff85a2;
    font-weight: bold;
}
.form-box label {
    display: block;
    margin: 10px 0 5px;
    text-align: left;
    font-weight: bold;
    color: #ff5c8d;
}
.form-box input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 15px;
    border: 2px solid #ffb6c1;
    font-size: 14px;
    outline: none;
}
.form-box input:focus {
    border-color: #ff85a2;
    box-shadow: 0 0 8px #ff85a2;
}
.form-box button {
    margin-top: 10px;
    width: 100%;
    padding: 10px;
    background: linear-gradient(90deg,#ffb6c1,#ff85a2);
    color: #fff;
    border: none;
    border-radius: 20px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: transform 0.2s;
}
.form-box button:hover {
    transform: scale(1.05);
}
.switch-link {
    margin-top: 15px;
    font-size: 14px;
}
.switch-link a {
    color: #ff5c8d;
    text-decoration: none;
    font-weight: bold;
}
.switch-link a:hover {
    color: #ff3377;
}
</style>
</head>
<body>
<div class="form-box">
    <h2>🌸 สมัครสมาชิก 🌸</h2>
    <form action="register_process.php" method="post">
        <label>ชื่อผู้ใช้:</label>
        <input type="text" name="username" required>
        <label>รหัสผ่าน:</label>
        <input type="password" name="password" required>
        <label>อีเมล:</label>
        <input type="email" name="email" required>
        <button type="submit">สมัคร</button>
    </form>
    <div class="switch-link">
        มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
    </div>
</div>
</body>
</html>
