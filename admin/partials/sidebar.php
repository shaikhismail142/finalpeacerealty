<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar" id="adminSidebar">

    <div class="sidebar-header">
        <h2 class="sidebar-brand">Peace Realty</h2>
        <button class="btn-close-sidebar" onclick="toggleSidebar()">×</button>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">A</div>
        <div>
            <div class="fw-bold text-white">Admin</div>
            <small class="text-muted">Administrator</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?= $current=='dashboard.php'?'active':'' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="property_list.php" class="nav-item">
            <i class="bi bi-building"></i>
            <span>Properties</span>
        </a>

        <a href="add_video.php" class="nav-item">
            <i class="bi bi-camera-video"></i>
            <span>Videos</span>
        </a>

        <a href="faq_list.php" class="nav-item">
            <i class="bi bi-question-circle"></i>
            <span>FAQs</span>
        </a>

        <a href="team_list.php" class="nav-item">
            <i class="bi bi-people"></i>
            <span>Team</span>
        </a>

        <a href="logout.php" class="nav-item text-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </nav>

    <div class="sidebar-footer text-center text-muted small">
        © <?= date('Y') ?> Peace Realty
    </div>

</aside>