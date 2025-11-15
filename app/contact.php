<?php
session_start();
require "config.php";

$is_authenticated = isset($_SESSION['user_id']);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    $fullName    = trim($_POST["fullName"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $phoneNumber = trim($_POST["phoneNumber"] ?? "");
    $message     = trim($_POST["message"] ?? "");

    if ($fullName && $email && $phoneNumber && $message) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_message (full_name, email, phone_number, message) 
                                VALUES (:fullName, :email, :phoneNumber, :message)");
            $stmt->execute([
                ":fullName"    => $fullName,
                ":email"       => $email,
                ":phoneNumber" => $phoneNumber,
                ":message"     => $message,
            ]);
            echo json_encode(["type" => "success", "text" => "Your message has been sent successfully!"]);
        } catch (PDOException $e) {
            echo json_encode(["type" => "error", "text" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["type" => "error", "text" => "Please fill in all fields."]);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact us</title>
    <link rel="stylesheet" href="assets/css/contactstyle2.css">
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
                <a href="about.php" class="nav-item">About</a>
                <a href="contact.php" class="nav-item active">Contact Us</a>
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
                <a href="home.php" class="mobile-nav-item">Home</a>
                <a href="services.php" class="mobile-nav-item">Services</a>
                <a href="about.php" class="mobile-nav-item">About</a>
                <a href="contact.php" class="mobile-nav-item active">Contact Us</a>
                <?php if ($is_authenticated): ?>
                    <a href="admin.php" class="mobile-nav-item" style="margin-top: auto;">Admin</a>
                    <a href="logout.php" class="mobile-nav-item">Logout</a>
                <?php endif; ?>
                <div class="closebtn" id="closeMobileNav">&times;</div>
            </div>
        </header>

        <div class="contact-page-wrapper">
            <div class="contact-content">
                <div class="contact-form-container">
                    <form id="contactForm" method="POST" action="">
                        <div class="form-group">
                            <div id="formMessage" style="margin-bottom: 10px; font-weight:600;"></div>
                            <label for="fullName">Full Name</label>
                            <input type="text" id="fullName" name="fullName" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group phone">
                                <label for="phoneNumber">Phone Number</label>
                                <input type="tel" id="phoneNumber" name="phoneNumber" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>
                        <div class="send-button-container">
                            <button type="submit" class="send-message-button">Send Message</button>
                        </div>
                    </form>
                    <div class="contact-details-group">
                        <div class="contact-info">
                            <p><i class="fas fa-phone-alt"></i> <span><a href="tel:+971521471307" style="text-decoration: none; color: inherit;">+971 52147 1307</a> <br> <a href="tel:+2034229558" style="text-decoration: none; color: inherit;">+20 3 4229558</a></span> </p>
                        </div>
                        <div class="location-info">
                            <p>
                                <i class="fas fa-map-marker-alt"></i> Dubai, UAE <br /> Alex, Egypt
                            </p>
                        </div>
                        <div class="email-info">
                            <p>
                                <p><i class="fas fa-envelope"></i> <span>Business Inquiry: <br> <a href="mailto: info@brancherz.com" style="text-decoration: none; color: inherit;">info@brancherz.com</a></span> </p>
                            </p>
                        </div>
                        <div class="social-media-icons-container">
                            <div class="social-media-icons">
                                <a href="https://www.linkedin.com/company/brancherz" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><img src="assets/img/1.png" /></a>
                                <a href="https://www.facebook.com/brancherz" target="_blank" rel="noopener noreferrer" aria-label="Facebook" style="z-index: 99;"><img src="assets/img/2.png" style="z-index: 99;"/></a>
                                <a href="https://www.instagram.com/brancherz?igsh=MW1jN3Q5cnNra3I5cw%3D%3D" aria-label="Instagram" style="z-index: 99;"><img src="assets/img/3.png" style="z-index: 99;" /></a>
                                <a href="https://www.tiktok.com/@brancherz?_t=ZS-90NYqoAN3M0&_r=1" aria-label="Tiktok" target="_blank" rel="noopener noreferrer" style="z-index: 99;"><img src="assets/img/tiktok-icon.png" style="z-index: 99;" /></a>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="contact-image-container">
                    <div id="eagleimagecontainer">
                        <img id="eagleimage" src="assets/img/ee.png" alt="Contact Image Placeholder" />
                        <div class="gradient-click-overlay" id="gradientOverlay">
                            <div class="overlay-content" id="overlayContent">
                                <i class="fa-solid fa-arrow-up scroll-up-icon arrow" id="scrollToFooter"></i>
                                <div class="text">Get in touch</div>
                            </div>
                        </div>
                        <div class="contact-footer" id="contactFooter">
                            <div class="footer-content">
                                <div class="footer-items-container">
                                    <div class="footer-item">
                                        <div class="footer-icon">
                                            <i class="fas fa-phone-alt" style="transform: scaleX(-1);"></i>
                                        </div>
                                        <p><span><a href="tel:+971521471307" style="text-decoration: none; color: inherit;">+971 52147 1307</a></span></p>
                                        <p><span><a href="tel:+2034229558" style="text-decoration: none; color: inherit;">+20 3 4229558</a></span></p>
                                    </div>
                                    <div class="footer-item">
                                        <div class="footer-icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <p>Dubai, UAE</p>
                                        <p>Alex, Egypt</p>
                                    </div>
                                    <div class="footer-item">
                                        <div class="footer-icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <p>Business Inquiry:</p>
                                        <p><span><a href="mailto: info@brancherz.com" style="text-decoration: none; color: inherit;">info@brancherz.com</a></span></p>
                                    </div>
                                </div>
                                <div class="footer-social">
                                    <div class="footer-social-icons">
                                        <a href="https://www.linkedin.com/company/brancherz" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer"><i
                            class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.facebook.com/brancherz" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/brancherz?igsh=MW1jN3Q5cnNra3I5cw%3D%3D" aria-label="Instagram"><i class="fab fa-instagram" target="_blank" rel="noopener noreferrer"></i></a>
                    <a href="https://www.tiktok.com/@brancherz?_t=ZS-90NYqoAN3M0&_r=1" aria-label="Tiktok"><i class="fab fa-tiktok" target="_blank" rel="noopener noreferrer"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="messageModal" class="modal">
            <div class="modal-content">
                <span class="close-button" id="modalCloseBtn">&times;</span>
                <p id="modalMessage"></p>
            </div>
        </div>
    </div>

    <script src="assets/js/teamscript.js"></script>
    <script>
        document.getElementById("contactForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            formData.append("ajax", "1");

            fetch("", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    const msgDiv = document.getElementById("formMessage");
                    const button = document.querySelector(".send-message-button");

                    msgDiv.textContent = data.text;
                    msgDiv.style.color = (data.type === "error") ? "#FF4444" : "#8cc63f";

                    if (data.text) {
                        button.classList.add("no-margin");
                    } else {
                        button.classList.remove("no-margin");
                    }

                    if (data.type === "success") {
                        form.reset();
                    }
                })
                .catch(err => {
                    const msgDiv = document.getElementById("formMessage");
                    const button = document.querySelector(".send-message-button");

                    msgDiv.textContent = "Unexpected error: " + err;
                    msgDiv.style.color = "#FF4444";

                    button.classList.add("no-margin");
                });
        });
    </script>


</body>

</html>