<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include "config/db.php";
$result = mysqli_query($conn, "SELECT * FROM videos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Video List - Peace Realty</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- DASHBOARD CSS -->
<link rel="stylesheet" href="assets/css/admin-style.css">

<!-- YOUR EXISTING CSS (DO NOT TOUCH UI) -->
<link rel="stylesheet" href="assets/css/style.css">

<style>
  .table-wrap {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border: 1px solid #f0f0f0;
  }

  .video-thumb {
    width: 90px;
    height: 55px;
    object-fit: cover;
    border-radius: 6px;
  }

  .table th {
    font-size: 0.85rem;
    color: var(--text-muted);
    font-weight: 600;
    border-top: none;
  }

  .table td {
    vertical-align: middle;
    font-size: 0.9rem;
  }

  .action-btns .btn {
    padding: 4px 8px;
  }

  .video-card {
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 12px;
    margin-bottom: 15px;
    background: #fff;
  }

  .video-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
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
            <h1 class="page-title" style="margin-top: 8px;margin-left: 10px;">Video List</h1>
        </div>
    </header>

    <!-- ===== YOUR PAGE CONTENT (UNCHANGED) ===== -->
    <div class="content-wrapper">

        <!-- ORIGINAL NAVBAR (UNCHANGED) -->
        

        <!-- VIDEO LIST -->
        <section class="location-section">
          <div class="container-fluid">
            <div class="row">

              <!-- LEFT SIDEBAR (ORIGINAL – UNTOUCHED) -->
              

              <!-- CENTER CONTENT -->
              <div class="col-lg-10 col-md-8 content-center">

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                  <div>
                    <h2 class="form-heading">Video List</h2>
                    <p class="form-subheading">
                      Manage your uploaded YouTube videos
                    </p>
                  </div>

                  <a href="add_video.php" class="btn btn-cta px-4">
                    + Add Video
                  </a>
                </div>

                <?php if (isset($_GET['deleted'])) { ?>
                  <div class="alert alert-success">Video deleted successfully</div>
                <?php } ?>

                <!-- DESKTOP TABLE -->
                <div class="table-wrap table-responsive d-none d-md-block">
                  <table class="table align-middle mb-0">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>YouTube</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php $i=1; while ($row = mysqli_fetch_assoc($result)) { ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $row['video_title']; ?></td>
                        <td>
                          <a href="<?= $row['youtube_link']; ?>" target="_blank"
                             class="text-primary text-decoration-none">
                            View on YouTube
                          </a>
                        </td>
                        <td>
                          <span class="badge bg-<?= $row['status']=='Active'?'success':'secondary'; ?>">
                            <?= $row['status']; ?>
                          </span>
                        </td>
                        <td class="action-btns">
                          <a href="edit_video.php?id=<?= $row['id']; ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <a href="delete_video.php?id=<?= $row['id']; ?>"
                             onclick="return confirm('Delete this video?');"
                             class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i>
                          </a>
                        </td>
                      </tr>
                    <?php } ?>
                    </tbody>
                  </table>
                </div>

                <!-- MOBILE VIEW -->
                <div class="d-md-none">
                  <?php
                  mysqli_data_seek($result, 0);
                  while ($row = mysqli_fetch_assoc($result)) {
                  ?>
                  <div class="video-card">
                    <?php if ($row['cover_image']) { ?>
                      <img src="uploads/videos/<?= $row['cover_image']; ?>">
                    <?php } ?>

                    <h6 class="mt-2"><?= $row['video_title']; ?></h6>

                    <a href="<?= $row['youtube_link']; ?>" target="_blank"
                       class="text-primary small d-block mb-2">
                      View on YouTube
                    </a>

                    <span class="badge bg-<?= $row['status']=='Active'?'success':'secondary'; ?>">
                      <?= $row['status']; ?>
                    </span>

                    <div class="d-flex gap-2 mt-3">
                      <a href="edit_video.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm w-50">
                        ✏️ Edit
                      </a>
                      <a href="delete_video.php?id=<?= $row['id']; ?>"
                         onclick="return confirm('Delete this video?');"
                         class="btn btn-danger btn-sm w-50">
                        ❌ Delete
                      </a>
                    </div>
                  </div>
                  <?php } ?>
                </div>

              </div>

              <!-- RIGHT SIDEBAR (ORIGINAL – UNTOUCHED) -->
              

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>