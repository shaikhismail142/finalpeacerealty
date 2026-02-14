<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Peace Realty | Premium Real Estate</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO -->
    <meta name="description" content="Peace Realty – Premium Residential & Commercial Properties in Pune, Mumbai, Goa & UAE">
    <meta name="keywords" content="Peace Realty, Real Estate, Luxury Properties, Pune, Mumbai">

    <!-- Bootstrap -->
    <link href="/peacerealty/assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="/peacerealty/assets/css/style.css" rel="stylesheet">
    <link href="/peacerealty/assets/css/responsive.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<header class="main-header">
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand" href="index.php">
                <img src="/peacerealty/assets/images/logo/logo.png" alt="Peace Realty">
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item"><a class="nav-link" href="/peacerealty/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/peacerealty/about.php">About</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            Properties
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/peacerealty/properties/residential.php">Residential</a></li>
                            <li><a class="dropdown-item" href="/peacerealty/properties/commercial.php">Commercial</a></li>
                            <li><a class="dropdown-item" href="/peacerealty/properties/land-plots.php">Land / Plots</a></li>
                            <li><a class="dropdown-item" href="/peacerealty/properties/rentals.php">Rentals</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="/peacerealty/blog.php">Insights</a></li>

                    <li class="nav-item">
                        <a class="btn btn-gold ms-lg-3" href="/peacerealty/contact.php">
                            Contact Consultant
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>
