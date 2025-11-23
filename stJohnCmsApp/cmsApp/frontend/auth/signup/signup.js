document.addEventListener('DOMContentLoaded', () => {

    const signupForm = document.getElementById('signupForm');

    // Check if the form actually exists on the page before adding a listener
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            // This is the most important line. It stops the browser from navigating.
            e.preventDefault(); 
    
            // --- Client-side validation ---
            const contactNumber = document.getElementById('contactNumber').value.trim();
            const emergencyContactNumber = document.getElementById('emergencyContactNumber').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
    
            const phoneRegex = /^09\d{9}$/;
            if (!phoneRegex.test(contactNumber) || !phoneRegex.test(emergencyContactNumber)) {
                alert("Phone numbers must be 11 digits and start with 09.");
                return;
            }
    
            if (password.length < 8) {
                alert("Password must be at least 8 characters long.");
                return;
            }
    
            if (password !== confirmPassword) {
                alert("Passwords do not match.");
                return;
            }
    
            // --- Send data to PHP using fetch API ---
            const formData = new FormData(signupForm);
    
            fetch("http://localhost/stJohnCmsApp/cms.api/signup.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Display the success or error message from the server in a pop-up
                alert(data.message); 
    
                if (data.status === "success") {
                    signupForm.reset(); // Clear the form fields
                    
                    // Redirect to the login page after a 2-second delay
                    setTimeout(() => {
                        window.location.href = "../login/login.php";
                    }, 2000);
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert("A client-side error occurred. Please check the console.");
            });
        });
    }

    // --- Password Visibility Toggle Logic ---
    document.querySelectorAll('.password-toggle-icon').forEach(icon => {
        icon.addEventListener('click', () => {
            const passwordInput = icon.previousElementSibling;
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        });
    });
});