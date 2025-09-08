<?php
include 'config.php';
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'th';

$labels = [
    'th' => ['login'=>'เข้าสู่ระบบ','username'=>'ชื่อผู้ใช้','password'=>'รหัสผ่าน','submit'=>'เข้าสู่ระบบ','switch'=>'English'],
    'en' => ['login'=>'Login','username'=>'Username','password'=>'Password','submit'=>'Submit','switch'=>'ไทย']
];
$l = $labels[$lang];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<title><?= $l['login'] ?></title>
<link href="https://fonts.googleapis.com/css2?family=Ice+Cream&display=swap" rel="stylesheet">
<style>
body { font-family: 'Ice Cream', cursive; background: #fef6e4; display:flex; justify-content:center; align-items:center; height:100vh; }
form { background:#fff3f0; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:300px; }
input[type=text], input[type=password] { width:100%; padding:10px; margin:5px 0 10px 0; border-radius:5px; border:1px solid #ccc; font-family: 'Ice Cream', cursive; }
button { width:100%; padding:10px; background:#ffb6b9; border:none; border-radius:5px; cursor:pointer; font-family: 'Ice Cream', cursive; }
.lang-switch { margin-top:10px; text-align:center; font-size:0.9em; }
</style>
</head>
<body>
<form action="login_process.php" method="post">
    <h2><?= $l['login'] ?></h2>
    <input type="text" name="username" placeholder="<?= $l['username'] ?>" required>
    <input type="password" name="password" placeholder="<?= $l['password'] ?>" required>
    <button type="submit"><?= $l['submit'] ?></button>
    <div class="lang-switch"><a href="?lang=<?= $lang=='th'?'en':'th' ?>"><?= $l['switch'] ?></a></div>
</form>
</body>
</html>
