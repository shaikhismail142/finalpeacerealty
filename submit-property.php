<?php
// ============================================
// PROCESS FORM SUBMISSION (AT THE TOP!)
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Include database
    require_once 'db-config.php';
    
    try {
        $conn = getDBConnection();
        
        // Get form data
        $property_title = mysqli_real_escape_string($conn, trim($_POST['property_title']));
        $property_type = mysqli_real_escape_string($conn, trim($_POST['property_type']));
        $location = mysqli_real_escape_string($conn, trim($_POST['location']));
        $price = mysqli_real_escape_string($conn, trim($_POST['price']));
        $bedrooms = mysqli_real_escape_string($conn, trim($_POST['bedrooms'] ?? ''));
        $bathrooms = mysqli_real_escape_string($conn, trim($_POST['bathrooms'] ?? ''));
        $area_sqft = mysqli_real_escape_string($conn, trim($_POST['area_sqft'] ?? ''));
        $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
        $owner_name = mysqli_real_escape_string($conn, trim($_POST['owner_name']));
        $owner_phone = mysqli_real_escape_string($conn, trim($_POST['owner_phone']));
        $owner_email = mysqli_real_escape_string($conn, trim($_POST['owner_email'] ?? ''));
        
        // Validate required fields
        if (empty($property_title) || empty($property_type) || empty($location) || empty($price) || empty($owner_name) || empty($owner_phone)) {
            $error = "Please fill all required fields";
        } else {
            
            // Handle image uploads
            $uploaded_images = [];
            $upload_dir = 'uploads/properties/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
                $max_file_size = 5 * 1024 * 1024;
                $max_files = 5;
                
                $file_count = min(count($_FILES['images']['name']), $max_files);
                
                for ($i = 0; $i < $file_count; $i++) {
                    if ($_FILES['images']['error'][$i] == 0) {
                        $file_name = $_FILES['images']['name'][$i];
                        $file_tmp = $_FILES['images']['tmp_name'][$i];
                        $file_size = $_FILES['images']['size'][$i];
                        $file_type = $_FILES['images']['type'][$i];
                        
                        if (in_array($file_type, $allowed_types) && $file_size <= $max_file_size) {
                            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                            $new_filename = uniqid('property_', true) . '.' . $file_extension;
                            $destination = $upload_dir . $new_filename;
                            
                            if (move_uploaded_file($file_tmp, $destination)) {
                                $uploaded_images[] = $new_filename;
                            }
                        }
                    }
                }
            }
            
            $images_json = !empty($uploaded_images) ? json_encode($uploaded_images) : NULL;
            
            // Insert into database
            $sql = "INSERT INTO submit_properties (
                property_title, property_type, location, price, 
                bedrooms, bathrooms, area_sqft, description, 
                owner_name, owner_phone, owner_email, images, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt) {
                $stmt->bind_param(
                    "ssssssssssss",
                    $property_title, $property_type, $location, $price,
                    $bedrooms, $bathrooms, $area_sqft, $description,
                    $owner_name, $owner_phone, $owner_email, $images_json
                );
                
                if ($stmt->execute()) {
                    $success = true;
                    $insert_id = $conn->insert_id;
                } else {
                    $error = "Database error: " . $stmt->error;
                }
                
                $stmt->close();
            } else {
                $error = "Database error: " . $conn->error;
            }
        }
        
        $conn->close();
        
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic -->
    <meta charset="UTF-8">
    <title>Submit Property - Peace Realty | Premium Real Estate Properties</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/icon_peace_realty.png">
    <link rel="shortcut icon" type="image/png" href="assets/images/icon_peace_realty.png">
    <link rel="apple-touch-icon" href="assets/images/icon_peace_realty.png">
    <!-- SEO -->
    <meta name="description" content="Submit your property to Peace Realty. List your residential, commercial, or land properties with us.">
    <meta name="keywords" content="Peace Realty, submit property, list property, real estate">
    <meta name="author" content="Peace Realty">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts (Luxury Feel) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Smooth Scroll -->
    <style>
        html { scroll-behavior: smooth; }
    </style>
</head>
<body>

<!-- ================= HEADER START ================= -->
<header class="main-header sticky-top shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="assets/images/logoPR.png" alt="Peace Realty Logo" height="52">
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation -->
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>

                    <!-- Properties Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Properties
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="properties.php?property_category=Residential">Residential</a></li>
                            <li><a class="dropdown-item" href="properties.php?property_category=Commercial">Commercial</a></li>
                            <li><a class="dropdown-item" href="properties.php?property_category=LandPlot">Lands / Plots</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php">Videos</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="services.php">Services</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    
                    <!-- Submit Property -->
                    <li class="nav-item mobile-btn">
                        <a href="submit-property.php" class="btn btn-gold w-100">
                            Submit Property
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>
<!-- ================= HEADER END ================= -->

<!-- ================= PAGE HEADER ================= -->
<section class="about-banner text-center py-5 bg-light">
    <div class="container">
        <h1 class="display-6">Submit Property</h1>
        <p class="text-secondary">List your property with Peace Realty</p>
    </div>
</section>

<!-- ================= SUBMIT PROPERTY ================= -->
<section class="section-padding">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <?php if (isset($success) && $success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> Your property has been submitted successfully. We will review it shortly.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <form class="property-submit-form shadow-sm p-4 bg-white" method="POST" action="" enctype="multipart/form-data">

                    <!-- PROPERTY DETAILS -->
                    <h4 class="mb-4">Property Details</h4>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Property Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="property_title"
                                   placeholder="eg. Luxury 2 BHK Apartment" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Property Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="property_type" required>
                                <option value="">Select</option>
                                <option value="Residential">Residential</option>
                                <option value="Commercial">Commercial</option>
                                <option value="Land / Plot">Land / Plot</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="location"
                                   placeholder="City / Area" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Price <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="price"
                                   placeholder="eg. 85 Lakh" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Bedrooms</label>
                            <select class="form-select" name="bedrooms">
                                <option value="">Select</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4+">4+</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Bathrooms</label>
                            <select class="form-select" name="bathrooms">
                                <option value="">Select</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3+">3+</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Area (sq.ft)</label>
                            <input type="number" class="form-control" name="area_sqft"
                                   placeholder="eg. 1050">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Property Description</label>
                            <textarea class="form-control" name="description" rows="4"
                                      placeholder="Describe your property"></textarea>
                        </div>

                    </div>

                    <!-- IMAGE UPLOAD -->
                    <h4 class="mt-5 mb-3">Upload Images</h4>

                    <div class="mb-4">
                        <input type="file" class="form-control" name="images[]" multiple accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Upload JPG / PNG images (Max 5 images, 5MB each)</small>
                    </div>

                    <!-- OWNER DETAILS -->
                    <h4 class="mt-5 mb-3">Contact Information</h4>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Your Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="owner_name"
                                   placeholder="Full Name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" name="owner_phone"
                                   placeholder="+91 9999999999" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="owner_email"
                                   placeholder="example@email.com">
                        </div>

                    </div>

                    <!-- SUBMIT -->
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-gold px-4">
                            Submit Property
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

<!-- ================= FOOTER START ================= -->
<footer class="footer-section bg-dark text-white pt-5" style="color: #f8f9fa;">
    <div class="container">

        <div class="row gy-4">

            <!-- ABOUT -->
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-title">Peace Realty</h5>
                <p class="footer-text" style="color: black;">
                    Peace Realty is a trusted real estate consultancy offering premium
                    residential, commercial, and land properties across prime locations.
                </p>

                <!-- Social Icons -->
                <div class="footer-social mt-3">
                    <a href="https://www.facebook.com/people/Peace-Realty/61583259805343/?rdid=nPoIqdxTXQvs5aNM&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F16RaFWeJB6%2F" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/accounts/login/?next=%2Fpeacerealty2012%2F&source=omni_redirect" aria-label="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/company/peacerealty/" aria-label="LinkedIn" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://wa.me/918999986904?text=Hello%20Peace%20Realty,%20I%20am%20interested%20in%20your%20property%20listings.%20Please%20contact%20me." aria-label="WhatsApp" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="properties.php">Properties</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="submit-property.php">Submit Property</a></li>
                </ul>
            </div>

            <!-- PROPERTIES -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Properties</h5>
                <ul class="footer-links">
                    <li><a href="properties.php?property_category=Residential">Residential Properties</a></li>
                    <li><a href="properties.php?property_category=Commercial">Commercial Properties</a></li>
                    <li><a href="properties.php?property_category=LandPlot">Lands & Plots</a></li>
                    <li><a href="properties.php?property_category=&location=">Featured Listings</a></li>
                </ul>
            </div>

            <!-- CONTACT INFO -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Contact Us</h5>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        Shop No. 5, Supreme Apartment Society, Grampanchyat Road, Atur Nagar, Undri, Pune, Maharashtra 411060
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:+917868049049">91 78680 49049</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:peacerealtyofficial@gmail.com">peacerealtyofficial@gmail.com</a>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp"></i>
                        <a href="https://wa.me/918999986904?text=Hello%20Peace%20Realty,%20I%20am%20interested%20in%20your%20property%20listings.%20Please%20contact%20me."
                           target="_blank">
                            Chat on WhatsApp
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <hr class="footer-divider">

        <!-- COPYRIGHT -->
        <div class="footer-bottom text-center">
            <p style="color: #ffd700;">
                © <?php echo date('Y'); ?> <a href="https://axein.in/" style="color: #ffd700;">Axein</a>. All Rights Reserved.
            </p>
        </div>

    </div>
</footer>

<!-- FLOATING WHATSAPP BUTTON -->
<a href="https://wa.me/918999986904?text=Hello%20Peace%20Realty,%20I%20am%20interested%20in%20your%20property%20listings.%20Please%20contact%20me." class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>
<!-- ================= FOOTER END ================= -->

<!-- ================= SCRIPTS ================= -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Main JS -->
<script src="assets/js/main.js"></script>

</body>
</html>