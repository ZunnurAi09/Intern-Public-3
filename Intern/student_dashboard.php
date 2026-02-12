<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];

// --- CHECK SUBMISSION STATUS ---

// BLI-01 (Resume)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM resumes WHERE user_id = ?");
$stmt->execute([$user_id]);
$bli01_status = $stmt->fetchColumn() > 0 ? "<span class='status-ok'>Submitted</span>" : "<span class='status-pending'>Not Submitted</span>";

// Final Report
$stmt = $pdo->prepare("SELECT COUNT(*) FROM final_submissions WHERE user_id = ?");
$stmt->execute([$user_id]);
$report_status = $stmt->fetchColumn() > 0 ? "<span class='status-ok'>Submitted</span>" : "<span class='status-pending'>Not Submitted</span>";

// BLI-04 (Onboarding)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM onboarding WHERE user_id = ?");
$stmt->execute([$user_id]);
$bli04_status = $stmt->fetchColumn() > 0 ? "<span class='status-ok'>Submitted</span>" : "<span class='status-pending'>Not Submitted</span>";

// BLI-07 (Student Evaluation)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM student_evaluations WHERE user_id = ?");
$stmt->execute([$user_id]);
$bli07_status = $stmt->fetchColumn() > 0 ? "<span class='status-ok'>Submitted</span>" : "<span class='status-pending'>Not Submitted</span>";

// Placeholders for external approvals
$sli01_status = "<span class='status-ok'>Approved</span>"; 
$bli03_status = "<span class='status-ok'>Approved by LI Coordinator</span>"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal | UiTM Internship</title>
    <style>
        /* --- GLOBAL VARIABLES & RESET --- */
        :root {
            --purple: #6f42c1;
            --blue: #007bff;
            --yellow: #ffc107;
            --red: #dc3545;
            --green: #28a745;
            --light: #f4f7f6;
            --white: #ffffff;
            --text-dark: #333333;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            background-color: var(--light);
        }

        /* --- SIDEBAR STYLING (CRITICAL FOR FIX) --- */
        .sidebar {
            width: 270px;
            height: 100vh;
            background: var(--purple);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            z-index: 1000;
        }
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-logo {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }
        .sidebar h2 {
            font-size: 16px;
            letter-spacing: 1px;
            margin: 0;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* MENU ITEMS */
        .nav-menu { list-style: none; padding: 0; margin: 0; }
        
        .nav-item a, 
        .dropdown-btn {
            padding: 15px 20px;
            text-decoration: none;
            font-size: 15px;
            color: rgba(255,255,255,0.9);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s;
            border-left: 4px solid transparent;
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
        }
        
        .nav-item a:hover, 
        .dropdown-btn:hover {
            background: rgba(0,0,0,0.2);
        }
        
        /* ACTIVE STATE Styling */
        .nav-item a.active {
            background: rgba(0,0,0,0.2);
            border-left-color: var(--yellow);
            font-weight: bold;
            color: white;
        }

        /* DROPDOWN CONTAINER */
        .dropdown-container {
            display: none;
            background-color: rgba(0,0,0,0.2);
        }
        .dropdown-container a {
            padding-left: 35px;
            font-size: 14px;
        }
        .dropdown-container a:hover {
            color: var(--yellow);
        }

        /* --- MAIN CONTENT STYLING --- */
        .main-content {
            margin-left: 270px; /* Push content to right of sidebar */
            padding: 30px;
            width: 100%;
            box-sizing: border-box;
        }

        /* TOP BAR */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .user-info { font-weight: bold; color: var(--purple); }
        .logout-link { color: var(--red); text-decoration: none; font-weight: bold; font-size: 0.9em; }

        /* GRID LAYOUT */
        .info-grid {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 25px;
        }

        /* CARDS */
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card-header {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--purple);
            border-bottom: 2px solid var(--light);
            padding-bottom: 10px;
        }

        /* STATUS LIST */
        .status-list { list-style: none; padding: 0; margin: 0; font-size: 14px; }
        .status-list li { padding: 10px 0; border-bottom: 1px dashed #eee; display: flex; justify-content: space-between; }
        .status-label { color: var(--text-dark); }
        .status-ok { color: var(--green); font-weight: bold; }
        .status-pending { color: var(--red); font-style: italic; }

        /* BUTTONS */
        .btn-action {
            background: var(--blue);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
            text-decoration: none;
            font-size: 0.9em;
            display: inline-block;
        }
        .btn-action:hover { background: #0056b3; }

        /* IMPORTANT DATES CARD */
        .date-box {
            background: #fff;
            border: 1px solid #eee;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .date-title {
            color: var(--purple);
            font-weight: bold;
            margin-bottom: 15px;
            display: block;
            border-left: 4px solid var(--yellow);
            padding-left: 10px;
        }
        .date-item {
            font-size: 13px;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="top-bar">
            <div class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Student'); ?></div>
            <a href="logout.php" class="logout-link">[ Logout ]</a>
        </div>

        <div class="info-grid">
            <div class="card">
                <div class="card-header">Submission Status</div>
                <ul class="status-list">
                    <li><span class="status-label">SLI-01 Request</span> <?php echo $sli01_status; ?></li>
                    <li><span class="status-label">BLI-01 Student Info</span> <?php echo $bli01_status; ?></li>
                    <li><span class="status-label">BLI-03 Confirmation</span> <?php echo $bli03_status; ?></li>
                    <li><span class="status-label">BLI-04 Report Duty</span> <?php echo $bli04_status; ?></li>
                    <li><span class="status-label">BLI-07 Student Evaluation</span> <?php echo $bli07_status; ?></li>
                    <li><span class="status-label">Final Report</span> <?php echo $report_status; ?></li>
                </ul>
                <div style="margin-top: 20px;">
                    <a href="download_forms.php" class="btn-action">Download Documents</a>
                    <br><br>
                    <a href="important_dates.php" style="color: var(--blue); font-size: 13px;">View full details on submissions & datelines</a>
                </div>
            </div>

            <div class="date-box">
                <div class="date-title">Important Dates: MAC2024</div>
                <div class="date-item"><strong>CST699 (20 Weeks)</strong><br>11 Mar 2024 - 26 Jul 2024</div>
                <div class="date-item"><strong>CST688 (14 Weeks)</strong><br>11 Mar 2024 - 14 Jun 2024</div>
                <div style="margin-top:15px; font-size:13px; color:var(--red);">
                    * BLI-04 Deadline: 28 Mar 2024<br>
                    * Final Submission: 21 Jun 2024
                </div>
            </div>
        </div>
    </div>

</body>
</html>