<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

// Get property ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch property details
$result = mysqli_query($conn, "SELECT * FROM submit_properties WHERE id = $id");
$property = mysqli_fetch_assoc($result);

if (!$property) {
    header("Location: submitted_properties_list.php");
    exit;
}

// Decode images
$images = [];
if (!empty($property['images'])) {
    $images = json_decode($property['images'], true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Property Submission — Peace Realty</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- DASHBOARD CSS -->
<link rel="stylesheet" href="assets/css/admin-style.css">

<!-- YOUR EXISTING CSS (DO NOT TOUCH UI) -->
<link rel="stylesheet" href="assets/css/style.css">

<style>
.detail-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.detail-label {
    font-weight: 600;
    color: #666;
    margin-bottom: 5px;
}
.detail-value {
    font-size: 1.1rem;
    color: #333;
    margin-bottom: 15px;
}
.property-images-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 20px;
}
.property-images-gallery img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.3s;
}
.property-images-gallery img:hover {
    transform: scale(1.05);
}
.badge-custom {
    font-size: 1rem;
    padding: 0.5rem 1rem;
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
            <h1 class="page-title" style="margin-top: 8px;margin-left: 10px;">Property Submission Details</h1>
        </div>
    </header>

    <!-- ===== YOUR PAGE CONTENT ===== -->
    <div class="content-wrapper">

        <section class="hero-section">
          <div class="container">

            <!-- Back Button -->
            <a href="submitted_properties_list.php" class="btn btn-secondary mb-3">
              <i class="bi bi-arrow-left"></i> Back to List
            </a>

            <!-- Property Title -->
            <div class="detail-card">
              <h2 class="text-primary mb-3">
                <?= htmlspecialchars($property['property_title']); ?>
              </h2>
              <div class="d-flex gap-2 mb-3">
                <span class="badge badge-custom bg-info">
                  <?= htmlspecialchars($property['property_type']); ?>
                </span>
                <span class="badge badge-custom bg-secondary">
                  ID: #<?= $property['id']; ?>
                </span>
                <span class="badge badge-custom bg-success">
                  Submitted: <?= date('d M Y, h:i A', strtotime($property['created_at'])); ?>
                </span>
              </div>
            </div>

            <div class="row">
              
              <!-- Left Column -->
              <div class="col-lg-8">
                
                <!-- Property Details -->
                <div class="detail-card">
                  <h4 class="card-title mb-4">
                    <i class="bi bi-building"></i> Property Information
                  </h4>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="detail-label">Location</div>
                      <div class="detail-value">
                        <i class="bi bi-geo-alt text-danger"></i> 
                        <?= htmlspecialchars($property['location']); ?>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="detail-label">Price</div>
                      <div class="detail-value text-success">
                        <i class="bi bi-currency-rupee"></i> 
                        <?= htmlspecialchars($property['price']); ?>
                      </div>
                    </div>

                    <?php if (!empty($property['bedrooms'])): ?>
                    <div class="col-md-4">
                      <div class="detail-label">Bedrooms</div>
                      <div class="detail-value">
                        <i class="bi bi-door-closed"></i> 
                        <?= htmlspecialchars($property['bedrooms']); ?> BHK
                      </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($property['bathrooms'])): ?>
                    <div class="col-md-4">
                      <div class="detail-label">Bathrooms</div>
                      <div class="detail-value">
                        <i class="bi bi-droplet"></i> 
                        <?= htmlspecialchars($property['bathrooms']); ?>
                      </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($property['area_sqft'])): ?>
                    <div class="col-md-4">
                      <div class="detail-label">Area</div>
                      <div class="detail-value">
                        <i class="bi bi-arrows-angle-expand"></i> 
                        <?= htmlspecialchars($property['area_sqft']); ?> sq.ft
                      </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($property['description'])): ?>
                    <div class="col-12 mt-3">
                      <div class="detail-label">Description</div>
                      <div class="detail-value">
                        <?= nl2br(htmlspecialchars($property['description'])); ?>
                      </div>
                    </div>
                    <?php endif; ?>
                  </div>
                </div>

                <!-- Property Images -->
                <?php if ($images && is_array($images) && count($images) > 0): ?>
                <div class="detail-card">
                  <h4 class="card-title mb-4">
                    <i class="bi bi-images"></i> Property Images (<?= count($images); ?>)
                  </h4>
                  
                  <div class="property-images-gallery">
                    <?php foreach ($images as $image): ?>
                      <img src="../uploads/properties/<?= htmlspecialchars($image); ?>" 
                           alt="Property Image"
                           onclick="window.open(this.src, '_blank')">
                    <?php endforeach; ?>
                  </div>
                </div>
                <?php endif; ?>

              </div>

              <!-- Right Column -->
              <div class="col-lg-4">
                
                <!-- Contact Information -->
                <div class="detail-card">
                  <h4 class="card-title mb-4">
                    <i class="bi bi-person-circle"></i> Contact Information
                  </h4>

                  <div class="detail-label">Owner Name</div>
                  <div class="detail-value">
                    <i class="bi bi-person"></i> 
                    <?= htmlspecialchars($property['owner_name']); ?>
                  </div>

                  <div class="detail-label">Phone Number</div>
                  <div class="detail-value">
                    <i class="bi bi-telephone"></i> 
                    <a href="tel:<?= htmlspecialchars($property['owner_phone']); ?>" class="text-decoration-none">
                      <?= htmlspecialchars($property['owner_phone']); ?>
                    </a>
                    <a href="tel:<?= htmlspecialchars($property['owner_phone']); ?>" 
                       class="btn btn-sm btn-success ms-2">
                      <i class="bi bi-telephone-fill"></i> Call
                    </a>
                  </div>

                  <?php if (!empty($property['owner_email'])): ?>
                  <div class="detail-label">Email Address</div>
                  <div class="detail-value">
                    <i class="bi bi-envelope"></i> 
                    <a href="mailto:<?= htmlspecialchars($property['owner_email']); ?>" class="text-decoration-none">
                      <?= htmlspecialchars($property['owner_email']); ?>
                    </a>
                    <a href="mailto:<?= htmlspecialchars($property['owner_email']); ?>" 
                       class="btn btn-sm btn-primary ms-2">
                      <i class="bi bi-envelope-fill"></i> Email
                    </a>
                  </div>
                  <?php endif; ?>

                  <!-- WhatsApp -->
                  <div class="mt-3">
                    <a href="https://wa.me/91<?= preg_replace('/[^0-9]/', '', $property['owner_phone']); ?>?text=Hello, I saw your property submission on Peace Realty." 
                       target="_blank" 
                       class="btn btn-success w-100">
                      <i class="bi bi-whatsapp"></i> WhatsApp Owner
                    </a>
                  </div>
                </div>

                <!-- Actions -->
                <div class="detail-card">
                  <h4 class="card-title mb-4">
                    <i class="bi bi-gear"></i> Actions
                  </h4>

                  <a href="submitted_properties_list.php?delete=<?= $property['id']; ?>" 
                     class="btn btn-danger w-100 mb-2"
                     onclick="return confirm('Are you sure you want to delete this property submission?')">
                    <i class="bi bi-trash"></i> Delete Submission
                  </a>

                  <a href="submitted_properties_list.php" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-left"></i> Back to List
                  </a>
                </div>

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
