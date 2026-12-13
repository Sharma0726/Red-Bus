<?php
session_start();

if (!isset($_SESSION['selected_seats']) || !isset($_SESSION['total_amount'])) {
    header("Location: seats.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['passenger_name'] = $_POST['passenger_name'];
    $_SESSION['age'] = $_POST['age'];
    $_SESSION['mobile'] = $_POST['mobile'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['gender'] = $_POST['gender'];

    header("Location: payment.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Details</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:
                linear-gradient(rgba(0,0,0,0.25), rgba(0,0,0,0.25)),
                url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957') no-repeat center center/cover;
        }

        .container{
            width:90%;
            max-width:430px;
            background:rgba(255,255,255,0.15);
            border-radius:25px;
            padding:30px;
            backdrop-filter:blur(14px);
            -webkit-backdrop-filter:blur(14px);
            box-shadow:0 8px 32px rgba(0,0,0,0.25);
            color:white;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            font-size:34px;
            font-weight:bold;
        }

        .seat-box{
            background:rgba(255,255,255,0.15);
            padding:12px;
            text-align:center;
            border-radius:12px;
            margin-bottom:16px;
            font-size:18px;
        }

        label{
            display:block;
            margin-bottom:6px;
            font-weight:bold;
            color:white;
        }

        input{
            width:100%;
            padding:12px 15px;
            margin-bottom:14px;
            border:none;
            border-radius:12px;
            outline:none;
            background:rgba(255,255,255,0.85);
            font-size:15px;
        }

        .gender-group{
            margin-bottom:18px;
        }

        .gender-options{
            display:flex;
            gap:18px;
            margin-top:8px;
            color:white;
            flex-wrap:wrap;
        }

        .gender-options label{
            font-weight:normal;
            display:flex;
            align-items:center;
            gap:6px;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:14px;
            background:linear-gradient(90deg,#ff7eb3,#ff758c);
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            transform:scale(1.03);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Passenger Details</h2>

    <div class="seat-box">
        Seat Selected : 🪑 <?php echo htmlspecialchars($_SESSION['selected_seats']); ?>
    </div>

    <form method="POST" action="">
        <label>Passenger Name</label>
        <input type="text" name="passenger_name" required>

        <label>Age</label>
        <input type="number" name="age" required>

        <label>Mobile Number</label>
        <input type="text" name="mobile" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <div class="gender-group">
            <label>Gender</label>
            <div class="gender-options">
                <label><input type="radio" name="gender" value="Male" required> Male</label>
                <label><input type="radio" name="gender" value="Female" required> Female</label>
                <label><input type="radio" name="gender" value="Other" required> Other</label>
            </div>
        </div>

        <button type="submit">Proceed to Payment</button>
    </form>
</div>

</body>
</html>