<!-- CSS -->
<style>
    /* Navbar Base */
    .custom-navbar {
        transition: all 0.3s ease-in-out;
        padding: 15px 0;
        background: transparent;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    @media screen and (max-width: 768px) {
        .custom-navbar{
            background: var(--tertiary-color);
        }
    }
    .custom-navbar.scrolled {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        padding: 6px 0;
    }

    /* Brand Logo */
    .logo {
        max-height: 50px;
        transition: all 0.3s ease;
    }

    .custom-navbar.scrolled .logo {
        max-height: 45px;
    }

    /* Nav Links */
    .navbar-nav .nav-link {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin: 0 10px;
        position: relative;
        transition: color 0.3s ease-in-out;
    }

    /* Hover Effect with underline animation */
    .navbar-nav .nav-link::after {
        content: '';
        display: block;
        width: 0;
        height: 2px;
        background: var(--secondary-color);
        transition: width 0.3s ease-in-out;
        margin: auto;
        position: absolute;
        bottom: -4px;
        left: 0;
    }

    .navbar-nav .nav-link:hover::after,
    .navbar-nav .nav-link.active::after {
        width: 100%;
    }

    .navbar-nav .nav-link:hover {
        color: #ff6600;
    }

    /* Active Link */
    .navbar-nav .nav-link.active {
        color: #ff6600;
    }

    /* Responsive Toggle Icon */
    .navbar-toggler {
        border: none;
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%2833, 37, 41, 1%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }
</style>

<!-- Top Header -->
<div class="top-header">
    <div class="top-header-content">
        📢 अन्नपूर्णा होम ट्यूशन में फोन कर शिक्षक घर पे बुलाएं | Nursery to XI / I.Sc., (+2), I.A, IIT, MED, Commerce,
        ECO, Computer, English & Sanskrit | योग्य शिक्षक सम्पर्क करें । Call: +91-9798125224 , +91-9334196844 | 📍
        Boring Road, Patna | Experienced Home
        Tutors Available | By: Rahul.A
    </div>
</div>

<!-- CSS -->
<style>
    /* Top Header */
    .top-header {
        width: 100%;
        background: var(--secondary-color);
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1050;
        padding: 6px 0;
    }

    .top-header-content {
        display: inline-block;
        padding-left: 100%;
        animation: scrollText 35s linear infinite;
    }

    @keyframes scrollText {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    /* Adjust navbar because top header is fixed */
    .custom-navbar {
        margin-top: 35px;
        /* space for top header */
    }
</style>

<!-- Navbar -->
<nav class="navbar navbar-expand-sm custom-navbar fixed-top">
    <div class="container">
        <a href="<?= $base_url ?>" class="navbar-brand"><img src="<?= $base_url ?>assets/images/logo/logo.png"
                class="logo"></a>
        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavId">
            <ul class="navbar-nav mx-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="<?= $base_url ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>about-us.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>services.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>contact-us.php">Contact Us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php include 'common/chat-bot.php'; ?>

<!-- JavaScript -->
<script>
    // Change navbar style on scroll
    window.addEventListener("scroll", function () {
        const navbar = document.querySelector(".custom-navbar");
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });
</script>