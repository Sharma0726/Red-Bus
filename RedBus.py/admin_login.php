<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{

height:100vh;
display:flex;
justify-content:center;
align-items:center;

/* Gradient background */

background: linear-gradient(135deg,#667eea,#764ba2);

}

/* Login Card */

.login-box{

width:350px;
padding:40px;

background:white;

border-radius:15px;

box-shadow:0 10px 25px rgba(0,0,0,0.2);

text-align:center;

}

/* Title */

.login-box h2{

margin-bottom:25px;
color:#333;

}

/* Input */

.input-box{

margin-bottom:15px;

}

.input-box input{

width:100%;
padding:12px;

border:1px solid #ccc;

border-radius:8px;

outline:none;

}

/* Button */

.login-btn{

width:100%;
padding:12px;

border:none;

border-radius:8px;

background:linear-gradient(45deg,#ff416c,#ff4b2b);

color:white;

font-size:16px;

cursor:pointer;

transition:0.3s;

}

.login-btn:hover{

transform:scale(1.05);

}

</style>
</head>

<body>

<div class="login-box">

<h2>Admin Login</h2>

<form action="Dashboard.php" method="POST">

<div class="input-box">
<input type="text" name="username" placeholder="Username" required>
</div>

<div class="input-box">
<input type="password" name="password" placeholder="Password" required>
</div>

<button class="login-btn">Login</button>

</form>

</div>

</body>
</html>