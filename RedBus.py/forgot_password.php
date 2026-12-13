<?php
include("db.php");

$msg="";

if(isset($_POST['reset']))
{

$email=$_POST['email'];
$newpass=$_POST['password'];

$query="UPDATE users SET password='$newpass' WHERE email='$email'";

$result=mysqli_query($conn,$query);

if(mysqli_affected_rows($conn)>0){
$msg="Password Updated Successfully";
}else{
$msg="Email not found";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Reset Password</title>

<style>

body{
font-family:Arial;
background:linear-gradient(120deg,#ff758c,#ff7eb3);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.box{
background:white;
padding:30px;
width:350px;
border-radius:10px;
text-align:center;
box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#d84e55;
border:none;
color:white;
border-radius:5px;
}

.msg{
color:green;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="box">

<h2>Reset Password</h2>

<?php if($msg!=""){ ?>
<div class="msg"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Enter your email" required>

<input type="password" name="password" placeholder="New password" required>

<button name="reset">Reset Password</button>

</form>

</div>

</body>
</html>