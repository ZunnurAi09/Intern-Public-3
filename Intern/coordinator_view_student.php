<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'coordinator') {
    header("Location: login.php"); exit;
}

$student_id = $_GET['id'] ?? 0;

// Fetch Student Info
$stmt = $pdo->prepare("SELECT u.username, r.* FROM users u LEFT JOIN resumes r ON u.id = r.user_id WHERE u.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) die("Student not found.");

// Fetch Onboarding Info (BLI-04)
$stmt = $pdo->prepare("SELECT * FROM onboarding WHERE user_id = ?");
$stmt->execute([$student_id]);
$onboarding = $stmt->fetch();

// Fetch Logbooks
$stmt = $pdo->prepare("SELECT * FROM logbooks WHERE user_id = ? ORDER BY entry_date DESC");
$stmt->execute([$student_id]);
$logs = $stmt->fetchAll();

// Fetch Final Reports
$stmt = $pdo->prepare("SELECT * FROM final_submissions WHERE user_id = ?");
$stmt->execute([$student_id]);
$finals = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Details</title>
    <style>
        :root { --purple: #6f42c1; --blue: #007bff; --light: #f4f7f6; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: var(--light); }
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; }
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }
        
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 25px; border-left: 5px solid var(--purple); }
        .card h3 { margin-top: 0; color: var(--purple); border-bottom: 1px solid #eee; padding-bottom: 10px; }
        
        .info-row { display: grid; grid-template-columns: 150px 1fr; margin-bottom: 10px; font-size: 0.9em; }
        .label { font-weight: bold; color: #555; }
        
        table { width: 100%; border-collapse: collapse; font-size: 0.9em; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        
        .btn-back { display: inline-block; margin-bottom: 20px; color: var(--blue); text-decoration: none; font-weight: bold; }
        .file-link { background: #eef2ff; color: var(--blue); padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.85em; font-weight: bold; }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <h2 style="text-align:center; padding:20px;">COORDINATOR</h2>
        <ul style="list-style:none; padding:0;">
            <li style="padding:15px 20px;"><a href="coordinator_dashboard.php" style="color:white; text-decoration:none;">← Back to List</a></li>
        </ul>
    </div>

    <div class="main-content">
        <a href="coordinator_dashboard.php" class="btn-back">← Back to Dashboard</a>
        
        <h1>Details for: <?php echo htmlspecialchars($student['full_name'] ?? $student['username']); ?></h1>

        <div class="card">
            <h3>👤 Student Profile (BLI-01)</h3>
            <div class="info-row"><span class="label">Full Name:</span> <span><?php echo htmlspecialchars($student['full_name'] ?? '-'); ?></span></div>
            <div class="info-row"><span class="label">Course/Part:</span> <span><?php echo htmlspecialchars($student['course'] ?? '-'); ?> (Part <?php echo htmlspecialchars($student['part'] ?? '-'); ?>)</span></div>
            <div class="info-row"><span class="label">CGPA:</span> <span><?php echo htmlspecialchars($student['cgpa'] ?? '-'); ?></span></div>
            <div class="info-row"><span class="label">Phone:</span> <span><?php echo htmlspecialchars($student['handphone'] ?? '-'); ?></span></div>
            <div class="info-row"><span class="label">Resume:</span> 
                <?php if(!empty($student['file_path'])): ?>
                    <a href="uploads/<?php echo $student['file_path']; ?>" target="_blank" class="file-link">Download Resume</a>
                <?php else: ?>
                    <span style="color:red;">Not Uploaded</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <h3>🏢 Onboarding Info (BLI-04)</h3>
            <?php if($onboarding): ?>
                <div class="info-row"><span class="label">Company:</span> <span><?php echo htmlspecialchars($onboarding['company_name']); ?></span></div>
                <div class="info-row"><span class="label">Duration:</span> <span><?php echo $onboarding['start_date']; ?> to <?php echo $onboarding['end_date']; ?></span></div>
                <div class="info-row"><span class="label">Supervisor:</span> <span><?php echo htmlspecialchars($onboarding['sv_name']); ?></span></div>
                <div class="info-row"><span class="label">BLI-04 File:</span> 
                    <?php if(!empty($onboarding['file_path'])): ?>
                        <a href="uploads/onboarding/<?php echo $onboarding['file_path']; ?>" target="_blank" class="file-link">Download BLI-04</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p style="color:red;">Student has not submitted onboarding form yet.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>📑 Final Submissions</h3>
            <?php if($finals): ?>
                <div class="info-row">
                    <span class="label">Final Logbook:</span> 
                    <?php if($finals['logbook_file']): ?>
                        <a href="uploads/final_submissions/<?php echo $finals['logbook_file']; ?>" target="_blank" class="file-link">Download</a>
                    <?php else: ?> Not Submitted <?php endif; ?>
                </div>
                <div class="info-row">
                    <span class="label">Final Report:</span> 
                    <?php if($finals['report_file']): ?>
                        <a href="uploads/final_submissions/<?php echo $finals['report_file']; ?>" target="_blank" class="file-link">Download</a>
                    <?php else: ?> Not Submitted <?php endif; ?>
                </div>
            <?php else: ?>
                <p>No final submissions yet.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>📓 Daily Logbook Entries</h3>
            <table>
                <thead><tr><th>Date</th><th>Activity</th><th>Hours</th></tr></thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td style="white-space:nowrap;"><?php echo $log['entry_date']; ?></td>
                        <td><?php echo htmlspecialchars($log['activity_description']); ?></td>
                        <td><?php echo $log['hours_spent']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>