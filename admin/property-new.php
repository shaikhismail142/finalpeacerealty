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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Peace Realty - Post Property</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- DASHBOARD CSS -->
<link rel="stylesheet" href="assets/css/admin-style.css">

<!-- YOUR EXISTING CSS (DO NOT TOUCH) -->
<link rel="stylesheet" href="style.css">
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
            <h1 class="page-title" style="margin-top: 8px;margin-left: 10px;">Post Property</h1>
</div>
</header>

<!-- ===== YOUR PAGE CONTENT (100% UNCHANGED) ===== -->
<div class="content-wrapper">
    
    <form id="propertyForm" method="POST" action="model/add_property.php" enctype="multipart/form-data">

        <!-- STEP 1: HERO SECTION -->
        <section id="step1" class="step-section active">
            <div class="container">
                <div class="row align-items-start">
                    
                    <div class="col-lg-7 col-md-12 pe-lg-5">
                        <h1 class="hero-heading">Sell or Rent Property</h1>
                        <h2 class="hero-subheading">online faster with PeaceRealty.in</h2>
                        
                        <ul class="feature-list">
                            <li><i class="bi bi-check-lg check-icon"></i> Advertise for FREE</li>
                            <li><i class="bi bi-check-lg check-icon"></i> Get unlimited enquiries</li>
                            <li><i class="bi bi-check-lg check-icon"></i> Get shortlisted buyers and tenants <span class="text-primary ms-1">*</span></li>
                            <li><i class="bi bi-check-lg check-icon"></i> Assistance in co-ordinating site visits <span class="text-primary ms-1">*</span></li>
                        </ul>

                        <div class="hero-illustration"></div>
                    </div>

                    <div class="col-lg-5 col-md-12 col-form">
                        <div class="property-card">
                            <div class="card-title">Start posting your property, it's free</div>
                            <div class="card-subtitle">Add Basic Details</div>

                            <div class="form-group">
                                <label class="form-label-custom">You're looking to ...</label>
                                <div class="pill-group">
                                    <input type="radio" name="transaction_type" id="sell" value="sell" checked required>
                                    <label for="sell" class="pill">Sell</label>
                                    
                                    <input type="radio" name="transaction_type" id="rent" value="rent" required>
                                    <label for="rent" class="pill">Rent / Lease</label>
                                    
                                    <input type="radio" name="transaction_type" id="pg" value="pg" required>
                                    <label for="pg" class="pill">PG</label>
                                </div>
                            </div>

                            <div class="form-group" style="flex-wrap: wrap;">
                                <label class="form-label-custom">And it's a ...</label>
                                <div class="radio-group" style="flex-wrap: wrap;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="property_category" value="Residential" id="residential" checked required>
                                        <label class="form-check-label" for="residential">Residential</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="property_category" value="Commercial" id="commercial" required>
                                        <label class="form-check-label" for="commercial">Commercial</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="property_category" value="LandPlot" id="landplot" required>
                                        <label class="form-check-label" for="landplot">Land/Plot</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="chip-group">
                                    <input type="radio" name="property_type" id="flat" value="Flat/Apartment" checked required>
                                    <label for="flat" class="chip">Flat/Apartment</label>
                                    
                                    <input type="radio" name="property_type" id="house" value="Independent House / Villa" required>
                                    <label for="house" class="chip">Independent House / Villa</label>
                                    
                                    <input type="radio" name="property_type" id="floor" value="Independent / Builder Floor" required>
                                    <label for="floor" class="chip">Independent / Builder Floor</label>
                                    
                                    <input type="radio" name="property_type" id="plot" value="Plot / Land" required>
                                    <label for="plot" class="chip">Plot / Land</label>
                                </div>
                                <a href="#" class="more-link">4 more <i class="bi bi-chevron-down"></i></a>
                            </div>

                            <div class="form-group mt-2">
                                <label class="form-label-custom">Your contact details for the buyer to reach you</label>
                                <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>

                                <div class="login-text">
                                    Are you a registered user? <a href="#" class="text-decoration-none fw-bold" style="color: var(--primary-blue);">Login</a>
                                </div>
                            </div>

                            <button type="button" class="btn btn-cta" onclick="showStep(2)">Start now</button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- STEP 2: LOCATION DETAILS -->
        <section id="step2" class="step-section">
            <div class="container-fluid">
                <div class="row">
                    
                    <!-- Left Sidebar -->
                    <div class="col-lg-3 col-md-4 sidebar-left">
                        <div class="stepper-wrapper">
                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-content">
                                    <div class="step-title">Basic Details</div>
                                    <div class="step-desc">Serviced Apartment for Sale <a href="#" onclick="showStep(1); return false;" class="edit-link">Edit</a></div>
                                </div>
                            </div>
                            
                            <div class="step-item active">
                                <div class="step-marker"></div>
                                <div class="step-content">
                                    <div class="step-title">Location Details</div>
                                    <div class="step-desc">Step 2</div>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-marker"></div>
                                <div class="step-content">
                                    <div class="step-title">Property Profile</div>
                                    <div class="step-desc">Step 3</div>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-marker"></div>
                                <div class="step-content">
                                    <div class="step-title">Photos, Videos & Voice-over</div>
                                    <div class="step-desc">Step 4</div>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-marker"></div>
                                <div class="step-content">
                                    <div class="step-title">Pricing & Others</div>
                                    <div class="step-desc">Step 5</div>
                                </div>
                            </div>
                        </div>

                        <div class="property-score-card">
                            <div class="d-flex align-items-center mb-2">
                                <div class="score-circle">
                                    <span>27%</span>
                                </div>
                                <div class="ms-3">
                                    <div class="score-title">Property Score</div>
                                    <div class="score-text">Better your property score, greater your visibility</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Center Content -->
                    <div class="col-lg-6 col-md-8 content-center">
                        <a href="#" onclick="showStep(1); return false;" class="back-link"><i class="bi bi-arrow-left"></i> Back</a>
                        
                        <h2 class="form-heading">Where is your property located?</h2>
                        <p class="form-subheading">An accurate location helps you connect with the right buyers</p>

                        <div class="mb-3">
                            <label class="form-label-sm">City</label>
                            <input type="text" class="form-control" name="city" value="Pune East" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-sm">Locality</label>
                            <input type="text" class="form-control" name="locality" value="Hadapsar" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-sm">Sub Locality (Optional)</label>
                            <input type="text" class="form-control" name="sub_locality">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-sm">Apartment / Society</label>
                            <input type="text" class="form-control" name="society" value="Panchshil One North" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label-sm">House No. (Optional)</label>
                            <input type="text" class="form-control" name="house_no">
                        </div>

                        <button type="button" class="btn btn-cta w-auto px-5" onclick="showStep(3)">Continue</button>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="col-lg-3 d-none d-lg-block sidebar-right">
                        <div class="info-content text-center">
                            <div class="map-illustration">
                                <i class="bi bi-geo-alt-fill map-pin"></i>
                            </div>
                            <h5 class="info-title">Why we need an accurate location?</h5>
                            <p class="info-text">Location is the most important for Buyer's. By capturing a detailed location we ensure we get you geniune enquiries.</p>
                        </div>

                        <div class="help-box">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone-fill me-2 text-muted"></i>
                                <div>
                                    <div class="small text-muted">Need help ?</div>
                                    <div class="small">Call us at <a href="#">+91 8999986904</a></div>
                                </div>
                            </div>
                            <div class="small mt-1">You can email us at <a href="#">services@peacerealty.in</a></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- STEP 3: PROPERTY PROFILE -->
        <section id="step3" class="step-section">
            <div class="container-fluid">
                <div class="row">
                    
                    <!-- Left Sidebar -->
                    <div class="col-lg-3 col-md-4 sidebar-left">
                        <div class="stepper-wrapper">
                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-content">
                                    <div class="step-title">Basic Details</div>
                                    <div class="step-desc">Serviced Apartment for Sale <a href="#" onclick="showStep(1); return false;" class="edit-link">Edit</a></div>
                                </div>
                            </div>
                            
                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-content">
                                    <div class="step-title">Location Details</div>
                                    <div class="step-desc">Step 2</div>
                                </div>
                            </div>

                            <div class="step-item active">
                                <div class="step-marker"></div>
                                <div class="step-content">
                                    <div class="step-title">Property Profile</div>
                                    <div class="step-desc">Step 3</div>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-marker"></div>
                                <div class="step-content">
                                    <div class="step-title">Photos, Videos & Voice-over</div>
                                    <div class="step-desc">Step 4</div>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-marker"></div>
                                <div class="step-content">
                                    <div class="step-title">Pricing & Others</div>
                                    <div class="step-desc">Step 5</div>
                                </div>
                            </div>
                        </div>

                        <div class="property-score-card">
                            <div class="d-flex align-items-center mb-2">
                                <div class="score-circle">
                                    <span>45%</span>
                                </div>
                                <div class="ms-3">
                                    <div class="score-title">Property Score</div>
                                    <div class="score-text">Better your property score, greater your visibility</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Center Content -->
                    <div class="col-lg-6 col-md-8 content-center">
                        <a href="#" onclick="showStep(2); return false;" class="back-link">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>

                        <h2 class="form-heading">Tell us about your property</h2>

                        <!-- Room Details -->
                        <h5 class="mt-4 mb-3">Add Room Details</h5>

                        <label class="form-label-custom">No. of Bedrooms</label>
                        <div class="pill-group">
                            <input type="radio" name="bedrooms" id="bed1" value="1" required>
                            <label for="bed1" class="pill">1</label>

                            <input type="radio" name="bedrooms" id="bed2" value="2" required>
                            <label for="bed2" class="pill">2</label>

                            <input type="radio" name="bedrooms" id="bed3" value="3" required>
                            <label for="bed3" class="pill">3</label>

                            <input type="radio" name="bedrooms" id="bed4" value="4" required>
                            <label for="bed4" class="pill">4</label>
                        </div>

                        <label class="form-label-custom mt-3">No. of Bathrooms</label>
                        <div class="pill-group">
                            <input type="radio" name="bathrooms" id="bath1" value="1" required>
                            <label for="bath1" class="pill">1</label>
                            
                            <input type="radio" name="bathrooms" id="bath2" value="2" required>
                            <label for="bath2" class="pill">2</label>
                            
                            <input type="radio" name="bathrooms" id="bath3" value="3" required>
                            <label for="bath3" class="pill">3</label>
                            
                            <input type="radio" name="bathrooms" id="bath4" value="4" required>
                            <label for="bath4" class="pill">4</label>
                        </div>

                        <label class="form-label-custom mt-3">Balconies</label>
                        <div class="pill-group">
                            <input type="radio" name="balconies" id="bal0" value="0">
                            <label for="bal0" class="pill wide">0</label>
                            
                            <input type="radio" name="balconies" id="bal1" value="1">
                            <label for="bal1" class="pill wide">1</label>
                            
                            <input type="radio" name="balconies" id="bal2" value="2">
                            <label for="bal2" class="pill wide">2</label>
                            
                            <input type="radio" name="balconies" id="bal3" value="3">
                            <label for="bal3" class="pill wide">3</label>
                            
                            <input type="radio" name="balconies" id="bal4" value="4">
                            <label for="bal4" class="pill wide">4+</label>
                        </div>

                        <!-- Area Details -->
                        <h5 class="mt-4 mb-3">Add Area Details</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="carpet_area" placeholder="Carpet Area">
                            </div>
                            <div class="col-md-3">
                                <select class="form-control" name="carpet_unit">
                                    <option value="sqft">sq.ft</option>
                                    <option value="sqm">sq.m</option>
                                </select>
                            </div>
                        </div>

                        <!-- Other Rooms -->
                        <h5 class="mt-4 mb-3">Other rooms <span class="text-muted">(Optional)</span></h5>
                        <div class="checkbox-group">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="other_rooms[]" value="pooja" id="pooja">
                                <label class="form-check-label" for="pooja">Pooja Room</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="other_rooms[]" value="study" id="study">
                                <label class="form-check-label" for="study">Study Room</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="other_rooms[]" value="servant" id="servant">
                                <label class="form-check-label" for="servant">Servant Room</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="other_rooms[]" value="store" id="store">
                                <label class="form-check-label" for="store">Store Room</label>
                            </div>
                        </div>

                        <!-- Furnishing -->
                        <h5 class="mt-4 mb-3">Furnishing</h5>
                        <div class="pill-group">
                            <input type="radio" name="furnishing" id="furnished" value="furnished">
                            <label for="furnished" class="pill">Furnished</label>
                            
                            <input type="radio" name="furnishing" id="semi" value="semi">
                            <label for="semi" class="pill">Semi-furnished</label>
                            
                            <input type="radio" name="furnishing" id="unfurnished" value="unfurnished">
                            <label for="unfurnished" class="pill">Un-furnished</label>
                        </div>

                        <!-- Parking -->
                        <h5 class="mt-4 mb-3">Reserved Parking <span class="text-muted">(Optional)</span></h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label-sm">Covered Parking</label>
                                <input type="number" class="form-control" name="covered_parking" value="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-sm">Open Parking</label>
                                <input type="number" class="form-control" name="open_parking" value="0">
                            </div>
                        </div>

                        <!-- Floor Details -->
                        <h5 class="mt-4 mb-3">Floor Details</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="total_floors" placeholder="Total Floors">
                            </div>
                            <div class="col-md-6">
                                <select class="form-control" name="property_floor">
                                    <option value="">Property on floor</option>
                                    <option>Ground</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3+</option>
                                </select>
                            </div>
                        </div>

                        <!-- Availability -->
                        <h5 class="mt-4 mb-3">Availability Status</h5>
                        <div class="pill-group">
                            <input type="radio" name="availability" id="ready" value="ready" required>
                            <label for="ready" class="pill">Ready to move</label>
                            
                            <input type="radio" name="availability" id="under" value="under" required>
                            <label for="under" class="pill">Under construction</label>
                        </div>

                        <button type="button" class="btn btn-cta w-auto px-5 mt-4" onclick="showStep(4)">Continue</button>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="col-lg-3 d-none d-lg-block sidebar-right">
                        <div class="help-box">
                            <div class="small fw-bold mb-1">Need help?</div>
                            <div class="small">Call: <a href="#">+91 8999986904</a></div>
                            <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- STEP 4: PHOTOS & VIDEOS -->
        <section id="step4" class="step-section">
            <div class="container-fluid">
                <div class="row">

                    <!-- Left Sidebar -->
                    <div class="col-lg-3 col-md-4 sidebar-left">
                        <div class="stepper-wrapper">
                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Basic Details</div>
                            </div>

                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Location Details</div>
                            </div>

                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Property Profile</div>
                            </div>

                            <div class="step-item active">
                                <div class="step-marker"></div>
                                <div>
                                    <div class="step-title">Photos, Videos & Voice-over</div>
                                    <div class="step-desc">Step 4</div>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-marker"></div>
                                <div class="step-title">Pricing & Others</div>
                            </div>
                        </div>

                        <div class="property-score-card">
                            <div class="d-flex align-items-center">
                                <div class="score-circle">
                                    <span>61%</span>
                                </div>
                                <div class="ms-3">
                                    <div class="score-title">Property Score</div>
                                    <div class="score-text">Better photos → more responses</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Center Content -->
                    <div class="col-lg-6 col-md-8 content-center">
                        <a href="#" onclick="showStep(3); return false;" class="back-link">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>

                        <!-- Video -->
                        <h2 class="form-heading">Add one video of property</h2>
                        <p class="form-subheading">
                            A video is worth a thousand pictures. Properties with videos get higher views.
                        </p>

                        <div class="video-upload-container" id="videoUploadContainer">
                            <i class="bi bi-camera-video upload-icon"></i>
                            <div class="upload-text">Upload Video</div>
                            <p class="upload-subtext">
                                Max size 80MB � mp4, mov � Max duration 10 mins<br>
                                Click or drag & drop to upload
                            </p>
                        </div>
                        
                        <input type="file" id="propertyVideo" name="property_video" accept="video/*" class="video-upload-input">
                        
                        <div id="videoPreviewContainer" class="video-preview-container" style="display: none;"></div>

                        <!-- Photos -->
                        <h3 class="mt-5">Add photos of your property</h3>
                        <p class="form-subheading">
                            87% buyers look at photos before buying. Upload up to 7 high-quality photos.
                        </p>

                        <div class="image-upload-container" id="imageUploadContainer">
                            <i class="bi bi-images upload-icon"></i>
                            <div class="upload-text">+ Add at least 5 photos</div>
                            <p class="upload-subtext">
                                Drag & drop photos here or click to browse<br>
                                Max 7 photos • 10MB each • JPG, PNG, GIF, WEBP
                            </p>
                        </div>
                        
                        <input type="file" id="propertyImages" name="property_photos[]" multiple accept="image/*" class="image-upload-input">
                        
                        <div class="text-center">
                            <span id="imageCounter" class="image-counter" style="display: none;">0 / 7 images selected</span>
                        </div>
                        
                        <div id="imagePreviewGrid" class="image-preview-grid"></div>

                        <div class="alert alert-warning small mt-3">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Without photos your ad may be ignored by buyers. Add at least 5 photos for better visibility!
                        </div>

                        <button type="button" class="btn btn-cta w-auto px-5 mt-3" onclick="showStep(5)">
                            Continue
                        </button>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="col-lg-3 d-none d-lg-block sidebar-right">
                        <div class="info-content">
                            <h5 class="info-title">Make your picture perfect!</h5>
                            <ul class="info-text">
                                <li>Capture photos in landscape mode</li>
                                <li>Click during daytime for better lighting</li>
                                <li>Avoid using flash</li>
                                <li>Tidy up for better impact</li>
                                <li>Show all rooms and angles</li>
                                <li>Include exterior shots</li>
                            </ul>
                        </div>

                        <div class="help-box mt-4">
                            <div class="small fw-bold">Need help?</div>
                            <div class="small">Call: <a href="#">+91 8999986904</a></div>
                            <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- STEP 5: PRICING & OTHERS -->
        <section id="step5" class="step-section">
            <div class="container-fluid">
                <div class="row">

                    <!-- Left Stepper -->
                    <div class="col-lg-3 sidebar-left">
                        <div class="stepper-wrapper">
                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Basic Details</div>
                            </div>

                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Location Details</div>
                            </div>

                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Property Profile</div>
                            </div>

                            <div class="step-item completed warning">
                                <div class="step-marker">!</div>
                                <div class="step-title">Photos & Videos missing</div>
                            </div>

                            <div class="step-item active">
                                <div class="step-marker"></div>
                                <div class="step-title">Pricing & Others</div>
                            </div>
                        </div>

                        <div class="property-score-card">
                            <div class="score-circle"><span>61%</span></div>
                            <div class="score-text mt-2">Better your property score</div>
                        </div>
                    </div>

                    <!-- Center Content -->
                    <div class="col-lg-6 content-center">
                        <a href="#" onclick="showStep(4); return false;" class="back-link">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>

                        <h2 class="form-heading">Add pricing and details...</h2>

                        <div class="alert alert-warning d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span>
                                You might get <b>Low responses</b> as your listing has no photos.
                                <a href="#" onclick="showStep(4); return false;" class="ms-1">Upload Now</a>
                            </span>
                        </div>

                        <!-- Ownership -->
                        <label class="form-label-custom mt-3">Ownership</label>
                        <div class="pill-group">
                            <input type="radio" name="ownership" id="freehold" value="freehold">
                            <label for="freehold" class="pill">Freehold</label>
                            
                            <input type="radio" name="ownership" id="leasehold" value="leasehold">
                            <label for="leasehold" class="pill">Leasehold</label>
                            
                            <input type="radio" name="ownership" id="society" value="society">
                            <label for="society" class="pill">Co-operative society</label>
                            
                            <input type="radio" name="ownership" id="poa" value="poa">
                            <label for="poa" class="pill">Power of Attorney</label>
                        </div>

                        <!-- Price Details -->
                        <h5 class="mt-4">Price Details</h5>
                        <div class="row mb-3">
                            
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="expected_price" placeholder="Expected Price">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="price_per_sqft" placeholder="Price per sq.ft">
                            </div>
                        </div>

                        <div class="mb-3 text-muted small">₹ Price in words</div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="all_inclusive" value="1" id="all_inclusive">
                            <label class="form-check-label" for="all_inclusive">All inclusive price</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tax_excluded" value="1" id="tax_excluded">
                            <label class="form-check-label" for="tax_excluded">Tax and Govt. charges excluded</label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="negotiable" value="1" id="negotiable">
                            <label class="form-check-label" for="negotiable">Price Negotiable</label>
                        </div>

                        <a href="#" class="text-primary fw-bold">+ Add more pricing details</a>

                        <!-- Brokerage -->
                        <h5 class="mt-4">Do you charge brokerage?</h5>
                        <div class="radio-group">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="brokerage" value="yes" id="brokerage_yes">
                                <label class="form-check-label" for="brokerage_yes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="brokerage" value="no" id="brokerage_no">
                                <label class="form-check-label" for="brokerage_no">No</label>
                            </div>
                        </div>

                        <!-- Description -->
                        <h5 class="mt-4">What makes your property unique</h5>
                        <textarea class="form-control" rows="4" name="description" placeholder="Share details like spacious rooms, location advantages..."></textarea>
                        <div class="text-muted small mt-1">Minimum 30 characters required</div>

                        <button type="button" class="btn btn-cta mt-4 px-5" onclick="showStep(6)">
                            Continue
                        </button>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="col-lg-3 sidebar-right d-none d-lg-block">
                        <div class="help-box">
                            <div class="small fw-bold">Need help?</div>
                            <div class="small">Call: <a href="#">+91 8999986904</a></div>
                            <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- STEP 6: AMENITIES -->
        <section id="step6" class="step-section">
            <div class="container-fluid">
                <div class="row">

                    <!-- Left Stepper -->
                    <div class="col-lg-3 col-md-4 sidebar-left">
                        <div class="stepper-wrapper">
                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Basic Details</div>
                            </div>

                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Location Details</div>
                            </div>

                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Property Profile</div>
                            </div>

                            <div class="step-item completed warning">
                                <div class="step-marker">!</div>
                                <div class="step-title">Photos & Videos missing</div>
                            </div>

                            <div class="step-item completed">
                                <div class="step-marker"><i class="bi bi-check"></i></div>
                                <div class="step-title">Pricing & Others</div>
                            </div>

                            <div class="step-item active">
                                <div class="step-marker"></div>
                                <div class="step-title">Amenities section</div>
                                <div class="step-desc">Step 6</div>
                            </div>
                        </div>

                        <div class="property-score-card">
                            <div class="score-circle"><span>73%</span></div>
                            <div class="score-text mt-2">Better your property score</div>
                        </div>
                    </div>

                    <!-- Center Content -->
                    <div class="col-lg-6 col-md-8 content-center">
                        <a href="#" onclick="showStep(5); return false;" class="back-link">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>

                        <h2 class="form-heading">Add amenities / unique features</h2>
                        <p class="form-subheading">
                            These fields are used to populate USP & captions.  
                            <strong>All fields on this page are optional.</strong>
                        </p>

                        <!-- Amenities -->
                        <h5 class="mt-4">Amenities</h5>
                        <div class="checkbox-group">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="maintenance" id="maintenance">
                                <label class="form-check-label" for="maintenance">Maintenance Staff</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="water" id="water">
                                <label class="form-check-label" for="water">Water Storage</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="fire" id="fire">
                                <label class="form-check-label" for="fire">Security / Fire Alarm</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="visitor" id="visitor">
                                <label class="form-check-label" for="visitor">Visitor Parking</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="vaastu" id="vaastu">
                                <label class="form-check-label" for="vaastu">Vaastu Compliant</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="park" id="park">
                                <label class="form-check-label" for="park">Park</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="guard" id="guard">
                                <label class="form-check-label" for="guard">Security Guard</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="amenities[]" value="lift" id="lift">
                                <label class="form-check-label" for="lift">Lift(s)</label>
                            </div>
                        </div>

                        <!-- Property Features -->
                        <h5 class="mt-4">Property Features</h5>
                        <div class="checkbox-group">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="features[]" value="ceiling" id="ceiling">
                                <label class="form-check-label" for="ceiling">High Ceiling Height</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="features[]" value="false_ceiling" id="false_ceiling">
                                <label class="form-check-label" for="false_ceiling">False Ceiling Lighting</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="features[]" value="gas" id="gas">
                                <label class="form-check-label" for="gas">Piped-gas</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="features[]" value="wifi" id="wifi">
                                <label class="form-check-label" for="wifi">Internet / Wi-Fi connectivity</label>
                            </div>
                        </div>
                        
                        <!-- Other Features -->
                        <h5 class="mt-4">Other Features</h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="other_features[]" value="gated" id="gated">
                            <label class="form-check-label" for="gated">In a gated society</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="other_features[]" value="corner_property" id="corner_property">
                            <label class="form-check-label" for="corner_property">Corner Property</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="other_features[]" value="pet_friendly" id="pet_friendly">
                            <label class="form-check-label" for="pet_friendly">Pet Friendly</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="other_features[]" value="wheelchair" id="wheelchair">
                            <label class="form-check-label" for="wheelchair">Wheelchair friendly</label>
                        </div>

                        <!-- Power Backup -->
                        <h5 class="mt-4">Power Back up</h5>
                        <div class="pill-group">
                            <input type="radio" name="power_backup" id="power_none" value="none">
                            <label for="power_none" class="pill">None</label>
                            
                            <input type="radio" name="power_backup" id="power_partial" value="partial">
                            <label for="power_partial" class="pill">Partial</label>
                            
                            <input type="radio" name="power_backup" id="power_full" value="full">
                            <label for="power_full" class="pill">Full</label>
                        </div>

                        <!-- Property Facing -->
                        <h5 class="mt-3">Property facing</h5>
                        <div class="pill-group">
                            <input type="radio" name="property_facing" id="north" value="north">
                            <label for="north" class="pill">North</label>
                            
                            <input type="radio" name="property_facing" id="south" value="south">
                            <label for="south" class="pill">South</label>
                            
                            <input type="radio" name="property_facing" id="east" value="east">
                            <label for="east" class="pill">East</label>
                            
                            <input type="radio" name="property_facing" id="west" value="west">
                            <label for="west" class="pill">West</label>
                            
                            <input type="radio" name="property_facing" id="north_east" value="north-east">
                            <label for="north_east" class="pill">North-East</label>
                            
                            <input type="radio" name="property_facing" id="south_west" value="south-west">
                            <label for="south_west" class="pill">South-West</label>
                        </div>

                        <!-- Type of Flooring -->
                        <h5 class="mt-3">Type of flooring</h5>
                        <select class="form-control mb-3" name="type_of_flooring">
                            <option>Select</option>
                            <option>Vitrified</option>
                            <option>Marble</option>
                            <option>Wooden</option>
                        </select>

                        <!-- Width of Facing Road -->
                        <h5 class="mt-3">Width of facing road</h5>
                        <div class="input-group mb-3">
                            <input type="number" class="form-control" name="width_of_facing_road" placeholder="Enter width">
                            <span class="input-group-text">Feet</span>
                        </div>

                        <!-- Location Advantages -->
                        <h5 class="mt-3">Location Advantages</h5>
                        <div class="checkbox-group">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="location_advantages[]" value="metro" id="metro">
                                <label class="form-check-label" for="metro">Close to Metro Station</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="location_advantages[]" value="school" id="school">
                                <label class="form-check-label" for="school">Close to School</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="location_advantages[]" value="hospital" id="hospital">
                                <label class="form-check-label" for="hospital">Close to Hospital</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="location_advantages[]" value="market" id="market">
                                <label class="form-check-label" for="market">Close to Market</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-cta px-5 mt-4">
                            Submit Property
                        </button>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="col-lg-3 d-none d-lg-block sidebar-right">
                        <div class="info-content text-center">
                            <h5 class="info-title">Why add amenities?</h5>
                            <p class="info-text">
                                Buyers actively filter listings using amenities.  
                                Highlighting them attracts more responses.
                            </p>
                        </div>

                        <div class="help-box mt-4">
                            <div class="small fw-bold">Need help?</div>
                            <div class="small">Call: <a href="#">+91 8999986904</a></div>
                            <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </form>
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

<!-- YOUR EXISTING JS -->
<script src="script.js"></script>

</body>
</html>