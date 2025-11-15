<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header("Location: admin.php");
                exit;
            } else {
                $errors[] = "Invalid email or password.";
            }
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
    <title>Log In - Brancherz</title>
    <link rel="stylesheet" href="assets/css/enterstyle.css">
    <link href="https://fonts.googleapis.com/css2?family=Changa:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
</head>

<body>
    <div class="background-image-container">
        <div class="form-container">
            <h1>Employee Login</h1>
            <form method="POST" action="login.php">
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" placeholder="Your E-mail" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-key input-icon"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="signup-button">Log In</button>
            </form>
            <a href="home.php" class="exit">
                <p><i class="fa-solid fa-right-from-bracket"></i> Exit</p>
            </a>
        </div>
    </div>

    <div id="messageModal" class="modal">
        <div class="modal-content">
            <span class="close-button" id="modalCloseBtn">&times;</span>
            <p id="modalMessage"></p>
        </div>
    </div>

    <script>
        function showMessageModal(message, isError = true) {
            const modal = document.getElementById('messageModal');
            const modalMessage = document.getElementById('modalMessage');
            const modalCloseBtn = document.getElementById('modalCloseBtn');

            if (modal && modalMessage && modalCloseBtn) {
                modalMessage.textContent = message;
                modalMessage.style.color = isError ? '#FF4444' : '#91CC1F';
                modal.classList.add('show-modal');

                modalCloseBtn.onclick = function () {
                    modal.classList.remove('show-modal');
                };

                window.onclick = function (event) {
                    if (event.target == modal) {
                        modal.classList.remove('show-modal');
                    }
                };
            }
        }

        <?php if (!empty($errors)): ?>
            window.addEventListener("DOMContentLoaded", function () {
                showMessageModal("<?= implode('\n', array_map('addslashes', $errors)) ?>", true);
            });
        <?php endif; ?>
    </script>
</body>
</html>
