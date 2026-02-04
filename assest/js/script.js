// ✅ Hamburger Toggle
const hamburger = document.getElementById("hamburger");
const navRight = document.getElementById("navRight");

hamburger.addEventListener("click", () => {
  navRight.classList.toggle("active");
});

// ✅ Active Menu Highlight
const links = document.querySelectorAll(".nav-links a");

links.forEach((link) => {
  link.addEventListener("click", (e) => {
    e.preventDefault();

    links.forEach((l) => l.classList.remove("active"));
    link.classList.add("active");

    // ✅ Close menu after click on mobile
    navRight.classList.remove("active");
  });
});

// Swiper
// new Swiper(".mySwiper", {
//   loop: true,
//   spaceBetween: 25,

//   navigation: {
//     nextEl: ".custom-next",
//     prevEl: ".custom-prev",
//   },

//   breakpoints: {
//     0: {
//       slidesPerView: 1,
//     },
//     768: {
//       slidesPerView: 2,
//     },
//     1100: {
//       slidesPerView: 3,
//     },
//   },
// });

// service Swiper 
// new Swiper(".serviceSwiper", {
//   loop: true,
//   spaceBetween: 30,

//   navigation: {
//     nextEl: ".service-next",
//     prevEl: ".service-prev",
//   },

//   breakpoints: {
//     0: {
//       slidesPerView: 1,
//     },
//     768: {
//       slidesPerView: 2,
//     },
//     1100: {
//       slidesPerView: 3,
//     },
//   },
// });
