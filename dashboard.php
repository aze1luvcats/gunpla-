<?php
// เริ่ม session แค่ถ้ายังไม่ได้เริ่ม
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ตรวจสอบว่า login แล้วหรือยัง
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Ice+Cream&display=swap" rel="stylesheet">
<style>
    body {
        margin: 0;
        font-family: 'Ice Cream', cursive;
        background-color: #fff0f3;
    }
    /* Navbar */
    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #fcd5ce;
        padding: 12px 25px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .navbar .logo img {
        width: 50px;
        height: 50px;
        border-radius: 8px;
    }
    .navbar .right-section {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .navbar .welcome {
        font-size: 18px;
        color: #5a4634;
    }
    .navbar .logout button {
        background-color: #ffb6b9;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        cursor: pointer;
        font-family: 'Ice Cream', cursive;
        font-size: 16px;
        transition: 0.3s;
    }
    .navbar .logout button:hover {
        background-color: #ff9aa2;
    }

    /* Menu */
    .menu {
        display: flex;
        justify-content: center;
        gap: 25px;
        margin-top: 100px;
        flex-wrap: wrap;
    }
    .menu a {
        text-decoration: none;
    }
    .menu button {
        width: 170px;
        height: 65px;
        background-color: #ffe5ec;
        border: 2px solid #ffb6b9;
        border-radius: 12px;
        cursor: pointer;
        font-size: 18px;
        transition: 0.3s;
        font-family: 'Ice Cream', cursive;
        color: #5a4634;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    .menu button:hover {
        background-color: #ffccd5;
        transform: scale(1.07);
    }
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">
        <!-- ใช้ GIF เป็นโลโก้ -->
        <img src="https://media2.giphy.com/media/v1.Y2lkPTc5MGI3NjExenlqeWlrbHp2emI1aHFpamg0MmIxNTlxaXRiOGpwejBocnk2c3U3aCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9cw/Z2XLWB7Al9bt3TpxST/giphy.gif" alt="Logo">
    </div>
    <div class="right-section">
        <div class="welcome">
            Welcome, <?= htmlspecialchars($username); ?> 🌸
        </div>
        <div class="logout">
            <a href="logout.php"><button>Logout</button></a>
        </div>
    </div>
</div>

<div class="menu">
    <a href="booking_room.php"><button>📖 Booking Room</button></a>
    <a href="room_list.php"><button>🏠 Room List</button></a>
</div>

</body>
</html>
