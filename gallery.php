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
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>gallery.php">Gallery</a></li>
                </ol>
            </nav>
        </div>
    </section>
    <!-- ================================================================ -->
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

    <section class="py-5 bg-light" id="gallery">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Our Gallery</h2>
            <div class="row g-4">

                <!-- Gallery Item -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/1.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/1.jpg" class="img-fluid rounded" alt="Gallery Image 1">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/2.avif">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/2.avif" class="img-fluid rounded" alt="Gallery Image 2">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/3.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/3.jpg" class="img-fluid rounded" alt="Gallery Image 3">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/4.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/4.jpg" class="img-fluid rounded" alt="Gallery Image 3">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/5.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/5.jpg" class="img-fluid rounded" alt="Gallery Image 3">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/6.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/6.jpg" class="img-fluid rounded" alt="Gallery Image 3">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/7.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/7.jpg" class="img-fluid rounded" alt="Gallery Image 3">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/8.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/8.jpg" class="img-fluid rounded" alt="Gallery Image 3">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a data-fancybox="gallery" href="assets/images/gallery/9.jpg">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm">
                            <img src="assets/images/gallery/9.jpg" class="img-fluid rounded" alt="Gallery Image 3">
                            <div class="overlay d-flex justify-content-center align-items-center">
                                <span class="text-white fw-bold">View</span>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>



    <style>
        .gallery-item {
            cursor: pointer;
            transition: transform 0.4s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
        }

        .gallery-item .overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            transition: all 0.4s ease;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .gallery-item:hover .overlay {
            opacity: 1;
        }
    </style>

    <!-- =============================================================== -->
    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <?php include 'common/footer.php'; ?>
</body>

</html>