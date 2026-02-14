<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

// DELETE PROPERTY
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get images before deleting
    $result = mysqli_query($conn, "SELECT images FROM submit_properties WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['images'])) {
            $images = json_decode($row['images'], true);
            if ($images && is_array($images)) {
                foreach ($images as $image) {
                    $image_path = "../uploads/properties/" . $image;
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
            }
        }
    }
    
    mysqli_query($conn, "DELETE FROM submit_properties WHERE id = $id");
    header("Location: submitted_properties_list.php");
    exit;
}

// FETCH SUBMITTED PROPERTIES
$result = mysqli_query($conn, "SELECT * FROM submit_properties ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submitted Properties — Peace Realty</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- DASHBOARD CSS -->
<link rel="stylesheet" href="assets/css/admin-style.css">

<!-- YOUR EXISTING CSS (DO NOT TOUCH UI) -->
<link rel="stylesheet" href="assets/css/style.css">

<style>
.property-images {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.property-images img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 4px;
    cursor: pointer;
}
.badge-custom {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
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
<div class="nav-dropdown">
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
<a href="javascript:void(0)" class="nav-item nav-dropdown-toggle active"
onclick="toggleDropdown(this)">
<i class="bi bi-inbox"></i>
<span>Submitted Properties</span>
<i class="bi bi-chevron-down ms-auto"></i>
</a>
<div class="nav-dropdown-menu">
<a href="submitted_properties_list.php" class="nav-item sub-item active">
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
        <div class="top-navbar-left">
            <div class="top-navbar-left" style="display: flex;">
            <button class="btn-toggle-sidebar" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title" style="margin-top: 8px;margin-left: 10px;">Submitted Properties</h1>
        </div>
    </header>

    <!-- ===== YOUR PAGE CONTENT ===== -->
    <div class="content-wrapper">

        <section class="hero-section">
          <div class="container">

            <div class="property-card">
              <h3 class="card-title">
                Submitted Properties List
                <span class="badge bg-primary ms-2">
                  <?php echo mysqli_num_rows($result); ?> Total
                </span>
              </h3>

              <div class="table-responsive mt-4">
                <table class="table table-bordered table-hover">
                  <thead class="table-light">
                    <tr>
                      <th width="50">#</th>
                      <th>Property Details</th>
                      <th>Contact Info</th>
                      <th width="120">Images</th>
                      <th width="100">Date</th>
                      <th width="100">Actions</th>
                    </tr>
                  </thead>
                  <tbody>

                  <?php if (mysqli_num_rows($result) > 0) {
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)) { 
                      // Decode images
                      $images = [];
                      if (!empty($row['images'])) {
                          $images = json_decode($row['images'], true);
                      }
                  ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td>
                          <strong class="text-primary"><?= htmlspecialchars($row['property_title']); ?></strong><br>
                          <span class="badge badge-custom bg-info">
                            <?= htmlspecialchars($row['property_type']); ?>
                          </span>
                          <br>
                          <small class="text-muted">
                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($row['location']); ?>
                          </small>
                          <br>
                          <strong class="text-success">₹ <?= htmlspecialchars($row['price']); ?></strong>
                          <br>
                          <?php if (!empty($row['bedrooms']) || !empty($row['bathrooms']) || !empty($row['area_sqft'])): ?>
                          <small class="text-muted">
                            <?php if (!empty($row['bedrooms'])): ?>
                              <i class="bi bi-door-closed"></i> <?= htmlspecialchars($row['bedrooms']); ?> BHK
                            <?php endif; ?>
                            <?php if (!empty($row['bathrooms'])): ?>
                              | <i class="bi bi-droplet"></i> <?= htmlspecialchars($row['bathrooms']); ?> Bath
                            <?php endif; ?>
                            <?php if (!empty($row['area_sqft'])): ?>
                              | <i class="bi bi-arrows-angle-expand"></i> <?= htmlspecialchars($row['area_sqft']); ?> sq.ft
                            <?php endif; ?>
                          </small>
                          <?php endif; ?>
                          <?php if (!empty($row['description'])): ?>
                          <br>
                          <small class="text-muted">
                            <?= substr(htmlspecialchars($row['description']), 0, 100); ?>...
                          </small>
                          <?php endif; ?>
                        </td>
                        <td>
                          <strong><?= htmlspecialchars($row['owner_name']); ?></strong><br>
                          <small>
                            <i class="bi bi-telephone"></i> 
                            <a href="tel:<?= htmlspecialchars($row['owner_phone']); ?>">
                              <?= htmlspecialchars($row['owner_phone']); ?>
                            </a>
                          </small>
                          <?php if (!empty($row['owner_email'])): ?>
                          <br>
                          <small>
                            <i class="bi bi-envelope"></i> 
                            <a href="mailto:<?= htmlspecialchars($row['owner_email']); ?>">
                              <?= htmlspecialchars($row['owner_email']); ?>
                            </a>
                          </small>
                          <?php endif; ?>
                        </td>
                        <td>
                          <?php if ($images && is_array($images) && count($images) > 0): ?>
                            <div class="property-images">
                              <?php foreach (array_slice($images, 0, 2) as $image): ?>
                                <img src="../uploads/properties/<?= htmlspecialchars($image); ?>" 
                                     alt="Property" 
                                     class="img-thumbnail"
                                     onclick="window.open(this.src, '_blank')">
                              <?php endforeach; ?>
                              <?php if (count($images) > 2): ?>
                                <span class="badge bg-secondary">+<?= count($images) - 2; ?></span>
                              <?php endif; ?>
                            </div>
                          <?php else: ?>
                            <small class="text-muted">No images</small>
                          <?php endif; ?>
                        </td>
                        <td>
                          <small><?= date('d M Y', strtotime($row['created_at'])); ?></small>
                        </td>
                        <td>
                          <a href="view_submitted_property.php?id=<?= $row['id']; ?>" 
                             class="btn btn-sm btn-primary mb-1" 
                             title="View Details">
                             <i class="bi bi-eye"></i>
                          </a>
                          <a href="submitted_properties_list.php?delete=<?= $row['id']; ?>"
                             onclick="return confirm('Delete this property submission?')"
                             class="btn btn-sm btn-danger"
                             title="Delete">
                             <i class="bi bi-trash"></i>
                          </a>
                        </td>
                      </tr>
                  <?php } } else { ?>
                    <tr>
                      <td colspan="6" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-2">No property submissions yet</p>
                      </td>
                    </tr>
                  <?php } ?>

                  </tbody>
                </table>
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
