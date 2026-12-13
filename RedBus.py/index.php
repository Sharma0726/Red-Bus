<?php
session_start();
?>
<?php

$from = "";
$to = "";

if(isset($_GET['from'])){
$from = $_GET['from'];
}

if(isset($_GET['to'])){
$to = $_GET['to'];
}

?>
<!DOCTYPE html>
<html>
<head>

<title>Red Bus</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background-image:url("https://img.freepik.com/free-photo/group-buses-driving-along-road-sunset_157027-4307.jpg?semt=ais_hybrid");
background-size:cover;
background-position:center;
background-attachment:fixed;
}

/* HEADER */

.header{
background:#d84e55;
padding:18px 60px;
display:flex;
justify-content:space-between;
align-items:center;
color:white;
}

.logo{
font-size:22px;
font-weight:600;
}

.menu a{
color:white;
text-decoration:none;
margin-left:20px;
}

/* SEARCH */

.search-section{
padding:60px 0;
}

.search-box{
width:80%;
margin:auto;
background:white;
padding:20px;
border-radius:12px;
display:flex;
gap:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.search-box input{
flex:1;
padding:12px;
border-radius:6px;
border:1px solid #ddd;
}

.search-box button{
background:#d84e55;
color:white;
border:none;
padding:12px 25px;
border-radius:6px;
cursor:pointer;
}

/* FILTERS */

.filters{
width:80%;
margin:30px auto;
}

.filters button{
padding:8px 15px;
margin-right:10px;
border:none;
border-radius:5px;
background:#eee;
cursor:pointer;
}

.filters button:hover{
background:#d84e55;
color:white;
}

/* BUS CARDS */

.bus-container{
width:80%;
margin:auto;
}

.bus-card{
background:rgba(255,255,255,0.9);
backdrop-filter:blur(8px);
padding:20px;
border-radius:10px;
margin-bottom:20px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
transition:0.3s;
}

.bus-card:hover{
transform:translateY(-5px);
}

.bus-left{
display:flex;
align-items:center;
gap:15px;
}

.bus-logo{
width:50px;
height:50px;
object-fit:contain;
}

.bus-info h3{
margin-bottom:5px;
}

.bus-right{
text-align:right;
}

.price{
color:#d84e55;
font-size:22px;
margin-bottom:5px;
}

.seats{
font-size:13px;
margin-bottom:10px;
}

.green{
color:green;
}

.red{
color:red;
}

.btn{
background:#d84e55;
color:white;
padding:8px 18px;
border-radius:5px;
text-decoration:none;
font-size:14px;
}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">

<div class="logo">Red Bus</div>

<div class="menu">



<?php
if(isset($_SESSION['username'])){
echo "<span>Hello ".$_SESSION['username']."</span>";
echo "<a href='logout.php'>Logout</a>";
}
else{
echo "<a href='login.php'>Login</a>";
echo "<a href='profile.php'>Profile</a>";
echo "<a href='register.php'>Register</a>";
echo "<a href='logout.php'>Logout</a>";
}
?>

</div>

</div>

<!-- SEARCH -->

<form method="GET" action="index.php" class="search-box">

<input type="text" name="from" placeholder="From">

<input type="text" name="to" placeholder="To">

<input type="date" name="date">

<button type="submit">Search</button>

</form>

<!-- FILTER -->

<div class="filters">

<button onclick="filterBus('all')">All</button>
<button onclick="filterBus('ac')">AC</button>
<button onclick="filterBus('nonac')">Non AC</button>
<button onclick="filterBus('sleeper')">Sleeper</button>

</div>

<!-- BUS LIST -->

<div class="bus-container">

<!-- BUS 1 -->
<div class="bus-card glass">
<div class="bus-left">
<img src="https://cdn.pixabay.com/photo/2018/09/29/12/33/school-bus-3711352_640.jpg" class="bus-logo">
<div class="bus-info">
<h3>Kanpur → Lucknow</h3>
<p>AC Sleeper</p>
<p>08:00 AM → 11:00 AM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 25 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 2 -->
<div class="bus-card nonac">
<div class="bus-left">
<img src="https://wallpapers.com/images/hd/bus-pictures-271dwrbxggwu6xrk.jpg" class="bus-logo">
<div class="bus-info">
<h3>Delhi → Agra</h3>
<p>Non AC Seater</p>
<p>09:30 AM → 01:00 PM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 30 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 3 -->
<div class="bus-card ac">
<div class="bus-left">
<img src="https://www.tripsavvy.com/thmb/UyfS76voGNCPHJWuvfspRKmg2Qk=/5616x3744/filters:fill(auto,1)/white-bus-crossing-the-alpes-157526603-53b7ac4061de4ca4a6bf3146c4ee2d41.jpg" class="bus-logo">
<div class="bus-info">
<h3>Surat → Pune</h3>
<p>AC Seater</p>
<p>07:00 AM → 10:00 AM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 20 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 4 -->
<div class="bus-card sleeper">
<div class="bus-left">
<img src="https://wallpaperaccess.com/full/1628640.jpg" class="bus-logo">
<div class="bus-info">
<h3>Jaipur → Delhi</h3>
<p>Sleeper</p>
<p>06:30 PM → 12:00 AM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats red">Only 3 Seats Left</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 5 -->
<div class="bus-card nonac">
<div class="bus-left">
<img src="https://tse1.mm.bing.net/th/id/OIP.NkcuACNb2o1XwiAItfq5wAHaEo?pid=Api&P=0&h=180" class="bus-logo">
<div class="bus-info">
<h3>Ahmedabad → Surat</h3>
<p>Non AC</p>
<p>10:00 AM → 01:00 PM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 18 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 6 -->
<div class="bus-card ac sleeper">
<div class="bus-left">
<img src="https://indtoday.com/wp-content/uploads/2023/03/tsrtc-ac-sleeper-buses.jpg" class="bus-logo">
<div class="bus-info">
<h3>Bangalore → Chennai</h3>
<p>AC Sleeper</p>
<p>08:00 PM → 05:00 AM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 10 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 7 -->
<div class="bus-card sleeper">
<div class="bus-left">
<img src="https://tse1.mm.bing.net/th/id/OIP.TImdRb9cys6l8dDPLlqNYwHaEK?pid=Api&P=0&h=180" class="bus-logo">
<div class="bus-info">
<h3>Hyderabad → Goa</h3>
<p>Luxury Sleeper</p>
<p>07:00 PM → 08:00 AM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats red">Only 2 Seats Left</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 8 -->
<div class="bus-card ac">
<div class="bus-left">
<img src="https://tse3.mm.bing.net/th/id/OIP.99V2XFliR7-_UCjFNeeigwHaEK?pid=Api&P=0&h=180" class="bus-logo">
<div class="bus-info">
<h3>Chandigarh → Delhi</h3>
<p>AC Seater</p>
<p>10:00 AM → 02:30 PM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 15 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 9 -->
<div class="bus-card nonac">
<div class="bus-left">
<img src="https://bus-news.com/wp-content/uploads/sites/4/2022/11/alexander-dennis-enviro400-for-stagecoach-1536x1024.jpg" class="bus-logo">
<div class="bus-info">
<h3>Lucknow → Varanasi</h3>
<p>Non AC</p>
<p>05:30 AM → 09:00 AM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 12 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

<!-- BUS 10 -->
<div class="bus-card ac sleeper">
<div class="bus-left">
<img src="https://tse3.mm.bing.net/th/id/OIP.99V2XFliR7-_UCjFNeeigwHaEK?pid=Api&P=0&h=180" class="bus-logo">
<div class="bus-info">
<h3>Kolkata → Patna</h3>
<p>AC Sleeper</p>
<p>09:00 PM → 06:00 AM</p>
</div>
</div>
<div class="bus-right">
<div class="price">₹500</div>
<div class="seats green">Available 8 Seats</div>
<a class="btn" href="seats.php">Select Seats</a>
</div>
</div>

</div>

<script>

function filterBus(type){

var buses=document.querySelectorAll(".bus-card");

buses.forEach(function(bus){

if(type=="all"){
bus.style.display="flex";
}
else if(bus.classList.contains(type)){
bus.style.display="flex";
}
else{
bus.style.display="none";
}

});

}

</script>

</body>
</html>