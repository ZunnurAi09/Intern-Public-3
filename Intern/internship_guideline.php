<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role'])) {
    header("Location: login.php"); exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Internship Guideline | UiTM Internship</title>
    <style>
        /* CONSISTENT SYSTEM PALETTE */
        :root {
            --purple: #6f42c1;
            --blue: #007bff;
            --yellow: #ffc107;
            --light: #f4f7f6;
            --white: #ffffff;
            --text-dark: #333;
            --text-grey: #555;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background-color: var(--light); }
        
        /* SIDEBAR (Standardized) */
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; overflow-y: auto; z-index: 100; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo { width: 100px; height: auto; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
        .sidebar h2 { font-size: 16px; letter-spacing: 1px; margin: 0; text-transform: uppercase; font-weight: 600; }

        .nav-menu { list-style: none; padding: 0; margin: 0; }
        .nav-item a, .dropdown-btn {
            padding: 15px 20px; text-decoration: none; font-size: 15px; color: rgba(255,255,255,0.9);
            display: flex; justify-content: space-between; align-items: center; transition: 0.3s;
            border-left: 4px solid transparent; cursor: pointer; background: none; border: none; width: 100%; text-align: left; font-family: inherit;
        }
        .nav-item a:hover, .dropdown-btn:hover { background: rgba(0,0,0,0.2); }
        
        .dropdown-container { display: none; background-color: rgba(0,0,0,0.2); }
        .dropdown-container a { padding-left: 35px; font-size: 14px; }
        .dropdown-container a:hover { color: var(--yellow); }

        /* MAIN CONTENT */
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }

        /* GUIDELINE CARD */
        .card { background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-top: 5px solid var(--purple); max-width: 900px; margin: auto; }
        
        .page-title { color: var(--purple); font-size: 1.5em; font-weight: bold; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        
        .section-header { 
            background: #e0f7fa; 
            color: #006064; 
            padding: 15px; 
            border-radius: 5px; 
            font-weight: bold; 
            font-size: 1.1em; 
            margin-bottom: 20px; 
            border-left: 5px solid #006064;
            text-transform: uppercase;
        }

        .step-block { margin-bottom: 40px; padding-left: 10px; }
        .step-title { color: var(--purple); font-size: 1.1em; font-weight: bold; margin-bottom: 10px; }
        
        .task-list { list-style: none; padding: 0; margin: 0; }
        .task-list li { margin-bottom: 15px; position: relative; padding-left: 20px; color: var(--text-dark); line-height: 1.6; }
        .task-list li::before { content: "•"; color: var(--yellow); font-weight: bold; position: absolute; left: 0; font-size: 1.2em; }

        .sub-list { list-style: none; padding-left: 20px; margin-top: 5px; color: var(--text-grey); font-size: 0.95em; }
        .sub-list li { margin-bottom: 5px; }
        .sub-list li::before { content: "-"; color: #ccc; margin-right: 5px; }
        
        .highlight-link { color: var(--blue); font-weight: 500; }
        .info-box { background: #fafafa; padding: 15px; border: 1px dashed #ccc; border-radius: 5px; margin-top: 10px; font-size: 0.9em; }
        .info-title { font-weight: bold; color: #555; display: block; margin-bottom: 5px; }

    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="card">
            <div class="page-title">Internship Guideline</div>

            <div class="section-header">02 Training Period</div>

            <div class="step-block">
                <div class="step-title">Step 1: Report Duty</div>
                <ul class="task-list">
                    <li>
                        <strong>Student's Task:</strong>
                        <ul class="sub-list">
                            <li>Attend to internship report duty</li>
                            <li>
                                <strong>Bring:</strong><br>
                                > SLI-03 (to be passed to the HR)<br>
                                > BLI-04 (to be filled up by Industrial SV)<br>
                                > Offer letter (provided by the company)<br>
                                > Student identification
                            </li>
                            <li>
                                <strong>Return BLI-04 to the faculty:</strong><br>
                                - Within 7 days after report duty<br>
                                - Upload to system<br>
                                <span class="highlight-link">&gt; Internship Phase Menu &gt; Submission of Onboarding (BLI-04)</span>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

            <div class="step-block">
                <div class="step-title">Step 2: Undergoing Internship</div>
                <ul class="task-list">
                    <li>
                        <strong>Student's Task:</strong>
                        <ul class="sub-list">
                            <li>Attend to internship training</li>
                            <li>Follow company's regulations and instructions</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

            <div class="step-block">
                <div class="step-title">Step 3: Log Book</div>
                <ul class="task-list">
                    <li>
                        <strong>Student's Task:</strong>
                        <ul class="sub-list">
                            <li>Record tasks performed in Log book</li>
                            <li>
                                <span class="highlight-link">&gt; Evaluation Phase Menu &gt; Submit Logbook</span>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>


</body>
</html>