<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// 1. Fetch Student Info for the Top Section (Read-Only)
$stmt = $pdo->prepare("SELECT * FROM resumes WHERE user_id = ?");
$stmt->execute([$user_id]);
$student = $stmt->fetch();

// 2. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // File Upload Logic
    $file_path = "";
    if (isset($_FILES['bli04_file']) && $_FILES['bli04_file']['error'] == 0) {
        $target_dir = "uploads/onboarding/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_path = time() . "_" . basename($_FILES["bli04_file"]["name"]);
        move_uploaded_file($_FILES["bli04_file"]["tmp_name"], $target_dir . $file_path);
    }

    // Collect all POST data
    $data = [
        'user_id' => $user_id,
        'start_date' => $_POST['start_date'],
        'end_date' => $_POST['end_date'],
        'company_name' => $_POST['company_name'],
        'company_address' => $_POST['company_address'],
        'department' => $_POST['department'],
        'sv_name' => $_POST['sv_name'],
        'sv_post' => $_POST['sv_post'],
        'sv_phone' => $_POST['sv_phone'],
        'sv_email' => $_POST['sv_email'],
        'ownership' => $_POST['ownership'],
        'sector' => $_POST['sector'] ?? '',
        'industry_type' => $_POST['industry_type'] ?? '',
        'company_url' => $_POST['company_url'],
        'allowance' => $_POST['allowance'],
        'file_path' => $file_path
    ];

    // Database Insert/Update Logic (Simplified for brevity)
    // In a real scenario, you'd check if a record exists first.
    $sql = "INSERT INTO onboarding (user_id, start_date, end_date, company_name, company_address, department, sv_name, sv_post, sv_phone, sv_email, ownership, sector, industry_type, company_url, allowance, file_path) 
            VALUES (:user_id, :start_date, :end_date, :company_name, :company_address, :department, :sv_name, :sv_post, :sv_phone, :sv_email, :ownership, :sector, :industry_type, :company_url, :allowance, :file_path)
            ON DUPLICATE KEY UPDATE 
            start_date=:start_date, end_date=:end_date, company_name=:company_name, company_address=:company_address, department=:department, 
            sv_name=:sv_name, sv_post=:sv_post, sv_phone=:sv_phone, sv_email=:sv_email, ownership=:ownership, sector=:sector, 
            industry_type=:industry_type, company_url=:company_url, allowance=:allowance" . ($file_path ? ", file_path=:file_path" : "");
    
    try {
        $stmt = $pdo->prepare($sql);
        // Remove file_path from data if not updating file (to avoid overwriting with empty)
        if (!$file_path) unset($data['file_path']); 
        $stmt->execute($data);
        $message = "Onboarding form submitted successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submission of Onboarding Form (BLI-04)</title>
    <style>
        /* CONSISTENT PALETTE */
        :root { --purple: #6f42c1; --blue: #007bff; --yellow: #ffc107; --light: #f4f7f6; --text: #333; --border: #ccc; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background-color: var(--light); }
        
        /* SIDEBAR (Standard) */
        .sidebar { width: 270px; height: 100vh; background: var(--purple); color: white; position: fixed; overflow-y: auto; z-index: 100; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo { width: 100px; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
        .sidebar h2 { font-size: 16px; margin: 0; text-transform: uppercase; font-weight: 600; }
        .nav-item a, .dropdown-btn { padding: 15px 20px; color: rgba(255,255,255,0.9); text-decoration: none; display: flex; justify-content: space-between; cursor: pointer; border-left: 4px solid transparent; width: 100%; background: none; border: none; font-family: inherit; font-size: 15px; }
        .nav-item a:hover, .dropdown-btn:hover { background: rgba(0,0,0,0.2); }
        .dropdown-container { display: none; background: rgba(0,0,0,0.2); }
        .dropdown-container a { padding-left: 35px; font-size: 14px; }

        /* CONTENT */
        .main-content { margin-left: 270px; padding: 40px; width: 100%; }
        .card { background: white; padding: 30px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #ddd; max-width: 1000px; margin: auto; }
        .form-header { color: #009999; font-size: 1.1em; font-weight: bold; text-transform: uppercase; margin-bottom: 25px; }

        /* FORM LAYOUT */
        .form-row { display: grid; grid-template-columns: 200px 1fr; gap: 15px; margin-bottom: 10px; align-items: start; }
        .form-label { font-size: 0.85em; font-weight: bold; color: #444; padding-top: 8px; text-transform: uppercase; }
        .form-input { width: 100%; padding: 6px 10px; border: 1px solid var(--border); border-radius: 3px; font-size: 0.9em; background: #fff; box-sizing: border-box; }
        .form-input:focus { border-color: var(--purple); outline: none; }
        .read-only { background: #f0f0f0; border: 1px solid #ddd; color: #555; }

        /* SECTOR GRID (2 Columns) */
        .sector-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px; }
        .radio-item { display: flex; align-items: start; gap: 8px; font-size: 0.85em; color: #333; margin-bottom: 5px; }
        .radio-item input { margin-top: 2px; }

        .section-title { font-weight: bold; margin-top: 30px; margin-bottom: 15px; color: #333; font-size: 0.9em; text-transform: uppercase; border-bottom: 1px solid #eee; padding-bottom: 5px; }

        /* BUTTONS */
        .btn-save { background: #e0e0e0; color: #333; border: 1px solid #ccc; padding: 6px 15px; border-radius: 3px; cursor: pointer; font-weight: bold; font-size: 0.9em; }
        .btn-save:hover { background: #d0d0d0; }
        .msg-box { padding: 10px; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; font-size: 0.9em; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="card">
        <div class="form-header">Submission of Onboarding Form (BLI-04)</div>
        
        <?php if($message) echo "<div class='msg-box'>$message</div>"; ?>

        <form method="POST" enctype="multipart/form-data">
            
            <div class="form-row">
                <div class="form-label">Student ID</div>
                <div><input type="text" class="form-input read-only" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly></div>
            </div>
            <div class="form-row">
                <div class="form-label">Student Name</div>
                <div><input type="text" class="form-input read-only" value="<?php echo htmlspecialchars($student['full_name'] ?? ''); ?>" readonly></div>
            </div>
            <div class="form-row">
                <div class="form-label">Programme</div>
                <div><input type="text" class="form-input read-only" value="<?php echo htmlspecialchars($student['course'] ?? ''); ?>" readonly></div>
            </div>
            <div class="form-row">
                <div class="form-label">Part</div>
                <div><input type="text" class="form-input read-only" value="<?php echo htmlspecialchars($student['part'] ?? ''); ?>" readonly style="width:50px;"></div>
            </div>

            <div class="section-title">Please Key In The Information From BLI-04 Form</div>

            <div class="form-row">
                <div class="form-label">Start Date</div>
                <div><input type="date" name="start_date" class="form-input" style="width:150px;"></div>
            </div>
            <div class="form-row">
                <div class="form-label">End Date</div>
                <div><input type="date" name="end_date" class="form-input" style="width:150px;"></div>
            </div>
            <div class="form-row">
                <div class="form-label">Company's Name</div>
                <div><input type="text" name="company_name" class="form-input" style="text-transform:uppercase;"></div>
            </div>
            <div class="form-row">
                <div class="form-label">Company's Address</div>
                <div><textarea name="company_address" class="form-input" rows="3" style="text-transform:uppercase;"></textarea></div>
            </div>
            <div class="form-row">
                <div class="form-label">Department</div>
                <div><input type="text" name="department" class="form-input" style="text-transform:uppercase;"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Supervisor's Name</div>
                <div><input type="text" name="sv_name" class="form-input" style="text-transform:uppercase;"></div>
            </div>
            <div class="form-row">
                <div class="form-label">Supervisor's Post</div>
                <div><input type="text" name="sv_post" class="form-input" style="text-transform:uppercase;"></div>
            </div>
            <div class="form-row">
                <div class="form-label">Supervisor's Tel No</div>
                <div><input type="text" name="sv_phone" class="form-input" placeholder="+60..."></div>
            </div>
            <div class="form-row">
                <div class="form-label">Supervisor's Email</div>
                <div><input type="email" name="sv_email" class="form-input"></div>
            </div>
            <div class="form-row">
                <div class="form-label">Company's Ownership</div>
                <div>
                    <select name="ownership" class="form-input" style="width:200px;">
                        <option value="Bumiputera">Bumiputera</option>
                        <option value="Non-Bumiputera">Non-Bumiputera</option>
                        <option value="Foreign">Foreign</option>
                        <option value="Government">Government</option>
                    </select>
                </div>
            </div>

            <div class="section-title">Company's Sector</div>
            <div class="sector-grid">
                <div>
                    <label class="radio-item"><input type="radio" name="sector" value="Pertanian"> Pertanian, Perhutanan dan Perikanan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Perlombongan"> Perlombongan Dan Pengkuarian</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Pembuatan"> Pembuatan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Bekalan Elektrik"> Bekalan Elektrik, Gas, Stim dan Pendingin</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Bekalan Air"> Bekalan Air, Pembentungan & Sisa</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Pembinaan"> Pembinaan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Perdagangan"> Perdagangan Jual Borong dan Runcit</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Pengangkutan"> Pengangkutan dan Penyimpanan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Penginapan"> Penginapan dan Aktiviti Makanan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Maklumat"> Maklumat dan Komunikasi</label>
                </div>
                <div>
                    <label class="radio-item"><input type="radio" name="sector" value="Profesional"> Profesional, Aktiviti Saintifik dan Teknikal</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Pentadbiran"> Pentadbiran dan Khidmat Sokongan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Awam"> Pentadbiran Awam dan Pertahanan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Pendidikan"> Pendidikan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Kesihatan"> Kesihatan Manusia dan Kerja Sosial</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Seni"> Seni, Hiburan dan Rekreasi</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Khidmat Lain"> Aktiviti Perkhidmatan Lain</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Isi Rumah"> Aktiviti Isi Rumah Sebagai Majikan</label>
                    <label class="radio-item"><input type="radio" name="sector" value="Luar Wilayah"> Badan-Badan Luar Wilayah</label>
                </div>
            </div>

            <div class="section-title">Company's Industry Type</div>
            <div class="sector-grid">
                <div>
                    <label class="radio-item"><input type="radio" name="industry_type" value="Kerajaan"> Kerajaan</label>
                    <label class="radio-item"><input type="radio" name="industry_type" value="Badan Berkanun"> Badan Berkanun</label>
                    <label class="radio-item"><input type="radio" name="industry_type" value="Swasta Multinasional"> Swasta Multinasional/Asing</label>
                    <label class="radio-item"><input type="radio" name="industry_type" value="Swasta Tempatan"> Swasta Tempatan</label>
                </div>
                <div>
                    <label class="radio-item"><input type="radio" name="industry_type" value="Perusahaan Sendiri"> Perusahaan Sendiri</label>
                    <label class="radio-item"><input type="radio" name="industry_type" value="GLC"> GLC</label>
                    <label class="radio-item"><input type="radio" name="industry_type" value="NGO"> NGO</label>
                    <label class="radio-item"><input type="radio" name="industry_type" value="Lain-Lain"> Lain-Lain</label>
                </div>
            </div>

            <div class="form-row" style="margin-top: 20px;">
                <div class="form-label">Company URL</div>
                <div><input type="text" name="company_url" class="form-input"></div>
            </div>

            <div class="form-row">
                <div class="form-label">Allowance</div>
                <div><input type="number" name="allowance" class="form-input" style="width:100px;"></div>
            </div>

            <div class="form-row" style="margin-top:20px;">
                <div class="form-label">Uploaded BLI-04 Form</div>
                <div><input type="file" name="bli04_file" class="form-input"></div>
            </div>

            <div style="margin-top:30px; display:flex; gap:15px;">
                <button type="submit" class="btn-save">Save</button>
            </div>

        </form>
    </div>
</div>


</body>
</html>