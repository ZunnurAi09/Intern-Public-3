<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];

// Fetch Placement Data (from Onboarding table)
$stmt = $pdo->prepare("SELECT * FROM onboarding WHERE user_id = ?");
$stmt->execute([$user_id]);
$placement = $stmt->fetch();

// Check if evaluation already exists (Placeholder logic for now)
// Assuming we might have a table 'evaluations' in the future
$eval_status = "BLI-07 not submitted yet";
$eval_link_text = $placement['company_name'] ?? 'No Company Registered';
$sv_name = $placement['sv_name'] ?? 'N/A';

// If no placement found
if (!$placement) {
    $eval_link_text = "No Internship Placement Found";
    $sv_name = "-";
    $eval_status = "Please submit BLI-04 first";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Student Evaluation (BLI-07) | UiTM Internship</title>
    <style>
        /* CONSISTENT PALETTE */
        :root {
            --purple: #6f42c1;
            --blue: #007bff;
            --yellow: #ffc107;
            --light: #f4f7f6;
            --white: #ffffff;
            --text-dark: #333;
            --text-grey: #555;
            --border: #ccc;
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

        /* CONTENT CARD */
        .card { background: var(--white); padding: 30px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #ddd; border-top: 5px solid var(--purple); }

        .instructions { margin-bottom: 30px; color: var(--text-dark); font-size: 0.95em; line-height: 1.5; }
        .instructions strong { color: var(--text-dark); }
        
        /* TABLE STYLING */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; font-size: 0.85em; text-transform: uppercase; color: var(--text-dark); border-bottom: 2px solid #ddd; padding: 10px 5px; font-weight: bold; }
        td { padding: 15px 5px; border-bottom: 1px solid #eee; font-size: 0.9em; vertical-align: top; }
        
        .company-link { color: var(--purple); text-decoration: underline; font-weight: bold; text-transform: uppercase; }
        .company-link:hover { color: #5a32a3; }
        
        .sv-name { text-transform: uppercase; color: var(--text-dark); }
        .status-text { color: var(--text-dark); }

        .footer-note { margin-top: 40px; font-size: 0.85em; color: var(--text-grey); font-style: italic; }

    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="card">
            
            <div class="instructions">
                <strong>Instructions:</strong><br>
                Please ensure the information below is correct and click on the company's name to make evaluation.<br>
                Please also be informed that information shared in this evaluation will not be shared with the company, and only will be used for faculty's internal processes.
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">NO</th>
                        <th style="width: 40%;">COMPANY NAME</th>
                        <th style="width: 30%;">INDUSTRIAL SUPERVISOR NAME</th>
                        <th>EVALUATION STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <?php if($placement): ?>
                                <a href="#" class="company-link"><?php echo htmlspecialchars($eval_link_text); ?></a>
                            <?php else: ?>
                                <span style="color:red;">No Placement</span>
                            <?php endif; ?>
                        </td>
                        <td class="sv-name"><?php echo htmlspecialchars($sv_name); ?></td>
                        <td class="status-text"><?php echo $eval_status; ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="footer-note">
                If you have enquiry or problem assessing the form, please liaise with your internship coordinator.<br>
                Thank you.
            </div>

        </div>
    </div>



</body>
</html>