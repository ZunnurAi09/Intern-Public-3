<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// Handle File Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target_dir = "uploads/final_submissions/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $logbook_path = "";
    $report_path = "";
    $uploadOk = 1;

    // 1. Upload Logbook
    if (isset($_FILES['logbook_file']) && $_FILES['logbook_file']['error'] == 0) {
        $logbook_name = "Logbook_" . $user_id . "_" . time() . "_" . basename($_FILES["logbook_file"]["name"]);
        if(move_uploaded_file($_FILES["logbook_file"]["tmp_name"], $target_dir . $logbook_name)) {
            $logbook_path = $logbook_name;
        } else {
            $message .= "Failed to upload Logbook. ";
            $uploadOk = 0;
        }
    }

    // 2. Upload Report
    if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] == 0) {
        $report_name = "Report_" . $user_id . "_" . time() . "_" . basename($_FILES["report_file"]["name"]);
        if(move_uploaded_file($_FILES["report_file"]["tmp_name"], $target_dir . $report_name)) {
            $report_path = $report_name;
        } else {
            $message .= "Failed to upload Report. ";
            $uploadOk = 0;
        }
    }

    if ($uploadOk && ($logbook_path || $report_path)) {
        // Update/Insert into Database
        // Note: We use ON DUPLICATE KEY UPDATE to allow re-submissions
        $sql = "INSERT INTO final_submissions (user_id, logbook_file, report_file) 
                VALUES (:uid, :lb, :rp) 
                ON DUPLICATE KEY UPDATE 
                logbook_file = IF(:lb != '', :lb, logbook_file), 
                report_file = IF(:rp != '', :rp, report_file),
                submission_date = NOW()";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':uid' => $user_id, ':lb' => $logbook_path, ':rp' => $report_path]);
        
        $message = "Documents submitted successfully! Academic SV will be notified.";
    } elseif (!$message) {
        $message = "Please select a file to upload.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submission of Logbook & Report | UiTM Internship</title>
    <style>
        /* CONSISTENT PALETTE */
        :root {
            --purple: #6f42c1;
            --blue: #007bff;
            --yellow: #ffc107;
            --light: #f4f7f6;
            --white: #ffffff;
            --text-dark: #333;
            --red: #dc3545;
            --green: #28a745;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background-color: var(--light); }
        
        /* SIDEBAR */
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; overflow-y: auto; z-index: 100; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo { width: 100px; height: auto; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
        .sidebar h2 { font-size: 16px; letter-spacing: 1px; margin: 0; text-transform: uppercase; font-weight: 600; }
        .nav-item a, .dropdown-btn { padding: 15px 20px; color: rgba(255,255,255,0.9); text-decoration: none; display: flex; justify-content: space-between; align-items: center; transition: 0.3s; border-left: 4px solid transparent; width: 100%; background: none; border: none; font-family: inherit; font-size: 15px; cursor: pointer; text-align: left; }
        .nav-item a:hover, .dropdown-btn:hover { background: rgba(0,0,0,0.2); }
        .dropdown-container { display: none; background: rgba(0,0,0,0.2); }
        .dropdown-container a { padding-left: 35px; font-size: 14px; }
        .dropdown-container a:hover { color: var(--yellow); }

        /* MAIN CONTENT */
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }
        
        /* CARD STYLE */
        .card { background: var(--white); padding: 40px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #ddd; max-width: 900px; margin: auto; }
        
        .page-title { 
            color: #009999; /* Matching the teal color from screenshot, or use var(--purple) for consistency */
            color: var(--purple); 
            font-size: 1.1em; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 25px; 
        }

        /* INSTRUCTIONS & NOTES */
        .instructions { font-weight: bold; font-size: 0.9em; margin-bottom: 5px; color: #333; }
        .sub-text { font-size: 0.85em; color: #555; margin-bottom: 5px; }
        .link-text { color: var(--purple); text-decoration: underline; font-weight: bold; }
        .error-text { color: purple; font-size: 0.85em; margin-bottom: 20px; display: block; }
        
        .note-block { margin-bottom: 30px; }
        .note-label { font-weight: bold; font-size: 0.9em; display: block; }
        .note-content { font-size: 0.9em; color: #333; }
        .deadline { color: red; font-weight: bold; }

        /* UPLOAD SECTIONS */
        .upload-group { margin-bottom: 30px; }
        .upload-label { font-weight: bold; font-size: 0.95em; display: block; margin-bottom: 5px; color: #000; }
        .format-text { font-size: 0.85em; color: #666; font-style: italic; display: block; margin-bottom: 10px; }
        
        /* Custom File Input Styling */
        input[type="file"] {
            border: 1px solid #ccc;
            padding: 5px;
            border-radius: 4px;
            background: #f9f9f9;
            width: 100%;
            max-width: 400px;
        }

        .btn-submit {
            background: #a0d4d4; /* Teal-ish submit button from image */
            background: var(--blue); /* Or consistent blue */
            color: white;
            border: none;
            padding: 8px 20px;
            font-weight: bold;
            font-size: 0.9em;
            border-radius: 3px;
            cursor: pointer;
            text-transform: uppercase;
        }
        .btn-submit:hover { background: #0056b3; }

        .footer-note { margin-top: 15px; font-size: 0.85em; color: #666; }
        
        .alert { padding: 10px; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }

    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="card">
        <div class="page-title">Submission of Internship Log Book and Report</div>

        <?php if($message) echo "<div class='alert'>$message</div>"; ?>

        <div class="instructions">Please upload the following documents:</div>
        <div class="sub-text">You may download the template <a href="download_forms.php" class="link-text">here</a></div>
        <span class="error-text">Make sure each file does not exceed 3MB.</span>

        <div class="note-block">
            <span class="note-label">Note:</span>
            <div class="note-content">
                Please ensure that your documents are correct.<br>
                Dateline to submit final report (with SV Academic signature) is on <span class="deadline">21 Jun 2024</span>.
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data">
            
            <div class="upload-group">
                <label class="upload-label">1. Internship Logbook</label>
                <span class="format-text">Accepted file in .pdf, .doc, .docx format only</span>
                <input type="file" name="logbook_file" accept=".pdf,.doc,.docx">
            </div>

            <div class="upload-group">
                <label class="upload-label">2. Internship Report</label>
                <span class="format-text">Accepted file in .pdf, .doc, .docx format only</span>
                <input type="file" name="report_file" accept=".pdf,.doc,.docx">
            </div>

            <button type="submit" class="btn-submit">Submit</button>
            
            <div class="footer-note">Once submitted, SV Academic will be notified through email</div>
        </form>
    </div>
</div>

</body>
</html>