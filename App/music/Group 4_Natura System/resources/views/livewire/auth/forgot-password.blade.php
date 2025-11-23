<div>
    <style>
        /* Minimalist Apple Modal Styles */
        .apple-modal .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .apple-modal-header {
            background: #ffffff;
            padding: 2rem 2rem 1rem 2rem;
            text-align: center;
            border: none;
            position: relative;
        }
        
        .apple-modal-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
            color: #1d1d1f;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Helvetica Neue", sans-serif;
            letter-spacing: -0.02em;
        }
        
        .apple-modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #f5f5f7;
            border: 1px solid #e5e5e7;
            color: #86868b;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .apple-modal-close:hover {
            background: #e8e8ed;
            color: #1d1d1f;
        }
        
        .apple-modal-body {
            padding: 1rem 2rem 2rem 2rem;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Helvetica Neue", sans-serif;
        }
        
        .apple-modal-description {
            color: #86868b;
            font-size: 1rem;
            margin-bottom: 2rem;
            line-height: 1.5;
            text-align: center;
        }
        
        .apple-modal-form-field {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .apple-modal-input {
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
        
        .apple-modal-input:focus {
            border-color: #007aff;
            box-shadow: 0 0 0 3px rgba(0, 122, 255, 0.1);
        }
        
        .apple-modal-input:focus + .apple-modal-label,
        .apple-modal-input:not(:placeholder-shown) + .apple-modal-label {
            transform: translateY(-0.5rem) scale(0.85);
            color: #007aff;
        }
        
        .apple-modal-label {
            position: absolute;
            left: 1rem;
            top: 1.25rem;
            font-size: 1.1rem;
            color: #86868b;
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: left top;
            font-weight: 400;
        }
        
        .apple-modal-error {
            color: #ff3b30;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }
        
        .apple-modal-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .apple-modal-btn-primary {
            background: #007aff;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            font-family: inherit;
            flex: 1;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .apple-modal-btn-primary:hover {
            background: #0056cc;
            transform: translateY(-1px);
        }
        
        .apple-modal-btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .apple-modal-btn-secondary {
            background: #f5f5f7;
            color: #1d1d1f;
            border: 1px solid #e5e5e7;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            font-family: inherit;
            flex: 1;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .apple-modal-btn-secondary:hover {
            background: #e8e8ed;
            border-color: #d1d1d6;
        }
        
        .apple-modal-spinner {
            width: 1rem;
            height: 1rem;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    <!-- Minimalist Apple Modal Forgot Password-->
    <div wire:ignore.self class="modal fade apple-modal" id="forgotPassword" tabindex="-1" role="dialog"
        aria-labelledby="forgotPasswordTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="apple-modal-header">
                    <h4 class="apple-modal-title" id="forgotPasswordTitle">Reset Password</h4>
                    <button type="button" class="apple-modal-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="apple-modal-body">
                    <form wire:submit="resetLink">
                        <p class="apple-modal-description">
                            Enter your email address and we'll send you a secure link to reset your password.
                        </p>
                        
                        <div class="apple-modal-form-field">
                            <input 
                                type="email" 
                                wire:model.live.debounce.200ms="email" 
                                class="apple-modal-input" 
                                id="email"
                                placeholder=" "
                                autocomplete="email"
                            >
                            <label for="email" class="apple-modal-label">Email Address</label>
                            @error('email')
                            <div class="apple-modal-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="apple-modal-buttons">
                            <button 
                                wire:loading.attr='disabled' 
                                wire:target='email' 
                                type="submit" 
                                class="apple-modal-btn-primary"
                            >
                                <span wire:loading wire:target='resetLink'>
                                    <span class="apple-modal-spinner"></span> Sending...
                                </span>
                                <span wire:loading.remove wire:target='resetLink'>
                                    Send Reset Link
                                </span>
                            </button>
                            <button type="button" class="apple-modal-btn-secondary" data-bs-dismiss="modal">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
