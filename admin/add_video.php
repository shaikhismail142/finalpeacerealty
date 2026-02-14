<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include "config/db.php";
?>

<?php if (isset($_GET['success'])) { ?>
<div class="alert alert-success alert-dismissible fade show m-0" role="alert">
🎉 Video added successfully!
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<?php if (isset($_GET['error'])) { ?>
<div class="alert alert-danger alert-dismissible fade show m-0" role="alert">
❌ Something went wrong. Please try again.
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Video – Peace Realty</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- DASHBOARD CSS -->
<link rel="stylesheet" href="assets/css/admin-style.css">

<!-- YOUR EXISTING CSS (DO NOT TOUCH UI) -->
<link rel="stylesheet" href="assets/css/style.css">

<style>
  .admin-wrap {
    max-width: 820px;
    margin: auto;
  }

  .video-preview {
    background: #f8f9fa;
    border: 1px dashed #ccc;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    font-size: 0.9rem;
    color: var(--text-muted);
  }
</style>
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
ðŸ“‹ Submissions List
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
            <h1 class="page-title" style="margin-top: 8px;margin-left: 10px;">Add Video</h1>
        </div>
    </header>

    <!-- ===== YOUR PAGE CONTENT (UNCHANGED) ===== -->
    <div class="content-wrapper">

        <section class="hero-section">
          <div class="container admin-wrap">

            <div class="property-card">

              <h3 class="card-title">Add YouTube Video</h3>
              <p class="card-subtitle">
                Add property walkthroughs, testimonials or promotional videos
              </p>

<form method="POST" action="insert_video.php" enctype="multipart/form-data">

  <label class="form-label-custom">Video Title</label>
  <input type="text" name="video_title" class="form-control mb-3" required
         placeholder="e.g. Luxury 2BHK Walkthrough in Pune">

  <label class="form-label-custom">Content Type</label>
  <select name="video_type" class="form-control mb-3" required>
    <option value="video">Single Video</option>
    <option value="playlist">Playlist</option>
  </select>

  <label class="form-label-custom">YouTube Playlist Link (optional)</label>
  <input type="url" name="playlist_link" class="form-control mb-3"
         placeholder="https://www.youtube.com/playlist?list=XXXX">

  <label class="form-label-custom">YouTube Video Link</label>
  <input type="url" name="youtube_link" class="form-control mb-3" required
         placeholder="https://www.youtube.com/watch?v=xxxxx">

  <label class="form-label-custom">Short Description</label>
  <textarea name="short_description" class="form-control mb-3" rows="3"
            placeholder="Brief description about the video"></textarea>

  <label class="form-label-custom">Cover Image (Thumbnail)</label>
  <input type="file" name="cover_image" class="form-control mb-3">

  <div class="video-preview mb-4">
    Cover image will be shown on video listing page
  </div>

  <label class="form-label-custom">Status</label>
  <select name="status" class="form-control mb-4">
    <option value="Active">Active</option>
    <option value="Inactive">Inactive</option>
  </select>

  <button type="submit" name="submit" class="btn btn-cta">
    Add Video
  </button>

</form>

              <div class="text-center mt-3">
                <a href="video_list.php"
                   class="fw-bold text-decoration-none"
                   style="color: var(--primary-blue);">
                  View Video List →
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