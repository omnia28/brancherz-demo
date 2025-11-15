<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header("Location: login.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT * FROM portfolio_lead ORDER BY created_at DESC");
    $leads = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $leads = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Leads - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/teamstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
    <style>
        .leads-table-wrapper {
            width: 90%;
            margin: 40px auto;
            overflow-x: auto;
        }

        table.leads-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
            background-color: #f0f4f8;
            color: black;
        }

        .leads-table th,
        .leads-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .leads-table th {
            background-color: #91CC1F;
            color: #fff;
        }

        .leads-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .leads-table tr:hover {
            background-color: #f1f1f1;
        }

        h1 {
            text-align: center;
            margin-top: 40px;
        }

        @media (max-width: 480px) {
            .leads-table th,
            .leads-table td {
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
                <a href="portfolio_leads.php" class="nav-item active">Portfolio Leads</a>
                <a href="contact_messages.php" class="nav-item">Contact Messages</a>
                <a href="home.php" class="nav-item">Website</a>
            </nav>

            <a href="logout.php" class="login-button" style="text-decoration: none;"><span>Log Out</span></a>
        </header>

        <div class="mobile-nav-overlay" id="mobileNavOverlay">
            <div class="mobile-nav-header">
                <img src="assets/img/Logo White 4.png" alt="Mobile Logo" class="mobile-nav-logo" />
            </div>
            <a href="admin.php" class="mobile-nav-item">Dashboard</a>
            <a href="portfolio_leads.php" class="mobile-nav-item active">Portfolio Leads</a>
            <a href="contact_messages.php" class="mobile-nav-item">Contact Messages</a>
            <a href="home.php" class="mobile-nav-item" style="margin-top: auto;">Website</a>
            <a href="logout.php" class="mobile-nav-item">Logout</a>
            <div class="closebtn" id="closeMobileNav">&times;</div>
        </div>

        <div>
            <h1>Portfolio Leads</h1>
            <div class="leads-table-wrapper">
                <table class="leads-table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Agreed to Marketing</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($leads)): ?>
                            <?php foreach ($leads as $lead): ?>
                                <tr>
                                    <td><?= htmlspecialchars($lead['email']) ?></td>
                                    <td><?= htmlspecialchars($lead['phone']) ?></td>
                                    <td><?= $lead['agree_to_marketing'] ? 'Yes' : 'No' ?></td>
                                    <td><?= date("M d, Y h:i A", strtotime($lead['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No portfolio leads found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js">
    </script>
</body>

</html>