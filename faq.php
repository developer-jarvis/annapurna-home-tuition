<style>
    /* Section Styling */
    section.faq-section {
        background: #f8f9fa;
        padding: 80px 0;
    }

    /* Title */
    section.faq-section h2 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    section.faq-section p {
        color: #6c757d;
        font-size: 1rem;
    }

    /* Accordion Container */
    .accordion {
        border-radius: 12px;
        overflow: hidden;
        border: none;
    }

    /* Accordion Item */
    .accordion-item {
        border: none;
        margin-bottom: 15px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .accordion-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    /* Accordion Header */
    .accordion-button {
        background: #fff;
        font-weight: 600;
        font-size: 1.05rem;
        padding: 18px 20px;
        border: none;
        border-radius: 0 !important;
        transition: all 0.3s ease;
        position: relative;
    }

    /* Default Button Style */
    .accordion-button.collapsed {
        background: #fff;
        color: #333;
    }

    /* Active Button Style */
    .accordion-button:not(.collapsed) {
        background: var(--primary-color);
        color: #fff;
        box-shadow: none;
    }

    /* Accordion Body */
    .accordion-body {
        background: #fff;
        font-size: 0.95rem;
        color: #555;
        padding: 20px;
        line-height: 1.6;
    }

    /* Plus/Minus Icon */
    .accordion-button::after {
        content: '\002B';
        /* Plus Sign */
        font-size: 1.2rem;
        font-weight: bold;
        margin-left: auto;
        transition: transform 0.3s ease;
        background-image: none;

    }

    .accordion-button:not(.collapsed)::after {
        content: '\2212';
        /* Minus Sign */
        transform: rotate(180deg);
        color: #fff;
        background-image: none;
    }
</style>


<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-3">
                    <span class="title">Frequently</span> Asked Questions
                </h2>
                <p class="text-muted">
                    Here are some of the most common questions parents and students ask about our home tuition services.
                </p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion shadow-sm rounded-3" id="faqAccordion">

                    <!-- Q1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">
                                How do I book a tutor through your website?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Booking a tutor is simple. Just fill out the form with your subject, class level, and
                                location.
                                Based on your requirement, we match you with the most suitable tutor. Once confirmed,
                                you can start your sessions.
                            </div>
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">
                                Are your tutors verified and experienced?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Every tutor is verified through background checks and qualification reviews.
                                We only onboard tutors with proven teaching experience to ensure quality learning.
                            </div>
                        </div>
                    </div>

                    <!-- Q3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">
                                Can I switch tutors if I’m not satisfied?
                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely. If you feel the teaching style doesn’t match your needs,
                                you can request a change and we’ll assign a new tutor at no extra cost.
                            </div>
                        </div>
                    </div>

                    <!-- Q4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqFour" aria-expanded="false" aria-controls="faqFour">
                                Do you provide both online and offline tuition?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. We provide in-person tuition at your home and also offer live online sessions.
                                You can choose whichever suits your schedule and comfort.
                            </div>
                        </div>
                    </div>

                    <!-- Q5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqFive" aria-expanded="false" aria-controls="faqFive">
                                How do I track my child’s progress?
                            </button>
                        </h2>
                        <div id="faqFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Parents receive regular updates and progress reports.
                                Our tutors also share feedback after every few sessions to keep you informed about your
                                child’s improvement.
                            </div>
                        </div>
                    </div>

                    <!-- Q6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqSix" aria-expanded="false" aria-controls="faqSix">
                                What happens if a tutor misses a class?
                            </button>
                        </h2>
                        <div id="faqSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                In case a tutor is unavailable, the class will either be rescheduled or
                                we will provide an alternate tutor to avoid any learning gap.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>