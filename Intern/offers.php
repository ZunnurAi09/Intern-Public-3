<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['role'])) {
    header("Location: login.php"); exit;
}

// Fetch Offers
// Note: In a real scenario, you would select specific columns. 
// We select * to ensure we get all available data.
$stmt = $pdo->query("SELECT * FROM intern_offers ORDER BY created_at DESC");
$offers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Internship Opportunities | UiTM Internship</title>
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
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background-color: var(--light); }
        
        /* SIDEBAR */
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
        .nav-item a.active { background: rgba(0,0,0,0.2); border-left-color: var(--yellow); font-weight: bold; color: white; }
        
        .dropdown-container { display: none; background-color: rgba(0,0,0,0.2); }
        .dropdown-container a { padding-left: 35px; font-size: 14px; }
        .dropdown-container a:hover { color: var(--yellow); }

        /* MAIN CONTENT */
        .main-content { margin-left: 270px; padding: 30px; width: 100%; }

        /* CARD & HEADER */
        .card { background: var(--white); padding: 30px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-top: 5px solid var(--purple); }
        
        .page-title { 
            color: #009999; /* Matching image teal/green */
            color: var(--purple); /* Keeping consistency */
            font-size: 1.2em; 
            font-weight: bold; 
            text-transform: uppercase; 
            text-align: center;
            margin-bottom: 30px; 
        }

        /* TABLE STYLING */
        table { width: 100%; border-collapse: collapse; font-size: 0.85em; }
        th { text-align: left; color: #009999; font-weight: bold; text-transform: uppercase; padding: 10px 5px; vertical-align: top; }
        td { padding: 15px 5px; vertical-align: top; color: var(--text-dark); line-height: 1.4; }
        
        /* Specific Column Widths (approximate based on image) */
        .col-no { width: 30px; }
        .col-name { width: 20%; }
        .col-address { width: 25%; }
        .col-scope { width: 15%; }
        .col-req { width: 30%; }
        .col-date { width: 10%; }

        /* Content Styling */
        .company-link { color: var(--blue); text-decoration: underline; font-weight: bold; text-transform: uppercase; display: block; margin-bottom: 5px; }
        .address-text { text-transform: uppercase; color: #444; }
        .scope-text { text-transform: uppercase; }
        .req-text { white-space: pre-line; } /* Preserves line breaks in requirements */
        
        tr:nth-child(even) { background-color: #fcfcfc; }

    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="card">
            <div class="page-title">Internship Opportunities in CS Domain</div>

            <table>
                <thead>
                    <tr>
                        <th class="col-no">NO</th>
                        <th class="col-name">COMPANY'S NAME</th>
                        <th class="col-address">ADDRESS</th>
                        <th class="col-scope">SCOPE/AREA</th>
                        <th class="col-req">INTERNSHIP REQUIREMENT</th>
                        <th class="col-date">DATE POSTED</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    if (count($offers) > 0):
                        foreach ($offers as $o): 
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td>
                            <a href="#" class="company-link"><?php echo htmlspecialchars($o['company_name']); ?></a>
                        </td>
                        <td class="address-text">
                            <?php echo nl2br(htmlspecialchars($o['address'] ?? 'Address not provided')); ?>
                        </td>
                        <td class="scope-text">
                            <?php echo htmlspecialchars($o['scope'] ?? 'Computing Sciences'); ?>
                        </td>
                        <td class="req-text">
                            <?php echo nl2br(htmlspecialchars($o['requirements'] ?? $o['description'])); ?>
                        </td>
                        <td>
                            <?php 
                                // Display formatted date or fallback
                                echo isset($o['created_at']) ? date('Y-m-d', strtotime($o['created_at'])) : date('Y-m-d'); 
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px; color:#777;">No internship opportunities available at the moment.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


</body>
</html>