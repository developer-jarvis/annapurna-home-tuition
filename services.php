<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'common/config.php'; ?>
    <?php include 'common/head.php'; ?>
    <?php include 'common/plugins.php'; ?>
</head>

<body>
    <?php include 'common/header.php'; ?>
    <!-- =========================================================== -->

    <section class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>services.php">Services</a></li>
                </ol>
            </nav>
        </div>
    </section>
    <!-- ================================================================ -->
    <section class="py-5 bg-light">
        <div class="container">

            <!-- Academic Support -->
            <div class="row align-items-center mb-5">
                <div class="col-md-6">
                    <img src="assets/images/services/1.jpg" class="img-fluid rounded shadow" alt="Academic Support">
                </div>
                <div class="col-md-6">
                    <h3 class="fw-bold title">Academic Support</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="list-group-item">📌 All Subjects – Class Nur to 12</li>
                        <li class="list-group-item">📌 Math / Science – Class Nur to 12</li>
                        <li class="list-group-item">📌 Phy / Chem / Maths / Bio – Class 11 & 12 (IIT/NEET Prep)</li>
                        <li class="list-group-item">📌 Commerce (Accounts / Business / Economics)</li>
                        <li class="list-group-item">📌 Arts</li>
                    </ul>
                    <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                            class="bi bi-whatsapp me-2"></i> Chat
                        on WhatsApp
                    </a>
                </div>
            </div>

            <!-- Language & Communication -->
            <div class="row align-items-center mb-5 flex-md-row-reverse bg-light">
                <div class="col-md-6">
                    <img src="assets/images/services/2.jpg" class="img-fluid rounded shadow"
                        alt="Language & Communication">
                </div>
                <div class="col-md-6">
                    <h3 class="fw-bold title">Language & Communication</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="list-group-item">📌 Spoken English & Other Languages</li>
                        <li class="list-group-item">📌 Sanskrit & Hindi Specialist</li>
                    </ul>
                    <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                            class="bi bi-whatsapp me-2"></i> Chat
                        on WhatsApp
                    </a>
                </div>
            </div>

            <!-- Computer Courses -->
            <div class="row align-items-center mb-5 bg-white">
                <div class="col-md-6">
                    <img src="assets/images/services/3.avif" class="img-fluid rounded shadow" alt="Computer Courses">
                </div>
                <div class="col-md-6">
                    <h3 class="fw-bold title">Computer Courses</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="list-group-item">📌 Java, C++, C, Python</li>
                        <li class="list-group-item">📌 Basic Programming Courses</li>
                        <li class="list-group-item">📌 DCA</li>
                    </ul>
                    <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                            class="bi bi-whatsapp me-2"></i> Chat
                        on WhatsApp</a>
                </div>
            </div>
        </div>
    </section>

    <!-- =============================================================== -->
    <?php include 'common/footer.php'; ?>
</body>

</html>