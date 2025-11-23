// Login form handling
const loginForm = document.querySelector('.login-form');
if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();

        // Get form values
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        // Simple validation
        if (email && password) {
            // Redirect to home page
            window.location.href = 'home.html';
        } else {
            alert('Please enter both email and password');
        }
    });
}
