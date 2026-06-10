<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Experience - Resort</title>
<link rel="icon" type="image/x-icon" href="/images/favicon.png">
<link rel="preload" as="image" href="./images/Sunset-yoga.jpg" fetchpriority="high">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="Experience.css">
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="app.css">
<link rel="stylesheet" href="queries.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container">
    <div class="logo">
        <a href="index.html">Micasa Resort</a>
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="About Us.php">About Us</a></li>
        <li><a href="experience.php" class="active">Experience</a></li>
        <li><a href="booking.php">Booking</a></li>
    </ul>

    <div class="nav-cta">
        <a href="booking.php" class="btn">Book Now</a>
    </div>
    </div>
</nav>

<!-- HERO -->
<section class="experience-hero">
    <div class="overlay">
    <h1>Our Experiences</h1>
    <p>Explore what makes your stay unforgettable</p>
    </div>
</section>

<!-- EXPERIENCE CARDS -->
<section class="experience-section">
    <div class="container">
    <h2 class="section-title">What We Offer</h2>

    <div class="experience-grid">

        <!-- Card 1 -->
        <div class="experience-card">
        <img src="images/beachview.jpg" alt="Rooms">
        <h3>Luxury Rooms</h3>
        <p>Comfortable and stylish rooms for relaxation.</p>
        <a href="booking.php" class="btn">Book Now</a>
        </div>

        <!-- Card 2 -->
        <div class="experience-card">
        <img src="images/beautiful-tropical.jpg" alt="Pool">
        <h3>Swimming Pool</h3>
        <p>Enjoy our refreshing pool with a beautiful view.</p>
        <a href="booking.php" class="btn">Book Now</a>
        </div>

        <!-- Card 3 -->
        <div class="experience-card">
        <img src="images/dinning.jpg" alt="Dining">
        <h3>Fine <br> Dining</h3>
        <p>Delicious meals prepared by expert chefs.</p>
        <a href="booking.php" class="btn">Book Now</a>
        </div>

        <!-- Card 4 -->
        <div class="experience-card">
        <img src="images/gym.jpg" alt="exercise">
        <h3>Wellness Center</h3>
        <p>Rejuvenate your body and mind at our gym.</p>
        <a href="booking.php" class="btn">Book Now</a>
        </div>

    </div>
    </div>
</section>

<!-- FEATURED EXPERIENCE -->
<section class="featured">
    <div class="container featured-grid">

    <div class="featured-image">
        <img src="images/bridge.jpg" alt="Adventure">
    </div>

    <div class="featured-text">
        <h2>Outdoor Adventures</h2>
        <p>
        Experience exciting outdoor activities including hiking, nature walks, 
        and guided tours designed to connect you with nature.
        </p>
        <a href="booking.php" class="btn">Explore Now</a>
    </div>

    </div>
</section>

<!-- GALLERY -->
<section class="gallery">
    <div class="container">
    <h2 class="section-title">Gallery</h2>

    <div class="gallery-grid">
        <img src="images/Sunset-yoga.jpg" alt="sunset yoga">
        <img src="images/outdoordinner.jpg" alt="outdoor dinner">
        <img src="images/beachwalk.jpg" alt="beach walk">
        <img src="images/clear-view.jpg" alt="clear view">
        <img src="images/water rafting.jpg" alt="water rafting">
        <img src="images/boat riding.jpg" alt="boat riding">
    </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
    <h2>Ready for an unforgettable experience?</h2>
    <a href="booking.php" class="btn">Book Your Stay</a>
    </div>
</section>

<section class="footer-section">
    <!--FOOTER-->
<footer class="footer">
    <div class="footer-container">
        <!-- Links Section -->
        <div class="footer-grid">

            <div class="footer-column">
                <h4>Partners</h4>
                <ul>
                    <li><a href="https://www.Booking.com">Booking.com</a></li>
                    <li><a href="https://www.expedia.com">Expedia</a></li>
                    <li><a href="https://www.tripadvisor.com">TripAdvisor</a></li>
                    <li><a href="https://www.hotels.com">Hotels.com</a></li>
                    <li><a href="https://www.airbnb.com">Airbnb</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Support</h4>
                <ul>
                    <li><a href="Booking.php">Booking</a></li>
                    <li><a href="#">Contact Customer Service</a></li>
                    <li><a href="#">Guides</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Company</h4>
                <ul>
                    <li><a href="About Us.php">About</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Jobs</a></li>
                    <li><a href="#">Press</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Terms of service</a></li>
                    <li><a href="#">Privacy policy</a></li>
                    <li><a href="#">License</a></li>
                </ul>
            </div>
        <ul class="social-icons-container">
        <li><img class="social-icons" src="images/logo-instagram.svg" alt="instagram logo" onclick="window.open
        ('https://www.instagram.com')"></li>
        <li><img class="social-icons" src="images/logo-facebook.svg" alt="facebook logo" onclick="window.open
        ('https://www.facebook.com')"></li>
        <li><img class="social-icons" src="images/logo-tiktok.svg" alt="tiktok logo" onclick="window.open
        ('https://www.tiktok.com')"></li>
        <li><img class="social-icons" src="images/logo-x.svg" alt="x logo" onclick="window.open
        ('https://www.x.com')"></li>
        <li><img class="social-icons" src="images/logo-youtube.svg" alt="youtube logo" onclick="window.open
        ('https://www.youtube.com')"></li>
        </ul>

    <!-- Copyright -->
    <p class="footer-copy">
        © 2026 MiCasa, Inc. All rights reserved.
    </p>

        </div>

    </div>
</footer>
</section>

</body>
</html>