<?php
session_start();
require 'config.php';

$is_authenticated = isset($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $agree = isset($_POST['agree_to_marketing']) ? 1 : 0;

    $errors = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM portfolio_lead WHERE email = :email AND phone = :phone");
            $stmt->execute([
                ':email' => $email,
                ':phone' => $phone
            ]);
            $exists = $stmt->fetchColumn();

            if (!$exists) {
                $stmt = $pdo->prepare("INSERT INTO portfolio_lead (email, phone, agree_to_marketing) 
                                        VALUES (:email, :phone, :agree)");
                $stmt->execute([
                    ':email' => $email,
                    ':phone' => $phone,
                    ':agree' => $agree,
                ]);
            }

            header("Location: https://drive.usercontent.google.com/u/0/uc?id=1OZ0y9-OGbc-BngqsFXihQWDp9GkYMx-X&export=download");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brancherz</title>
    <link rel="stylesheet" href="assets/css/style2.css">
    <meta name="format-detection" content="telephone=no">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Open+Sans:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
</head>

<body>
    <div class="home-page-wrapper">
        <header class="header">
            <div class="header-logo">
                <img src="assets/img/LogoColoredwhite1.png" alt="Branchez Logo">
            </div>

            <?php if (!$is_authenticated): ?>
                <div class="mobile-login-icon" id="mobileLoginIcon">
                    <a href="login.php">
                        <i class="fa-regular fa-user user-icon"></i>
                    </a>
                </div>
            <?php endif; ?>

            <div class="mobile-nav-toggle" id="mobileNavToggle">
                <i class="fas fa-bars"></i>
            </div>

            <nav class="navbar" id="myNavbar">
                <a href="home.php" class="nav-item active">Home</a>
                <a href="services.php" class="nav-item">Services</a>
                <a href="about.php" class="nav-item">About</a>
                <a href="contact.php" class="nav-item">Contact Us</a>
            </nav>

            <?php if ($is_authenticated): ?>
                <a href="admin.php" class="login-button" id="loginButton" style="text-decoration: none;">
                    <span>Admin</span>
                </a>
            <?php else: ?>
                <a href="login.php" class="login-button" id="loginButton" style="text-decoration: none;">
                    <span>Log In</span>
                    <img src="assets/img/Frame.png" alt="Login Icon" class="login-icon">
                </a>
            <?php endif; ?>

            <div class="mobile-nav-overlay" id="mobileNavOverlay">
                <div class="mobile-nav-header">
                    <img src="assets/img/Logo White 4.png" alt="Mobile Logo" class="mobile-nav-logo" />
                </div>
                <a href="home.php" class="mobile-nav-item active">Home</a>
                <a href="services.php" class="mobile-nav-item">Services</a>
                <a href="about.php" class="mobile-nav-item">About</a>
                <a href="contact.php" class="mobile-nav-item">Contact Us</a>
                <?php if ($is_authenticated): ?>
                    <a href="admin.php" class="mobile-nav-item" style="margin-top: auto;">Admin</a>
                    <a href="logout.php" class="mobile-nav-item">Logout</a>
                <?php endif; ?>
                <div class="closebtn" id="closeMobileNav">&times;</div>
            </div>
        </header>

        <div class="content-section div-1" id="section1">
            <div class="left-div">

                <div class="right-div-logos">
                    <div class="logo-wrapper logo1-wrapper">
                        <img src="assets/img/Asset 4@4x 1.png" alt="Logo A" class="right-div-logo logo1">
                    </div>
                    <div class="logo-wrapper logo2-wrapper">
                        <img src="assets/img/Asset 9@4x 1.png" alt="Logo B" class="right-div-logo logo2">
                    </div>
                </div>
                <br>
                <!-- Paragraph -->
                <p class="right-div-paragraph">
                    Together, we craft tailored solutions to empower your brand's journey, fueling
                    your growth, igniting your competitiveness, and guiding you to new heights.
                    <br><br>
                    10+ Years of pharma industry within different roles. Partners with the top-notch agencies in the
                    MENA region.
                </p>
                <br>
                <div class="right-div-buttons">
                    <button class="btn-watch-journey" id="watchJourneyBtn"><span>Watch our journey</span>
                        <i class="fas fa-arrow-right"></i></button>
                    <button class="btn-more-about-us" onclick="location.href='about.php'">
                        More about us
                    </button>
                </div>
            </div>
            <div class="right-div">
                <div id="animated-photo-container">
                    <video id="scroll-video" muted playsinline webkit-playsinline preload="auto">
                        <source src="assets/img/output2.mov" type="video/quicktime; codecs=hvc1" />
                        <source src="assets/img/output.webm" type="video/webm">
                    </video>
                </div>
            </div>
        </div>

        <div class="content-section div-2" id="section2">
            <div class="services-sticky-wrapper">
                <h1 class="section-title services-title" style="white-space: pre-wrap;">Our<br>Services</h1>
                <div class="services-scroll-animation-container">
                    <div class="layer-group">
                        <img class="services-frame base-nest" src="assets/img/nest2.png" alt="Nest Base">
                        <div class="ellipse-container">
                            <div class="ellipse"></div>
                        </div>
                        <div class="services-frame content-layer"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-section div-3" id="section3">
            <h1 class="section-title trusted-by-title">Trusted by</h1>

            <div class="logos" style="margin: 0; padding: 0;">
                <img src="assets/img/logosdesktop3.svg" class="logos-desktop">
                <img src="assets/img/logos-mobile3.svg" class="logos-mobile">
            </div>
            <p class="third-parties">Some of the projects were delivered through 3<sup>rd</sup> parties</p>
        </div>

        <div class="content-section div-4" id="section4">
            <h1 class="section-title ready-to-grow-title">READY TO GROW?</h1>
            <p class="ready-to-grow-subtitle">Ready to Elevate Your Business? Let’s Drive Growth Together and Achieve Success!</p>

            <div class="email-phone-prompt">
                <img src="assets/img/Frame (1).png">
                <p class="prompt-text">Drop your email and phone number so you can see our portfolio</p>
            </div>

            <form id="portfolioForm" class="portfolio-form" method="POST" action="home.php">
                <input type="email" name="email" id="emailInput" placeholder="Enter your email" class="form-input" required>
                <input type="tel" name="phone" id="phoneInput" placeholder="Enter your Phone number" class="form-input" required>
                <div class="agreement-checkbox">
                    <label for="agreeCheckbox">
                        <input type="checkbox" id="agreeCheckbox" name="agree_to_marketing" value="1">
                        <span class="checkmark"></span>
                        I agree to receive marketing communications
                    </label>
                </div>
                <button type="submit" id="downloadPortfolioBtn" class="download-button">
                    Download <i class="fas fa-arrow-down"></i>
                </button>
            </form>
        </div>

        <div id="videoModal" class="video-modal">
            <div class="video-modal-content">
                <span class="close-video-btn" id="closeVideoBtn">&times;</span>
                <video id="journeyVideo" controls playsinline webkit-playsinline>
                    <source src="assets/img/brancherz Grow (2).mp4" type="video/mp4" media="(max-width: 768px)">
                    <source src="assets/img/brancherz Grow desktop.mp4" type="video/mp4" media="(min-width: 769px)">
                    Your browser does not support the video tag.
                </video>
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

        <div id="messageModal" class="modal" style="display:none;">
            <div class="modal-content">
                <span class="close-button" id="modalCloseBtn">&times;</span>
                <p id="modalMessage"></p>
            </div>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
    <script>
        const video = document.getElementById("scroll-video");
        const section1 = document.getElementById("section1");
        const section2 = document.getElementById("section2");

        function unlockVideoPlayback() {
            const playPromise = video.play();

            if (playPromise !== undefined) {
                playPromise.then(_ => {
                    video.pause();
                }).catch(error => {
                    console.error("Video unlock failed:", error);
                });
            }
        }

        document.addEventListener('touchstart', unlockVideoPlayback, {
            once: true
        });
        document.addEventListener('click', unlockVideoPlayback, {
            once: true
        });

        let speedFactor = window.innerWidth <= 768 ? 1.5 : 5;

        window.addEventListener("resize", () => {
            speedFactor = window.innerWidth <= 768 ? 1.5 : 5;
        });

        window.addEventListener("scroll", () => {
            const scrollY = window.scrollY;
            const section1Top = section1.offsetTop;
            const section2Top = section2.offsetTop;
            const section1Height = section2Top - section1Top;

            if (scrollY >= section1Top && scrollY < section2Top) {
                let scrollProgress = (scrollY - section1Top) / section1Height;
                scrollProgress = Math.min(scrollProgress * speedFactor, 1);
                video.currentTime = scrollProgress * video.duration;
            } else if (scrollY >= section2Top) {
                video.currentTime = video.duration;
            } else if (scrollY < section1Top) {
                video.currentTime = 0;
            }
        });
    </script>
</body>

</html>