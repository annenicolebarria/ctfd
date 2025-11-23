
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

// Modal functionality
const modal = document.getElementById('disaster-modal');
const modalTitle = modal.querySelector('.modal-title');
const modalDesc = modal.querySelector('.modal-description');
const modalCloseBtn = modal.querySelector('.close-btn'); // renamed
const learnMoreBtn = modal.querySelector('.learn-more-btn');
const bottomCloseBtn = modal.querySelector('.bottom-close');

const cards = document.querySelectorAll('.disaster-card');

const disasterLinks = {
    "EARTHQUAKE": "https://www.ready.gov/earthquakes",
    "FLOOD": "https://e-voice.org.uk/geccflag/flood-warning-signs/",
    "FIRE": "https://www.cityfire.co.uk/news/early-signs-fire/",
    "TYPHOON": "https://ikcest-drr.data.ac.cn/tutorial/pa48d"
};

function getDisasterInfo(name) {
    const card = Array.from(cards).find(c => c.querySelector('.disaster-title').innerText === name);
    return card ? card.querySelector('.disaster-info').innerHTML : "";
}

let currentDisaster = "";

cards.forEach(card => {
    card.addEventListener('click', () => {
        const title = card.querySelector('.disaster-title').innerText;
        currentDisaster = title;
        modalTitle.innerText = title;
        modalDesc.innerHTML = getDisasterInfo(title);
        modal.style.display = 'flex';
    });
});

// Modal close buttons
modalCloseBtn.addEventListener('click', () => { modal.style.display = 'none'; });
bottomCloseBtn.addEventListener('click', () => { modal.style.display = 'none'; });
window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });

learnMoreBtn.addEventListener('click', () => {
    if (currentDisaster && disasterLinks[currentDisaster]) {
        window.open(disasterLinks[currentDisaster], "_blank");
    }
});

// Hamburger & Close button for mobile menu
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
const navbarCloseBtn = document.getElementById('close-btn');

hamburger.addEventListener('click', () => {
    navbar.classList.add('active');
    hamburger.style.display = 'none';
    navbarCloseBtn.style.display = 'block';
});

navbarCloseBtn.addEventListener('click', () => {
    navbar.classList.remove('active');
    navbarCloseBtn.style.display = 'none';
    hamburger.style.display = 'block';
});

const backToTopBtn = document.getElementById("backToTop");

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
