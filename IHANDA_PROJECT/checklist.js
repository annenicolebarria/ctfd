
// Checklist progress
const checkboxes = document.querySelectorAll('input[type="checkbox"]');
const progressText = document.querySelector('.progress-text');
const progressFill = document.querySelector('.progress-fill');
const total = checkboxes.length;

function updateProgress() {
    const checked = document.querySelectorAll('input[type="checkbox"]:checked').length;
    const percent = Math.round((checked / total) * 100);
    progressText.textContent = `You’ve packed ${checked} of ${total} items (${percent}%).`;
    progressFill.style.width = percent + '%';
    progressFill.textContent = percent + '%';
}

checkboxes.forEach(cb => cb.addEventListener('change', updateProgress));

document.getElementById("download").addEventListener("click", () => {
    const element = document.getElementById("checklist-area");
    const opt = {
        margin: 0.5,
        filename: "GoBag-Checklist.pdf",
        image: { type: "jpeg", quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: "in", format: "a4", orientation: "portrait" }
    };
    html2pdf().set(opt).from(element).save();
});

// Hamburger menu toggle
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
const closeBtn = document.getElementById('close-btn');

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

// Back-to-top button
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
