// Password visibility toggle function - must be globally accessible for onclick handlers
window.togglePasswordVisibility = function(inputId, buttonId) {
    const input = document.getElementById(inputId);
    const button = document.getElementById(buttonId);
    
    if (!input || !button) {
        console.error('Password visibility toggle: Element not found', { inputId, buttonId });
        return;
    }
    
    const icon = button.querySelector('i');
    if (!icon) {
        console.error('Password visibility toggle: Icon not found in button', buttonId);
        return;
    }
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const API_BASE_URL = "/stJohnCmsApp/cms.api/";

    // Load user name
    async function loadUserName() {
        try {
            const res = await fetch(`${API_BASE_URL}displayname.php`, { credentials: 'include' });
            const data = await res.json();
            const nameEl = document.getElementById("user-name-display-desktop");
            const nameElMobile = document.getElementById("user-name-display-mobile");
            if (nameEl) nameEl.textContent = (data && data.status === 'success' && data.fullName) ? data.fullName : 'User';
            if (nameElMobile) nameElMobile.textContent = (data && data.status === 'success' && data.fullName) ? data.fullName : 'User';
        } catch (e) {
            console.error('Error loading user name:', e);
        }
    }

    // Load user profile
    async function loadProfile() {
        try {
            const res = await fetch(`${API_BASE_URL}getClientProfile.php`, { credentials: 'include' });
            const data = await res.json();

            if (data.status === 'success' && data.data) {
                const user = data.data;
                document.getElementById('firstName').value = user.firstName || '';
                document.getElementById('lastName').value = user.lastName || '';
                document.getElementById('email').value = user.email || '';
                document.getElementById('contactNumber').value = user.contactNumber || '';
            } else {
                alert('Error loading profile: ' + (data.message || 'Unknown error'));
            }
        } catch (e) {
            console.error('Error loading profile:', e);
            alert('Error loading profile. Please refresh the page.');
        }
    }

    // Profile form submission
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const email = document.getElementById('email').value.trim();
            const contactNumber = document.getElementById('contactNumber').value.trim();

            if (!firstName || !lastName || !email) {
                alert('Please fill in all required fields.');
                return;
            }

            const submitBtn = profileForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

            try {
                const res = await fetch(`${API_BASE_URL}updateClientProfile.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify({ firstName, lastName, email, contactNumber })
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Profile updated successfully!');
                    // Reload user name display
                    await loadUserName();
                } else {
                    throw new Error(data.message || 'Failed to update profile');
                }
            } catch (err) {
                console.error('Error updating profile:', err);
                alert('❌ Error: ' + (err.message || 'Failed to update profile. Please try again.'));
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    // Password form submission
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Validate passwords match
            if (newPassword !== confirmPassword) {
                document.getElementById('passwordMatchError').style.display = 'block';
                document.getElementById('confirmPassword').classList.add('is-invalid');
                return;
            } else {
                document.getElementById('passwordMatchError').style.display = 'none';
                document.getElementById('confirmPassword').classList.remove('is-invalid');
            }

            if (newPassword.length < 6) {
                alert('Password must be at least 6 characters long.');
                return;
            }

            const submitBtn = passwordForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Changing...';

            try {
                const res = await fetch(`${API_BASE_URL}changeClientPassword.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify({ currentPassword, newPassword, confirmPassword })
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Password changed successfully!');
                    passwordForm.reset();
                } else {
                    throw new Error(data.message || 'Failed to change password');
                }
            } catch (err) {
                console.error('Error changing password:', err);
                alert('❌ Error: ' + (err.message || 'Failed to change password. Please try again.'));
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    // Check password match on confirm password field
    const confirmPasswordInput = document.getElementById('confirmPassword');
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', () => {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = confirmPasswordInput.value;
            
            if (confirmPassword && newPassword !== confirmPassword) {
                document.getElementById('passwordMatchError').style.display = 'block';
                confirmPasswordInput.classList.add('is-invalid');
            } else {
                document.getElementById('passwordMatchError').style.display = 'none';
                confirmPasswordInput.classList.remove('is-invalid');
            }
        });
    }

    // Initialize
    loadUserName();
    loadProfile();
});

