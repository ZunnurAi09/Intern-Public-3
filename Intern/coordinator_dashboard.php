<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'coordinator') {
    header("Location: login.php"); exit;
}

$coordinator_id = $_SESSION['user_id'];
$message = "";

// --- 1. HANDLE ASSIGNMENTS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_staff'])) {
    $stmt = $pdo->prepare("UPDATE users SET assigned_sva_id = ?, assigned_svo_id = ? WHERE id = ?");
    if ($stmt->execute([$_POST['sva_id'], $_POST['svo_id'], $_POST['student_id']])) {
        $message = "Assignments updated!";
    }
}

// --- 2. GET DASHBOARD STATS ---
// Total Students
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'student' AND coordinator_id = ?");
$stmt->execute([$coordinator_id]);
$total_students = $stmt->fetchColumn();

// Onboarding Forms (BLI-04) Received
// Note: We count all for now, as there is no 'status' column in onboarding yet.
$stmt = $pdo->prepare("SELECT COUNT(*) FROM onboarding o JOIN users u ON o.user_id = u.id WHERE u.coordinator_id = ?");
$stmt->execute([$coordinator_id]);
$total_onboarding = $stmt->fetchColumn();

// Pending Monthly Reports
$stmt = $pdo->prepare("SELECT COUNT(*) FROM progress_reports r JOIN users u ON r.user_id = u.id WHERE u.coordinator_id = ? AND r.status = 'pending'");
$stmt->execute([$coordinator_id]);
$pending_reports = $stmt->fetchColumn();

// Pending Final Submissions
$stmt = $pdo->prepare("SELECT COUNT(*) FROM final_submissions f JOIN users u ON f.user_id = u.id WHERE u.coordinator_id = ? AND f.status = 'Pending'");
$stmt->execute([$coordinator_id]);
$pending_finals = $stmt->fetchColumn();


// --- 3. FETCH STUDENT LIST ---
$sql = "SELECT s.id, s.username, s.last_login, r.full_name, r.faculty, r.course, r.current_sem, 
               sva.username AS sva_name, s.assigned_sva_id,
               svo.username AS svo_name, s.assigned_svo_id
        FROM users s
        LEFT JOIN resumes r ON s.id = r.user_id
        LEFT JOIN users sva ON s.assigned_sva_id = sva.id
        LEFT JOIN users svo ON s.assigned_svo_id = svo.id
        WHERE s.role = 'student' AND s.coordinator_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$coordinator_id]);
$students = $stmt->fetchAll();

// Fetch Staff Lists for Dropdowns
$sva_list = $pdo->query("SELECT id, username FROM users WHERE role = 'sva'")->fetchAll();
$svo_list = $pdo->query("SELECT id, username FROM users WHERE role = 'svo'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Coordinator Dashboard | UiTM Internship</title>
    <style>
        :root { --purple: #6f42c1; --blue: #007bff; --light: #f4f7f6; --white: #ffffff; --yellow: #ffc107; --red: #dc3545; --green: #28a745; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: var(--light); }
        
        /* SIDEBAR STYLES (Required) */
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; overflow-y: auto; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo { width: 100px; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
        .nav-menu { list-style: none; padding: 0; margin: 0; }
        .nav-item a { padding: 15px 20px; color: rgba(255,255,255,0.9); text-decoration: none; display: block; border-left: 4px solid transparent; }
        .nav-item a:hover, .nav-item a.active { background: rgba(0,0,0,0.2); border-left-color: #ffc107; color: white; font-weight: bold; }

        .main-content { margin-left: 270px; padding: 40px; width: 100%; }
        
        /* STATS GRID */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 5px solid; }
        .stat-card h3 { margin: 0 0 10px 0; font-size: 0.9em; color: #666; text-transform: uppercase; }
        .stat-card .number { font-size: 2em; font-weight: bold; color: #333; }
        
        /* Colors for cards */
        .card-purple { border-left-color: var(--purple); }
        .card-blue { border-left-color: var(--blue); }
        .card-yellow { border-left-color: var(--yellow); }
        .card-red { border-left-color: var(--red); }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; font-size: 0.9em; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: var(--purple); text-transform: uppercase; font-size: 0.85em; }
        
        .btn-view { background: var(--purple); color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.85em; font-weight: bold; }
        .btn-save { background: var(--blue); color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 0.85em; }
        select { padding: 5px; border: 1px solid #ccc; border-radius: 3px; font-size: 0.9em; width: 100px; }
    </style>
</head>
<body>

    <?php include 'sidebar_coordinator.php'; ?>

    <div class="main-content">
        <h2 style="color:var(--purple); border-bottom: 2px solid #ddd; padding-bottom: 10px;">Coordinator Dashboard</h2>
        
        <div class="stats-grid">
            <div class="stat-card card-purple">
                <h3>Total Students</h3>
                <div class="number"><?php echo $total_students; ?></div>
            </div>
            <div class="stat-card card-blue">
                <h3>Onboarding Forms</h3>
                <div class="number"><?php echo $total_onboarding; ?></div>
            </div>
            <div class="stat-card card-yellow">
                <h3>Pending Reports</h3>
                <div class="number"><?php echo $pending_reports; ?></div>
            </div>
            <div class="stat-card card-red">
                <h3>Final Submissions</h3>
                <div class="number"><?php echo $pending_finals; ?></div>
            </div>
        </div>

        <h3 style="color:#555; margin-top:30px;">Assigned Students List</h3>
        <?php if($message) echo "<div style='color:green; margin-bottom:15px;'>$message</div>"; ?>

        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Course / Sem</th>
                    <th>Last Login</th>
                    <th>Assign Faculty SV</th>
                    <th>Assign Industry SV</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($s['full_name'] ?? $s['username']); ?></strong><br>
                        <small style="color:#666;"><?php echo htmlspecialchars($s['faculty'] ?? '-'); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($s['course'] ?? '-'); ?><br><small>Sem <?php echo $s['current_sem']; ?></small></td>
                    <td><?php echo $s['last_login'] ? date('d/m/y', strtotime($s['last_login'])) : 'Never'; ?></td>
                    
                    <form method="POST">
                        <input type="hidden" name="student_id" value="<?php echo $s['id']; ?>">
                        <td>
                            <select name="sva_id">
                                <option value="">None</option>
                                <?php foreach ($sva_list as $sva): ?>
                                    <option value="<?php echo $sva['id']; ?>" <?php if($s['assigned_sva_id'] == $sva['id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($sva['username']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="svo_id">
                                <option value="">None</option>
                                <?php foreach ($svo_list as $svo): ?>
                                    <option value="<?php echo $svo['id']; ?>" <?php if($s['assigned_svo_id'] == $svo['id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($svo['username']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" name="assign_staff" class="btn-save">✓</button>
                        </td>
                    </form>

                    <td>
                        <a href="coordinator_view_student.php?id=<?php echo $s['id']; ?>" class="btn-view">View Full Details</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if(empty($students)): ?>
            <p style="text-align:center; margin-top:30px; color:#666;">No students have selected you as their coordinator yet.</p>
        <?php endif; ?>
    </div>

</body>
</html>