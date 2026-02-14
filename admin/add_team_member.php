<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Team Member – Peace Realty</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- DASHBOARD CSS -->
  <link rel="stylesheet" href="assets/css/admin-style.css">

  <!-- YOUR EXISTING CSS (DO NOT TOUCH UI) -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- ================= SIDEBAR ================= -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2 class="sidebar-brand">Peace Realty</h2>
        <button class="btn-close-sidebar" onclick="toggleSidebar()">×</button>
    </div>

    <div class="sidebar-nav">


<!-- DASHBOARD -->
<a href="dashboard.php" class="nav-item">
<i class="bi bi-speedometer2"></i>
<span>Dashboard</span>
</a>


<!-- PROPERTIES -->
<div class="nav-dropdown open">
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle active"
onclick="toggleDropdown(this)">
<i class="bi bi-building"></i>
<span>Properties</span>
<i class="bi bi-chevron-down ms-auto"></i>
</a>
<div class="nav-dropdown-menu">
<a href="property-new.php" class="nav-item sub-item active">
➕ Post Property
</a>
<a href="property-listing.php" class="nav-item sub-item">
📋 Property List
</a>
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
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle"
onclick="toggleDropdown(this)">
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
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle"
onclick="toggleDropdown(this)">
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
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle"
onclick="toggleDropdown(this)">
<i class="bi bi-people"></i>
<span>Team</span>
<i class="bi bi-chevron-down ms-auto"></i>
</a>
<div class="nav-dropdown-menu">
<a href="add_team_member.php" class="nav-item sub-item">
➕ Add Team Member
</a>
<a href="team_list.php" class="nav-item sub-item">
📋 Team Listings
</a>
</div>
</div>


<!-- LOGOUT -->
<a href="logout.php" class="nav-item">
<i class="bi bi-box-arrow-right"></i>
<span>Logout</span>
</a>


</div>
</aside>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

    <!-- TOP HEADER -->
    <header class="top-navbar">
        <div class="top-navbar-left" style="display: flex;">
            <button class="btn-toggle-sidebar" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title" style="margin-top: 8px;margin-left: 10px;">Add Team Member</h1>
        </div>
    </header>

    <!-- ===== YOUR PAGE CONTENT (UNCHANGED) ===== -->
    <div class="content-wrapper">

        <section class="hero-section">
          <div class="container admin-wrap">

            <div class="property-card">
              <h3 class="card-title">Add Team Member</h3>
              <p class="card-subtitle">Add staff or agent details</p>

              <form method="POST" action="add_team.php" enctype="multipart/form-data">

                <label class="form-label-custom">Full Name</label>
                <input type="text" name="full_name" class="form-control mb-3"
                       placeholder="Enter full name" required>

                <label class="form-label-custom">Designation</label>
                <input type="text" class="form-control mb-3"
                       placeholder="e.g. Sales Manager" name="designation" required>

                <label class="form-label-custom">Email</label>
                <input type="email" name="email"
                       class="form-control mb-3" placeholder="example@email.com">

                <label class="form-label-custom">Phone Number</label>
                <input type="tel" name="phone"
                       class="form-control mb-3" placeholder="10-digit mobile number">

                <label class="form-label-custom">Profile Photo</label>
                <input type="file" name="photo" class="form-control mb-4">

                <button type="submit" name="submit" class="btn btn-cta">
                  Add Team Member
                </button>

              </form>

              <div class="text-center mt-3">
                <a href="team_list.php" class="fw-bold text-decoration-none"
                   style="color: var(--primary-blue);">
                  View Team Members →
                </a>
              </div>
            </div>

          </div>
        </section>

    </div>
</div>

<!-- SIDEBAR TOGGLE -->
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