<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LAUNDRY | Our Services</title>

    <!-- ✅ Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>

    <!-- ✅ SERVICES SECTION -->
    <section class="services" id="services">
        <div class="services-container">

            <!-- ✅ Title -->
            <h2 class="services-title">OUR SERVICES</h2>

            <!-- ✅ Swiper -->
            <div class="swiper serviceSwiper">
                <div class="swiper-wrapper">

                    <!-- ✅ Slide 1 -->
                    <div class="swiper-slide">
                        <div class="service-card">
                            <div class="service-img">
                                <img src="assest/image/service/4.jpg" alt="Dry Cleaning">
                            </div>

                            <div class="service-body">
                                <div class="service-icon">
                                    <i class="fa-solid fa-shirt"></i>
                                </div>

                                <h3>DRY CLEANING</h3>
                                <p>Eco Friendly | Expert Stain Removal</p>
                                <a href="#">Learn More</a>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ Slide 2 -->
                    <div class="swiper-slide">
                        <div class="service-card">
                            <div class="service-img service-img-center">
                                <img src="assest/image/service/5.jpg" alt="Laundry by kg">
                            </div>

                            <div class="service-body">
                                <div class="service-icon">
                                    <i class="fa-solid fa-basket-shopping"></i>
                                </div>

                                <h3>LAUNDRY BY KG</h3>
                                <p>Wash & Iron | Wash & Fold</p>
                                <a href="#">Learn More</a>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ Slide 3 -->
                    <div class="swiper-slide">
                        <div class="service-card">
                            <div class="service-img">
                                <img src="assest/image//service/6.jpg" alt="Premium Laundry">
                            </div>

                            <div class="service-body">
                                <div class="service-icon">
                                    <i class="fa-solid fa-hanger"></i>
                                </div>

                                <h3>PREMIUM LAUNDRY</h3>
                                <p>Economical | Personalized Care</p>
                                <a href="#">Learn More</a>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ Slide 4 -->
                    <div class="swiper-slide">
                        <div class="service-card">
                            <div class="service-img">
                                <img src="assest/image/service/8.jpg" alt="Steam Ironing">
                            </div>

                            <div class="service-body">
                                <div class="service-icon">
                                    <i class="fa-solid fa-wind"></i>
                                </div>

                                <h3>STEAM IRONING</h3>
                                <p>Wrinkle Free | Smooth Press</p>
                                <a href="#">Learn More</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ✅ Arrows -->
            <div class="swiper-button-prev service-prev"></div>
            <div class="swiper-button-next service-next"></div>

        </div>
    </section>

    <!-- ✅ Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assest/js/script.js"></script>
    <script>
        // service Swiper 
        new Swiper(".serviceSwiper", {
            loop: true,
            spaceBetween: 30,
            speed: 1000,
            autoplay: {
                delay: 3000,
                siableOnInteraction: false
            },

            navigation: {
                nextEl: ".service-next",
                prevEl: ".service-prev",
            },

            breakpoints: {
                0: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                },
                1100: {
                    slidesPerView: 3,
                },
            },
        });
    </script>
</body>

</html>