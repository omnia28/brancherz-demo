<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header("Location: login.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT * FROM contact_message ORDER BY created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $messages = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/teamstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
    <style>
        .messages-table-wrapper {
            width: 90%;
            margin: 40px auto;
            overflow-x: auto;
        }

        table.messages-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
            background-color: #f0f4f8;
            color: black;
        }

        .messages-table th,
        .messages-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .messages-table th {
            background-color: #91CC1F;
            color: #fff;
        }

        .messages-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .messages-table tr:hover {
            background-color: #f1f1f1;
        }

        h1 {
            text-align: center;
            margin-top: 40px;
        }

        @media (max-width: 480px) {

            .messages-table th,
            .messages-table td {
                padding: 8px 10px;
                font-size: 0.9em;
            }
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
                <a href="admin.php" class="nav-item">Dashboard</a>
                <a href="portfolio_leads.php" class="nav-item">Portfolio Leads</a>
                <a href="contact_messages.php" class="nav-item active">Contact Messages</a>
                <a href="home.php" class="nav-item">Website</a>
            </nav>

            <a href="logout.php" class="login-button" style="text-decoration: none;"><span>Log Out</span></a>
        </header>

        <div class="mobile-nav-overlay" id="mobileNavOverlay">
            <div class="mobile-nav-header">
                <img src="assets/img/Logo White 4.png" alt="Mobile Logo" class="mobile-nav-logo" />
            </div>
            <a href="admin.php" class="mobile-nav-item">Dashboard</a>
            <a href="portfolio_leads.php" class="mobile-nav-item">Portfolio Leads</a>
            <a href="contact_messages.php" class="mobile-nav-item active">Contact Messages</a>
            <a href="home.php" class="mobile-nav-item" style="margin-top: auto;">Website</a>
            <a href="logout.php" class="mobile-nav-item">Logout</a>
            <div class="closebtn" id="closeMobileNav">&times;</div>
        </div>

        <div>
            <h1>Contact Messages</h1>
            <div class="messages-table-wrapper">
                <table class="messages-table">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Message</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($messages)): ?>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td><?= htmlspecialchars($msg['full_name']) ?></td>
                                    <td><?= htmlspecialchars($msg['email']) ?></td>
                                    <td><?= htmlspecialchars($msg['phone_number']) ?></td>
                                    <td><?= htmlspecialchars($msg['message']) ?></td>
                                    <td><?= date("M d, Y h:i A", strtotime($msg['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No contact messages found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>