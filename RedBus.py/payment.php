<?php
session_start();

if (
    !isset($_SESSION['selected_seats']) ||
    !isset($_SESSION['total_amount']) ||
    !isset($_SESSION['passenger_name'])
) {
    header("Location: seats.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['payment_method'] = $_POST['payment_method'];
    $_SESSION['payment_status'] = "Paid";
    $_SESSION['booking_id'] = "BUS" . rand(10000, 99999);
    $_SESSION['booking_date'] = date("d-m-Y h:i A");

    header("Location: success.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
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

        .info-box{
            background:rgba(0,0,0,0.20);
            padding:15px;
            border-radius:14px;
            margin-bottom:18px;
            line-height:1.8;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:white;
        }

        select, input{
            width:100%;
            padding:12px 15px;
            margin-bottom:16px;
            border:none;
            border-radius:12px;
            outline:none;
            background:rgba(255,255,255,0.85);
            font-size:15px;
        }

        .payment-box{
            display:none;
            background:rgba(0,0,0,0.20);
            padding:18px;
            border-radius:14px;
            margin-bottom:18px;
            text-align:center;
        }

        .payment-box img{
            width:220px;
            max-width:100%;
            border-radius:12px;
            margin-top:10px;
            background:white;
            padding:10px;
        }

        .upi-id{
            font-size:18px;
            font-weight:bold;
            color:#fff;
            background:rgba(255,255,255,0.10);
            padding:12px;
            border-radius:10px;
            margin-top:10px;
            word-break:break-all;
        }

        .note{
            margin-top:10px;
            font-size:14px;
            opacity:0.9;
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
    <h2>Payment</h2>

    <div class="info-box">
        <strong>Seats:</strong> <?php echo htmlspecialchars($_SESSION['selected_seats']); ?><br>
        <strong>Total Amount:</strong> ₹<?php echo htmlspecialchars($_SESSION['total_amount']); ?><br>
        <strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['passenger_name']); ?><br>
        <strong>Age:</strong> <?php echo htmlspecialchars($_SESSION['age']); ?><br>
        <strong>Mobile:</strong> <?php echo htmlspecialchars($_SESSION['mobile']); ?><br>
        <strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?><br>
        <strong>Gender:</strong> <?php echo htmlspecialchars($_SESSION['gender']); ?>
    </div>

    <form method="POST" action="">
        <label>Select Payment Method</label>
        <select name="payment_method" id="payment_method" required onchange="showPaymentOption()">
            <option value="">-- Choose Payment Method --</option>
            <option value="UPI">UPI</option>
            <option value="Scanner">Scanner</option>
            <option value="Card">Card</option>
            <option value="Net Banking">Net Banking</option>
            <option value="Cash">Cash</option>
        </select>

        <div class="payment-box" id="upiBox">
            <h3>Pay with UPI</h3>
            <div class="upi-id">udaysharma07@fampay</div>
            <div class="note">Send payment to this UPI ID</div>
        </div>

        <div class="payment-box" id="scannerBox">
            <h3>Scan & Pay</h3>
            <img src="qr.png" alt="QR Scanner">
            <div class="note">Scan this QR code and complete payment</div>
        </div>

        <div class="payment-box" id="cardBox">
            <h3>Card Payment</h3>
            <input type="text" placeholder="Enter Card Number">
            <input type="text" placeholder="Enter Card Holder Name">
            <input type="text" placeholder="MM/YY">
            <input type="text" placeholder="CVV">
        </div>

        <div class="payment-box" id="netBankingBox">
            <h3>Net Banking</h3>
            <div class="note">You can continue with your bank after clicking Pay Now.</div>
        </div>

        <div class="payment-box" id="cashBox">
            <h3>Cash Payment</h3>
            <div class="note">Cash payment will be collected at boarding time.</div>
        </div>

        <button type="submit">Pay Now</button>
    </form>
</div>

<script>
    function showPaymentOption() {
        let method = document.getElementById("payment_method").value;

        document.getElementById("upiBox").style.display = "none";
        document.getElementById("scannerBox").style.display = "none";
        document.getElementById("cardBox").style.display = "none";
        document.getElementById("netBankingBox").style.display = "none";
        document.getElementById("cashBox").style.display = "none";

        if (method === "UPI") {
            document.getElementById("upiBox").style.display = "block";
        } 
        else if (method === "Scanner") {
            document.getElementById("scannerBox").style.display = "block";
        } 
        else if (method === "Card") {
            document.getElementById("cardBox").style.display = "block";
        } 
        else if (method === "Net Banking") {
            document.getElementById("netBankingBox").style.display = "block";
        } 
        else if (method === "Cash") {
            document.getElementById("cashBox").style.display = "block";
        }
    }
</script>

</body>
</html>