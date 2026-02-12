<?php
// Get the current page name (e.g., 'resume.php')
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="uitm_logo.png" alt="UiTM Logo" class="sidebar-logo">
        <h2>Internship<br>Information System</h2>
    </div>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="student_dashboard.php" class="<?php echo $current_page == 'student_dashboard.php' ? 'active' : ''; ?>">Home</a>
        </li>

        <li class="nav-item">
            <button class="dropdown-btn" onclick="toggleDropdown('studentInfo')">Student Info <span>▼</span></button>
            <div class="dropdown-container" id="studentInfo">
                <a href="resume.php" class="<?php echo $current_page == 'resume.php' ? 'active' : ''; ?>">Student Profile (BLI-01)</a>
                <a href="important_dates.php" class="<?php echo $current_page == 'important_dates.php' ? 'active' : ''; ?>">Important Datelines</a>
                <a href="change_password.php" class="<?php echo $current_page == 'change_password.php' ? 'active' : ''; ?>">Change Password</a>
            </div>
        </li>

        <li class="nav-item">
            <button class="dropdown-btn" onclick="toggleDropdown('appPhase')">Application Phase <span>▼</span></button>
            <div class="dropdown-container" id="appPhase">
                <a href="application_guideline.php" class="<?php echo $current_page == 'application_guideline.php' ? 'active' : ''; ?>">Application Guideline</a>
                <a href="download_forms.php" class="<?php echo $current_page == 'download_forms.php' ? 'active' : ''; ?>">Download Template</a>
            </div>
        </li>

        <li class="nav-item">
            <button class="dropdown-btn" onclick="toggleDropdown('internPhase')">Internship Phase <span>▼</span></button>
            <div class="dropdown-container" id="internPhase">
                <a href="onboarding.php" class="<?php echo $current_page == 'onboarding.php' ? 'active' : ''; ?>">Onboarding (BLI-04)</a>
                <a href="internship_guideline.php" class="<?php echo $current_page == 'internship_guideline.php' ? 'active' : ''; ?>">Internship Guideline</a>
                <a href="download_forms.php" class="<?php echo $current_page == 'download_forms.php' ? 'active' : ''; ?>">Download Forms & Materials</a>
            </div>
        </li>

        <li class="nav-item">
            <button class="dropdown-btn" onclick="toggleDropdown('evalPhase')">Evaluation Phase <span>▼</span></button>
            <div class="dropdown-container" id="evalPhase">
                <a href="evaluation_guideline.php" class="<?php echo $current_page == 'evaluation_guideline.php' ? 'active' : ''; ?>">Evaluation Guideline</a>
                <a href="student_evaluation.php" class="<?php echo $current_page == 'student_evaluation.php' ? 'active' : ''; ?>">Submit Student Evaluation (BLI-07)</a>
                <a href="submission_logbook_report.php" class="<?php echo $current_page == 'submission_logbook_report.php' ? 'active' : ''; ?>">Submit Logbook and Report</a>
            </div>
        </li>

        <li class="nav-item">
            <a href="offers.php" class="<?php echo $current_page == 'offers.php' ? 'active' : ''; ?>">Internship Offers</a>
        </li>
    </ul>
</div>

<script>
    // Keep dropdowns open if a child link is active
    document.addEventListener("DOMContentLoaded", function() {
        var activeLink = document.querySelector(".dropdown-container .active");
        if (activeLink) {
            var container = activeLink.parentElement;
            container.style.display = "block";
            // Optional: Highlight the parent button too
            var btn = container.previousElementSibling;
            if(btn) {
                btn.style.background = "rgba(0,0,0,0.2)";
                btn.style.borderLeft = "4px solid #ffc107";
                btn.style.fontWeight = "bold";
            }
        }
    });

    function toggleDropdown(id) {
        var d = document.getElementById(id);
        d.style.display = (d.style.display === "block") ? "none" : "block";
    }
</script>