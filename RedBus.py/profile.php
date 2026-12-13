<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body {
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#11998e,#38ef7d);
}

/* CARD */
.card {
    width:380px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(20px);
    border-radius:25px;
    padding:40px 30px;
    text-align:center;
    color:white;
    box-shadow:0 20px 50px rgba(0,0,0,0.25);
}

/* PROFILE IMAGE */
.avatar {
    width:90px;
    height:90px;
    background:white;
    color:#333;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:40px;
    margin:0 auto 15px;
}

/* TITLE */
h2 {
    margin-bottom:20px;
}

/* INFO BOX */
.info {
    background: rgba(255,255,255,0.2);
    padding:12px;
    border-radius:10px;
    margin:10px 0;
    font-size:14px;
}

/* BUTTON */
.btn {
    display:block;
    margin-top:15px;
    padding:12px;
    border-radius:12px;
    background:white;
    color:#333;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.btn:hover {
    background:#f1f1f1;
}

/* LOGOUT */
.logout {
    display:block;
    margin-top:10px;
    color:white;
    font-size:13px;
    text-decoration:none;
    opacity:0.8;
}

.logout:hover {
    opacity:1;
}
</style>

</head>

<body>

<div class="card">

    <div class="avatar">👤</div>

    <h2>User Profile</h2>

    <div class="info">
        <strong>Name:</strong><br>
        <?php echo $user['name']; ?>
    </div>

    <div class="info">
        <strong>Email:</strong><br>
        <?php echo $user['email']; ?>
    </div>

    <a href="index.php" class="btn">⬅ Back to Home</a>
    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>