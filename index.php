<?php include 'header.php'; ?>

<!-- ================= HERO SECTION ================= -->
<section class="hero-section">
    <!-- HERO IMAGE -->
    <div class="hero-slider">

    <img src="assets/images/1.jpeg" class="hero-slide active" alt="Luxury Property Pune">

    <img src="assets/images/2.jpeg" class="hero-slide" alt="Luxury Property Goa">

    <img src="assets/images/4.jpeg" class="hero-slide" alt="Luxury Property Dubai">

    </div>


    <!-- Overlay -->
    <div class="hero-overlay"></div>

    <div class="container hero-content h-100">
        <div class="row align-items-center h-100" style="margin-top: 50px;">

            <div class="col-lg-8 text-white">

                <!-- Animated Heading -->
                <h1 class="hero-title hero-animate hero-delay-1">
                    Find Your Perfect Property with Peace Realty
                    <span class="hero-underline"></span>
                </h1>

                <!-- Animated Subtitle -->
                <p class="hero-subtitle hero-animate hero-delay-2">
                    Premium Residential, Commercial & Land Properties in Prime Locations - PUNE, MUMBAI, GOA & UAE
                </p>

                <!-- Animated Search Box -->
                <div class="property-search-box mt-4 hero-float">
                    <form class="row g-2">

                        <div class="col-md-3">
                            <select class="form-select">
                                <option>Property Type</option>
                                <option>Residential</option>
                                <option>Commercial</option>
                                <option>Land / Plot</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <input type="text" class="form-control" placeholder="Location">
                        </div>

                        <div class="col-md-2">
                            <select class="form-select">
                                <option>Budget</option>
                                <option>Under 50L</option>
                                <option>50L - 1Cr</option>
                                <option>Above 1Cr</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select class="form-select">
                                <option>Beds</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3+</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-grid">
                            <button class="btn btn-gold hero-pulse">
                                Search
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ================= HERO END ================= -->


<!-- ================= FEATURED PROPERTIES ================= -->
<section class="section-padding">
    <div class="container">

        <div class="section-title text-center">
            <h2>Featured Properties</h2>
            <p>Handpicked premium listings for you</p>
        </div>

        <div class="row g-4">

            <!-- PROPERTY CARD -->
            <div class="col-md-4">
                <div class="property-card">
                    <!-- Replace image -->
                    <!-- <img src="assets/images/property1.jpg"> -->

                    <div class="property-info">
                        <h5>Land Plot</h5>
                        <p class="location">Mumbai</p>
                        <p class="price">₹ 1.25 Cr</p>
                        <a href="properties.php?property_category=LandPlot" class="btn btn-outline-gold btn-sm">
                            View Details
                        </a>
                    </div>
                </div>
            </div>

            <!-- Duplicate cards as needed -->
            <div class="col-md-4">
                <div class="property-card">
                    <div class="property-info">
                        <h5>Commercial Office Space</h5>
                        <p class="location">Pune</p>
                        <p class="price">₹ 95 Lakh</p>
                        <a href="properties.php?property_category=Commercial" class="btn btn-outline-gold btn-sm">View Details</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="property-card">
                    <div class="property-info">
                        <h5>Residential Plot</h5>
                        <p class="location">Goa</p>
                        <p class="price">₹ 60 Lakh</p>
                        <a href="properties.php?property_category=Residential" class="btn btn-outline-gold btn-sm">View Details</a>
                    </div>
                </div>
            </div>
            
           


        </div>

    </div>
</section>
<!-- ================= FEATURED END ================= -->

<!-- ================= DOWNLOAD BROCHURE ================= -->
<section class="brochure-section" style="background: #ededed9e;">
    <div class="container text-center" style="color: #000000;">

        <h2 class="animate-brochure">Download Our Brochure</h2>
        <p class="animate-brochure delay-1">
            Explore our premium listings and services
        </p>

        <a href="assets/brochure/peace-realty-brochure.pdf"
           class="btn btn-gold animate-brochure delay-2"
           download>
            <i class="fas fa-download me-1"></i>
            Download Brochure
        </a>

    </div>
</section>


<!-- ================= WHY CHOOSE US ================= -->
<section class="bg-light section-padding">
    <div class="container">

        <div class="row text-center">

            <div class="col-md-4">
                <div class="icon-box">
                    <i class="fas fa-award"></i>
                    <h5>Trusted Expertise</h5>
                    <p>Years of experience delivering quality real estate solutions.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="icon-box">
                    <i class="fas fa-building"></i>
                    <h5>Premium Listings</h5>
                    <p>Only verified, high-value properties.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="icon-box">
                    <i class="fas fa-handshake"></i>
                    <h5>Customer First</h5>
                    <p>Personalized support from start to finish.</p>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- ================= WHY END ================= -->


<!-- ================= COUNTERS ================= -->
<section class="section-padding text-white counter-section" style="background: #f4f4f4;">
    <div class="container" style="color: black;">
        <div class="row text-center">

            <div class="col-md-3">
                <h2 class="counter" data-count="500" style="color: black;">0</h2>
                <p>Properties Sold</p>
            </div>

            <div class="col-md-3">
                <h2 class="counter" data-count="20" style="color: black;">0</h2>
                <p>Years Experience</p>
            </div>

            <div class="col-md-3">
                <h2 class="counter" data-count="1000" style="color: black;">0</h2>
                <p>Happy Clients</p>
            </div>

            <div class="col-md-3">
                <h2 class="counter" data-count="15" style="color: black;">0</h2>
                <p>Locations Covered</p>
            </div>

        </div>
    </div>
</section>
<!-- ================= COUNTERS END ================= -->


<!-- ================= TESTIMONIALS ================= -->
<section class="section-padding">
    <div class="container">

        <div class="section-title text-center">
            <h2>What Our Clients Say</h2>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="testimonial-box">
                    <p>
                        “Peace Realty made my property buying journey smooth and stress-free.”
                    </p>
                    <h6>- Habza Mujawar</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-box">
                    <p>
                        “Professional team with excellent market knowledge.”
                    </p>
                    <h6>- Ruchika Dhole</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-box">
                    <p>
                        “Highly recommended for premium properties.”
                    </p>
                    <h6>- Sushant Shukla</h6>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- ================= TESTIMONIALS END ================= -->


<!-- ================= NEWSLETTER ================= -->
<!--<section class="newsletter-section">
    <div class="container text-center" style="color: black;">

        <h3>Subscribe to Our Newsletter</h3>
        <p>Get latest property updates & offers</p>

        <form class="newsletter-form">
            <input type="email" placeholder="Enter your email" required>
            <button class="btn btn-gold" style="color: black;">Subscribe</button>
        </form>

    </div>
</section>-->
<!-- ================= NEWSLETTER END ================= -->

<!-- ================= MOBILE STICKY CTA ================= -->

<?php include 'footer.php'; ?>
