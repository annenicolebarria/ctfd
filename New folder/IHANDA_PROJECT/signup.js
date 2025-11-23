
// Navbar active effect
const links = document.querySelectorAll('.navbar a');
const logo = document.querySelector('.logo');
links.forEach(link => {
    link.addEventListener('click', function () {
        links.forEach(l => l.classList.remove('active'));
        this.classList.add('active');
        logo.classList.add('active');
    });
});

// Hamburger & Close buttons
const hamburger = document.getElementById('hamburger');
const closeBtn = document.getElementById('close-btn');
const navbar = document.getElementById('navbar');

hamburger.addEventListener('click', () => {
    navbar.classList.add('active');
    hamburger.style.display = 'none';
    closeBtn.style.display = 'block';
});

closeBtn.addEventListener('click', () => {
    navbar.classList.remove('active');
    closeBtn.style.display = 'none';
    hamburger.style.display = 'block';
});

// Back to Top Button
const backToTopBtn = document.getElementById("backToTop");
window.onscroll = function () {
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        backToTopBtn.style.display = "block";
    } else {
        backToTopBtn.style.display = "none";
    }
};

backToTopBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
});

