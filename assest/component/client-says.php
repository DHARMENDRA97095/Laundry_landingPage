<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Laundry | Clients</title>

    <!-- ✅ Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

</head>

<body>

    <!-- ✅ TESTIMONIAL SECTION -->
    <section class="testimonials" id="our_client">
        <div class="containers">

            <!-- ✅ Heading -->
            <div class="heading">
                <p class="mini-title"><span></span> Our Clients <span></span></p>
                <h2>Praise Us For Great Service</h2>
            </div>

            <!-- ✅ Slider wrapper (arrows centered with this) -->
            <div class="testimonials-slider-wrap">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    <!-- ✅ Slide 1 -->
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div class="review-top">
                                <h3>Utkarsh Pokharkar</h3>
                                <div class="quote-icon"><i class="fa-solid fa-quote-right"></i></div>
                            </div>

                            <div class="stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>

                            <p class="review-text">
                                Freshfold Laundry and Drycleaners provides outstanding service! Their attention to detail, quick turnaround time, and professional handling of clothes make them the best in the business.
                            </p>
                        </div>
                    </div>

                    <!-- ✅ Slide 2 -->
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div class="review-top">
                                <h3>Purnale Akshay</h3>
                                <div class="quote-icon"><i class="fa-solid fa-quote-right"></i></div>
                            </div>

                            <div class="stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>

                            <p class="review-text">
                                Freshfold Laundry & Drycleaners provides exceptional service! My clothes always come back perfectly cleaned, neatly pressed, and smelling fresh.
                            </p>
                        </div>
                    </div>

                    <!-- ✅ Slide 3 -->
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div class="review-top">
                                <h3>Chetan Ghurde</h3>
                                <div class="quote-icon"><i class="fa-solid fa-quote-right"></i></div>
                            </div>

                            <div class="stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>

                            <p class="review-text">
                                I love how professional and efficient this service is! clothes come back smelling fresh, perfectly cleaned, and neatly folded.
                            </p>
                        </div>
                    </div>

                    <!-- ✅ Slide 4 -->
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div class="review-top">
                                <h3>Raj Bhongale</h3>
                                <div class="quote-icon"><i class="fa-solid fa-quote-right"></i></div>
                            </div>

                            <div class="stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>

                            <p class="review-text">
                                Fast, professional, and reliable! Clothes always come back spotless and perfectly pressed. Highly recommend!
                            </p>
                        </div>
                    </div>

                    <!-- ✅ Slide 5 -->
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div class="review-top">
                                <h3>Ganesh Aghav</h3>
                                <div class="quote-icon"><i class="fa-solid fa-quote-right"></i></div>
                            </div>

                            <div class="stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>

                            <p class="review-text">
                                Fast, professional, and reliable! Clothes always come back spotless and perfectly pressed. Highly recommend!
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ✅ Custom Arrows -->
            <div class="swiper-button-prev custom-prev"></div>
            <div class="swiper-button-next custom-next"></div>
            </div>

        </div>
    </section>

    <!-- ✅ Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assest/js/script.js"></script>
    <script>
        // Swiper
        new Swiper(".mySwiper", {
            loop: true,
            spaceBetween: 25,
            speed: 1000,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false
            },

            navigation: {
                nextEl: ".custom-next",
                prevEl: ".custom-prev",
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