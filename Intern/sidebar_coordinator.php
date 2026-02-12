<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="uitm_logo.png" alt="UiTM Logo" class="sidebar-logo">
        <h2>Internship<br>Information System</h2>
    </div>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="coordinator_dashboard.php" class="<?php echo $current_page == 'coordinator_dashboard.php' ? 'active' : ''; ?>">
                My Students List
            </a>
        </li>
        <li class="nav-item">
            <a href="post_offer.php" class="<?php echo $current_page == 'post_offer.php' ? 'active' : ''; ?>">
                Post Internship Offer
            </a>
        </li>
        <li class="nav-item">
            <a href="logout.php" style="color: #ffc107;">Logout</a>
        </li>
    </ul>
</div>