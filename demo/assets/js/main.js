// Sticky header on scroll
window.addEventListener("scroll", function () {
    const header = document.querySelector(".navbar");
    header.classList.toggle("scrolled", window.scrollY > 50);
});
