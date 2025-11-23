document.addEventListener('DOMContentLoaded', function () {
    const forgotForm = document.getElementById('forgotForm');
    const forgotSuccess = document.getElementById('forgotSuccess');

    forgotForm.addEventListener('submit', function (e) {
        e.preventDefault();
        forgotForm.style.display = 'none';
        forgotSuccess.style.display = 'block';
        // Show popup instead of redirect
        showPopup('Reset link sent! Please check your email.');
    });

    // Popup logic
    function showPopup(message) {
        let popup = document.createElement('div');
        popup.className = 'custom-popup';
        popup.innerHTML = `<div class="popup-content">${message}</div>`;
        document.body.appendChild(popup);
        setTimeout(() => {
            popup.remove();
            forgotSuccess.style.display = 'none';
            forgotForm.style.display = 'flex';
            window.location.href = 'index.html';
        }, 2000);
    }
});
