<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// 1. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect all fields
    $data = [
        'full_name' => $_POST['full_name'],
        'intern_sem' => $_POST['intern_sem'],
        'email' => $_POST['email'],
        'ic_no' => $_POST['ic_no'],
        'programme' => $_POST['programme'],
        'part' => $_POST['part'],
        'cgpa' => $_POST['cgpa'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address'],
        'guardian_name' => $_POST['guardian_name'],
        'guardian_relation' => $_POST['guardian_relation'],
        'guardian_contact' => $_POST['guardian_contact'],
        'guardian_address' => $_POST['guardian_address'],
        'user_id' => $user_id
    ];

    // NOTE: Ensure your database table 'resumes' has these columns. 
    // If not, you need to ALTER your table to add them.
    // For now, this SQL assumes the columns exist.
    
    // Check if record exists
    $check = $pdo->prepare("SELECT id FROM resumes WHERE user_id = ?");
    $check->execute([$user_id]);
    
    if ($check->fetch()) {
        $sql = "UPDATE resumes SET 
                full_name=:full_name, current_sem=:intern_sem, email=:email, ic_no=:ic_no, 
                course=:programme, part=:part, cgpa=:cgpa, handphone=:phone, address=:address,
                guardian_name=:guardian_name, relationship=:guardian_relation, 
                guardian_contact=:guardian_contact, guardian_address=:guardian_address 
                WHERE user_id=:user_id";
    } else {
        $sql = "INSERT INTO resumes 
                (full_name, current_sem, email, ic_no, course, part, cgpa, handphone, address, guardian_name, relationship, guardian_contact, guardian_address, user_id) 
                VALUES 
                (:full_name, :intern_sem, :email, :ic_no, :programme, :part, :cgpa, :phone, :address, :guardian_name, :guardian_relation, :guardian_contact, :guardian_address, :user_id)";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        $message = "Information Saved Successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// 2. Fetch Current Data
$stmt = $pdo->prepare("SELECT * FROM resumes WHERE user_id = ?");
$stmt->execute([$user_id]);
$r = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Information (BLI-01)</title>
    <style>
        /* CONSISTENT PALETTE */
        :root { --purple: #6f42c1; --blue: #007bff; --yellow: #ffc107; --light: #f4f7f6; --text: #333; --border: #ccc; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background-color: var(--light); }
        
        /* SIDEBAR (Same as Dashboard) */
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; overflow-y: auto; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo { width: 100px; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
        .sidebar h2 { font-size: 16px; margin: 0; text-transform: uppercase; }
        
        .nav-item a, .dropdown-btn { padding: 15px 20px; color: rgba(255,255,255,0.9); text-decoration: none; display: flex; justify-content: space-between; cursor: pointer; border-left: 4px solid transparent; width: 100%; background: none; border: none; font-family: inherit; font-size: 15px; }
        .nav-item a:hover, .dropdown-btn:hover { background: rgba(0,0,0,0.2); }
        .dropdown-container { display: none; background: rgba(0,0,0,0.2); }
        .dropdown-container a { padding-left: 35px; font-size: 14px; }

        /* MAIN CONTENT */
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }
        
        /* FORM CONTAINER */
        .form-card { background: white; padding: 30px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #ddd; }
        
        /* HEADER STYLE (MATCHING THEME) */
        .form-header { 
            color: var(--purple); /* Requested Branding Color */
            font-size: 1.2em; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 25px; 
            border-bottom: 2px solid #eee; 
            padding-bottom: 10px; 
        }

        /* GRID FORM LAYOUT (Label Left, Input Right) */
        .form-row {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
        }

        .form-label {
            font-weight: bold;
            font-size: 0.85em;
            color: #444;
            text-transform: uppercase;
        }

        .form-input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 0.9em;
            background: #fff;
            box-sizing: border-box; /* Fixes width issues */
        }
        
        .form-input:focus { border-color: var(--purple); outline: none; }
        .form-input[readonly] { background: #f9f9f9; color: #666; cursor: not-allowed; }

        textarea.form-input { resize: vertical; height: 80px; font-family: inherit; }

        /* FOOTER ACTIONS */
        .form-actions {
            margin-top: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .btn-save {
            background: #e0e0e0;
            color: #333;
            border: 1px solid #ccc;
            padding: 6px 15px;
            border-radius: 3px;
            cursor: pointer;
            font-weight: bold;
            font-size: 0.9em;
        }
        .btn-save:hover { background: #d0d0d0; }

        .back-link {
            color: var(--purple);
            text-decoration: underline;
            font-size: 0.9em;
        }
        
        .msg-box { padding: 10px; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; font-size: 0.9em; }

    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    
    <div class="form-card">
        <div class="form-header">Student's Information (BLI-01)</div>
        
        <?php if($message) echo "<div class='msg-box'>$message</div>"; ?>

        <form method="POST">
            
            <div class="form-row">
                <div class="form-label">Student ID</div>
                <div><input type="text" class="form-input" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly></div>
            </div>

            <div class="form-row">
                <div class="form-label">Internship's Sem</div>
                <div><input type="text" name="intern_sem" class="form-input" value="<?php echo htmlspecialchars($r['current_sem'] ?? 'MAC2024'); ?>"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Student Name</div>
                <div><input type="text" name="full_name" class="form-input" value="<?php echo htmlspecialchars($r['full_name'] ?? ''); ?>" style="text-transform:uppercase;"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Email</div>
                <div><input type="email" name="email" class="form-input" value="<?php echo htmlspecialchars($r['email'] ?? ''); ?>"></div>
            </div>

            <div class="form-row">
                <div class="form-label">IC No.</div>
                <div><input type="text" name="ic_no" class="form-input" value="<?php echo htmlspecialchars($r['ic_no'] ?? ''); ?>"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Programme</div>
                <div>
                    <select name="programme" class="form-input">
                        <option value="">Select Programme...</option>
                        <option value="CS240" <?php if(($r['course'] ?? '') == 'CS240') echo 'selected'; ?>>CS240 SARJANA MUDA TEKNOLOGI MAKLUMAT (KEPUJIAN)</option>
                        <option value="CS241" <?php if(($r['course'] ?? '') == 'CS241') echo 'selected'; ?>>CS241 SARJANA MUDA SAINS KOMPUTER (STATISTIK)</option>
                        <option value="CS110" <?php if(($r['course'] ?? '') == 'CS110') echo 'selected'; ?>>CS110 DIPLOMA SAINS KOMPUTER</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-label">Part</div>
                <div><input type="number" name="part" class="form-input" value="<?php echo htmlspecialchars($r['part'] ?? '6'); ?>" style="width: 60px;"></div>
            </div>

            <div class="form-row">
                <div class="form-label">CGPA</div>
                <div><input type="text" name="cgpa" class="form-input" value="<?php echo htmlspecialchars($r['cgpa'] ?? ''); ?>" style="width: 100px;"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Handphone No</div>
                <div><input type="text" name="phone" class="form-input" value="<?php echo htmlspecialchars($r['handphone'] ?? ''); ?>"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Address</div>
                <div><textarea name="address" class="form-input"><?php echo htmlspecialchars($r['address'] ?? ''); ?></textarea></div>
            </div>

            <div class="form-row">
                <div class="form-label">Guardian's Name</div>
                <div><input type="text" name="guardian_name" class="form-input" value="<?php echo htmlspecialchars($r['guardian_name'] ?? ''); ?>" style="text-transform:uppercase;"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Relationship</div>
                <div><input type="text" name="guardian_relation" class="form-input" value="<?php echo htmlspecialchars($r['relationship'] ?? ''); ?>" style="text-transform:uppercase;"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Guardian's Contact</div>
                <div><input type="text" name="guardian_contact" class="form-input" value="<?php echo htmlspecialchars($r['guardian_contact'] ?? ''); ?>"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Guardian's Address</div>
                <div><textarea name="guardian_address" class="form-input"><?php echo htmlspecialchars($r['guardian_address'] ?? ''); ?></textarea></div>
            </div>

            <div class="form-actions">
                <a href="student_dashboard.php" class="back-link">Back to Dashboard</a>
                <button type="submit" class="btn-save">Save</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>