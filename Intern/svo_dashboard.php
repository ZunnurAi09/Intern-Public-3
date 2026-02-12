<?php
session_start();
require 'db.php';

// Security Check: Only SVO
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'svo') {
    header("Location: login.php"); exit;
}

$svo_id = $_SESSION['user_id'];

// Fetch Assigned Students (Checking assigned_svo_id)
$sql = "SELECT s.id, s.username, r.full_name, r.course, 
               f.logbook_file, f.report_file, e.logbook_mark 
        FROM users s
        LEFT JOIN resumes r ON s.id = r.user_id
        LEFT JOIN final_submissions f ON s.id = f.user_id
        LEFT JOIN evaluations e ON s.id = e.student_id AND e.evaluator_id = ?
        WHERE s.assigned_svo_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$svo_id, $svo_id]);
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>SVO Dashboard | UiTM Internship</title>
    <style>
        :root { --purple: #6f42c1; --blue: #007bff; --light: #f4f7f6; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: var(--light); }
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; }
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }
        
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: var(--purple); }
        
        .btn-grade { background: var(--blue); color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em; }
        .status-done { color: green; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="text-align:center; padding:20px;">Industry SV (SVO)</h2>
        <ul style="list-style:none; padding:0;">
            <li style="padding:15px 20px;"><a href="svo_dashboard.php" style="color:white; text-decoration:none; font-weight:bold;">My Students</a></li>
            <li style="padding:15px 20px;"><a href="logout.php" style="color:#ffc107; text-decoration:none;">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2 style="color:var(--purple);">My Assigned Students</h2>
        
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Submissions</th>
                    <th>Grading Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($s['full_name'] ?? $s['username']); ?></strong>
                    </td>
                    <td><?php echo htmlspecialchars($s['course'] ?? '-'); ?></td>
                    <td>
                        <?php if($s['logbook_file'] && $s['report_file']): ?>
                            <span class="status-done">Files Uploaded</span>
                        <?php else: ?>
                            <span style="color:red;">Pending Uploads</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php echo ($s['logbook_mark'] > 0) ? '<span class="status-done">Graded</span>' : '<span class="status-pending">Not Graded</span>'; ?>
                    </td>
                    <td>
                        <a href="grade_student.php?id=<?php echo $s['id']; ?>" class="btn-grade">Grade / View</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>