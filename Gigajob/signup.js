document.addEventListener('DOMContentLoaded', function () {
    const signupForm = document.getElementById('signupForm');
    const signupSuccess = document.getElementById('signupSuccess');

    signupForm.addEventListener('submit', function (e) {
        e.preventDefault();
        signupForm.style.display = 'none';
        signupSuccess.style.display = 'block';
        showPopup('Account created! Redirecting to login...');
    });

    // Popup logic
    function showPopup(message) {
        let popup = document.createElement('div');
        popup.className = 'custom-popup';
        popup.innerHTML = `<div class=\"popup-content\">${message}</div>`;
        document.body.appendChild(popup);
        setTimeout(() => {
            popup.remove();
            signupSuccess.style.display = 'none';
            signupForm.style.display = 'flex';
            window.location.href = 'index.html';
        }, 2000);
    }
});
