<?php
session_start();
require 'config.php';

$is_authenticated = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="assets/css/teamstyle.css">
    <meta name="format-detection" content="telephone=no">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Open+Sans:wght@600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
</head>

<body>
    <div class="home-page-wrapper">
        <header class="header">
            <div class="header-logo">
                <img src="assets/img/LogoColoredwhite1.png" alt="Branchez Logo">
            </div>

            <div class="mobile-nav-toggle" id="mobileNavToggle">
                <i class="fas fa-bars"></i>
            </div>

            <nav class="navbar" id="myNavbar">
                <a href="home.php" class="nav-item">Home</a>
                <a href="services.php" class="nav-item">Services</a>
                <a href="about.php" class="nav-item active">About</a>
                <a href="contact.php" class="nav-item">Contact Us</a>
            </nav>

            <?php if ($is_authenticated): ?>
                <a href="admin.php" class="login-button" id="loginButton" style="text-decoration: none;">
                    <span>Admin</span>
                </a>
            <?php else: ?>
                <a href="login.php" class="login-button" style="text-decoration: none;">
                    <span>Log in</span>
                    <img src="assets/img/Frame.png" alt="Login Icon" class="login-icon">
                </a>
            <?php endif; ?>
        </header>

        <div class="mobile-nav-overlay" id="mobileNavOverlay">
            <div class="mobile-nav-header">
                <img src="assets/img/Logo White 4.png" alt="Mobile Logo" class="mobile-nav-logo" />
            </div>
            <a href="home.php" class="mobile-nav-item">Home</a>
            <a href="services.php" class="mobile-nav-item">Services</a>
            <a href="about.php" class="mobile-nav-item active">About</a>
            <a href="contact.php" class="mobile-nav-item">Contact Us</a>
            <?php if ($is_authenticated): ?>
                <a href="admin.php" class="mobile-nav-item" style="margin-top: auto;">Admin</a>
                <a href="logout.php" class="mobile-nav-item">Logout</a>
            <?php endif; ?>
            <div class="closebtn" id="closeMobileNav">&times;</div>
        </div>

        <div class="content-section div-1" id="section1">
            <div class="left-div">
                <div class="right-div-logos">
                    <h1>Who We Are</h1>
                </div>
                <br>
                <p class="right-div-paragraph">
                    Brancherz is a marketing agency, founded in 2024, offering smart, tailored solutions to fuel your
                    brand’s growth. From digital transformation to brand strategy, we help businesses connect, engage,
                    and thrive.
                    <br><br>
                    We craft tailored solutions to empower your brand's journey, igniting your competitiveness, and
                    guiding you to new heights!
                    <br>
                    10+ Years of pharma industry within different roles, Partners with the top-notch agencies in MENA,
                    <br>
                    Certified team (Med & Tech)
                </p>
                <br>
                <div class="right-div-buttons">
                    <button class="btn-contact" id="contactBtn" onclick="location.href='contact.php'">
                        <span>Contact Our Team</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="right-div">
                <div id="animated-photo-container">
                    <img id="animated-photo" src="assets/img/Property 1=Default (1).png" alt="Animated Scene">
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="footer-logo-container">
                <img src="assets/img/Logo Black 1.png" alt="Branchez Logo" class="footer-logo" style="cursor: pointer;" onclick="window.scrollTo({top: 0, behavior:'smooth'});">
            </div>

            <nav class="footer-nav">
                <a href="home.php">Home</a>
                <a href="services.php">Services</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
            </nav>

            <div class="social-media-icons-container">
                <div class="social-media-icons">
                    <a href="https://www.linkedin.com/company/brancherz" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer"><i
                            class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.facebook.com/brancherz" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/brancherz?igsh=MW1jN3Q5cnNra3I5cw%3D%3D" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@brancherz?_t=ZS-90NYqoAN3M0&_r=1" aria-label="Tiktok" target="_blank" rel="noopener noreferrer"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <div class="contact-details-group">
                <div class="contact-info">
                    <p><i class="fas fa-phone-alt"></i> <span><a href="tel:+971521471307" style="text-decoration: none; color: inherit;">+971 52147 1307</a> <br> <a href="tel:+2034229558" style="text-decoration: none; color: inherit;">+20 3 4229558</a></span> </p>
                </div>
                <div class="location-info">
                    <p><i class="fas fa-map-marker-alt"></i> Dubai, UAE <br> Alex, Egypt</p>
                </div>
                <div class="email-info">
                    <p><i class="fas fa-envelope"></i> <span>Business Inquiry: <br> <a href="mailto: info@brancherz.com" style="text-decoration: none; color: inherit;">info@brancherz.com</a></span> </p>
                </div>
            </div>
        </footer>
    </div>

    <script src="assets/js/teamscript.js"></script>
</body>

</html>