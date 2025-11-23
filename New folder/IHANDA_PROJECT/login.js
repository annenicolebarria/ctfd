

const loginModal = document.getElementById('loginModal');
const closeLogin = document.querySelector('.close-login');

function openLoginModal() {
    loginModal.style.display = 'flex';
}

closeLogin.addEventListener('click', () => {
    loginModal.style.display = 'none';
});

// Close modal if clicked outside content
window.addEventListener('click', (e) => {
    if (e.target === loginModal) {
        loginModal.style.display = 'none';
    }
});

// Example login submit handler
const loginForm = document.getElementById('loginForm');
loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const username = loginForm.username.value;
    const password = loginForm.password.value;

    // Here you can add actual login logic (PHP/API call)
    if (username === "admin" && password === "1234") {
        alert("Login successful!");
        loginModal.style.display = 'none';
    } else {
        alert("Invalid credentials");
    }
});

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
