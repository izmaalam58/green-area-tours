<?php
session_start();
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Area Tours</title>
    <link rel="stylesheet" href="style.css">
     
</head>
<body data-loggedin="<?php echo isset($_SESSION['user_name']) ? '1' : '0'; ?>">

<header>
    <nav class="navbar">
        <h1 class="logo">🌿 Green Area Tours</h1>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#destination">Destinations</a></li>
            <li><a href="#packages">Packages</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#booking">Booking</a></li>
            <?php if(isset($_SESSION['user_name'])) { ?>

        <!-- AFTER LOGIN -->
        <li><span style="color:green; font-weight:bold;">
            Welcome, <?php echo $_SESSION['user_name']; ?>
        </span></li>
        <li><a href="my_bookings.php">My Bookings</a></li>
        <li><a href="logout.php">Logout</a></li>

    <?php } else { ?>

        <!-- BEFORE LOGIN -->
        <li><a href="#" onclick="openLogin()">Login</a></li>
        <li><a href="#" onclick="openSignup()">Sign Up</a></li>

    <?php } ?>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<!-- HOME -->
<section id="home" class="home">
    <div class="overlay">
        <h2>Explore Pakistan Like Never Before</h2>
        <p>Your dream journey starts here ✈️</p>
        <button onclick="scrollToSection('booking')">Book Now</button>
    </div>
</section>

<!-- DESTINATIONS -->
<section id="destinations">
    <h2>Top Destinations</h2>
    <div class="cards">
        <div class="card">
            <img src="hunza-valley.jpg" alt="Hunza">
            <h3>Hunza Valley</h3>
        </div>

        <div class="card">
            <img src="sakardu.jpg" alt="Skardu">
            <h3>Skardu</h3>
        </div>

        <div class="card">
            <img src="murree.jpg" alt="Murree">
            <h3>Murree</h3>
        </div>
    </div>
</section>

<!-- PACKAGES -->
<section id="packages">
    <h2>Tour Packages</h2>
    <div class="cards">
        <div class="card">
            <h3>3 Days Trip</h3>
            <p>Rs. 15,000</p>
            <button onclick="selectPackage('3 Days Trip')">Select</button>
        </div>

        <div class="card">
            <h3>5 Days Trip</h3>
            <p>Rs. 25,000</p>
            <button onclick="selectPackage('5 Days Trip')">Select</button>
        </div>
    </div>
</section>

<!-- GALLERY -->
<section id="gallery">
    <h2>Gallery</h2>
    <div class="gallery">
        <img src="gallary-image1.jpg">
        <img src="gallary-image2.jpg">
        <img src="gallary-image3.jpg">
        <img src="gallary-image4.jpg">
        <img src="gallary-image5.jpg">
        <img src="gallary-image6.jpg">
    </div>
</section>

<!-- BOOKING -->
<section id="booking">
    <h2>Book Your Trip</h2>
    <form onsubmit="submitBooking(event)">
        <input type="text" id="name" placeholder="Your Name" required>
        <input type="email" id="email" placeholder="Email" required>
        <select id="package">
            <option value="">Select Package</option>
            <option>3 Days Trip</option>
            <option>5 Days Trip</option>
        </select>
        <select id="destination">
            <option value="">Select Destination</option>
            <option value="Hunza Valley">hunza Valley</option>
            <option value="Skardu">Skardu</option>
            <option value="Murree">Murree</option>
        </select>
        <button type="submit">Book Now</button>
    </form>
</section>


<!-- CONTACT -->
<section id="contact">
    <h2>Contact Us</h2>
    <p>Email: greenareatours@gmail.com</p>
    <p>Phone: 0300-1234567</p>
</section>

<div id="signupModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeSignup()">&times;</span>
    <h2>Sign Up</h2>
    
    <form id="signupForm">
        <input type="text" id="signupName" name="name" placeholder="Full Name" required>
        <input type="email" id="signupEmail" name="email" placeholder="Email" required>
        <input type="password" id="signupPassword" name="password" placeholder="Password" required>
        <button type="submit">Create Account</button>
    </form>
    
    <div id="signupMessage" style="margin-top: 15px; font-weight: bold; text-align: center;"></div>
  </div>
</div>
<div id="loginModal" class="modal">
  <div class="modal-content">

    <span class="close" onclick="closeLogin()">&times;</span>

    <h2>Login</h2>

    <form id="loginForm">
        <input type="email" id="loginEmail" placeholder="Email" required>
        <input type="password" id="loginPassword" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <div id="loginMessage"></div>

  </div>
</div>
<div id="globalPopup" class="popup-overlay">
    <div class="popup-box">
        <h2 id="popupTitle">Message</h2>
        <p id="popupText"></p>
        <button id="popupBtn" onclick="closePopup()">OK</button>
    </div>
</div>
<script src="script.js"></script>

</body>
</html>