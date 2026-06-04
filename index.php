<?php
include("include/connection.php");

if(isset($_POST['submit']))
{
  $name = $_POST['name'];
  $email = $_POST['email'];
  $contact = $_POST['contact'];
  $address = $_POST['address'];
  $city = $_POST['city'];

  $item = $_POST['item'];
  $price = $_POST['price'];

$sql = mysqli_query($con,"INSERT INTO orders (name,email,contact,address,city,item,price)
VALUES ('$name','$email','$contact','$address','$city','$item','$price')");

  if($sql)
    {
    header("location:view.php");
    exit;
  }
  else
    {
    echo "Insert Failed";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Coffee Shop</title>

<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

<style>
/* NAVBAR */
.custom-navbar {
  position: sticky;
  top: 0;
  z-index: 999;

  backdrop-filter: blur(15px);
  background: rgba(255,255,255,0.2);

  padding: 10px 0;
}

/* LOGO */
.logo {
  font-family: 'Pacifico', cursive;
  font-size: 28px;
  color: #5a2d0c !important;
}

/* LINKS */
.nav-link {
  color: #5a2d0c !important;
  font-weight: 500;
  transition: 0.3s;
}

.nav-link:hover {
  color: #c0392b !important;
}

/* SEARCH */
.search-box {
  position: relative;
}

.search-box input {
  padding: 6px 35px 6px 10px;
  border-radius: 20px;
  border: none;
  outline: none;

  font-family: 'Poppins';
}

.search-box i {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  color: #5a2d0c;
}

/* CART */
.cart-box {
  position: relative;
  font-size: 22px;
  color: #ff9800;
  cursor: pointer;
}

.cart-box span {
  position: absolute;
  top: -8px;
  right: -10px;

  background: #ff9800;
  color: #fff;
  font-size: 12px;

  padding: 2px 6px;
  border-radius: 50%;
}

/* BUTTON */
.order-btn-nav {
  background: #ff9800;
  color: #fff;
  padding: 8px 18px;
  border-radius: 20px;
  text-decoration: none;
  font-family: 'Poppins';
}

.order-btn-nav:hover {
  background: #e68900;
}

/* HAMBURGER FIX */
.navbar-toggler {
  border: none;
}

.navbar-toggler-icon {
  filter: invert(1);
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .search-box {
    width: 100%;
  }

  .navbar-nav {
    text-align: center;
    margin: 15px 0;
  }

  .order-btn-nav {
    width: 100%;
    text-align: center;
  }
}
.login-btn {
  padding: 7px 16px;
  border-radius: 20px;
  text-decoration: none;

  border: 1px solid #ff9800;
  color: #ff9800;
  font-family: 'Poppins';
  transition: 0.3s;
}

.login-btn:hover {
  background: #ff9800;
  color: #fff;
}

/* HERO SECTION BACKGROUND */
.hero-section {
  width: 100%;
  min-height: 100vh; /* full screen height */
  
  /* Canva banner background */
  background: url('images/backgroun.jpg') no-repeat center center/cover;

  display: flex;
  align-items: center;
  position: relative;
  overflow: hidden;
}

/* Overlay (optional dark effect for readability) */
.hero-section::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  
  top: 0;
  left: 0;
  z-index: 1;
}

/* CONTENT ABOVE BACKGROUND */
.hero-content {
  position: relative;
  z-index: 2;
  color: #452727;
}

/* HEADING */
.hero-content h1 {
  font-size: 48px;
  font-weight: bold;
}

/* PARAGRAPH */
.hero-content p {
  font-size: 18px;
  margin: 20px 0;
}

/* BUTTON */
.order-btn {
  display: inline-block;
  background: #ff9800;
  color: #fff;
  padding: 12px 30px;
  font-size: 18px;
  border-radius: 30px;
  text-decoration: none;
  transition: 0.3s;
  font-family:'Times New Roman', Times, serif;
}

.order-btn:hover {
  background: #e68900;
}

/* RIGHT IMAGE */
.hero-img {
  position: relative;
  z-index: 2;
}

.hero-img img {
  width: 100%;
  max-width: 450px;
}

/* 🔥 RESPONSIVE */
@media (max-width: 992px) {
  .hero-content h1 {
    font-size: 32px;
  }

  .hero-img img {
    max-width: 300px;
    margin-top: 20px;
  }
}

@media (max-width: 576px) {
  .hero-section {
    text-align: center;
    padding: 50px 0;
  }

  .hero-content p {
    font-size: 14px;
  }
}

.card img {
  width: 100%;
  height: 150px;
  object-fit: contain;   /* ✅ perfect fit without stretch */
  padding: 10px;         /* optional clean spacing */
}

.card {
  border-radius: 15px;
  overflow: hidden;
}

.card img {
  width: 100%;
  height: 150px;
  object-fit: contain;
  background: #fff;  /* clean background */
  padding: 10px;
}

.card img {
  transition: 0.3s;
}

.card:hover img {
  transform: scale(1.1);
}

.offer-section {
  width: 100%;
  min-height: 100vh;
  padding: 80px 20px;

  background: url('images/black.jpg') no-repeat center center/cover;
  position: relative;
  color: #fff;
}

/* Overlay */
.offer-section::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
 
  top: 0;
  left: 0;
  z-index: 1;
}

/* Content above */
.offer-section .container {
  position: relative;
  z-index: 2;
}

/* LEFT TEXT */
.offer-content h1 {
  font-size: 60px;
  color: #ff9800;
}

.offer-content h2 {
  font-size: 28px;
}

.offer-buttons a {
  margin-right: 10px;
  border-radius: 30px;
}

/* ITEM LIST */
.offer-items {
  margin-top: 25px;
}

.offer-item {
  display: flex;
  justify-content: space-between;
  align-items: center;

  background: rgba(255,255,255,0.1);
  padding: 10px 15px;
  border-radius: 10px;
  margin-bottom: 10px;
}

.item-btn {
  background: #ff9800;
  color: #fff;
  padding: 5px 15px;
  border-radius: 20px;
  text-decoration: none;
}

/* RIGHT IMAGE */
.offer-img img {
  width: 100%;
  max-width: 450px;
  height: auto;
  border-radius: 20px;
}

/* 🔥 ALIGNMENT FIX */
.offer-img {
  display: flex;
  justify-content: center;
  align-items: center;
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .offer-content {
    text-align: center;
    margin-bottom: 30px;
  }

  .offer-content h1 {
    font-size: 40px;
  }

  .offer-img img {
    max-width: 300px;
  }
}

/* SECTION */
.about-section {
  padding: 100px 20px;
  background: #f9f9f9;
}

/* VIDEO */
.about-video {
  display: flex;
  justify-content: center;
  align-items: center;
}

.about-video video {
  width: 100%;
  max-width: 450px;
  height: 500px; /* 🔥 vertical video */
  object-fit: cover;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);

  transition: transform 0.4s ease;
}

.about-video video:hover {
  transform: scale(1.05);
}

.btn-outline-dark {
  font-family: 'Times New Roman', Times, serif;

}
.btn-warning{
  font-family: 'Times New Roman', Times, serif;
}

/* OFFER TAG */
.offer-tag {
  background: #ff9800;
  color: #fff;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 14px;
  display: inline-block;
  margin-bottom: 10px;
}

/* HEADING */
.offer-pro h1 {
  font-size: 48px;
  font-weight: bold;
  color: #4e1414;
  font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;;
}

.offer-pro h1 span {
  color: #ff9800;
}

/* TEXT */
.offer-pro p {
  font-size: 16px;
  color: #555;
  margin-top: 10px;
}

/* ITEMS */
.offer-item {
  display: flex;
  justify-content: space-between;
  align-items: center;

  background: #fff;
  padding: 10px 15px;
  border-radius: 10px;
  margin-bottom: 10px;

  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* PRICE */
.price {
  color: #ff9800;
  font-weight: bold;
}

/* ANIMATION */
.offer-pro {
  animation: fadeUp 1s ease;
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .about-video video {
    height: 300px;
    margin-bottom: 20px;
  }

  .offer-pro {
    text-align: center;
  }

  .offer-pro h1 {
    font-size: 32px;
  }
}
.why-us {
  padding: 80px 20px;
  background: #fff;
}

.why-us i {
  font-size: 40px;
  color: #ff9800;
  margin-bottom: 10px;
}


.about-aesthetic {
  padding: 100px 20px;
  background: linear-gradient(135deg, #fff5ec, #ffe0cc, #fffaf5);
  position: relative;
  overflow: hidden;
}


.about-aesthetic::before {
  content: "";
  position: absolute;
  width: 300px;
  height: 300px;
  background: rgba(255,152,0,0.15);
  border-radius: 50%;
  top: -80px;
  left: -80px;
}

.about-aesthetic::after {
  content: "";
  position: absolute;
  width: 250px;
  height: 250px;
  background: rgba(255,87,34,0.1);
  border-radius: 50%;
  bottom: -60px;
  right: -60px;
}

/* TEXT */
.about-text h2 {
  font-size: 42px;
  font-weight: bold;
  color: #333;
  margin-bottom: 20px;
}

.about-text p {
  color: #555;
  margin-bottom: 15px;
  line-height: 1.7;
  font-family: Bahnschrift;
  
}

/* BUTTON */
.about-btn {
  display: inline-block;
  background: #ff9800;
font-family: 'Times New Roman', Times, serif;

  color: #fff;
  padding: 10px 25px;
  border-radius: 30px;
  text-decoration: none;
  transition: 0.3s;
}

.about-btn:hover {
  background: #f99600;
}

/* VIDEO */
.about-video {
  display: flex;
  justify-content: center;
  align-items: center;
}

.about-video video {
  width: 100%;
  max-width: 450px;
  height: 400px;
  object-fit: cover;
  border-radius: 20px;

  box-shadow: 0 10px 30px rgba(0,0,0,0.2);

  transition: transform 0.4s ease;
}

/* 🔥 HOVER EFFECT */
.about-video video:hover {
  transform: scale(1.05);
}

/* ✨ TEXT ANIMATION */
.about-text {
  animation: fadeUp 1s ease;
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* 📱 RESPONSIVE */
@media (max-width: 992px) {
  .about-video video {
    height: 250px;
    margin-top: 20px;
  }

  .about-text {
    text-align: center;
  }

  .about-text h2 {
    font-size: 30px;
  }
}
/* 🌸 FONT (LOGO STYLE) */
@import url('https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;500;700&display=swap');

body {
  font-family: 'Poppins', sans-serif;

}
/* ✅ SECTION FIX */
#order-section {
  position: relative;
  min-height: 100vh;   /* flexible height */
  padding: 100px 20px; /* spacing top-bottom */
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}
.order-box input,
.order-box select {
  width: 100%;
  padding: 12px;
  margin: 10px 0;

  border: none;
  border-radius: 10px;
  outline: none;

  color: #4a2c2a;              /* 🔥 text color */
  font-family: 'Poppins', sans-serif;  /* 🔥 font */
  font-size: 15px;
}
.order-box input::placeholder {
  color: #7a5c58;
  font-family: 'Poppins', sans-serif;
}
.order-box h2 {
  font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;  /* stylish font */
  color: #5a2d0c;
  margin-bottom: 15px;
}

/* ✅ VIDEO BACKGROUND FIX */
#bg-video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
   display: block;
  height: 100%;
  object-fit: cover;
  z-index: -2;
}

/* ✅ DARK OVERLAY (important for clarity) */
#order-section::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  
  top: 0;
  left: 0;
  z-index: -1;
}

/* ✅ GLASS FORM FIX */
.order-box {
  width: 100%;
  max-width: 400px;
  padding: 35px;

  border-radius: 20px;

  
  backdrop-filter: blur(15px);

  box-shadow: 0 10px 40px rgba(255, 159, 159, 0.4);
  color: #5c1e1e;

  text-align: center;
}

/* INPUTS */
.order-box input,
.order-box select {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
color:#5a2d0c;
  border: none;
  border-radius: 10px;
  outline: none;
}

/* BUTTON */
.order-box button {
  width: 100%;
  padding: 12px;
  background: #ff9800;
  border: none;
  border-radius: 10px;
  color: #713838;
  font-family: 'Times New Roman', Times, serif;
  font-size: 18px;
}


/* 🔥 RESPONSIVE FIX */
@media (max-width: 768px) {
  #order-section {
    padding: 60px 15px;
  }

  .order-box {
    padding: 25px;
  }
}

/* FOOTER */
.footer-pro {
  background: linear-gradient(135deg, #fff5ec, #ffe0cc);
  padding: 80px 20px 0;
  color: #333;
}

/* LOGO FONT */
.footer-logo {
  font-family: 'Pacifico', cursive;
  font-size: 34px;
  color: #5a2d0c; /* 🍫 chocolate color */
  margin-bottom: 25px;
}

/* DESCRIPTION GAP */
.footer-desc {
  margin-top: 15px;
  line-height: 1.8;
  font-family: Bahnschrift;
}

/* HEADINGS */
.footer-col h4 {
  font-size: 22px;
  margin-bottom: 20px;
  font-weight: bold;
  color: #5a2d0c; 
}

/* QUICK LINKS SPACING FIX */
.footer-links-box {
  padding-left: 40px;
}

/* LINKS */
.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  font-family: Bahnschrift;
}

/* CIRCLE ICON */
.footer-links i {
  font-size: 8px;
  margin-right: 10px;
  color: #ff9800;
}

/* LINK STYLE */
.footer-links a {
  text-decoration: none;
  color: #444;
  font-size: 16px;
  transition: 0.3s;
}

.footer-links a:hover {
  color: #ff9800;
  padding-left: 5px;
}

/* CONTACT TEXT */
.contact-text {
  line-height: 1.8;
  font-size: 15px;
  font-family:Bahnschrift ;
}

/* ICONS */
.footer-icons a {
  display: inline-block;
  margin-right: 12px;
  font-size: 18px;
  color: #fff;

  background: #ff9800;
  width: 42px;
  height: 42px;
  text-align: center;
  line-height: 42px;
  border-radius: 50%;

  transition: 0.3s;
}

.footer-icons a:hover {
  background: #e68900;
  transform: scale(1.1);
}

/* MAP */
.footer-map {
  margin-top: 40px;
}

.footer-map iframe {
  width: 100%;
  height: 180px;
  border-radius: 12px;
  border: none;
}

/* COPYRIGHT */
.footer-bottom {
  margin-top: 50px;
  background: #ff9800;
  text-align: center;
  padding: 15px;
}

.footer-bottom p {
  color: #fff;
  margin: 0;
  font-family: Bahnschrift;
  font-size: 14px;
  letter-spacing: 1px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .footer-links-box {
    padding-left: 0;
  }

  .footer-pro {
    text-align: center;
  }
}
  </style>

  </head>


<body>

<nav class="navbar navbar-expand-lg custom-navbar">
  <div class="container">

    <!-- LOGO -->
    <a class="navbar-brand logo" href="#">Café Delight</a>

    <!-- HAMBURGER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between" id="navMenu">

      <!-- LINKS -->
      <ul class="navbar-nav mx-auto gap-3">
        <li><a class="nav-link" href="#">Home</a></li>
        <li><a class="nav-link" href="#menu">Menu</a></li>
        <li><a class="nav-link" href="#offer">Offers</a></li>
        <li><a class="nav-link" href="#about">About</a></li>
        <li><a class="nav-link" href="#order-section">Order</a></li>
      </ul>

      <!-- RIGHT SIDE -->
      <div class="d-flex align-items-center gap-3">

        <!-- SEARCH -->
        <div class="search-box">
          <input type="text" id="search" placeholder="Search food...">
          <i class="bi bi-search"></i>
        </div>

        <!-- CART -->
        <div class="cart-box">
          <i class="bi bi-cart"></i>
          <span id="cart-count">0</span>
        </div>

        <!-- LOGIN -->
        <a href="http://localhost/cafe/admin/login.php" class="login-btn">Login</a>

        <!-- ORDER -->
        <a href="#order-section" class="order-btn-nav">Order Now</a>

      </div>

    </div>
  </div>
</nav>

<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6 text-center text-lg-start hero-content">
        <h1>Delicious <span style="color:#944343;">Food</span>
        Delivered Fast </h1>
        <p>
          Enjoy your favorite meals from our café with quick delivery 
          and amazing taste. Fresh, hot and made with love ❤️
        </p>

        <a href="menu.php" class="order-btn">
          Order Now
        </a>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-lg-6 text-center hero-img">
        <img src="./images/foodpatner.png" alt="Delivery Boy">
      </div>

    </div>
  </div>
</section>

<section id="menu" class="container my-5">

  <h2 class="text-center mb-4" style="font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif; color:#4e1414;">Our Menu</h2>

  <div class="row g-4">

    <!-- ITEM TEMPLATE (COPY 8 TIMES) -->

    <!-- 1 Burger -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/burger1.png" class="img-fluid" style="height:150px; object-fit:contain;">
        <h5 class="mt-2">Burger</h5>
        <p>₹120</p>

        <div class="d-flex justify-content-center align-items-center gap-2">

          <button onclick="decreaseQty('Burger',120)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>

          <span id="qty-Burger">0</span>

          <button onclick="increaseQty('Burger',120)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>

        </div>
      </div>
    </div>

    <!-- 2 Pizza -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/pizza.png" class="img-fluid" style="height:150px;">
        <h5 class="mt-2">Pizza</h5>
        <p>₹250</p>

        <div class="d-flex justify-content-center gap-2">
          <button onclick="decreaseQty('Pizza',250)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>
          <span id="qty-Pizza">0</span>
          <button onclick="increaseQty('Pizza',250)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 3 Pasta -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/pasta.png" class="img-fluid" style="height:150px;">
        <h5 class="mt-2">Pasta</h5>
        <p>₹180</p>

        <div class="d-flex justify-content-center gap-2">
          <button onclick="decreaseQty('Pasta',180)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>
          <span id="qty-Pasta">0</span>
          <button onclick="increaseQty('Pasta',180)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 4 Coffee -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/cofee.png" class="img-fluid" style="height:150px;">
        <h5 class="mt-2">Coffee</h5>
        <p>₹90</p>

        <div class="d-flex justify-content-center gap-2">
          <button onclick="decreaseQty('Coffee',90)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>
          <span id="qty-Coffee">0</span>
          <button onclick="increaseQty('Coffee',90)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 5 Sandwich -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/sanndwich.png" class="img-fluid" style="height:150px;">
        <h5 class="mt-2">Sandwich</h5>
        <p>₹100</p>

        <div class="d-flex justify-content-center gap-2">
          <button onclick="decreaseQty('Sandwich',100)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>
          <span id="qty-Sandwich">0</span>
          <button onclick="increaseQty('Sandwich',100)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 6 Dessert -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/dessert.png" class="img-fluid" style="height:150px;">
        <h5 class="mt-2">Dessert</h5>
        <p>₹150</p>

        <div class="d-flex justify-content-center gap-2">
          <button onclick="decreaseQty('Dessert',150)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>
          <span id="qty-Dessert">0</span>
          <button onclick="increaseQty('Dessert',150)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 7 Cold Drink -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/cock.png" class="img-fluid" style="height:150px;">
        <h5 class="mt-2">Cold Drink</h5>
        <p>₹70</p>

        <div class="d-flex justify-content-center gap-2">
          <button onclick="decreaseQty('Cold Drink',70)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>
          <span id="qty-ColdDrink">0</span>
          <button onclick="increaseQty('Cold Drink',70)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- 8 Combo -->
    <div class="col-md-3">
      <div class="card text-center p-3 shadow-sm">
        <img src="images/items.png" class="img-fluid" style="height:150px;">
        <h5 class="mt-2">Combo Meal</h5>
        <p>₹299</p>

        <div class="d-flex justify-content-center gap-2">
          <button onclick="decreaseQty('Combo Meal',299)" class="btn btn-danger btn-sm">
            <i class="bi bi-dash"></i>
          </button>
          <span id="qty-ComboMeal">0</span>
          <button onclick="increaseQty('Combo Meal',299)" class="btn btn-success btn-sm">
            <i class="bi bi-plus"></i>
          </button>
        </div>
      </div>
    </div>

  </div>
</section>
<section class="about-section" id="offer">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT VIDEO -->
      <div class="col-lg-6 about-video">
        <video autoplay muted loop playsinline>
          <source src="videos/about.mp4" type="video/mp4">
        </video>
      </div>

      <!-- RIGHT OFFER CONTENT -->
      <div class="col-lg-6 offer-pro">

        <span class="offer-tag">🔥 Limited Deal</span>

        <h1>
          Get <span>50% OFF</span><br>
          On Your Favorite Meals
        </h1>

        <p>
          Freshly prepared café food delivered fast at your doorstep.
          Enjoy hot & tasty meals anytime with our quick service.
        </p>

        <!-- BUTTONS -->
        <div class="mt-3">
          <a href="#menu" class="btn btn-outline-dark me-2">Explore Menu</a>
          <a href="#order" class="btn btn-warning">Order Now</a>
        </div>

        <!-- OFFER ITEMS -->
        <div class="offer-items mt-4">
          <div class="offer-item">
            <span>#Burger</span>
            <span class="price">₹120</span>
          </div>

          <div class="offer-item">
            <span>#Pizza</span>
            <span class="price">₹250</span>
          </div>

          <div class="offer-item">
            <span>#Cold Coffee</span>
            <span class="price">₹90</span>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<section class="why-us" >
  <div class="container text-center">
    <h2  style="font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif; color:#4e1414;">Why Choose Us</h2>

    <div class="row mt-4">

      <div class="col-md-3">
        <i class="bi bi-truck"></i>
        <h5>Fast Delivery</h5>
        <p>Quick and reliable service</p>
      </div>

      <div class="col-md-3">
        <i class="bi bi-cup-hot"></i>
        <h5>Fresh Food</h5>
        <p>Always freshly prepared meals</p>
      </div>

      <div class="col-md-3">
        <i class="bi bi-star"></i>
        <h5>Best Quality</h5>
        <p>Premium taste & hygiene</p>
      </div>

      <div class="col-md-3">
        <i class="bi bi-clock"></i>
        <h5>24/7 Service</h5>
        <p>Available anytime</p>
      </div>

    </div>
  </div>
</section>

<section class="about-aesthetic" id="about">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6 about-text">

        <h2>About Our Café</h2>

        <p>
          Welcome to our café, where every bite tells a story of freshness 
          and flavor. We believe food is not just a meal, but an experience 
          that brings comfort, joy, and connection.
        </p>

        <p>
          Our chefs prepare each dish with care using high-quality ingredients, 
          ensuring every order is served hot, fresh, and full of taste. 
          From crispy burgers to rich coffee, we bring the perfect blend 
          of taste and quality to your table.
        </p>

        <p>
          With fast delivery and a passion for excellence, we aim to create 
          moments you’ll love and flavors you’ll remember.
        </p>

        <a href="#menu" class="about-btn">Explore Menu</a>

      </div>

      <!-- RIGHT VIDEO -->
      <div class="col-lg-6 about-video">
        <video autoplay muted loop playsinline>
          <source src="videos/cafe.mp4" type="video/mp4">
        </video>
      </div>

    </div>
  </div>
</section>
<section id="order-section" class="mt-5">

  <!-- 🎥 Background Video -->
  <video autoplay muted loop id="bg-video">
    <source src="videos/formbg.mp4" type="video/mp4">
  </video>

  <!-- 💎 Glass Form -->
  <div class="order-box">

    <h2>Place Your Order</h2>

    <form method="POST">

      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="contact" placeholder="Contact" required>
      <input type="text" name="city" placeholder="City" required>
      <input type="text" name="address" placeholder="Address" required>

      <!-- 🔽 ITEM DROPDOWN -->
      <select name="item" id="item-select" required>
        <option value="">Select Item</option>
        <option value="Burger" data-price="120">Burger</option>
        <option value="Pizza" data-price="250">Pizza</option>
        <option value="Pasta" data-price="180">Pasta</option>
        <option value="Coffee" data-price="90">Coffee</option>
        <option value="Sandwich" data-price="100">Sandwich</option>
        <option value="Dessert" data-price="150">Dessert</option>
        <option value="Cold Drink" data-price="70">Cold Drink</option>
        <option value="Combo Meal" data-price="299">Combo Meal</option>
      </select>

      <!-- 💰 PRICE AUTO -->
      <input type="text" name="price" id="price" placeholder="Price" readonly>

      <button type="submit" name="submit">Order Now</button>

    </form>

  </div>
</section>

<footer class="footer-pro">

  <div class="container">
    <div class="row">

      <!-- 🔷 1. LEFT (LOGO + ABOUT) -->
      <div class="col-lg-4 footer-col">
        <h2 class="footer-logo">Café Delight</h2>

        <p class="footer-desc">
          Experience the perfect blend of taste and comfort. 
          Freshly prepared meals, rich coffee, and quick delivery 
          to brighten your day.
        </p>
      </div>

      <!-- 🔷 2. MIDDLE (QUICK LINKS) -->
      <div class="col-lg-4 footer-col footer-links-box">
        <h4>Quick Links</h4>

        <ul class="footer-links">
          <li><i class="bi bi-circle-fill"></i> <a href="#home">Home</a></li>
          <li><i class="bi bi-circle-fill"></i> <a href="#menu">Menu</a></li>
          <li><i class="bi bi-circle-fill"></i> <a href="#offer">Offers</a></li>
          <li><i class="bi bi-circle-fill"></i> <a href="#about">About</a></li>
          <li><i class="bi bi-circle-fill"></i> <a href="#order">Order</a></li>
        </ul>
      </div>

      <!-- 🔷 3. RIGHT (CONTACT INFO) -->
      <div class="col-lg-4 footer-col">
        <h4>Contact Info</h4>

        <p class="contact-text">
          📍 21, MG Road, Freeganj Area,<br>
          Near City Mall, Gali No. 3,<br>
          Ujjain, Madhya Pradesh - 456010 <br><br>

          📞 +91 9876543210 <br>
          ✉️ cafedelight@gmail.com
        </p>

        <!-- SOCIAL ICONS -->
        <div class="footer-icons">
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>

    </div>

    <!-- MAP -->
    <div class="footer-map">
      <iframe 
        src="https://maps.google.com/maps?q=ujjain&t=&z=13&ie=UTF8&iwloc=&output=embed">
      </iframe>
    </div>

  </div>

  <!-- COPYRIGHT -->
  <div class="footer-bottom">
    <p>© 2026 Café Delight • All Rights Reserved</p>
  </div>

</footer>


<script>
let cart = {};

// SAFE ID FUNCTION
function makeId(name) {
  return name.replace(/\s+/g, '');
}

// INCREASE
function increaseQty(name, price) {
  if (!cart[name]) {
    cart[name] = { qty: 0, price: price };
  }

  cart[name].qty++;
  updateCart();
}

// DECREASE
function decreaseQty(name, price) {
  if (cart[name] && cart[name].qty > 0) {
    cart[name].qty--;

    if (cart[name].qty === 0) {
      delete cart[name];
    }
  }

  updateCart();
}

// UPDATE UI
function updateCart() {
  let total = 0;

  for (let item in cart) {
    let id = makeId(item);
    document.getElementById("qty-" + id).innerText = cart[item].qty;
    total += cart[item].qty * cart[item].price;
  }

  // RESET ZERO UI
  document.querySelectorAll("[id^='qty-']").forEach(el => {
    let name = el.id.replace("qty-", "");
    let found = Object.keys(cart).some(item => makeId(item) === name);

    if (!found) el.innerText = 0;
  });

  document.getElementById("total").innerText = total;

  // SEND TO PHP
  document.getElementById("cart-data").value = JSON.stringify(cart);
}
</script>

<script>function increaseQty(name, price) {

  if (!cart[name]) {
    cart[name] = { qty: 0, price: price };
  }

  cart[name].qty++;

  // 🔥 AUTO SELECT IN FORM
  let select = document.getElementById("item-select");
  for (let option of select.options) {
    if (option.value === name) {
      select.value = name;
      document.getElementById("price").value = price;
    }
  }

  updateCart();
}
</script>

<script>
// 🔥 CART COUNT UPDATE
function updateCartCount() {
  let totalQty = 0;

  for (let item in cart) {
    totalQty += cart[item].qty;
  }

  document.getElementById("cart-count").innerText = totalQty;
}

// CALL inside your existing updateCart()
function updateCart() {
  let total = 0;

  for (let item in cart) {
    let id = makeId(item);
    document.getElementById("qty-" + id).innerText = cart[item].qty;
    total += cart[item].qty * cart[item].price;
  }

  document.querySelectorAll("[id^='qty-']").forEach(el => {
    let name = el.id.replace("qty-", "");
    let found = Object.keys(cart).some(item => makeId(item) === name);

    if (!found) el.innerText = 0;
  });

  updateCartCount(); // 🔥 ADD THIS
}
</script>

<script>
document.getElementById("search").addEventListener("keyup", function() {
  let value = this.value.toLowerCase();
  let cards = document.querySelectorAll("#menu .card");

  cards.forEach(card => {
    let text = card.innerText.toLowerCase();
    card.parentElement.style.display = text.includes(value) ? "block" : "none";
  });
});
</script>
</body>
</html>
