<?php
require 'db.php';

$message = "";
$error = "";

// Security Codes
$SVA_SVO_KEY = "REVIEW2026"; 
$COORD_KEY = "ADMIN999";

// Fetch Coordinators for the dropdown
$coords = $pdo->query("SELECT id, username FROM users WHERE role = 'coordinator'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $access_code = $_POST['access_code'] ?? "";
    $coordinator_id = $_POST['coordinator_id'] ?? null;

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $can_register = true;

        if (($role === 'sva' || $role === 'svo') && $access_code !== $SVA_SVO_KEY) {
            $error = "Invalid Access Code for Reviewer role.";
            $can_register = false;
        } elseif ($role === 'coordinator' && $access_code !== $COORD_KEY) {
            $error = "Invalid Access Code for Coordinator role.";
            $can_register = false;
        }

        if ($can_register) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            
            if ($stmt->fetch()) {
                $error = "Username already exists.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert with coordinator_id (only relevant if role is student)
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role, coordinator_id) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$username, $hashed_password, $role, ($role === 'student' ? $coordinator_id : null)])) {
                    $message = "Registration successful! <a href='login.php'>Login here</a>";
                } else {
                    $error = "Registration failed.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | UiTM Internship</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f4f7f6; margin: 0; }
        .reg-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { color: #6f42c1; text-align: center; margin-top: 0; }
        input, select { width: 100%; padding: 12px; margin-top: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #6f42c1; color: white; border: none; border-radius: 5px; margin-top: 20px; cursor: pointer; font-weight: bold; }
        .error { color: red; margin-bottom: 10px; text-align: center; }
        .success { color: green; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<body>
<div class="reg-card">
    <div style="text-align:center; margin-bottom:20px;"><img src="uitm_logo.png" width="100"></div>
    <h2>Create Account</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <?php if($message) echo "<div class='success'>$message</div>"; ?>

    <form method="POST">
        <input type="text" name="username" required placeholder="Username">
        <input type="password" name="password" required placeholder="Password">
        <input type="password" name="confirm_password" required placeholder="Confirm Password">
        
        <select name="role" id="roleSelect" onchange="toggleFields()" required>
            <option value="" disabled selected>Select Role...</option>
            <option value="student">Student</option>
            <option value="sva">Faculty SV (SVA)</option>
            <option value="svo">Industry SV (SVO)</option>
            <option value="coordinator">Coordinator</option>
        </select>

        <div id="coordField" style="display:none;">
            <select name="coordinator_id">
                <option value="" disabled selected>Select Your Coordinator...</option>
                <?php foreach($coords as $c): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['username']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="codeField" style="display:none;">
            <input type="password" name="access_code" placeholder="Secret Access Code">
        </div>
        
        <button type="submit">Register</button>
        <p style="text-align:center; font-size:0.9em;">Already have an account? <a href="login.php">Login</a></p>
    </form>
</div>

<script>
    function toggleFields() {
        const role = document.getElementById("roleSelect").value;
        document.getElementById("coordField").style.display = (role === 'student') ? "block" : "none";
        document.getElementById("codeField").style.display = (role !== 'student') ? "block" : "none";
    }
</script>
</body>
</html>