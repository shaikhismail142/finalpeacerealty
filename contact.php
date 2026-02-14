<?php include 'header.php'; ?>

<!-- ================= CONTACT BANNER ================= -->
<section class="about-banner text-center py-5 bg-light">
    <div class="container">
        <h1 class="display-6">Contact Us</h1>
        <p class="text-secondary">
            We’re here to help you find the right property
        </p>
    </div>
</section>

<!-- ================= CONTACT SECTION ================= -->
<section class="section-padding">
    <div class="container">

        <div class="row g-5">

            <!-- CONTACT DETAILS -->
            <div class="col-lg-5">

                <h3 class="mb-4">Get in Touch</h3>

                <ul class="list-unstyled contact-info">

                    <li class="mb-3">
                        <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                        <strong>Address:</strong><br>
                        Shop No. 5, Supreme Apartment Society,<br>
                        Grampanchyat Road, Atur Nagar,<br>
                        Undri, Pune, Maharashtra 411060
                    </li>

                    <li class="mb-3">
                        <i class="fas fa-phone-alt me-2 text-warning"></i>
                        <strong>Phone:</strong>
                        <a href="tel:7868049049" style="color: black;">+91 7868049049</a>
                    </li>

                    <li class="mb-3">
                        <i class="fab fa-whatsapp me-2 text-success"></i>
                        <strong>WhatsApp:</strong>
                        <a href="https://wa.me/918999986904?text=Hello%20Peace%20Realty,%20I%20would%20like%20to%20enquire%20about%20your%20properties."
                           target="_blank" style="color: black;">
                            +91 8999986904
                        </a>
                    </li>

                    <li class="mb-3">
                        <i class="fas fa-envelope me-2 text-warning"></i>
                        <strong>Email:</strong>
                        <a href="mailto:peacerealtyofficial@gmail.com" style="color: black;">
                            peacerealtyofficial@gmail.com
                        </a>
                    </li>

                    <li class="mb-3">
                        <i class="fas fa-clock me-2 text-warning"></i>
                        <strong>Working Hours:</strong><br>
                        Mon – Sun: 10 AM to 7 PM
                    </li>     
                    <!-- SOCIAL MEDIA -->
                    <li class="mb-3">
                        <i class="fas fa-hashtag me-2 text-warning"></i>
                        <strong>Follow Us:</strong>
                        <div class="contact-social mt-2">

                            <a href="https://www.facebook.com/people/Peace-Realty/61583259805343/?rdid=nPoIqdxTXQvs5aNM&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F16RaFWeJB6%2F" target="_blank" class="social-icon facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>

                            <a href="https://www.instagram.com/accounts/login/?next=%2Fpeacerealty2012%2F&source=omni_redirect" target="_blank" class="social-icon instagram">
                                <i class="fab fa-instagram"></i>
                            </a>

                            <a href="https://www.linkedin.com/company/peacerealty/" target="_blank" class="social-icon linkedin">
                                <i class="fab fa-linkedin-in"></i>
                            </a>

                            <a href="https://wa.me/918999986904?text=Hello%20Peace%20Realty,%20I%20would%20like%20to%20connect%20with%20you." target="_blank" class="social-icon whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>

                        </div>
                    </li>
         
                </ul>

            </div>

            <!-- CONTACT FORM -->
            <div class="col-lg-7">

                <h3 class="mb-4">Send Us a Message</h3>

                <form action="submit-contact.php" method="post" class="contact-form">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>

                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>

                        <div class="col-md-6">
                            <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="subject" class="form-control" placeholder="Subject">
                        </div>

                        <div class="col-12">
                            <textarea name="message" rows="5" class="form-control" placeholder="Your Message" required></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-gold px-4">
                                Send Message
                            </button>
                        </div>

                    </div>

                </form>
           

            </div>

        </div>

    </div>
</section>

<!-- ================= MAP SECTION ================= -->
<section class="map-section">
    <iframe
        src="https://www.google.com/maps?q=Shop%20No.%205,%20Supreme%20Apartment%20Society,%20Grampanchyat%20Road,%20Atur%20Nagar,%20Undri,%20Pune,%20Maharashtra%20411060&output=embed"
        width="100%"
        height="400"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</section>

<!-- FLOATING SOCIAL CONTACT -->
<div class="floating-social">
    <a href="tel:7868049049"><i class="fas fa-phone"></i></a>
    <a href="https://wa.me/918999986904" target="_blank"><i class="fab fa-whatsapp"></i></a>
    <a href="mailto:peacerealtyofficial@gmail.com"><i class="fas fa-envelope"></i></a>
    <a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
    <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a>
</div>


<?php include 'footer.php'; ?>
