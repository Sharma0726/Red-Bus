<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['selected_seats']) && !empty($_POST['total_amount'])) {
        $_SESSION['selected_seats'] = $_POST['selected_seats'];
        $_SESSION['total_amount'] = $_POST['total_amount'];
        header("Location: passenger.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Seats</title>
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
            margin-bottom:22px;
            font-size:34px;
            font-weight:bold;
        }

        .seats-grid{
            display:grid;
            grid-template-columns:repeat(4, 1fr);
            gap:14px;
            margin-bottom:25px;
        }

        .seat{
            background:#98f0a8;
            color:white;
            border:none;
            border-radius:12px;
            padding:18px 0;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .seat:hover{
            transform:scale(1.05);
        }

        .seat.selected{
            background:#ff758c;
        }

        .seat.booked{
            background:#ff5c5c;
            cursor:not-allowed;
        }

        .info-box{
            background:rgba(0,0,0,0.20);
            padding:15px;
            border-radius:14px;
            margin-bottom:18px;
            font-size:18px;
        }

        button[type="submit"]{
            width:100%;
            padding:14px;
            border:none;
            border-radius:14px;
            background:linear-gradient(90deg,#ff7eb3,#ff758c);
            color:white;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button[type="submit"]:hover{
            transform:scale(1.03);
        }

        .note{
            text-align:center;
            margin-top:10px;
            font-size:13px;
            opacity:0.9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Select Seats</h2>

    <form method="POST" action="">
        <div class="seats-grid" id="seatsGrid">
            <?php
            $bookedSeats = [4,20,25,30]; // booked seat example
            for ($i = 1; $i <= 40; $i++) {
                $bookedClass = in_array($i, $bookedSeats) ? 'booked' : '';
                echo "<button type='button' class='seat $bookedClass' data-seat='$i'>$i</button>";
            }
            ?>
        </div>

        <div class="info-box">
            <div><strong>Selected Seats:</strong> <span id="selectedSeatsText">None</span></div>
            <div><strong>Total Amount:</strong> ₹<span id="totalAmountText">0</span></div>
        </div>

        <input type="hidden" name="selected_seats" id="selectedSeatsInput">
        <input type="hidden" name="total_amount" id="totalAmountInput">

        <button type="submit">Continue to Passenger Details</button>
        <div class="note">₹500 per seat</div>
    </form>
</div>

<script>
    const seats = document.querySelectorAll('.seat:not(.booked)');
    const selectedSeatsText = document.getElementById('selectedSeatsText');
    const totalAmountText = document.getElementById('totalAmountText');
    const selectedSeatsInput = document.getElementById('selectedSeatsInput');
    const totalAmountInput = document.getElementById('totalAmountInput');

    const seatPrice = 500;
    let selectedSeats = [];

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            const seatNumber = seat.getAttribute('data-seat');

            if (selectedSeats.includes(seatNumber)) {
                selectedSeats = selectedSeats.filter(s => s !== seatNumber);
                seat.classList.remove('selected');
            } else {
                selectedSeats.push(seatNumber);
                seat.classList.add('selected');
            }

            selectedSeatsText.innerText = selectedSeats.length ? selectedSeats.join(', ') : 'None';
            const total = selectedSeats.length * seatPrice;
            totalAmountText.innerText = total;
            selectedSeatsInput.value = selectedSeats.join(', ');
            totalAmountInput.value = total;
        });
    });
</script>

</body>
</html>