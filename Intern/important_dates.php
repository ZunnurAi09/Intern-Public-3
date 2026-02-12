<?php
session_start();
require 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Important Datelines</title>
    <style>
        /* CONSISTENT PALETTE */
        :root { --purple: #6f42c1; --blue: #007bff; --yellow: #ffc107; --light: #f4f7f6; --text: #333; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background-color: var(--light); }
        
        /* COPY SIDEBAR STYLES FROM DASHBOARD (Shortened for brevity, use same CSS) */
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; overflow-y: auto; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo { width: 100px; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
        .sidebar h2 { font-size: 16px; margin: 0; text-transform: uppercase; }
        .nav-item a, .dropdown-btn { padding: 15px 20px; color: rgba(255,255,255,0.9); text-decoration: none; display: flex; justify-content: space-between; cursor: pointer; border-left: 4px solid transparent; width: 100%; background: none; border: none; font-family: inherit; font-size: 15px; }
        .nav-item a:hover, .dropdown-btn:hover { background: rgba(0,0,0,0.2); }
        .dropdown-container { display: none; background: rgba(0,0,0,0.2); }
        .dropdown-container a { padding-left: 35px; font-size: 14px; }

        /* CONTENT */
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }
        
        .page-header { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 30px; text-align: center; font-size: 1.1em; color: var(--text); }
        .highlight { color: var(--purple); font-weight: bold; }

        .dateline-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        
        /* CARD STYLING - MATCHING THEME */
        .date-card { background: white; border-top: 5px solid var(--purple); border-radius: 8px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .course-title { color: var(--blue); font-size: 1.2em; font-weight: bold; margin-bottom: 15px; display: block; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        
        .date-list { list-style: none; padding: 0; margin: 0; font-size: 0.95em; line-height: 1.8; color: #555; }
        .date-list li { margin-bottom: 8px; display: flex; justify-content: space-between; }
        .status-open { color: var(--purple); font-weight: bold; font-size: 0.85em; background: #f3e5f5; padding: 2px 8px; border-radius: 4px; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        Internship Semester: <span class="highlight">MAC2024</span> (01 Apr 2024 - 16 Aug 2024)
    </div>

    <div class="dateline-grid">
        <div class="date-card">
            <span class="course-title">CST699 (20 Weeks)</span>
            <ul class="date-list">
                <li><span>Submit BLI-04</span> <span>28 Mar 2024 <span class="status-open">OPEN</span></span></li>
                <li><span>Submit BLI-05</span> <span>02 Aug 2024</span></li>
                <li><span>Submit Logbook</span> <span>21 Jun 2024</span></li>
                <li><span>Final Report</span> <span>21 Jun 2024</span></li>
            </ul>
        </div>
        <div class="date-card">
            <span class="course-title">CST688 (14 Weeks)</span>
            <ul class="date-list">
                <li><span>Submit BLI-04</span> <span>22 Mar 2024 <span class="status-open">OPEN</span></span></li>
                <li><span>Submit BLI-05</span> <span>21 Jun 2024</span></li>
                <li><span>Submit Logbook</span> <span>21 Jun 2024</span></li>
                <li><span>Final Report</span> <span>21 Jun 2024</span></li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>