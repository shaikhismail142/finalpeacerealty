<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

// DELETE FAQ
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM faqs WHERE id = $id");
    header("Location: faq_list.php");
    exit;
}

// FETCH FAQs
$result = mysqli_query($conn, "SELECT * FROM faqs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FAQ List – Peace Realty</title>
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
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle"
onclick="toggleDropdown(this)">
<i class="bi bi-building"></i>
<span>Properties</span>
<i class="bi bi-chevron-down ms-auto"></i>
</a>
<div class="nav-dropdown-menu">
<a href="property-new.php" class="nav-item sub-item">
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
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle active"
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
        <div class="top-navbar-left">
            <div class="top-navbar-left" style="display: flex;">
            <button class="btn-toggle-sidebar" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title" style="margin-top: 8px;margin-left: 10px;">FAQ List</h1>
        </div>
    </header>

    <!-- ===== YOUR PAGE CONTENT (UNCHANGED) ===== -->
    <div class="content-wrapper">

        <section class="hero-section">
          <div class="container">

            <div class="property-card">
              <h3 class="card-title">FAQ List</h3>

              <table class="table table-bordered mt-4">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($result) > 0) {
                  $i = 1;
                  while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                      <td><?= $i++; ?></td>
                      <td><?= htmlspecialchars($row['question']); ?></td>
                      <td>
                        <a href="faq_list.php?delete=<?= $row['id']; ?>"
                           onclick="return confirm('Delete this FAQ?')"
                           class="btn btn-sm btn-danger">
                           Delete
                        </a>
                      </td>
                    </tr>
                <?php } } else { ?>
                  <tr>
                    <td colspan="3" class="text-center">No FAQs Found</td>
                  </tr>
                <?php } ?>

                </tbody>
              </table>

              <a href="add_faq.php" class="btn btn-cta mt-3">
                + Add New FAQ
              </a>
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