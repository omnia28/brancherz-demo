<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header("Location: login.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM portfolio_lead");
    $portfolio_count = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_message");
    $contact_count = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $users_count = $stmt->fetchColumn();
} catch (PDOException $e) {
    $portfolio_count = $contact_count = $users_count = 0;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/teamstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
    <style>
        .dashboard {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin: 0px auto;
            max-width: 1000px;
        }

        .dashboard-box {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            flex: 1 1 250px;
            margin: 20px;
            padding: 30px;
            text-align: center;
            transition: transform 0.2s;
        }

        .dashboard-box:hover {
            transform: translateY(-5px);
        }

        .dashboard-box h2 {
            font-size: 2.5em;
            margin-bottom: 10px;
            color: #2C3E50;
        }

        .dashboard-box p {
            font-size: 1.2em;
            color: #7F8C8D;
        }

        .dashboard-box i {
            font-size: 2em;
            margin-bottom: 10px;
            color: #91CC1F;
        }
    </style>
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
                <a href="admin.php" class="nav-item active">Dashboard</a>
                <a href="portfolio_leads.php" class="nav-item">Portfolio Leads</a>
                <a href="contact_messages.php" class="nav-item">Contact Messages</a>
                <a href="home.php" class="nav-item">Website</a>
            </nav>
            <a href="logout.php" class="login-button" style="text-decoration: none;"><span>Log Out</span></a>
        </header>

        <div class="mobile-nav-overlay" id="mobileNavOverlay">
            <div class="mobile-nav-header">
                <img src="assets/img/Logo White 4.png" alt="Mobile Logo" class="mobile-nav-logo" />
            </div>
            <a href="admin.php" class="mobile-nav-item active">Dashboard</a>
            <a href="portfolio_leads.php" class="mobile-nav-item">Portfolio Leads</a>
            <a href="contact_messages.php" class="mobile-nav-item">Contact Messages</a>
            <a href="home.php" class="mobile-nav-item" style="margin-top: auto;">Website</a>
            <a href="logout.php" class="mobile-nav-item">Logout</a>
            <div class="closebtn" id="closeMobileNav">&times;</div>
        </div>

        <div class="content-section">
            <div class="dashboard">
                <a href="portfolio_leads.php" class="dashboard-box" style="text-decoration: none;">
                    <i class="fas fa-briefcase"></i>
                    <h2><?= $portfolio_count ?></h2>
                    <p>Portfolio Leads</p>
                </a>
                <a href="contact_messages.php" class="dashboard-box" style="text-decoration: none;">
                    <i class="fas fa-envelope"></i>
                    <h2><?= $contact_count ?></h2>
                    <p>Contact Messages</p>
                </a>
                <div class="dashboard-box">
                    <i class="fas fa-users"></i>
                    <h2><?= $users_count ?></h2>
                    <p>Registered Users</p>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>