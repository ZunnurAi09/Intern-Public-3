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
    <title>Evaluation Guideline | UiTM Internship</title>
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
        
        /* Section Header - Light Blue Theme */
        .section-header { 
            background: #e1f5fe; 
            color: #0277bd; 
            padding: 15px; 
            border-radius: 5px; 
            font-weight: bold; 
            font-size: 1.1em; 
            margin-bottom: 20px; 
            border-left: 5px solid #0277bd;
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

    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="card">
            <div class="page-title">Evaluation Guideline</div>

            <div class="section-header">03 Evaluation Period</div>

            <div class="step-block">
                <div class="step-title">Step 1: Internship visit</div>
                <ul class="task-list">
                    <li>
                        <strong>Student's Task:</strong>
                        <ul class="sub-list">
                            <li>Contact Academic Supervisor (SV)</li>
                            <li>Arrange internship visit</li>
                        </ul>
                    </li>
                </ul>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

            <div class="step-block">
                <div class="step-title">Step 2: Report submission</div>
                <ul class="task-list">
                    <li>
                        <strong>Student's Task:</strong>
                        <ul class="sub-list">
                            <li>Finalize log book and report</li>
                            <li>Get Academic SV approval</li>
                            <li>
                                Upload log book and report to system<br>
                                <span class="highlight-link">&gt; Evaluation Phase Menu &gt; Submit Logbook and Report</span>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

            <div class="step-block">
                <div class="step-title">Step 3: Evaluation</div>
                <ul class="task-list">
                    <li>
                        <strong>Student's Task:</strong>
                        <ul class="sub-list">
                            <li>Evaluate internship experience</li>
                            <li>
                                Fill up BLI-07 on system<br>
                                <span class="highlight-link">&gt; Evaluation Phase Menu &gt; Submit Student Evaluation (BLI-07)</span>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>



</body>
</html>