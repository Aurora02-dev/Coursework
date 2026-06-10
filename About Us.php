<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us</title>
<link rel="icon" type="image/x-icon" href="/images/favicon.png">
<link rel="preload" as="image" href="./images/Relaxation.jpg" fetchpriority="high">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="app.css">
<link rel="stylesheet" href="About Us.css">
<link rel="stylesheet" href="navbar.css">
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
        <li><a href="About Us.php" class="active">About Us</a></li>
        <li><a href="experience.php">Experience</a></li>
        <li><a href="booking.php">Booking</a></li>
    </ul>

    <div class="nav-cta">
        <a href="booking.php" class="btn">Book Now</a>
    </div>
    </div>
</nav>

<!-- HERO / BANNER -->
<section class="about-hero">
    <div class="about-overlay">
    <h1>About Our Resort</h1>
    <p>Discover our story, mission, and what makes us special</p>
    </div>
</section>

<!-- OUR STORY -->
<section class="about-section">
    <div class="container about-grid">
    <div class="about-text">
        <h2>Our Story</h2>
        <p>
        Founded with a passion for hospitality, our resort was created to provide a peaceful escape 
        from everyday life. We combine luxury, nature, and comfort to give our guests an unforgettable experience.
        </p>
        <p>
        Over the years, we have grown into a destination known for exceptional service, breathtaking views, 
        and a commitment to excellence.
        </p>
    </div>

    <div class="about-image">
        <img src="images/relax.jpg" alt="Resort View">
    </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section class="mission">
    <div class="container mission-grid">

    <div class="mission-card">
        <h3>Our Mission</h3>
        <p>
        To provide world-class hospitality and create memorable experiences for every guest.
        </p>
    </div>

    <div class="mission-card">
        <h3>Our Vision</h3>
        <p>
        To become a leading resort destination known for luxury, relaxation, and exceptional service.
        </p>
    </div>

    </div>
</section>

<!-- TEAM SECTION -->
<section class="team">
    <div class="container">
    <h2 class="section-title">Meet Our Team</h2>

    <div class="team-grid">

        <div class="team-card">
        <img src="images/Myedit2.jpg" alt="Manager">
        <h4>Ajungo Caleb Christian</h4>
        <span>General Manager</span>
        </div>

        <div class="team-card">
        <img src="images/Professor.jpg" alt="Chef">
        <h4>Sergio Marquina</h4>
        <span>Head Chef</span>
        </div>

        <div class="team-card">
        <img src="images/Natasha_Romanov.jpg" alt="Spa Manager">
        <h4>Natasha Romanov</h4>
        <span>Spa Manager</span>
        </div>

    </div>
    </div>
</section>

<!-- LOCATION -->
<section class="location">
    <div class="container">
    <h2 class="section-title">Our Location</h2>
    <p>
        Located in a serene environment surrounded by nature, our resort offers the perfect escape 
        while remaining accessible to nearby attractions.
    </p>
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
                    <li><a href="https://www.tripAdvisor.com">TripAdvisor</a></li>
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
                    <li><a href="AboutUs.php">About</a></li>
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