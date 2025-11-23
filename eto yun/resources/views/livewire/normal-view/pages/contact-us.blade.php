<div>
    <style>
        /* Apple Feedback Page Styles */
        .apple-feedback-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 1rem;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", sans-serif;
        }
        
        .apple-feedback-hero {
            text-align: center;
            margin-bottom: 3rem;
            padding: 3rem 0;
            background: linear-gradient(135deg, #f5f5f7 0%, #ffffff 100%);
            border-radius: 24px;
            border: 1px solid #e5e5e5;
        }
        
        .apple-feedback-icon {
            background: #0071e3;
            color: white;
            width: 4rem;
            height: 4rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1.5rem auto;
            box-shadow: 0 4px 12px rgba(0, 113, 227, 0.3);
        }
        
        .apple-feedback-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }
        
        .apple-feedback-subtitle {
            font-size: 1.2rem;
            color: #86868b;
            line-height: 1.5;
            max-width: 600px;
            margin: 0 auto;
            font-weight: 400;
        }
        
        .apple-feedback-form-container {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            padding: 3rem;
            margin-top: 2rem;
        }
        
        .apple-feedback-form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .apple-feedback-form-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .apple-feedback-form-description {
            font-size: 1rem;
            color: #86868b;
            font-weight: 400;
        }
        
        .apple-form-group {
            margin-bottom: 2rem;
        }
        
        .apple-form-label {
            display: block;
            font-size: 1rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
        }
        
        .apple-input, .apple-textarea {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 1.5px solid #e5e5e5;
            border-radius: 12px;
            font-size: 1rem;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", sans-serif;
            background: #ffffff;
            color: #1d1d1f;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        
        .apple-input:focus, .apple-textarea:focus {
            outline: none;
            border-color: #0071e3;
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.1);
        }
        
        .apple-input:hover, .apple-textarea:hover {
            border-color: #86868b;
        }
        
        .apple-input[readonly] {
            background: #f5f5f7;
            color: #86868b;
            cursor: not-allowed;
        }
        
        .apple-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .apple-error-message {
            color: #ff3b30;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }
        
        .apple-submit-btn {
            background: #0071e3;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", sans-serif;
            width: 100%;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 113, 227, 0.2);
        }
        
        .apple-submit-btn:hover {
            background: #0077ED;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0, 113, 227, 0.3);
        }
        
        .apple-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .apple-spinner {
            width: 1.2rem;
            height: 1.2rem;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .apple-feedback-container {
                padding: 1rem;
            }
            
            .apple-feedback-hero {
                padding: 2rem 1rem;
                margin-bottom: 2rem;
            }
            
            .apple-feedback-title {
                font-size: 2rem;
            }
            
            .apple-feedback-subtitle {
                font-size: 1.1rem;
            }
            
            .apple-feedback-form-container {
                padding: 2rem 1.5rem;
            }
            
            .apple-feedback-icon {
                width: 3.5rem;
                height: 3.5rem;
                font-size: 1.6rem;
            }
        }
    </style>

    <div class="apple-feedback-container">
        <!-- Hero Section -->
        <div class="apple-feedback-hero">
            <div class="apple-feedback-icon">
                <i class="fa-solid fa-comment-dots"></i>
            </div>
            <h1 class="apple-feedback-title">SEND US FEEDBACK</h1>
            <p class="apple-feedback-subtitle">
                Welcome to our feedback page! We value your feedback and stories. Whether you have a question, want to share a testimony, or report an issue, we're here for you. Fill out the form below and we'll get back to you as soon as possible.
            </p>
        </div>

        <!-- Feedback Form -->
        <div class="apple-feedback-form-container">
            <div class="apple-feedback-form-header">
                <h2 class="apple-feedback-form-title">
                    <i class="fa-solid fa-paper-plane"></i>
                    Send Us Your Feedback or Testimony
                </h2>
                <p class="apple-feedback-form-description">
                    Your thoughts and experiences matter to us
                </p>
            </div>

            <form wire:submit="submit">
                @csrf
                <div class="apple-form-group">
                    <label for="name" class="apple-form-label">Name:</label>
                    <input 
                        type="text" 
                        class="apple-input" 
                        @if (auth()->check()) readonly @endif 
                        id="name"
                        placeholder="Enter your full name" 
                        wire:model.live.debounce.200ms="name"
                    >
                    @error('name')
                    <div class="apple-error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="apple-form-group">
                    <label for="email" class="apple-form-label">Email Address:</label>
                    <input 
                        type="email" 
                        class="apple-input" 
                        @if (auth()->check()) readonly @endif
                        id="email"
                        placeholder="Enter your email address" 
                        wire:model.live.debounce.200ms="email"
                    >
                    @error('email')
                    <div class="apple-error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="apple-form-group">
                    <label for="message" class="apple-form-label">Message:</label>
                    <textarea 
                        class="apple-textarea" 
                        id="message" 
                        placeholder="Share your feedback, suggestions, or testimony with us..."
                        wire:model.live.debounce.200ms="message"
                    ></textarea>
                    @error('message')
                    <div class="apple-error-message">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="apple-submit-btn">
                    <span wire:target="submit" wire:loading.remove>
                        <i class="fa-solid fa-paper-plane"></i> Submit Feedback
                    </span>
                    <span wire:target="submit" wire:loading>
                        <span class="apple-spinner"></span> Submitting...
                    </span>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', function() {
            Livewire.on('alert', function(event) {
                const { title, type, message } = event.alerts;

                Swal.fire({
                    title: title,
                    icon: type,
                    text: message,
                    confirmButtonText: 'Close',
                    confirmButtonColor: '#0071e3'
                });
            });
        });
    </script>
</div>
