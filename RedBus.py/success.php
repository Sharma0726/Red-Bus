<?php
session_start();

if (!isset($_SESSION['payment_status'])) {
    header("Location: seats.php");
    exit();
}

header("refresh:2;url=receipt.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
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
            max-width:420px;
            background:rgba(255,255,255,0.15);
            border-radius:25px;
            padding:35px;
            backdrop-filter:blur(14px);
            -webkit-backdrop-filter:blur(14px);
            box-shadow:0 8px 32px rgba(0,0,0,0.25);
            color:white;
            text-align:center;
        }

        h2{
            font-size:34px;
            margin-bottom:16px;
        }

        p{
            font-size:18px;
            line-height:1.7;
        }

        .tick{
            font-size:55px;
            margin-bottom:12px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="tick">✅</div>
    <h2>Booking Successful</h2>
    <p>Your payment was completed successfully.</p>
    <p>Redirecting to receipt page...</p>
</div>

</body>
</html>