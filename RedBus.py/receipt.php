<?php
session_start();

if (!isset($_SESSION['payment_status'])) {
    header("Location: seats.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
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
            padding:20px;
        }

        .container{
            width:90%;
            max-width:500px;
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

        .receipt-box{
            background:rgba(0,0,0,0.20);
            padding:18px;
            border-radius:16px;
            line-height:2;
            font-size:17px;
        }

        .btn{
            display:block;
            width:100%;
            text-align:center;
            margin-top:20px;
            padding:14px;
            border:none;
            border-radius:14px;
            background:linear-gradient(90deg,#ff7eb3,#ff758c);
            color:white;
            font-size:16px;
            font-weight:bold;
            text-decoration:none;
        }

        .btn:hover{
            opacity:0.95;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Booking Receipt</h2>

    <div class="receipt-box">
        <strong>Booking ID:</strong> <?php echo htmlspecialchars($_SESSION['booking_id']); ?><br>
        <strong>Booking Date:</strong> <?php echo htmlspecialchars($_SESSION['booking_date']); ?><br>
        <strong>Passenger Name:</strong> <?php echo htmlspecialchars($_SESSION['passenger_name']); ?><br>
        <strong>Age:</strong> <?php echo htmlspecialchars($_SESSION['age']); ?><br>
        <strong>Mobile:</strong> <?php echo htmlspecialchars($_SESSION['mobile']); ?><br>
        <strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?><br>
        <strong>Gender:</strong> <?php echo htmlspecialchars($_SESSION['gender']); ?><br>
        <strong>Selected Seats:</strong> <?php echo htmlspecialchars($_SESSION['selected_seats']); ?><br>
        <strong>Total Amount:</strong> ₹<?php echo htmlspecialchars($_SESSION['total_amount']); ?><br>
        <strong>Payment Method:</strong> <?php echo htmlspecialchars($_SESSION['payment_method']); ?><br>
        <strong>Payment Status:</strong> <?php echo htmlspecialchars($_SESSION['payment_status']); ?><br>
    </div>


    <a href="seats.php" class="btn">Book Another Ticket</a>
     <a href="index.php" class="btn">Back to home</a>
</div>

</body>
</html>