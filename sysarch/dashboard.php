<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$showModal = false;
if (isset($_SESSION['show_welcome'])) {
    $showModal = true;
    unset($_SESSION['show_welcome']); 
}

// Dummy data - Replace these with your actual database variables (e.g., $row['name'])
$full_name = $_SESSION['full_name'] ?? "JOHN CARLO DOMINGUEZ SERMONIA D";
$course = $_SESSION['course'] ?? "BSIT";
$year = $_SESSION['year'] ?? "4";
$email = $_SESSION['email'] ?? "carlosermonia14@gmail.com";
$address = $_SESSION['address'] ?? "cebu city";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — SIT Monitoring</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        :root {
            --uc-blue: #004a99;
            --uc-red: #ce1126;
            --light-gray: #f4f4f4;
            --border-color: #ccc;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: white;
        }

        /* Navbar Styling */
        nav {
            background-color: var(--uc-blue);
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-size: 14px;
        }

        .logout-btn {
            background-color: #ffcc00;
            color: black;
            padding: 5px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            margin-left: 15px;
        }

        /* Dashboard Grid Layout */
        .dashboard-main {
            display: grid;
            grid-template-columns: 250px 1fr 1fr;
            gap: 20px;
            padding: 20px;
            align-items: start;
        }

        /* Card Container */
        .column-card {
            border: 1px solid var(--border-color);
            border-radius: 4px;
            overflow: hidden;
            min-height: 500px;
        }

        .column-header {
            background-color: var(--uc-blue);
            color: white;
            text-align: center;
            padding: 10px;
            font-weight: bold;
            font-size: 16px;
        }

        /* Profile Styles */
        .profile-section {
            text-align: center;
            padding: 15px;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }

        .info-list {
            text-align: left;
            padding: 10px;
            font-size: 13px;
        }

        .info-list p { margin: 8px 0; border-bottom: 1px solid #eee; padding-bottom: 5px; }

        /* Announcement Styles */
        .announcement-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .admin-tag { font-weight: bold; font-size: 13px; }
        .announcement-box { background: #f9f9f9; padding: 10px; margin-top: 10px; border-radius: 4px; font-size: 13px; }

        /* Rules Styles */
        .rules-content {
            padding: 15px;
            font-size: 13px;
            max-height: 450px;
            overflow-y: auto;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7); display: flex;
            justify-content: center; align-items: center; z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .welcome-card {
            background: white; padding: 40px; border-radius: 20px;
            text-align: center; max-width: 450px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
</head>
<body>

    <?php if ($showModal): ?>
    <div class="modal-overlay" id="welcomeModal">
        <div class="welcome-card">
            <img src="UClogo.png" alt="UC Logo" style="width: 80px; margin-bottom: 20px;">
            <h2>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>
            <p>You have successfully logged into the <strong>CCS SIT-IN Monitoring System</strong>.</p>
            <button class="btn-continue" onclick="closeModal()" style="background: var(--uc-red); color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer;">Proceed to Dashboard</button>
        </div>
    </div>
    <?php endif; ?>

    <nav>
        <div class="brand">Dashboard</div>
        <div class="nav-links">
            <a href="#">Notification</a>
            <a href="#">Home</a>
            <a href="#">Edit Profile</a>
            <a href="#">History</a>
            <a href="#">Reservation</a>
            <a href="logout.php" class="logout-btn">Log out</a>
        </div>
    </nav>

    <main class="dashboard-main">
        <section class="column-card">
            <div class="column-header">Student Information</div>
            <div class="profile-section">
                <img src="hu_tao_avatar.png" alt="Avatar" class="profile-img">
                <div class="info-list">
                    <p><strong>Name:</strong> <?= htmlspecialchars($full_name) ?></p>
                    <p><strong>Course:</strong> <?= htmlspecialchars($course) ?></p>
                    <p><strong>Year:</strong> <?= htmlspecialchars($year) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
                </div>
            </div>
        </section>

        <section class="column-card">
            <div class="column-header">Announcement</div>
            <div class="announcement-item">
                <span class="admin-tag">CCS Admin | 2026-Feb-11</span>
                <div class="announcement-box" style="height: 50px;"></div>
            </div>
            <div class="announcement-item">
                <span class="admin-tag">CCS Admin | 2024-May-08</span>
                <div class="announcement-box">
                    Important Announcement: We are excited to announce the launch of our new website! 🚀 Explore our latest products and services now!
                </div>
            </div>
        </section>

        <section class="column-card">
            <div class="column-header">Rules and Regulation</div>
            <div class="rules-content">
                <div style="text-align: center; margin-bottom: 10px;">
                    <strong>University of Cebu</strong><br>
                    <small>COLLEGE OF INFORMATION & COMPUTER STUDIES</small>
                </div>
                <p><strong>LABORATORY RULES AND REGULATIONS</strong></p>
                <p>To avoid embarrassment and maintain camaraderie with your friends and superiors at our laboratories, please observe the following:</p>
                <ol>
                    <li>Maintain silence, proper decorum, and discipline inside the laboratory.</li>
                    <li>Games are not allowed inside the lab.</li>
                    <li>Surfing the Internet is allowed only with permission.</li>
                </ol>
            </div>
        </section>
    </main>

    <script>
        function closeModal() {
            document.getElementById('welcomeModal').style.display = 'none';
        }
    </script>
</body>
</html>