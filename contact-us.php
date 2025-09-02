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
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>contact-us.php">Contact Us</a></li>
                </ol>
            </nav>
        </div>
    </section>
    <!-- ================================================================ -->
    <section class="py-5  text-light" id="contact">
        <div class="container">
            <div class="row g-4 align-items-center">

                <!-- Contact Info -->
                <div class="col-lg-5">
                    <div class="p-4 rounded"
                        style="background: linear-gradient(135deg, var(--primary-color),#6372ff); min-height:100%;">
                        <h3 class="fw-bold ">Get in touch</h3>
                        <hr>
                        <p>We're here to help and answer any questions you may have.</p>

                        <p><strong>Visit us</strong><br>
                            In front of A.N.College, Vivekanand Marg, Boring Rd, near by B.Sc Math coaching, Patna,
                            Bihar 800001
                        </p>

                        <p><strong>Chat to us</strong><br>
                            <a href="mailto:annapurnahometuition29@gmail.com"
                                class="text-white text-decoration-none">annapurnahometuition29@gmail.com</a>
                        </p>

                        <p><strong>Call us</strong><br>
                            Monday-Sunday from 8 am to 9 pm<br>
                            <a href="tel:+919798125224" class="text-white text-decoration-none">+91 9798125224</a><br>
                            <a href="tel:+919334196844" class="text-white text-decoration-none">+91 9334196844 </a>
                        </p>

                        <p><strong>Social Media</strong></p>
                        <div class="d-flex gap-3">
                            <a href="https://www.facebook.com/people/Annapurna-Home-Tuition/61551802329327/"
                                class="text-white fs-4" target="_blank"><img src="assets/images/user/facebook.webp"
                                    alt="facebook" class="img-fluid" style="width: 40px;"></a>
                            <a href="#" class="text-white fs-4" target="_blank"><img
                                    src="assets/images/user/instagram.webp" alt="facebook" class="img-fluid"
                                    style="width: 40px;"></a>
                            <a href="https://www.youtube.com/@Annapurnahometuition" class="text-white fs-4"
                                target="_blank"><img src="assets/images/user/youtube.webp" alt="facebook"
                                    class="img-fluid" style="width: 40px;"></a>
                            <a href="#" class="text-white fs-4" target="_blank"><img
                                    src="assets/images/user/twitter.webp" alt="facebook" class="img-fluid"
                                    style="width: 40px;"></a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <form id="tuitionForm" class="needs-validation" novalidate>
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

    <!-- =============================================================== -->
    <script>
        // Bootstrap 5 validation + WhatsApp redirect
        (function () {
            'use strict';

            let form = document.getElementById("tuitionForm");

            form.addEventListener("submit", function (e) {
                e.preventDefault();

                if (!form.checkValidity()) {
                    e.stopPropagation();
                    form.classList.add('was-validated'); // Bootstrap error messages dikhayega
                    return;
                }

                // Agar valid hai to WhatsApp pe bhejo
                let parentsName = document.getElementById("parents_name").value;
                let studentClass = document.getElementById("student_class").value;
                let subjects = document.getElementById("subjects").value;
                let school = document.getElementById("school").value;
                let location = document.getElementById("location").value;
                let phone = document.getElementById("phone").value;
                let query = document.getElementById("query").value;

                let message = `New Tuition Enquiry:%0A
👨‍👩‍👧 Parent's Name: ${parentsName}%0A
📘 Student's Class: ${studentClass}%0A
📚 Subjects: ${subjects}%0A
🏫 School: ${school}%0A
📍 Location: ${location}%0A
📞 Phone: ${phone}%0A
❓ Query: ${query}`;

                let whatsappNumber = "919334196844"; // apna WhatsApp number daalo
                let url = `https://wa.me/${whatsappNumber}?text=${message}`;

                window.open(url, "_blank");
            }, false);
        })();

    </script>
    <!-- =============================================================== -->
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3597.558306477674!2d85.1093662741699!3d25.619589514465087!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ed595e2a7fdc23%3A0x75807aaa9604edc8!2sAnnapurna%20Home%20Tuition!5e0!3m2!1sen!2sin!4v1756278467600!5m2!1sen!2sin"
        width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    <!-- =============================================================== -->
    <?php include 'common/footer.php'; ?>
</body>

</html>