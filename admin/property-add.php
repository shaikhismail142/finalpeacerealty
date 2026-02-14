<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peace Realty - Post Property</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar sticky-top">
        <div class="container-fluid px-md-5">
            <a class="navbar-brand" href="#">Peace Realty</a>
            <div class="d-flex align-items-center">
                <i class="bi bi-person-circle nav-icon"></i>
                <i class="bi bi-list nav-icon"></i>
            </div>
        </div>
    </nav>
    
    <!-- Reusable Sidebar Component -->
<!-- Include this file in your pages using server-side includes or JavaScript -->

<!-- Mobile Menu Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <a href="index.html" class="sidebar-brand">
            <i class="bi bi-house-heart-fill"></i>
            <span>Peace Realty</span>
        </a>
        <button class="sidebar-close" id="sidebarClose">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- User Profile Section -->
    <div class="sidebar-profile">
        <div class="profile-avatar">
            <i class="bi bi-person-circle"></i>
        </div>
        <div class="profile-info">
            <h6 class="profile-name">Welcome, User</h6>
            <p class="profile-email">user@example.com</p>
        </div>
    </div>

    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="index.html" class="nav-link active">
                    <i class="bi bi-house-door"></i>
                    <span>Home</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="properties.html" class="nav-link">
                    <i class="bi bi-building"></i>
                    <span>Browse Properties</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="post-property.html" class="nav-link">
                    <i class="bi bi-plus-circle"></i>
                    <span>Post Property</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="my-properties.html" class="nav-link">
                    <i class="bi bi-bookmarks"></i>
                    <span>My Properties</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="favorites.html" class="nav-link">
                    <i class="bi bi-heart"></i>
                    <span>Favorites</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="messages.html" class="nav-link">
                    <i class="bi bi-chat-dots"></i>
                    <span>Messages</span>
                    <span class="badge">3</span>
                </a>
            </li>
        </ul>

        <!-- Divider -->
        <div class="nav-divider"></div>

        <ul class="nav-list">
            <li class="nav-item">
                <a href="profile.html" class="nav-link">
                    <i class="bi bi-person"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="settings.html" class="nav-link">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="help.html" class="nav-link">
                    <i class="bi bi-question-circle"></i>
                    <span>Help & Support</span>
                </a>
            </li>
        </ul>

        <!-- Divider -->
        <div class="nav-divider"></div>

        <ul class="nav-list">
            <li class="nav-item">
                <a href="logout.html" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="sidebar-footer-content">
            <p class="small mb-2"><strong>Need Help?</strong></p>
            <p class="small mb-1"><i class="bi bi-telephone"></i> 1800 41 99099</p>
            <p class="small"><i class="bi bi-envelope"></i> services@peacerealty.in</p>
        </div>
    </div>
</aside>
    
    
    <form id="propertyProfileForm" method="POST" action="model/add_property.php" enctype="multipart/form-data">

    <!-- ================= STEP 1: HERO SECTION ================= -->
    <section id="step1-hero" class="hero-section">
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

                    <div class="hero-illustration" title="Real Estate Illustration Placeholder"></div>
                </div>

                <div class="col-lg-5 col-md-12 col-form">
                    <div class="property-card">
                        <input type="hidden" name="transaction_type">
                        <input type="hidden" name="property_type">
                        <div class="card-title">Start posting your property, it's free</div>
                        <div class="card-subtitle">Add Basic Details</div>

                        <div class="form-group">
                            <label class="form-label-custom">You're looking to ...</label>
                            <div class="pill-group" id="transactionType">
                                <div class="custom-pill active" data-value="sell">Sell</div>
                                <div class="custom-pill" data-value="rent">Rent / Lease</div>
                                <div class="custom-pill" data-value="pg">PG</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom">And it's a ...</label>
                            <div class="radio-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="property_category" value="Residential" checked>
                                    <label class="form-check-label">Residential</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="property_category" value="Commercial">
                                    <label class="form-check-label">Commercial</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="chip-group" id="propertyTypes">
                                <div class="chip active" data-value="Flat/Apartment">Flat/Apartment</div>
                                <div class="chip" data-value="Independent House / Villa">Independent House / Villa</div>
                                <div class="chip" data-value="Independent / Builder Floor">Independent / Builder Floor</div>
                                <div class="chip" data-value="Plot / Land">Plot / Land</div>
                            </div>
                            <a href="#" class="more-link">4 more <i class="bi bi-chevron-down"></i></a>
                        </div>

                        <div class="form-group mt-2">
                            <label class="form-label-custom">Your contact details for the buyer to reach you</label>
                            <input type="tel" class="form-control" name="phone" placeholder="Phone Number">

                            <div class="login-text">
                                Are you a registered user? <a href="#" class="text-decoration-none fw-bold" style="color: var(--primary-blue);">Login</a>
                            </div>
                        </div>

                        <button type="button" id="btnStartNow" class="btn btn-cta">Start now</button>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= STEP 2: LOCATION DETAILS ================= -->
    <section id="step2-location" class="location-section d-none">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-lg-3 col-md-4 sidebar-left">
                    <div class="stepper-wrapper">
                        <div class="step-item completed">
                            <div class="step-marker"><i class="bi bi-check"></i></div>
                            <div class="step-content">
                                <div class="step-title">Basic Details</div>
                                <div class="step-desc">Serviced Apartment for Sale <a href="#" id="backToStep1FromStep2" class="edit-link">Edit</a></div>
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

                <div class="col-lg-6 col-md-8 content-center">
                    <a href="#" id="backLink" class="back-link"><i class="bi bi-arrow-left"></i> Back</a>
                    
                    <h2 class="form-heading">Where is your property located?</h2>
                    <p class="form-subheading">An accurate location helps you connect with the right buyers</p>

                    <div class="mb-3">
                        <label class="form-label-sm">City</label>
                        <input type="text" class="form-control" name="city" value="Pune East">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-sm">Locality</label>
                        <input type="text" class="form-control" name="locality" value="Hadapsar">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-sm">Sub Locality (Optional)</label>
                        <input type="text" class="form-control" name="sub_locality">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-sm">Apartment / Society</label>
                        <input type="text" class="form-control" name="society" value="Panchshil One North">
                    </div>
                    <div class="mb-4">
                        <label class="form-label-sm">House No. (Optional)</label>
                        <input type="text" class="form-control" name="house_no">
                    </div>

                    <button type="button" class="btn btn-cta w-auto px-5" id="btnStep2Continue">Continue</button>
                </div>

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
                                <div class="small">Call us at <a href="#">1800 41 99099</a></div>
                            </div>
                        </div>
                        <div class="small mt-1">You can email us at <a href="#">services@peacerealty.in</a></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= STEP 3: PROPERTY PROFILE ================= -->
    <section id="step3-profile" class="location-section d-none">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-4 sidebar-left">
                    <div class="stepper-wrapper">
                        <div class="step-item completed">
                            <div class="step-marker"><i class="bi bi-check"></i></div>
                            <div class="step-content">
                                <div class="step-title">Basic Details</div>
                                <div class="step-desc">Serviced Apartment for Sale <a href="#" id="backToStep1FromStep3" class="edit-link">Edit</a></div>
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
                
                <div class="col-lg-6 col-md-8 content-center">

                    <a href="#" id="backToStep2" class="back-link">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>

                    <h2 class="form-heading">Tell us about your property</h2>

                    <!-- ADD ROOM DETAILS -->
                    <h5 class="mt-4 mb-3">Add Room Details</h5>

                    <!-- Bedrooms -->
                    <label class="form-label-custom">No. of Bedrooms</label>
                    <div class="pill-group">
                        <input type="radio" name="bedrooms" id="bed1" value="1">
                        <label for="bed1" class="pill">1</label>

                        <input type="radio" name="bedrooms" id="bed2" value="2">
                        <label for="bed2" class="pill">2</label>

                        <input type="radio" name="bedrooms" id="bed3" value="3">
                        <label for="bed3" class="pill">3</label>

                        <input type="radio" name="bedrooms" id="bed4" value="4">
                        <label for="bed4" class="pill">4</label>
                    </div>
                    <!--<div class="pill-group room-select" data-name="bedrooms">
                        <div class="custom-pill" data-value="1">1</div>
                        <div class="custom-pill" data-value="2">2</div>
                        <div class="custom-pill" data-value="3">3</div>
                        <div class="custom-pill" data-value="4">4</div>
                    </div>-->
                    <input type="hidden" name="bedrooms">

                    <!-- Bathrooms -->
                    <label class="form-label-custom mt-3">No. of Bathrooms</label>
                    <div class="pill-group">
                        <input type="radio" name="bathrooms" id="bath1" value="1">
                        <label for="bath1" class="pill">1</label>
                        <input type="radio" name="bathrooms" id="bath2" value="2">
                        <label for="bath2" class="pill">2</label>
                        <input type="radio" name="bathrooms" id="bath3" value="3">
                        <label for="bath3" class="pill">3</label>
                        <input type="radio" name="bathrooms" id="bath4" value="4">
                        <label for="bath4" class="pill">4</label>
                        
                    </div>
                    <input type="hidden" name="bathrooms">

                    <!-- Balconies -->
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
                    <input type="hidden" name="balconies">

                    <!-- AREA DETAILS -->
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

                    <!-- OTHER ROOMS -->
                    <h5 class="mt-4 mb-3">Other rooms <span class="text-muted">(Optional)</span></h5>
                    <div class="pill-group multi-select">
                        <div class="custom-pill" data-value="pooja">Pooja Room</div>
                        <div class="custom-pill" data-value="study">Study Room</div>
                        <div class="custom-pill" data-value="servant">Servant Room</div>
                        <div class="custom-pill" data-value="store">Store Room</div>
                    </div>
                    <input type="hidden" name="other_rooms">
                    

                    <!-- FURNISHING -->
                    <h5 class="mt-4 mb-3">Furnishing</h5>
                    <div class="pill-group room-select" data-name="furnishing">
                        <div class="custom-pill" data-value="furnished">Furnished</div>
                        <div class="custom-pill" data-value="semi">Semi-furnished</div>
                        <div class="custom-pill" data-value="unfurnished">Un-furnished</div>
                    </div>
                    <input type="hidden" name="furnishing">

                    <!-- PARKING -->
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

                    <!-- FLOOR DETAILS -->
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

                    <!-- AVAILABILITY -->
                    <h5 class="mt-4 mb-3">Availability Status</h5>
                    <div class="pill-group room-select" data-name="availability">
                        <div class="custom-pill" data-value="ready">Ready to move</div>
                        <div class="custom-pill" data-value="under">Under construction</div>
                    </div>
                    <input type="hidden" name="availability">

                    <button type="button" id="btnStep3Continue" class="btn btn-cta w-auto px-5 mt-4">Continue</button>

                </div>

                <!-- RIGHT SIDEBAR -->
                <div class="col-lg-3 d-none d-lg-block sidebar-right">
                    <div class="help-box">
                        <div class="small fw-bold mb-1">Need help?</div>
                        <div class="small">Call: <a href="#">1800 41 99099</a></div>
                        <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= STEP 4 : PHOTOS & VIDEOS ================= -->
    <section id="step4-media" class="location-section d-none">
        <div class="container-fluid">
            <div class="row">

                <!-- LEFT SIDEBAR -->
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

                <!-- CENTER CONTENT -->
                <div class="col-lg-6 col-md-8 content-center">

                    <a href="#" id="backToStep3" class="back-link">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>

                    <!-- VIDEO -->
                    <h2 class="form-heading">Add one video of property</h2>
                    <p class="form-subheading">
                        A video is worth a thousand pictures. Properties with videos get higher views.
                    </p>

                    <div class="p-4 mb-4 text-center border rounded bg-light">
                        <strong>Upload Video</strong>
                        <p class="small text-muted mt-2">
                            Max size 80MB • mp4, mov • Max duration 10 mins
                        </p>
                        <input type="file" class="form-control mb-2" name="property_video" accept="video/*">
                    </div>

                    <!-- PHOTOS -->
                    <h3 class="mt-4">Add photos of your property <span class="text-muted">(Optional)</span></h3>
                    <p class="form-subheading">
                        87% buyers look at photos before buying
                    </p>

                    <div class="p-4 text-center border border-primary rounded bg-light">
                        <p class="fw-bold mb-2">+ Add at least 5 photos</p>
                        <p class="small text-muted">
                            Drag & drop photos here<br>
                            Max 50 photos • 10MB each
                        </p>
                        <input type="file" class="form-control mb-2" name="property_photos[]" multiple accept="image/*">
                    </div>

                    <div class="alert alert-warning small mt-3">
                        Without photos your ad may be ignored by buyers
                    </div>

                    <button type="button" id="btnStep4Continue" class="btn btn-cta px-5">
                        Continue
                    </button>

                </div>

                <!-- RIGHT SIDEBAR -->
                <div class="col-lg-3 d-none d-lg-block sidebar-right">
                    <div class="info-content">
                        <h5 class="info-title">Make your picture perfect!</h5>
                        <ul class="info-text">
                            <li>Capture photos in landscape mode</li>
                            <li>Click during daytime</li>
                            <li>Avoid flash</li>
                            <li>Tidy up for better impact</li>
                        </ul>
                    </div>

                    <div class="help-box mt-4">
                        <div class="small fw-bold">Need help?</div>
                        <div class="small">Call: <a href="#">1800 41 99099</a></div>
                        <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= STEP 5 : PRICING & OTHERS ================= -->
    <section id="step5-pricing" class="location-section d-none">
        <div class="container-fluid">
            <div class="row">

                <!-- LEFT STEPPER -->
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

                <!-- CENTER CONTENT -->
                <div class="col-lg-6 content-center">

                    <a href="#" id="backToStep4" class="back-link">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>

                    <h2 class="form-heading">Add pricing and details...</h2>

                    <div class="alert alert-warning d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span>
                            You might get <b>Low responses</b> as your listing has no photos.
                            <a href="#" class="ms-1">Upload Now</a>
                        </span>
                    </div>

                    <!-- OWNERSHIP -->
                    <label class="form-label-custom mt-3">Ownership</label>
                    <div class="pill-group room-select" data-name="ownership">
                        <div class="custom-pill" data-value="freehold">Freehold</div>
                        <div class="custom-pill" data-value="leasehold">Leasehold</div>
                        <div class="custom-pill" data-value="society">Co-operative society</div>
                        <div class="custom-pill" data-value="poa">Power of Attorney</div>
                    </div>
                    <input type="hidden" name="ownership">

                    <!-- PRICE DETAILS -->
                    <h5 class="mt-4">Price Details</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="number" class="form-control" name="expected_price" placeholder="Expected Price">
                        </div>
                        <div class="col-md-6">
                            <input type="number" class="form-control" name="price_per_sqft" placeholder="Price per sq.ft">
                        </div>
                    </div>

                    <div class="mb-3 text-muted small">₹ Price in words</div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="all_inclusive" value="1">
                        <label class="form-check-label">All inclusive price</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tax_excluded" value="1">
                        <label class="form-check-label">Tax and Govt. charges excluded</label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="negotiable" value="1">
                        <label class="form-check-label">Price Negotiable</label>
                    </div>

                    <a href="#" class="text-primary fw-bold">+ Add more pricing details</a>

                    <!-- BROKERAGE -->
                    <h5 class="mt-4">Do you charge brokerage?</h5>
                    <div class="radio-group">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="brokerage" value="yes">
                            <label class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="brokerage" value="no">
                            <label class="form-check-label">No</label>
                        </div>
                    </div>

                    <!-- DESCRIPTION -->
                    <h5 class="mt-4">What makes your property unique</h5>

                    <textarea class="form-control" rows="4" name="description" placeholder="Share details like spacious rooms, location advantages..."></textarea>

                    <div class="text-muted small mt-1">Minimum 30 characters required</div>

                    <button id="btnStep5Continue" type="button" class="btn btn-cta mt-4 px-5">
                        Continue
                    </button>

                </div>

                <!-- RIGHT SIDEBAR -->
                <div class="col-lg-3 sidebar-right d-none d-lg-block">
                    <div class="help-box">
                        <div class="small fw-bold">Need help?</div>
                        <div class="small">Call: <a href="#">1800 41 99099</a></div>
                        <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= STEP 6 : AMENITIES ================= -->
    <section id="step6-amenities" class="location-section d-none">
        <div class="container-fluid">
            <div class="row">

                <!-- LEFT STEPPER -->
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

                <!-- CENTER CONTENT -->
                <div class="col-lg-6 col-md-8 content-center">

                    <a href="#" id="backToStep5" class="back-link">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>

                    <h2 class="form-heading">Add amenities / unique features</h2>
                    <p class="form-subheading">
                        These fields are used to populate USP & captions.  
                        <strong>All fields on this page are optional.</strong>
                    </p>

                    <!-- AMENITIES -->
                    <h5 class="mt-4">Amenities</h5>
                    <div class="pill-group multi-select" id="amenities">
                        <div class="custom-pill" data-value="maintenance">+ Maintenance Staff</div>
                        <div class="custom-pill" data-value="water">+ Water Storage</div>
                        <div class="custom-pill" data-value="fire">+ Security / Fire Alarm</div>
                        <div class="custom-pill" data-value="visitor">+ Visitor Parking</div>
                        <div class="custom-pill" data-value="vaastu">+ Vaastu Compliant</div>
                        <div class="custom-pill" data-value="park">+ Park</div>
                        <div class="custom-pill" data-value="guard">+ Security Guard</div>
                        <div class="custom-pill" data-value="lift">+ Lift(s)</div>
                    </div>
                    <input type="hidden" name="amenities">

                    <!-- PROPERTY FEATURES -->
                    <h5 class="mt-4">Property Features</h5>
                    <div class="pill-group multi-select" id="features">
                        <div class="custom-pill" data-value="ceiling">+ High Ceiling Height</div>
                        <div class="custom-pill" data-value="false_ceiling">+ False Ceiling Lighting</div>
                        <div class="custom-pill" data-value="gas">+ Piped-gas</div>
                        <div class="custom-pill" data-value="wifi">+ Internet / Wi-Fi connectivity</div>
                    </div>
                    <input type="hidden" name="features">
                    
                    <h5 class="mt-4">Other Features</h5>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="other_features[]" value="gated">
                        <label class="form-check-label">In a gated society</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="other_features[]" value="corner_property">
                        <label class="form-check-label">Corner Property</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="other_features[]" value="pet_friendly">
                        <label class="form-check-label">Pet Friendly</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="other_features[]" value="wheelchair">
                        <label class="form-check-label">Wheelchair friendly</label>
                    </div>

                    <h5 class="mt-4">Power Back up</h5>
                    <div class="pill-group room-select" data-name="power_backup">
                        <div class="custom-pill" data-value="none">None</div>
                        <div class="custom-pill" data-value="partial">Partial</div>
                        <div class="custom-pill" data-value="full">Full</div>
                    </div>
                    <input type="hidden" name="power_backup">

                    <h5 class="mt-3">Property facing</h5>
                    <div class="pill-group room-select" data-name="property_facing">
                        <div class="custom-pill" data-value="north">North</div>
                        <div class="custom-pill" data-value="south">South</div>
                        <div class="custom-pill" data-value="east">East</div>
                        <div class="custom-pill" data-value="west">West</div>
                        <div class="custom-pill" data-value="north-east">North-East</div>
                        <div class="custom-pill" data-value="south-west">South-West</div>
                    </div>
                    <input type="hidden" name="property_facing">

                    <h5 class="mt-3">Type of flooring</h5>
                    <select class="form-control mb-3" name="type_of_flooring">
                        <option>Select</option>
                        <option>Vitrified</option>
                        <option>Marble</option>
                        <option>Wooden</option>
                    </select>

                    <h5 class="mt-3">Width of facing road</h5>
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" name="width_of_facing_road" placeholder="Enter width">
                        <span class="input-group-text">Feet</span>
                    </div>

                    <h5 class="mt-3">Location Advantages</h5>
                    <div class="pill-group multi-select">
                        <div class="custom-pill" data-value="metro">Close to Metro Station</div>
                        <div class="custom-pill" data-value="school">Close to School</div>
                        <div class="custom-pill" data-value="hospital">Close to Hospital</div>
                        <div class="custom-pill" data-value="market">Close to Market</div>
                    </div>
                    <input type="hidden" name="location_advantages">

                    <button id="submit" type="submit" class="btn btn-cta px-5 mt-4">
                        Submit Property
                    </button>
                    
                </div>

                <!-- RIGHT SIDEBAR -->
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
                        <div class="small">Call: <a href="#">1800 41 99099</a></div>
                        <div class="small">Email: <a href="#">services@peacerealty.in</a></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    </form>
    
    <script src="assets/js/main.js"></script>
</body>
</html>