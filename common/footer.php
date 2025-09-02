<!-- AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        once: true,
        duration: 800
    });
</script>
<!-- Bootstrap 5.3.3 JS Bundle (includes Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
</script>
<!-- JS Scripts -->

<!-- ============================================================================================ -->
<style>
    .footer-section {
        font-family: 'Poppins', sans-serif;
    }

    .footer-social a {
        font-size: 18px;
        transition: all 0.3s ease-in-out;
        color: var(--tertiary-color);
    }

    .footer-social a:hover {
        transform: scale(1.1);
        opacity: 0.9;
    }

    .footer-main {
        background-color: var(--primary-color);
        color: var(--tertiary-color);
    }

    .footer-main a {
        color: var(--tertiary-color);
        text-decoration: none;
        font-weight: 500;
    }

    .footer-main a:hover {
        color: #fff;
        text-decoration: underline;
    }

    .footer-main h5 {
        font-weight: 600;
        margin-bottom: 15px;
        color: #fff;
    }

    .footer-main ul li {
        margin-bottom: 8px;
    }

    .footer-top {
        background-color: var(--secondary-color);
        border-top: 1px solid var(--primary-color);
        border-bottom: 1px solid var(--tertiary-color);
    }

    .footer-bottom {
        background-color: #0d1b2a;
        color: #fff;
        font-size: 0.9rem;
    }

    .footer-bottom a {
        color: #fff;
        text-decoration: none;
    }

    .footer-bottom a:hover {
        text-decoration: underline;
    }
</style>

<footer class="footer-section">
    <div class="footer-main py-5">
        <div class="container-fluid">
            <div class="row">

                <!-- Logo & About -->
                <div class="col-md-4 mb-4">
                    <h5>About Annapurna Home Tuition</h5>
                    <p class="text-justify">
                        We are working 15+ years as intermediate between eager students to the well versed tutor. We are
                        here to connect you with your desired teaching needs.
                        We provide one to one coaching at home Nursing to 10+2 ( CBSE,ICSE,BSEB ) and you can also
                        request for Medical, Engineering, Computer, Accounts, Economics, Hindi, Sanskrit...etc tutors
                        too
                        within Patna.
                    </p>
                    <div class="footer-social mt-3">
                        <a href="https://www.facebook.com/people/Annapurna-Home-Tuition/61551802329327/"
                            target="_blank"><img src="<?= $base_url ?>assets/images/user/facebook.webp" alt="facebook"
                                class="img-fluid me-2" width="40px"></a>
                        <a href="#" target="_blank"><img src="<?= $base_url ?>assets/images/user/instagram.webp"
                                alt="instagram" class="img-fluid me-2" width="40px"></a>

                        <a href="#" target="_blank"><img src="<?= $base_url ?>assets/images/user/twitter.webp"
                                alt="twitter" class="img-fluid me-2" width="40px"></a>
                        <a href="https://www.youtube.com/@Annapurnahometuition" target="_blank"><img
                                src="<?= $base_url ?>assets/images/user/youtube.webp" alt="youtube" class="img-fluid"
                                width="40px"></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4 mb-4">
                    <div class="row">
                        <div class="col-5">
                            <h5>Quick Links</h5>
                            <ul class="list-unstyled">
                                <li><a href="<?= $base_url ?>">Home</a></li>
                                <li><a href="about-us.php">About Us</a></li>
                                <li><a href="gallery.php">Gallery</a></li>
                                <li><a href="contact-us.php">Contact Us</a></li>
                            </ul>
                        </div>
                        <div class="col-7">
                            <h5>Our Services</h5>
                            <ul class="list-unstyled">
                                <li><a href="<?= $base_url ?>services.php">Academic Support</a></li>
                                <li><a href="<?= $base_url ?>services.php">Language & Communication</a></li>
                                <li><a href="<?= $base_url ?>services.php">Computer Courses</a></li>

                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Contact -->
                <div class="col-md-4 mb-4">
                    <h5>Contact Us</h5>
                    <p><i class="bi bi-geo-alt me-2 text-justify"></i>In front of A.N.College, Vivekanand Marg, Boring
                        Rd, near by
                        B.Sc Math coaching, Patna, Bihar 800001</p>
                    <p><i class="bi bi-envelope me-2"></i>Email: annapurnahometuition29@gmail.com</p>
                    <p><i class="bi bi-telephone me-2"></i>+91-9798125224 | +91-9334196844</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom -->
    <div class="footer-bottom py-3 text-center">
        <p class="mb-0">
            &copy;
            <script>
                document.write(new Date().getFullYear());
            </script>
            Annapurna Home Tuition. | All rights reserved. | Designed & Managed By <a
                href="http://coralwebtechnology.com/" target="_blank">Coral Web Technology</a>
        </p>
        <div class="mt-2">
            <a href="<?= $base_url ?>privacy-policy.php">Privacy Policy</a> |
            <a href="<?= $base_url ?>terms-conditions.php">Terms & Conditions</a>
        </div>
    </div>
</footer>