<?php
require_once "config/db.php";

// Fetch Total Properties
$total_properties_query = "SELECT COUNT(*) as total FROM properties";
$total_properties_result = $conn->query($total_properties_query);
$total_properties = ($total_properties_result->num_rows > 0) ? $total_properties_result->fetch_assoc()['total'] : 0;

// Fetch Active Listings (assuming availability = 'available' or similar status indicates active)
// Adjust the WHERE clause based on your actual availability values
$active_listings_query = "SELECT COUNT(*) as active FROM properties WHERE availability = 'available' OR availability = 'ready to move' OR availability IS NOT NULL";
$active_listings_result = $conn->query($active_listings_query);
$active_listings = ($active_listings_result->num_rows > 0) ? $active_listings_result->fetch_assoc()['active'] : 0;

// Fetch Total Videos (you can also filter by status = 'active' if needed)
$total_videos_query = "SELECT COUNT(*) as total FROM videos WHERE status = 'active' OR status = 1";
$total_videos_result = $conn->query($total_videos_query);
$total_videos = ($total_videos_result->num_rows > 0) ? $total_videos_result->fetch_assoc()['total'] : 0;

// Fetch Total Team Members
$total_team_query = "SELECT COUNT(*) as total FROM team_members";
$total_team_result = $conn->query($total_team_query);
$total_team = ($total_team_result->num_rows > 0) ? $total_team_result->fetch_assoc()['total'] : 0;


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard – Peace Realty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="assets/css/admin-style.css">
    
    <style>
        .stat-card {
            padding: 20px;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
        
        .stat-card-primary .stat-icon {
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }
        
        .stat-card-success .stat-icon {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
        }
        
        .stat-card-warning .stat-icon {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }
        
        .stat-card-danger .stat-icon {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .stat-details h3 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .stat-details p {
            margin: 0;
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2 class="sidebar-brand">Peace Realty</h2>
        <button class="btn-close-sidebar" onclick="toggleSidebar()">×</button>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">
            <i class="bi bi-person"></i>
        </div>
        <div class="user-info">
            <h6>Admin</h6>
            <p>Administrator</p>
        </div>
    </div>

<nav class="sidebar-nav">

    <!-- DASHBOARD -->
    <a href="dashboard.php" class="nav-item active">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>

    <!-- PROPERTIES -->
    <div class="nav-dropdown">
        <a href="javascript:void(0)" class="nav-item nav-dropdown-toggle" onclick="toggleDropdown(this)">
            <i class="bi bi-building"></i>
            <span>Properties</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="nav-dropdown-menu">
            <a href="property-new.php" class="nav-item sub-item">➕ Add Property</a>
            <a href="property-listing.php" class="nav-item sub-item">📋 Property Listings</a>
        </div>
    </div>
<!-- SUBMITTED PROPERTIES -->
<div class="nav-dropdown open">
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle"
onclick="toggleDropdown(this)">
<i class="bi bi-inbox"></i>
<span>Submitted Properties</span>
<i class="bi bi-chevron-down ms-auto"></i>
</a>
<div class="nav-dropdown-menu">
<a href="submitted_properties_list.php" class="nav-item sub-item">
📋 Submissions List
</a>
</div>
</div>
    <!-- VIDEOS -->
    <div class="nav-dropdown">
        <a href="javascript:void(0)" class="nav-item nav-dropdown-toggle" onclick="toggleDropdown(this)">
            <i class="bi bi-camera-video"></i>
            <span>Videos</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="nav-dropdown-menu">
            <a href="add_video.php" class="nav-item sub-item">➕ Add Video</a>
            <a href="video_list.php" class="nav-item sub-item">📋 Video Listings</a>
        </div>
    </div>

    <!-- FAQ -->
    <div class="nav-dropdown">
        <a href="javascript:void(0)" class="nav-item nav-dropdown-toggle" onclick="toggleDropdown(this)">
            <i class="bi bi-question-circle"></i>
            <span>FAQs</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="nav-dropdown-menu">
            <a href="add_faq.php" class="nav-item sub-item">➕ Add FAQ</a>
            <a href="faq_list.php" class="nav-item sub-item">📋 FAQ Listings</a>
        </div>
    </div>

    <!-- TEAM -->
    <div class="nav-dropdown">
        <a href="javascript:void(0)" class="nav-item nav-dropdown-toggle" onclick="toggleDropdown(this)">
            <i class="bi bi-people"></i>
            <span>Team</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="nav-dropdown-menu">
            <a href="add_team_member.php" class="nav-item sub-item">➕ Add Team Member</a>
            <a href="team_list.php" class="nav-item sub-item">📋 Team Listings</a>
        </div>
    </div>

</nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOP NAVBAR -->
    <header class="top-navbar">
        <div class="top-navbar-left" style="display: flex;">
            <button class="btn-toggle-sidebar" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title" style="margin-left: 10px;margin-top: 8px;">Dashboard</h1>
        </div>

        
    </header>

    <!-- CONTENT -->
    <main class="content-wrapper">

        <!-- STATS -->
        <div class="container mt-5">
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo number_format($total_properties); ?></h3>
                        <p>Total Properties</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo number_format($active_listings); ?></h3>
                        <p>Active Listings</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo number_format($total_videos); ?></h3>
                        <p>Videos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card stat-card-danger">
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo number_format($total_team); ?></h3>
                        <p>Team Members</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- QUICK ACTIONS -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="property-new.php" class="btn btn-primary me-2 mb-2">
                    <i class="bi bi-plus-circle"></i> Add Property
                </a>
                <a href="add_video.php" class="btn btn-outline-primary me-2 mb-2">
                    <i class="bi bi-camera-video"></i> Add Video
                </a>
                <a href="add_faq.php" class="btn btn-outline-secondary me-2 mb-2">
                    <i class="bi bi-question-circle"></i> Add FAQ
                </a>
                <a href="add_team_member.php" class="btn btn-outline-secondary mb-2">
                    <i class="bi bi-person-plus"></i> Add Team
                </a>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="text-center py-3 small text-muted">
        © <?php echo date('Y'); ?> Peace Realty | Developed by <strong>axein.in</strong>
    </footer>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
}
</script>
<script>
function toggleDropdown(el) {
    el.parentElement.classList.toggle('open');
}
</script>
</body>
</html>