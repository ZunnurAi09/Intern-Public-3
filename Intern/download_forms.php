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
    <title>Download Forms & Materials | UiTM Internship</title>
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
        
        /* SIDEBAR STYLING IS HANDLED BY INCLUDE */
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

        /* CONTENT CARD */
        .card { background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-top: 5px solid var(--purple); max-width: 1000px; margin: auto; }
        
        .page-title { color: var(--purple); font-size: 1.3em; font-weight: bold; margin-bottom: 25px; text-transform: uppercase; border-bottom: 1px solid #eee; padding-bottom: 15px; }

        /* TABLE STYLING */
        table { width: 100%; border-collapse: collapse; font-size: 0.95em; }
        th { text-align: left; background: #f8f9fa; color: var(--text-dark); padding: 12px; border-bottom: 2px solid #ddd; font-weight: bold; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: var(--text-dark); vertical-align: top; }
        
        tr:hover { background-color: #f9f9f9; }

        .category-row td { background-color: #eef2ff; color: var(--blue); font-weight: bold; padding: 10px; text-transform: uppercase; font-size: 0.9em; }
        
        .download-link { color: var(--blue); text-decoration: underline; cursor: pointer; font-weight: bold; }
        .download-link:hover { color: #0056b3; }
        
        .note { color: var(--text-grey); font-size: 0.85em; display: block; margin-top: 3px; font-style: italic; }
        .strike { text-decoration: line-through; color: #999; }

    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="card">
            <div class="page-title">Download Forms and Materials</div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">NO</th>
                        <th style="width: 100px;">FORM</th>
                        <th>DESCRIPTION</th>
                        <th style="width: 250px;">DOWNLOAD</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>BLI-01</td>
                        <td>Student Profile Form</td>
                        <td><a href="resume.php" class="download-link">Click to fill up</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>BLI-02</td>
                        <td>Answer Form From Company</td>
                        <td>
                            <span class="strike">Download</span>
                            <span class="note">This is no longer required.<br>Faculty needs offer letter from company.</span>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>BLI-03</td>
                        <td>Confirmation of Placement Form</td>
                        <td>
                            <span class="strike">Download</span>
                            <span class="note">Now the form is made available online.</span>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>BLI-04</td>
                        <td>Report Duty Form</td>
                        <td><a href="downloads/BLI-04.pdf" class="download-link" download>Download PDF</a></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>BLI-05</td>
                        <td>Organization's Evaluation Form</td>
                        <td><span class="note">Will be emailed to Industrial Supervisor</span></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>BLI-06</td>
                        <td>Internship Visit Evaluation Form</td>
                        <td><span class="note">Will be emailed to Academic Supervisor</span></td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>BLI-07</td>
                        <td>Organization's Evaluation by Student</td>
                        <td><a href="student_evaluation.php" class="download-link">Link will be provided later</a></td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>BLI-08</td>
                        <td>Evaluation of Logbook and Report by Academic Supervisor</td>
                        <td><span class="note">Will be emailed to Academic Supervisor</span></td>
                    </tr>

                    <tr class="category-row"><td colspan="4">LETTERS</td></tr>
                    <tr>
                        <td>9</td>
                        <td>SLI-01</td>
                        <td>Faculty's Internship Cover Letter</td>
                        <td><span class="note">Will Be Provided by HEA</span></td>
                    </tr>
                    <tr>
                        <td>10</td>
                        <td>SLI-02</td>
                        <td>Sample of Application Cover Letter by Student</td>
                        <td><a href="downloads/SLI-02.docx" class="download-link" download>Download Sample</a></td>
                    </tr>
                    <tr>
                        <td>11</td>
                        <td>SLI-03</td>
                        <td>Letter of Internship Placement Approval</td>
                        <td>
                            <span class="strike">muatturun</span>
                            <span class="note">Will be provided later</span>
                        </td>
                    </tr>
                    <tr>
                        <td>12</td>
                        <td>Aku Janji</td>
                        <td>Undertaking letter between student and faculty</td>
                        <td><a href="downloads/Akujanji.pdf" class="download-link" download>Download</a></td>
                    </tr>

                    <tr class="category-row"><td colspan="4">ATTACHMENTS</td></tr>
                    <tr>
                        <td>13</td>
                        <td>DLI-01</td>
                        <td>Faculty's Internship Objectives and General Scope</td>
                        <td><a href="downloads/DLI-01.pdf" class="download-link" download>Download</a></td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>