<?php
// header.php - Global Header for Peace Realty
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic -->
    <meta charset="UTF-8">
    <title>Peace Realty | Premium Real Estate Properties</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/icon_peace_realty.png">
    <link rel="shortcut icon" type="image/png" href="assets/images/icon_peace_realty.png">
    <link rel="apple-touch-icon" href="assets/images/icon_peace_realty.png">

    <!-- SEO -->
    <meta name="description" content="Peace Realty offers premium residential, commercial, and land properties across prime locations. Buy, sell, or rent with confidence.">
    <meta name="keywords" content="Peace Realty, real estate, property, commercial, residential, plots">
    <meta name="author" content="Peace Realty">

    <!-- Open Graph -->
    <meta property="og:title" content="Peace Realty">
    <meta property="og:description" content="Find premium real estate properties with Peace Realty">
    <meta property="og:type" content="website">
    <meta property="og:image" content="assets/images/icon_peace_realty.png">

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
                <!-- Replace with real logo -->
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
                        <a class="nav-link active" href="index.php">Home</a>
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
                    
                    
                    <!-- Contact Us -->
                    
                    
                    <!-- Submit Property -->
                    <li class="nav-item mobile-btn">
                    <a href="submit-property.php" class="btn btn-gold w-100">
                    Submit Property
                    </a>
                    </li>
<!--
     
                    <li class="nav-item ms-lg-3">
                        <a href="tel:7868049049" class="btn btn-gold">
                            <i class="fas fa-phone-alt me-1"></i>
                            Contact Us
                        </a>
                    </li>

                    
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-gold" href="submit-property.php">
                            Submit Property
                        </a>
                    </li>-->

                    <!-- Search Icon -->
                    <!--<li class="nav-item ms-lg-2">
                        <a href="#" class="nav-link">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>-->

                </ul>
            </div>
        </div>
    </nav>
</header>
<!-- ================= HEADER END ================= -->