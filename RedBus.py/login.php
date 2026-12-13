<!DOCTYPE html>
<html>
<head>
<title>Bus Booking Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#6a82fb,#fc5c7d);
}

/* CARD */
.card {
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(18px);
    padding:35px;
    border-radius:20px;
    width:340px;
    text-align:center;
    color:white;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

/* ICON */
.icon {
    font-size:40px;
    margin-bottom:10px;
}

/* TITLE */
h2 {
    margin-bottom:15px;
}

/* TOGGLE BUTTON */
.toggle {
    display:flex;
    justify-content:center;
    gap:10px;
    margin-bottom:20px;
}

.toggle button {
    border:none;
    padding:8px 15px;
    border-radius:10px;
    background: rgba(255,255,255,0.2);
    color:white;
    cursor:pointer;
}

.toggle button.active {
    background:#ff4b5c;
}

/* INPUT */
.input-box {
    position:relative;
    margin:10px 0;
}

.input-box input {
    width:100%;
    padding:12px 40px;
    border:none;
    border-radius:10px;
    outline:none;
}

.input-box i {
    position:absolute;
    left:12px;
    top:12px;
}

/* BUTTON */
button.login-btn {
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#ff4b5c;
    color:white;
    font-size:16px;
    margin-top:10px;
    cursor:pointer;
    transition:0.3s;
}

button.login-btn:hover {
    background:#ff2e44;
}

/* LINKS */
.links {
    margin-top:15px;
    font-size:13px;
}

.links a {
    color:white;
    text-decoration:none;
}
</style>

</head>

<body>

<div class="card">

    <div class="icon">🚌</div>
    <h2>Bus Booking Login</h2>

    <!-- USER / ADMIN TOGGLE -->
    <div class="toggle">
        <button class="active" onclick="setRole('user')" id="userBtn">User</button>
        <button onclick="setRole('admin')" id="adminBtn">Admin</button>
    </div>

    <form action="login_process.php" method="POST">
        <input type="hidden" name="role" id="role" value="user">

        <div class="input-box">
            <i>📧</i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-box">
            <i>🔒</i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button class="login-btn">Login</button>
    </form>

    <div class="links">
        <p><a href="index.php">Home</a></p>
        <p><a href="admin_login.php">Admin</a></p>
        <p><a href="forgot_password.php">Forgot Password?</a></p>
        <p>Don't have account? <a href="register.php">Register</a></p>
    </div>

</div>

<script>
function setRole(role) {
    document.getElementById("role").value = role;

    document.getElementById("userBtn").classList.remove("active");
    document.getElementById("adminBtn").classList.remove("active");

    if(role === "user") {
        document.getElementById("userBtn").classList.add("active");
    } else {
        document.getElementById("adminBtn").classList.add("active");
    }
}
</script>

</body>
</html>