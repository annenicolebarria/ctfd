
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
const closeBtn = document.getElementById('close-btn');
const backToTopBtn = document.getElementById("backToTop");

hamburger.addEventListener('click', () => {
    navbar.classList.add('active');
    hamburger.style.display = 'none';
});

closeBtn.addEventListener('click', () => {
    navbar.classList.remove('active');
    hamburger.style.display = 'block';
});

window.onscroll = function () {
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        backToTopBtn.style.display = "block";
    } else {
        backToTopBtn.style.display = "none";
    }
};

backToTopBtn.addEventListener("click", () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});
