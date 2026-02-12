<?php
session_start();
require 'db.php';

// Security Check: Must be SVA or SVO
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'sva' && $_SESSION['role'] !== 'svo')) {
    header("Location: login.php"); exit;
}

$evaluator_id = $_SESSION['user_id'];
$evaluator_role = $_SESSION['role'];
$student_id = $_GET['id'] ?? 0;
$message = "";

// 1. Handle Form Submission (Saving Marks)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $log_mark = $_POST['logbook_mark'];
    $rep_mark = $_POST['report_mark'];
    $pres_mark = $_POST['presentation_mark'];
    $comments = $_POST['comments'];

    // Insert or Update Marks
    $sql = "INSERT INTO evaluations (student_id, evaluator_id, evaluator_role, logbook_mark, report_mark, presentation_mark, comments)
            VALUES (:sid, :eid, :role, :lm, :rm, :pm, :comm)
            ON DUPLICATE KEY UPDATE 
            logbook_mark=:lm, report_mark=:rm, presentation_mark=:pm, comments=:comm";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':sid' => $student_id,
        ':eid' => $evaluator_id,
        ':role' => $evaluator_role,
        ':lm' => $log_mark,
        ':rm' => $rep_mark,
        ':pm' => $pres_mark,
        ':comm' => $comments
    ]);

    $message = "Marks saved successfully!";
}

// 2. Fetch Student Info & Existing Marks
$stmt = $pdo->prepare("SELECT u.username, r.full_name, r.course, f.logbook_file, f.report_file 
                       FROM users u 
                       LEFT JOIN resumes r ON u.id = r.user_id 
                       LEFT JOIN final_submissions f ON u.id = f.user_id 
                       WHERE u.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM evaluations WHERE student_id = ? AND evaluator_id = ?");
$stmt->execute([$student_id, $evaluator_id]);
$existing_marks = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Grade Student</title>
    <style>
        :root { --purple: #6f42c1; --blue: #007bff; --light: #f4f7f6; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--light); padding: 40px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-top: 5px solid var(--purple); }
        h2 { color: var(--purple); margin-top: 0; }
        
        .file-box { background: #eef2ff; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px dashed var(--blue); }
        .file-link { color: var(--blue); font-weight: bold; text-decoration: none; margin-right: 15px; }
        
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; color: #333; }
        input[type="number"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        
        .btn-save { background: var(--purple); color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; font-size: 1em; }
        .btn-save:hover { background: #5a32a3; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; }
    </style>
</head>
<body>

    <a href="<?php echo ($evaluator_role == 'sva') ? 'sva_dashboard.php' : 'svo_dashboard.php'; ?>" class="back-link">← Back to Dashboard</a>

    <div class="container">
        <h2>Grading: <?php echo htmlspecialchars($student['full_name']); ?></h2>
        <?php if($message) echo "<p style='color:green; font-weight:bold;'>$message</p>"; ?>

        <div class="file-box">
            <p style="margin:0 0 10px 0; font-weight:bold;">Student Submissions:</p>
            <?php if($student['logbook_file']): ?>
                <a href="uploads/final_submissions/<?php echo $student['logbook_file']; ?>" target="_blank" class="file-link">📄 View Logbook</a>
            <?php else: ?>
                <span style="color:red; margin-right:15px;">Logbook Missing</span>
            <?php endif; ?>

            <?php if($student['report_file']): ?>
                <a href="uploads/final_submissions/<?php echo $student['report_file']; ?>" target="_blank" class="file-link">📄 View Report</a>
            <?php else: ?>
                <span style="color:red;">Report Missing</span>
            <?php endif; ?>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Logbook Mark (0-100)</label>
                <input type="number" name="logbook_mark" min="0" max="100" value="<?php echo $existing_marks['logbook_mark'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Final Report Mark (0-100)</label>
                <input type="number" name="report_mark" min="0" max="100" value="<?php echo $existing_marks['report_mark'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Presentation Evaluation (0-100)</label>
                <input type="number" name="presentation_mark" min="0" max="100" value="<?php echo $existing_marks['presentation_mark'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Comments / Feedback</label>
                <textarea name="comments" rows="4"><?php echo htmlspecialchars($existing_marks['comments'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn-save">Save Marks</button>
        </form>
    </div>

</body>
</html>