<!DOCTYPE html>
<html>
<head>
<title>Register</title>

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
    width:360px;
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
button.register-btn {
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

button.register-btn:hover {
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
    <h2>Create Account</h2>

    <form action="register_process.php" method="POST">

        <div class="input-box">
            <i>👤</i>
            <input type="text" name="name" placeholder="Full Name" required>
        </div>

        <div class="input-box">
            <i>📧</i>
            <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-box">
            <i>🔒</i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="input-box">
            <i>🔐</i>
            <input type="password" name="confirm" placeholder="Confirm Password" required>
        </div>

        <button class="register-btn">Register</button>
    </form>

    <div class="links">
        <p>Already have account? <a href="login.php">Login</a></p>
    </div>

</div>

</body>
</html>