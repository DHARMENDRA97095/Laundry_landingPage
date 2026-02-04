<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry | Contact</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assest/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- <link rel="stylesheet" href="assest/css/contact.css"> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>
    <?php include "assest/component/header.php" ?>

    <!-- Banner -->

    <section class="inner-banner">
        <div class="container">
            <div class="banner-content">

                <div class="breadcrumb-custom">
                    <a href="index.php">HOME</a>
                    <span class="arrow">»</span>
                    <span>Contact Us</span>
                </div>

                <h1 class="banner-title">Contact Us</h1>

            </div>
        </div>

        <div class="bottom-strip"></div>
    </section>

    <!-- form Section  -->
    <section class="contact-section py-5">
        <div class="container">
            <div class="row g-4 align-items-stretch">

                <!-- LEFT CONTACT INFO -->
                <div class="col-lg-5">
                    <div class="contact-left">

                        <span class="contact-tag">GET IN TOUCH</span>

                        <h2 class="contact-left-title">
                            Visit us or drop a message
                        </h2>

                        <p class="contact-left-desc">
                            We're here to help with all your laundry needs. Reach out for queries, bookings, or franchise opportunities.
                        </p>

                        <hr class="contact-divider">

                        <!-- Office Address -->
                        <div class="contact-info-box">
                            <div class="contact-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="contact-info-text">
                                <h5>Office Address</h5>
                                <p>GANDHARV NAGARI, Plot no.68, opp. St. Antonys Church, behind Gayatri School, Tapkir Nagar, Moshi, Pune, Pimpri-Chinchwad, Maharashtra 411070</p>
                            </div>
                            <!-- Freshfold Laundry & Drycleaners, GANDHARV NAGARI, Plot no.68, opp. St.Antonys Church, behind gayatri school, Gandharv Nagari, Tapkir Nagar, Moshi, Pune, Pimpri-Chinchwad, Maharashtra 411070 -->
                        </div>

                        <!-- Phone -->
                        <div class="contact-info-box">
                            <div class="contact-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="contact-info-text">
                                <h5>Phone</h5>
                                <p><a href="tel:+918888854994">+91 88888 54994</a><br><a href="tel:+917774000408">+91 7774000408</a></p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-info-box">
                            <div class="contact-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="contact-info-text">
                                <h5>Email</h5>
                                <p><a href="mailto:abcd@uclean.in">abcd@uclean.in</a></p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- RIGHT FORM -->
                <div class="col-lg-7">
                    <div class="contact-right">

                        <h2 class="contact-right-title">
                            We’d love to hear from you. Please fill<br>
                            Send us a message
                        </h2>

                        <p class="contact-right-desc">
                            Fill in the form below and we'll get back to you on WhatsApp, or call us directly.
                        </p>

                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Your Name</label>
                                    <input type="text" name="name" class="form-control custom-input" placeholder="Your name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="tel" name="phone" class="form-control custom-input" placeholder="Phone number" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address</label>
                                    <input type="email" name="email" class="form-control custom-input" placeholder="Your email" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Subject</label>
                                    <input type="text" name="subject" class="form-control custom-input" placeholder="Subject">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Message</label>
                                    <textarea name="message" rows="5" class="form-control custom-input" placeholder="Your message"></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="send-btn">
                                        <i class="fa-brands fa-whatsapp me-2"></i> Send via WhatsApp
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Map Section  -->

    <section class="map-section">
        <div class="container-fluid p-0">
            <iframe
                class="google-map"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.26!2d73.93!3d18.68!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c6e3d768b42b%3A0x2a2e3e3e3e3e3e3e!2sMoshi%2C%20Pune%2C%20Maharashtra!5e0!3m2!1sen!2sin"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="FreshFold Laundry - Moshi, Pune">
            </iframe>
        </div>
    </section>


    <?php include "assest/component/footer.php" ?>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("contactForm").addEventListener("submit", function(e) {
            e.preventDefault();
            var name = this.name.value.trim();
            var phone = this.phone.value.trim();
            var email = this.email.value.trim();
            var subject = this.subject.value.trim();
            var message = this.message.value.trim();
            var text = "*Contact Form*\n\nName: " + name + "\nPhone: " + phone + "\nEmail: " + email + "\nSubject: " + (subject || "-") + "\nMessage: " + (message || "-");
            window.open("https://wa.me/918888854994?text=" + encodeURIComponent(text), "_blank");
        });
    </script>
</body>

</html>