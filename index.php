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
    <section class="hero">
        <div class="container">
            <div class="row ">
                <div class="mt-5 mb-3 text-center">
                    <img src="assets/images/logo/logo.png" alt="" class="img-fluid" style="width:200px;">
                    <h2>Top-Rated Home Tuition in Boring Road <span class="title">Patna</span></h2>
                    <p class="text-danger fw-bold">1-on-1 Classes | All Classes and All Subjects | Serving Patna since
                        2007</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <img src="assets/images/banner/1.jpg" alt="" class="img-fluid">
                    <div class="py-2 get-tutor">
                        <h3 class="text-center">Get a Tutor Today!</h3>
                        <p class="text-center">Fill out the form below and our coordinator will get in touch with you
                            shortly.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <form id="tuitionForm1" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Parent's Name <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="parents_name" placeholder="Enter your name"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Student's Class <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="student_class"
                                    placeholder="Enter your Class" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subjects you want to study <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="subjects" placeholder="Enter your Subject"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">School <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="school" placeholder="Enter your School Name"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location in Patna <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="location"
                                    placeholder="Enter your Location in Patna" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone <span class="fs-5">*</span></label>
                                <input type="tel" class="form-control" id="phone" placeholder="Enter your phone number"
                                    required maxlength="10" inputmode="numeric"
                                    oninput="this.value = this.value.replace(/\D/g,'').slice(0,10)">

                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Any Other Question</label>
                                <textarea class="form-control" id="query" placeholder="Enter your Question."></textarea>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn-whatsapp">Submit on WhatsApp</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================================== -->
    <section class="py-5 why-trust">
        <div class="container">
            <div class="row text-center">
                <div class="head-title mb-3">
                    <h2 class="fw-bold text-white">Why People & Parents Trust Annapurna Home Tuition</h2>
                </div>
            </div>

            <div class="row text-center g-4 justify-content-center">
                <!-- Stat 1 -->
                <div class="col-md-3 col-sm-6">
                    <div class="trust-box p-4 shadow-sm h-100">
                        <h2 class="fw-bold">15+ </h2>
                        <p class="mb-0 ">Years Teaching Experience</p>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="col-md-3 col-sm-6">
                    <div class="trust-box p-4 shadow-sm h-100">
                        <h2 class="fw-bold">1000+</h2>
                        <p class="mb-0 ">Students Taught in Patna</p>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="col-md-3 col-sm-6">
                    <div class="trust-box p-4 shadow-sm h-100">
                        <h2 class="fw-bold">100%</h2>
                        <p class="mb-0 ">Parent Satisfaction</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ============================================================= -->
    <section class="py-5 services-section bg-light">
        <div class="container">
            <!-- Section Title -->
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Services</h2>
                <p class="text-muted">Why people/parents trust Annapurna Home Tuition</p>
            </div>

            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-md-4 col-sm-6">
                    <div class="service-card shadow-sm h-100 p-3">
                        <img src="assets/images/services/1.jpg" alt="Academic Support" class="img-fluid  mb-3">
                        <h5 class="fw-bold text-white"><i class="fas fa-book-reader text-white me-2"></i> Academic
                            Support</h5>
                        <ul class="list-unstyled text-muted mt-2">
                            <li class="list-group-item">📌 All Subjects – Class Nur to 12</li>
                            <li class="list-group-item">📌 Math/Science – Class Nur to 12</li>
                            <li class="list-group-item">📌 Phy/Chem/Maths/Bio – Class 11th & 12th <strong class="text-danger">(IIT/NEET Prep)</strong></li>
                            <li class="list-group-item">📌 Commerce (Acc/BS/Eco)</li>
                            <li class="list-group-item">📌 Arts</li>
                        </ul>
                        <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                                class="bi bi-whatsapp me-2"></i> Chat
                            on WhatsApp</a>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-md-4 col-sm-6">
                    <div class="service-card shadow-sm h-100 p-3">
                        <img src="assets/images/services/2.jpg" alt="Language & Communication" class="img-fluid  mb-3">
                        <h5 class="fw-bold text-white"><i class="fas fa-language text-success me-2"></i> Language &
                            Communication
                        </h5>
                        <ul class="list-unstyled text-muted mt-2">
                            <li class="list-group-item">📌 Spoken English & Other Languages</li>
                            <li class="list-group-item">📌 Sanskrit & Hindi Specialist</li>
                        </ul>
                        <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                                class="bi bi-whatsapp me-2"></i> Chat
                            on WhatsApp</a>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col-md-4 col-sm-6">
                    <div class="service-card shadow-sm h-100 p-3">
                        <img src="assets/images/services/3.avif" alt="Computer Courses" class="img-fluid  mb-3">
                        <h5 class="fw-bold text-white"><i class="fas fa-laptop-code text-warning me-2"></i> Computer
                            Courses</h5>
                        <ul class="list-unstyled text-muted mt-2">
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
        </div>
    </section>
    <!-- =========================================================== -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="head-title mb-3">
                    <h2 class="fw-bold">Important Information</h2>
                    <p>Important information for Parents, Students and Tutors at
                        Annapurna
                        Home Tuition.
                    </p>
                </div>
                <div class="col-md-6">
                    <div>
                        <h3 class="title">For Parents & Students</h3>
                        <img src="assets/images/services/alert-1.jpg" alt="Rules for Parents & Students"
                            style="max-width:100%; border-radius:8px; margin-bottom:15px;">
                        <p class="fw-bold">Please go through the rules and guidelines carefully
                            before
                            joining.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="">
                        <h3 class="title">For Tutors</h3>
                        <img src="assets/images/services/alert-2.jpg" alt="Rules for Tutors"
                            style="max-width:100%; border-radius:8px; margin-bottom:15px;">
                        <p class="fw-bold">Please read the rules and follow them strictly during
                            your
                            association with Annapurna Home Tuition.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================== -->
    <section class="py-5 why-choose">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Side Image -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="why-img shadow rounded p-3">
                        <img src="assets/images/services/why-choose.jpg" alt="Why Choose Us" class="img-fluid rounded">
                    </div>
                </div>

                <!-- Right Side Content -->
                <div class="col-lg-6">
                    <div class="head-title mb-3">
                        <h2 class="fw-bold">Why Choose Annapurna Home Tuition?</h2>
                        <p class="text-danger fw-semibold">Trusted, experienced tutors delivering personalized learning
                            right at your doorstep.</p>
                    </div>
                    <p>
                        Annapurna offers expert <span class="fw-bold text-primary">home tuition in Patna</span>
                        with personalized attention, a strong academic background, and a proven track record
                        of helping students improve grades and build confidence in studies.
                    </p>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2">✅ Qualified tutor for Classes Nur–12</li>
                        <li class="mb-2">✅ One-to-one focus for your child</li>
                        <li class="mb-2">✅ Safe, verified, and flexible timings</li>
                        <li class="mb-2">✅ Affordable monthly tuition plans</li>
                    </ul>
                    <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                            class="bi bi-whatsapp me-2"></i> Chat
                        on WhatsApp</a>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================== -->
    <section class="py-5 bg-light tutor">
        <div class="container">
            <!-- Title -->
            <div class="text-center mb-5">
                <h2>👩‍🏫👨‍🏫 Male & Female Tutors Available</h2>
                <p class="text-muted">Choose your comfort & schedule. Expert tutors at your doorstep in Patna.</p>
            </div>

            <div class="row g-4">
                <!-- Female Tutors -->
                <div class="col-md-6">
                    <div class="card h-100  ">
                        <img src="assets/images/services/female-tutor.jpg" class="card-img-top" alt="Female Tutors">
                        <div class="card-body">
                            <h5 class="card-title title">👩‍🏫 Female Tutors</h5>
                            <ul class="list-unstyled mt-3">
                                <li class="list-group-item">📌 200+ Verified Female Tutors</li>
                                <li class="list-group-item">✅ Trusted by 100+ Patna parents</li>
                                <li class="list-group-item">🧑‍🤝‍🧑 Calm, patient, and safety-first</li>
                                <li class="list-group-item">📖 Ideal for primary & middle school</li>
                            </ul>
                            <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                                    class="bi bi-whatsapp me-2"></i> Chat
                                on WhatsApp</a>
                        </div>
                    </div>
                </div>

                <!-- Male Tutors -->
                <div class="col-md-6">
                    <div class="card h-100 ">
                        <img src="assets/images/services/male-tutor.jpg" class="card-img-top" alt="Male Tutors">
                        <div class="card-body">
                            <h5 class="card-title title">👨‍🏫 Male Tutors</h5>
                            <ul class="list-unstyled mt-3">
                                <li class="list-group-item">📌 500+ Verified Male Tutors</li>
                                <li class="list-group-item">✅ Subject experts for senior classes</li>
                                <li class="list-group-item">📘 Strong in Math, Science, English</li>
                                <li class="list-group-item">🕑 Flexible evening time slots</li>
                            </ul>
                            <a href="https://wa.me/919334196844" target="_blank" class="btn-whatsapp btn-sm mt-3"><i
                                    class="bi bi-whatsapp me-2"></i> Chat
                                on WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================================== -->
    <?php include 'slider.php'; ?>
    <!-- =========================================================== -->
    <?php include 'testimonials.php'; ?>
    <!-- =========================================================== -->
    <?php include 'faq.php'; ?>
    <!-- =========================================================== -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="head-title mb-3">
                    <h2>Feel Free to Contact Us</h2>
                    <p>We are here to help you.
                        <br>
                        Reach out to us for any queries or assistance.
                    </p>
                </div>
                <div class="col-md-5">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3597.558306477674!2d85.1093662741699!3d25.619589514465087!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ed595e2a7fdc23%3A0x75807aaa9604edc8!2sAnnapurna%20Home%20Tuition!5e0!3m2!1sen!2sin!4v1756278467600!5m2!1sen!2sin"
                        width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-md-7">
                    <form id="tuitionForm2" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Parent's Name <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="parents_name" placeholder="Enter your name"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Student's Class <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="student_class"
                                    placeholder="Enter your Class" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subjects you want to study <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="subjects" placeholder="Enter your Subject"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">School <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="school" placeholder="Enter your School Name"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location in Patna <span class="fs-5">*</span></label>
                                <input type="text" class="form-control" id="location"
                                    placeholder="Enter your Location in Patna" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone <span class="fs-5">*</span></label>
                                <input type="tel" class="form-control" id="phone" placeholder="Enter your phone number"
                                    required maxlength="10" inputmode="numeric"
                                    oninput="this.value = this.value.replace(/\D/g,'').slice(0,10)">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Any Other Question</label>
                                <textarea class="form-control" id="query" placeholder="Enter your Question."></textarea>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn-whatsapp">Submit on WhatsApp</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================================== -->


    <script>
        (function () {
            'use strict';

            function attachFormHandler(formId, whatsappNumber) {
                let form = document.getElementById(formId);

                form.addEventListener("submit", function (e) {
                    e.preventDefault();

                    if (!form.checkValidity()) {
                        e.stopPropagation();
                        form.classList.add('was-validated');
                        return;
                    }

                    let parentsName = form.querySelector("#parents_name").value;
                    let studentClass = form.querySelector("#student_class").value;
                    let subjects = form.querySelector("#subjects").value;
                    let school = form.querySelector("#school").value;
                    let location = form.querySelector("#location").value;
                    let phone = form.querySelector("#phone").value;
                    let query = form.querySelector("#query").value;

                    let message = `New Tuition Enquiry:%0A
👨‍👩‍👧 Parent's Name: ${parentsName}%0A
📘 Student's Class: ${studentClass}%0A
📚 Subjects: ${subjects}%0A
🏫 School: ${school}%0A
📍 Location: ${location}%0A
📞 Phone: ${phone}%0A
❓ Query: ${query}`;

                    let url = `https://wa.me/${whatsappNumber}?text=${message}`;
                    window.open(url, "_blank");
                });
            }

            // dono forms ke liye handler attach kar do
            attachFormHandler("tuitionForm1", "919334196844");
            attachFormHandler("tuitionForm2", "919334196844");

        })();
    </script>

    <!-- =========================================================== -->
    <?php include 'common/footer.php'; ?>
</body>

</html>