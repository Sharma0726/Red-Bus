<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

display:flex;
height:100vh;

background:linear-gradient(135deg,#1e3c72,#2a5298);

color:white;

}

/* Sidebar */

.sidebar{

width:220px;
background:rgba(0,0,0,0.5);

padding:20px;

}

.sidebar h2{

text-align:center;
margin-bottom:30px;

}

.sidebar a{

display:block;
padding:12px;
margin-bottom:10px;

text-decoration:none;
color:white;

border-radius:6px;

transition:0.3s;

}

.sidebar a:hover{

background:#ff416c;

}

/* Main Content */

.main{

flex:1;
padding:30px;

}

/* Cards */

.cards{

display:flex;
gap:20px;
margin-bottom:30px;

}

.card{

flex:1;
padding:20px;

border-radius:12px;

background:rgba(255,255,255,0.1);
backdrop-filter:blur(8px);

text-align:center;

}

.card h3{

font-size:22px;
margin-bottom:10px;

}

/* Table */

table{

width:100%;
border-collapse:collapse;

background:rgba(255,255,255,0.1);

border-radius:10px;
overflow:hidden;

}

th,td{

padding:12px;
text-align:center;

}

th{

background:#ff416c;

}

tr:nth-child(even){

background:rgba(255,255,255,0.05);

}

</style>
</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

<h2>Admin</h2>

<a href="#">Dashboard</a>
<a href="booking.php">Bookings</a>
<a href="passenger_list">Passengers</a>
<a href="#">Routes</a>
<a href="#">Logout</a>

</div>

<!-- Main -->

<div class="main">

<h1>Dashboard</h1>

<br>

<!-- Stats Cards -->

<div class="cards">

<div class="card">

<h3>120</h3>
<p>Total Bookings</p>

</div>

<div class="card">

<h3>340</h3>
<p>Total Seats Sold</p>

</div>

<div class="card">

<h3>₹85000</h3>
<p>Total Revenue</p>

</div>

</div>

<!-- Booking Table -->

<h2>Recent Bookings</h2>

<br>

<table>

<tr>

<th>Booking ID</th>
<th>Name</th>
<th>Seats</th>
<th>Amount</th>
<th>Status</th>

</tr>

<tr>

<td>1001</td>
<td>Rahul</td>
<td>5,6</td>
<td>₹1000</td>
<td>Paid</td>

</tr>

<tr>

<td>1002</td>
<td>Aman</td>
<td>8,9</td>
<td>₹1000</td>
<td>Paid</td>

</tr>

<tr>

<td>1003</td>
<td>Priya</td>
<td>10</td>
<td>₹500</td>
<td>Paid</td>

</tr>

</table>

</div>

</body>
</html>