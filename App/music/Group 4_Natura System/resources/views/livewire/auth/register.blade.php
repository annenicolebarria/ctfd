<div>
    <style>
        /* Minimalist Apple Register Design */
        .apple-auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafa;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Helvetica Neue", sans-serif;
            padding: 2rem 1rem;
        }
        
        .apple-auth-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            max-width: 400px;
            width: 100%;
            padding: 0;
            border: 1px solid rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .apple-auth-header {
            text-align: center;
            padding: 3rem 2rem 2rem 2rem;
            background: #ffffff;
        }
        
        .apple-auth-logo {
            width: 120px;
            height: 80px;
            margin: 0 auto 2rem auto;
            background: #f5f5f7;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e5e7;
            padding: 0.5rem;
        }
        
        .apple-auth-logo img {
            width: 100%;
            height: 100%;
            border-radius: 8px;
            object-fit: contain;
        }
        
        .apple-auth-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
            letter-spacing: -0.03em;
        }
        
        .apple-auth-subtitle {
            font-size: 1.1rem;
            color: #86868b;
            font-weight: 400;
            margin: 0;
        }
        
        .apple-auth-form {
            padding: 0 2rem 3rem 2rem;
        }
        
        .apple-form-field {
            position: relative;
            margin-bottom: 1.75rem;
        }
        
        .apple-form-input {
            width: 100%;
            padding: 1.25rem 1rem 0.75rem 1rem;
            border: 1px solid #d2d2d7;
            border-radius: 8px;
            font-size: 1.1rem;
            font-family: inherit;
            background: #ffffff;
            color: #1d1d1f;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }
        
        .apple-form-input:focus {
            border-color: #007aff;
            box-shadow: 0 0 0 3px rgba(0, 122, 255, 0.1);
        }
        
        .apple-form-input:focus + .apple-form-label,
        .apple-form-input:not(:placeholder-shown) + .apple-form-label {
            transform: translateY(-1.5rem) scale(0.85);
            color: #007aff;
            background: #ffffff;
            padding: 0 0.5rem;
            z-index: 1;
        }
        
        .apple-form-label {
            position: absolute;
            left: 1rem;
            top: 1.25rem;
            font-size: 1.1rem;
            color: #86868b;
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: left top;
            font-weight: 400;
            border-radius: 4px;
        }
        
        .apple-form-input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #86868b;
            cursor: pointer;
            font-size: 1.1rem;
            transition: color 0.2s ease;
        }
        
        .apple-form-input-icon:hover {
            color: #007aff;
        }
        
        .apple-form-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 2rem;
        }
        
        .apple-checkbox-input {
            width: 1.25rem;
            height: 1.25rem;
            border: 1.5px solid #d2d2d7;
            border-radius: 4px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
            appearance: none;
            position: relative;
            margin-top: 0.2rem;
            flex-shrink: 0;
        }
        
        .apple-checkbox-input:checked {
            background: #007aff;
            border-color: #007aff;
        }
        
        .apple-checkbox-input:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .apple-checkbox-label {
            font-size: 1rem;
            color: #1d1d1f;
            cursor: pointer;
            user-select: none;
            line-height: 1.4;
        }
        
        .apple-submit-button {
            width: 100%;
            background: #007aff;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 1rem;
            font-size: 1.1rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .apple-submit-button:hover {
            background: #0056cc;
            transform: translateY(-1px);
        }
        
        .apple-submit-button:active {
            transform: translateY(0);
        }
        
        .apple-submit-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .apple-loading-spinner {
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .apple-form-links {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .apple-link {
            color: #007aff;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            transition: opacity 0.2s ease;
        }
        
        .apple-link:hover {
            opacity: 0.8;
        }
        
        .apple-form-footer {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid #f2f2f7;
            color: #86868b;
            font-size: 1rem;
        }
        
        .apple-error-text {
            color: #ff3b30;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }
        
        /* Hide number input spinners */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        
        input[type=number] {
            -moz-appearance: textfield;
        }
        
        /* Responsive Design */
        @media (max-width: 480px) {
            .apple-auth-container {
                padding: 1rem;
            }
            
            .apple-auth-header {
                padding: 2rem 1.5rem 1.5rem 1.5rem;
            }
            
            .apple-auth-form {
                padding: 0 1.5rem 2rem 1.5rem;
            }
            
            .apple-auth-title {
                font-size: 2rem;
            }
            
            .apple-auth-subtitle {
                font-size: 1rem;
            }
        }
        
        /* Focus visible for accessibility */
        .apple-form-input:focus-visible {
            outline: 2px solid #007aff;
            outline-offset: 2px;
        }
        
        .apple-submit-button:focus-visible {
            outline: 2px solid #007aff;
            outline-offset: 2px;
        }
    </style>

    <div class="apple-auth-container">
        <div class="apple-auth-card">
            <!-- Header Section -->
            <div class="apple-auth-header">
                <div class="apple-auth-logo">
                    <img src="images/natura_logo.png" alt="Natura Logo">
                </div>
                <h1 class="apple-auth-title">Create Account</h1>
                <p class="apple-auth-subtitle">Join Natura Dental System</p>
            </div>

            <!-- Form Section -->
            <div class="apple-auth-form">
                <form wire:submit="register">
                    <!-- Name Field -->
                    <div class="apple-form-field">
                        <input 
                            type="text" 
                            id="name" 
                            wire:model.live.debounce.200ms="name"
                            class="apple-form-input" 
                            placeholder=" "
                            autocomplete="name"
                        >
                        <label for="name" class="apple-form-label">Full Name</label>
                        @error('name')
                        <div class="apple-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address Field -->
                    <div class="apple-form-field">
                        <input 
                            type="text" 
                            id="address" 
                            wire:model.live.debounce.200ms="address"
                            class="apple-form-input" 
                            placeholder=" "
                            autocomplete="address-line1"
                        >
                        <label for="address" class="apple-form-label">Address</label>
                        @error('address')
                        <div class="apple-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="apple-form-field">
                        <input 
                            type="email" 
                            id="email" 
                            wire:model.live.debounce.200ms="email"
                            class="apple-form-input" 
                            placeholder=" "
                            autocomplete="email"
                        >
                        <label for="email" class="apple-form-label">Email Address</label>
                        @error('email')
                        <div class="apple-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="apple-form-field">
                        <input 
                            type="password" 
                            id="password" 
                            wire:model.live.debounce.200ms="password"
                            class="apple-form-input"
                            placeholder=" "
                            autocomplete="new-password"
                        >
                        <label for="password" class="apple-form-label">Password</label>
                        <i class="fa-solid fa-eye-slash apple-form-input-icon" 
                           id="password-toggle-icon" 
                           onclick="togglePasswordVisibility()"></i>
                        @error('password')
                        <div class="apple-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="apple-form-field">
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            wire:model.live.debounce.200ms="password_confirmation"
                            class="apple-form-input"
                            placeholder=" "
                            autocomplete="new-password"
                        >
                        <label for="password_confirmation" class="apple-form-label">Confirm Password</label>
                        <i class="fa-solid fa-eye-slash apple-form-input-icon" 
                           id="password_confirmation-toggle-icon" 
                           onclick="toggleConfirmPasswordVisibility()"></i>
                        @error('password_confirmation')
                        <div class="apple-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone Number Field -->
                    <div class="apple-form-field">
                        <input 
                            type="number" 
                            id="phone_number" 
                            wire:model.live="phone_number"
                            class="apple-form-input" 
                            placeholder=" "
                            autocomplete="tel"
                        >
                        <label for="phone_number" class="apple-form-label">Phone Number (09-xxxxxxxxx)</label>
                        @error('phone_number')
                        <div class="apple-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Terms and Conditions Checkbox -->
                    <div class="apple-form-checkbox">
                        <input type="checkbox" class="apple-checkbox-input" id="terms" required>
                        <label for="terms" class="apple-checkbox-label">
                            I agree to the <a href="/terms-and-conditions" wire:navigate class="apple-link">Terms & Conditions</a>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="apple-submit-button">
                        <span wire:loading wire:target="register">
                            <span class="apple-loading-spinner"></span>
                            Creating account...
                        </span>
                        <span wire:loading.remove wire:target="register">
                            Create Account
                        </span>
                    </button>

                    <!-- Footer -->
                    <div class="apple-form-footer">
                        Already have an account? 
                        <a href="/login" wire:navigate class="apple-link">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("password");
            const passwordToggleIcon = document.getElementById("password-toggle-icon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordToggleIcon.classList.remove("fa-eye-slash");
                passwordToggleIcon.classList.add("fa-eye");
            } else {
                passwordInput.type = "password";
                passwordToggleIcon.classList.remove("fa-eye");
                passwordToggleIcon.classList.add("fa-eye-slash");
            }
        }

        function toggleConfirmPasswordVisibility() {
            const passwordInput = document.getElementById("password_confirmation");
            const passwordToggleIcon = document.getElementById("password_confirmation-toggle-icon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordToggleIcon.classList.remove("fa-eye-slash");
                passwordToggleIcon.classList.add("fa-eye");
            } else {
                passwordInput.type = "password";
                passwordToggleIcon.classList.remove("fa-eye");
                passwordToggleIcon.classList.add("fa-eye-slash");
            }
        }
    </script>

    <script>
        document.addEventListener('livewire:navigated', function() {
            Livewire.on('alert', (event) => {
                const { title, message, type } = event.alerts;

                Swal.fire({
                    icon: type,
                    title: title,
                    text: message,
                    showConfirmButton: true,
                    confirmButtonText: 'Okay',
                    showCloseButton: true,
                    showCancelButton: false,
                    confirmButtonColor: '#007aff'
                }).then((result) => {
                    if(result.isConfirmed) {
                        Livewire.navigate('/login');
                    }
                });
            });
        });
    </script>
</div>
