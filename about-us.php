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
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>about-us.php">About Us</a></li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- =========================================================== -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <!-- Owner Image -->
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <img src="assets/images/about/1.jpg" alt="Owner" class="img-fluid rounded-circle shadow">
                </div>
                <!-- Owner Content -->
                <div class="col-md-8">
                    <h2 class="fw-bold mb-3">About the <span class="title">Annapurna Home Tuition</span></h2>
                    <p class="text-justify">
                        Annapurna Home Tuition is one of the most trusted names for personalized learning in Patna.
                        Located near A.N. College, Vivekanand Marg, Boring Road, we are dedicated to providing quality
                        education from <strong class="text-danger">Nursery to Class X, I.Sc (+2), I.A, Commerce,
                            Economics, Computer,
                            English, Sanskrit, IIT & Medical preparation</strong>.
                    </p>
                    <p class="text-justify">
                        Our mission is to make learning easy, effective, and accessible for every student. With
                        experienced tutors and a structured approach, we focus on clearing concepts, improving
                        performance, and building confidence in students.
                    </p>
                    <p class="text-justify">
                        We are working 15+ years as intermediate between eager students to the well versed tutor. We are
                        here to connect you with your desired teaching needs.
                        We provide one to one coaching at home Nursing to 10+2 <strong class="text-danger">( CBSE,ICSE,BSEB )</strong> and you can also
                        request for Medical, Engineering, Computer, Accounts, Economics, Hindi, Sanskrit...etc tutors
                        too
                        within Patna.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================== -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-4">
                <h2 class="fw-bold">Our Mission & Vision</h2>
                <p class="text-muted">We are committed to providing quality home tuition services for every student.</p>
            </div>

            <div class="row g-4">
                <!-- Mission -->
                <div class="col-md-6">
                    <div class="p-4 border-start border-success shadow-sm rounded border-end bg-white h-100">
                        <h4 class="fw-bold title mb-3">🎯 Our Mission</h4>
                        <p>
                            Our mission is to bring experienced and qualified teachers to students’ homes
                            and make learning accessible and effective. From <strong>Nursery to Class XII</strong>,
                            including <strong>IIT, Medical, Commerce, Economics, Computers, English & Sanskrit</strong>,
                            we aim to provide personalized attention to help every student excel.
                        </p>
                    </div>
                </div>

                <!-- Vision -->
                <div class="col-md-6">
                    <div class="p-4 shadow-sm border-start border-success border-end rounded bg-white h-100">
                        <h4 class="fw-bold title mb-3">🌟 Our Vision</h4>
                        <p>
                            Our vision is to become the most trusted home tuition provider in Patna by
                            creating a strong foundation of knowledge for students. We believe that
                            learning at home with the right teacher builds confidence, improves results,
                            and shapes a brighter future.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================================================== -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Team</h2>
                <p class="text-muted">Meet the dedicated teachers and staff who make learning possible.</p>
            </div>

            <div class="row g-4">
                <!-- Team Member 1 -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm text-center">
                        <img src="assets/images/user/user.avif" class="card-img-top" alt="Teacher 1">
                        <div class="card-body">
                            <h5 class="card-title title">Mr. A Kumar</h5>
                            <p class="text-muted">Mathematics Teacher</p>
                            <p class="card-text">
                                With over 10 years of experience in teaching mathematics,
                                he specializes in simplifying complex concepts for students.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm text-center">
                        <img src="assets/images/user/user.avif" class="card-img-top" alt="Teacher 2">
                        <div class="card-body">
                            <h5 class="card-title title">Mrs. B Sharma</h5>
                            <p class="text-muted">Science Teacher</p>
                            <p class="card-text">
                                Known for her engaging teaching methods, she makes science fun
                                and easy to understand for all students.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm text-center">
                        <img src="assets/images/user/user.avif" class="card-img-top" alt="Teacher 3">
                        <div class="card-body">
                            <h5 class="card-title title">Mr. C Singh</h5>
                            <p class="text-muted">English Teacher</p>
                            <p class="card-text">
                                Passionate about language and literature, he helps students
                                improve communication and critical thinking skills.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================================================== -->

    <?php include 'common/footer.php'; ?>

</body>

</html>