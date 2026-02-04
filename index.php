<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Services</title>
    <link rel="stylesheet" href="assest/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

</head>

<body>

    <?php include "assest/component/header.php" ?>

    <!-- ---------------------Banner--------------------- -->

    <!-- ✅ HERO SECTION -->
    <section class="hero">
        <div class="hero-overlay"></div>

        <div class="hero-inner">
            <!-- All content on right side -->
            <div class="hero-right-content">
                <div class="hero-content">
                    <div class="enquiry-on-banner">
                        <div class="enquiry-wrap">
                            <h2 class="enquiry-title"><i class="fa-solid fa-pen-to-square"></i> Quick Enquiry</h2>
                            <form id="enquiryForm" class="enquiry-form">
                                <div class="enquiry-field">
                                    <i class="fa-solid fa-user"></i>
                                    <input type="text" name="name" placeholder="Your Name" required>
                                </div>
                                <div class="enquiry-field">
                                    <i class="fa-solid fa-phone"></i>
                                    <input type="tel" name="phone" placeholder="Phone" required>
                                </div>
                                <div class="enquiry-field">
                                    <i class="fa-solid fa-envelope"></i>
                                    <input type="email" name="email" placeholder="Email" required>
                                </div>
                                <div class="enquiry-field enquiry-field-msg">
                                    <i class="fa-solid fa-message"></i>
                                    <textarea name="message" rows="2" placeholder="Message"></textarea>
                                </div>
                                <button type="submit" class="enquiry-btn">
                                    <i class="fa-brands fa-whatsapp"></i> Send via WhatsApp
                                </button>
                            </form>
                        </div>
                    </div>
                    <a href="contact.php" class="order-btn">Book Now</a>
                    <div class="store-icons">
                        <a href="https://wa.me/918888854994?text=Hello,%20I%20need%20your%20services" class="icon-circle whatsapp" target="_blank" aria-label="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="#" class="icon-circle apple" aria-label="Instagram">
                            <i class="fa-brands fa-instagram instagram-icon"></i>
                        </a>
                        <a href="tel:+918888854994" class="icon-circle play" aria-label="Call us">
                            <i class="fa-solid fa-phone call-icon"></i>
                        </a>
                    </div>
                    <p class="hero-text">Click to Contact Now</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ---------------------Why Choose--------------------- -->
    <?php include "assest/component/why-choose.php" ?>
    <!-- --------------------Address Location-------------------- -->
    <?php #include "assest/component/Address.php" 
    ?>


    <!-- ----------------------Service section--------------- -->
    <?php #include "assest/component/services.php" 
    ?>
    <?php include "assest/component/servicesnew.php" ?>
    <!-- --------------------Client Says---------------- -->
    <?php include "assest/component/client-says.php" ?>

    <!-- ************** Company Banner ****************** -->
    <section class="company_banner_section">
        <div class="company_print_banner">
            <img src="assest/image/banner/outside banner.png" alt="FreshFold Laundry Services">
        </div>
    </section>
    <!-- ----------------------Footer----------------------- -->
    <?php include "assest/component/footer.php" ?>

    <script src="assest/js/script.js"></script>
    <script>
        // ✅ Hamburger Toggle
        const hamburger = document.getElementById("hamburger");
        const navRight = document.getElementById("navRight");

        hamburger.addEventListener("click", () => {
            navRight.classList.toggle("active");
        });

        // ✅ Enquiry form → WhatsApp
        document.getElementById("enquiryForm").addEventListener("submit", function(e) {
            e.preventDefault();
            var name = this.name.value.trim();
            var phone = this.phone.value.trim();
            var email = this.email.value.trim();
            var message = this.message.value.trim();
            var text = "*Enquiry from Website*\n\nName: " + name + "\nPhone: " + phone + "\nEmail: " + email + "\nMessage: " + (message || "-");
            var url = "https://wa.me/918888854994?text=" + encodeURIComponent(text);
            window.open(url, "_blank");
        });
    </script>

</body>

</html>