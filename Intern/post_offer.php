<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'coordinator') {
    header("Location: login.php"); exit;
}

$message = "";

// Handle Offer Posting
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_offer'])) {
    
    // 1. Handle File Upload (Poster)
    $poster_path = NULL;
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $target_dir = "uploads/offers/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_name = time() . "_" . basename($_FILES["poster"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            $poster_path = $file_name;
        }
    }

    // 2. Insert into Database
    $sql = "INSERT INTO intern_offers (company_name, address, scope, requirements, deadline, file_path, application_link, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([
        $_POST['company'], 
        $_POST['address'], 
        $_POST['scope'], 
        $_POST['requirements'], 
        $_POST['deadline'],
        $poster_path,
        $_POST['link']
    ])) {
        $message = "Offer posted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Internship Offer | UiTM Internship</title>
    <style>
        /* CONSISTENT SYSTEM PALETTE */
        :root {
            --purple: #6f42c1;
            --blue: #007bff;
            --yellow: #ffc107;
            --light: #f4f7f6;
            --white: #ffffff;
            --text-dark: #333;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background-color: var(--light); }
        
        /* SIDEBAR STYLES */
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; overflow-y: auto; z-index: 100; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo { width: 100px; height: auto; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
        .sidebar h2 { font-size: 16px; letter-spacing: 1px; margin: 0; text-transform: uppercase; font-weight: 600; }

        .nav-menu { list-style: none; padding: 0; margin: 0; }
        .nav-item a { padding: 15px 20px; color: rgba(255,255,255,0.9); text-decoration: none; display: block; border-left: 4px solid transparent; transition: 0.3s; font-size: 15px; }
        .nav-item a:hover { background: rgba(0,0,0,0.2); }
        .nav-item a.active { background: rgba(0,0,0,0.2); border-left-color: var(--yellow); font-weight: bold; color: white; }

        /* MAIN CONTENT */
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }

        /* CARD STYLING */
        .card { background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-top: 5px solid var(--purple); max-width: 800px; margin: auto; }
        
        .page-title { color: var(--purple); font-size: 1.5em; font-weight: bold; margin-bottom: 30px; text-align: center; text-transform: uppercase; }

        /* FORM STYLING */
        .form-group { margin-bottom: 20px; }
        label { font-weight: bold; color: #555; font-size: 0.9em; display: block; margin-bottom: 8px; }
        
        input[type="text"], 
        input[type="date"], 
        input[type="url"],
        textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            font-size: 0.95em; 
            box-sizing: border-box; 
            font-family: inherit;
        }
        
        input:focus, textarea:focus { border-color: var(--purple); outline: none; }
        
        /* File Input Style */
        input[type="file"] { background: #f9f9f9; padding: 10px; border-radius: 4px; border: 1px solid #ddd; width: 100%; box-sizing: border-box; }

        .btn-submit { 
            background: var(--blue); 
            color: white; 
            border: none; 
            padding: 12px 25px; 
            border-radius: 4px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 1em; 
            width: 100%; 
            margin-top: 10px; 
            transition: 0.3s;
        }
        .btn-submit:hover { background: #0056b3; }

        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb; }

    </style>
</head>
<body>

    <?php include 'sidebar_coordinator.php'; ?>

    <div class="main-content">
        <div class="card">
            <div class="page-title">Post New Internship Opportunity</div>

            <?php if($message): ?>
                <div class="alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Company Name</label>
                    <input type="text" name="company" required placeholder="e.g. Petronas Digital Sdn Bhd">
                </div>

                <div class="form-group">
                    <label>Company Address</label>
                    <textarea name="address" rows="3" required placeholder="Full address..."></textarea>
                </div>

                <div class="form-group">
                    <label>Scope / Area</label>
                    <input type="text" name="scope" value="Computing Sciences" placeholder="e.g. Data Science, Software Engineering">
                </div>

                <div class="form-group">
                    <label>Requirements</label>
                    <textarea name="requirements" rows="5" placeholder="• Minimum CGPA 3.0&#10;• Good with PHP, Python, MySQL..." required></textarea>
                </div>

                <div class="form-group">
                    <label>Upload Poster (Optional)</label>
                    <input type="file" name="poster" accept=".jpg,.jpeg,.png,.pdf">
                    <small style="color:#666;">Max size: 5MB. Formats: JPG, PNG, PDF</small>
                </div>

                <div class="form-group">
                    <label>Application Link (Optional)</label>
                    <input type="url" name="link" placeholder="https://company-site.com/apply">
                </div>

                <div class="form-group">
                    <label>Application Deadline</label>
                    <input type="date" name="deadline">
                </div>

                <button type="submit" name="save_offer" class="btn-submit">Post Offer</button>
            </form>
        </div>
    </div>

</body>
</html>