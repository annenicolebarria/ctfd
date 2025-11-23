<div>
    <style>
        /* Apple Testimonials Page Styles */
        .apple-testimonials-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", sans-serif;
        }

        .apple-testimonials-hero {
            text-align: center;
            margin-bottom: 4rem;
            padding: 4rem 0;
            background: linear-gradient(135deg, #f5f5f7 0%, #ffffff 100%);
            border-radius: 24px;
            border: 1px solid #e5e5e5;
            position: relative;
            overflow: hidden;
        }

        .apple-testimonials-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/images/smile.png') center/cover;
            opacity: 0.05;
            z-index: 0;
        }

        .apple-testimonials-hero>* {
            position: relative;
            z-index: 1;
        }

        .apple-testimonials-icon {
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
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .apple-testimonials-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .apple-testimonials-subtitle {
            font-size: 1.2rem;
            color: #86868b;
            line-height: 1.5;
            max-width: 600px;
            margin: 0 auto;
            font-weight: 400;
        }

        .apple-testimonials-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .apple-stat {
            text-align: center;
        }

        .apple-stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #0071e3;
            display: block;
        }

        .apple-stat-label {
            font-size: 0.9rem;
            color: #86868b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 500;
        }

        .apple-testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
        }

        .apple-testimonial-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            padding: 0;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            opacity: 0;
            transform: translateY(30px);
            overflow: hidden;
        }

        .apple-testimonial-card.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .apple-testimonial-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.15);
        }

        .apple-testimonial-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 20px 20px 0 0;
        }

        .apple-testimonial-content {
            padding: 2rem;
        }

        .apple-testimonial-quote {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #1d1d1f;
            margin-bottom: 1.5rem;
            font-style: italic;
            position: relative;
            padding-left: 1.5rem;
        }

        .apple-testimonial-quote::before {
            content: '"';
            font-size: 4rem;
            color: #0071e3;
            position: absolute;
            top: -0.5rem;
            left: -0.2rem;
            font-family: Georgia, serif;
            opacity: 0.4;
            line-height: 1;
        }

        .apple-testimonial-quote::after {
            content: '"';
            font-size: 4rem;
            color: #0071e3;
            position: absolute;
            bottom: -2rem;
            right: 0.5rem;
            font-family: Georgia, serif;
            opacity: 0.4;
            line-height: 1;
        }

        .apple-testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e5e5e5;
        }

        .apple-testimonial-avatar {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #0071e3, #00a8ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .apple-testimonial-info {
            flex: 1;
        }

        .apple-testimonial-name {
            font-size: 1rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.2rem;
        }

        .apple-testimonial-date {
            font-size: 0.9rem;
            color: #86868b;
        }

        .apple-testimonial-rating {
            display: flex;
            gap: 0.2rem;
            margin-top: 0.5rem;
        }

        .apple-testimonial-star {
            color: #ffb800;
            font-size: 1rem;
        }

        .apple-no-testimonials {
            text-align: center;
            padding: 4rem 2rem;
            color: #86868b;
        }

        .apple-no-testimonials-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .apple-no-testimonials-text {
            font-size: 1.2rem;
            font-weight: 500;
        }

        /* Animation classes */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        .stagger-1 {
            animation-delay: 0.1s;
        }

        .stagger-2 {
            animation-delay: 0.2s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .apple-testimonials-container {
                padding: 1rem;
            }

            .apple-testimonials-hero {
                padding: 3rem 1rem;
                margin-bottom: 3rem;
            }

            .apple-testimonials-title {
                font-size: 2rem;
            }

            .apple-testimonials-subtitle {
                font-size: 1.1rem;
            }

            .apple-testimonials-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .apple-testimonial-content {
                padding: 1.5rem;
            }

            .apple-testimonials-icon {
                width: 3.5rem;
                height: 3.5rem;
                font-size: 1.6rem;
            }

            .apple-testimonials-stats {
                gap: 2rem;
            }
        }
    </style>

    <div class="apple-testimonials-container">
        <!-- Hero Section -->
        <div class="apple-testimonials-hero fade-in" data-animate>
            <div class="apple-testimonials-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <h1 class="apple-testimonials-title">TESTIMONIALS</h1>
            <p class="apple-testimonials-subtitle">
                Hear what our valued customers have to say about their experience with Natura System.
                Your feedback helps us continue to deliver excellence in dental care.
            </p>
            <div class="apple-testimonials-stats">
                <div class="apple-stat">
                    <span class="apple-stat-number">{{ $testimonials->count() }}+</span>
                    <span class="apple-stat-label">Happy Customers</span>
                </div>
                <div class="apple-stat">
                    <span class="apple-stat-number">130+</span>
                    <span class="apple-stat-label">Years of Excellence</span>
                </div>
                <div class="apple-stat">
                    <span class="apple-stat-number">100%</span>
                    <span class="apple-stat-label">Satisfaction Rate</span>
                </div>
            </div>
        </div>

        <!-- Testimonials Grid -->
        @if($testimonials->count() > 0)
            <div class="apple-testimonials-grid">
                @foreach($testimonials as $index => $testimonial)
                    @php
                        // Assign specific images based on testimonial content
                        $testimonialImages = [
                            'Dr. Maria Santos' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=200&fit=crop&crop=center', // Dental clinic
                            'Dr. James Rodriguez' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=200&fit=crop&crop=center', // Prosthodontist work
                            'Dr. Sarah Chen' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=400&h=200&fit=crop&crop=center', // Modern dental lab
                            'Dr. Michael Thompson' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?w=400&h=200&fit=crop&crop=center', // Dental technology
                            'Dr. Lisa Fernandez' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?w=400&h=200&fit=crop&crop=center', // Premium dental practice
                            'Dr. Robert Kim' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?w=400&h=200&fit=crop&crop=center', // Advanced dental equipment
                            'Dr. Angela Martinez' => 'https://images.unsplash.com/photo-1579952363873-27d3bfad9c0d?w=400&h=200&fit=crop&crop=center', // CAD-CAM technology
                            'Dr. David Wilson' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=400&h=200&fit=crop&crop=center', // Elite dental practice
                            'Dr. Carmen Reyes' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=400&h=200&fit=crop&crop=center', // Dental studio
                            'Dr. Thomas Anderson' => 'https://images.unsplash.com/photo-1612277795421-9bc7706a4a34?w=400&h=200&fit=crop&crop=center', // Prosthetics dental
                            'Dr. Jennifer Lopez' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=400&h=200&fit=crop&crop=center', // Cosmetic dentistry
                            'Dr. Mark Johnson' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?w=400&h=200&fit=crop&crop=center', // Dental innovations
                        ];

                        $testimonialImage = $testimonialImages[$testimonial->name] ?? 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=200&fit=crop&crop=center';
                        $showImage = $index % 2 === 0; // Show image every other testimonial
                    @endphp
                    <div class="apple-testimonial-card" data-testimonial style="animation-delay: {{ ($index * 0.1) + 0.2 }}s;">
                        @if($showImage)
                            <img src="{{ $testimonialImage }}" alt="Dental Professional - {{ $testimonial->name }}"
                                class="apple-testimonial-image">
                        @endif
                        <div class="apple-testimonial-content">
                            <div class="apple-testimonial-quote">
                                {{ $testimonial->message }}
                            </div>
                            <div class="apple-testimonial-author">
                                <div class="apple-testimonial-avatar">
                                    {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                                </div>

                                <div class="apple-testimonial-info">
                                    {{-- Name --}}
                                    <div class="apple-testimonial-name">
                                        @if ($testimonial->hide_name)
                                            <span class="text-muted"><i class="fas fa-eye-slash"></i> Hidden</span>
                                        @else
                                            {{ $testimonial->name }}
                                        @endif
                                    </div>

                                    {{-- Email --}}
                                    <div class="apple-testimonial-email">
                                        @if ($testimonial->hide_email)
                                            <span class="text-muted"><i class="fas fa-eye-slash"></i> Hidden</span>
                                        @else
                                            {{ $testimonial->email }}
                                        @endif
                                    </div>

                                    {{-- Date --}}
                                    <div class="apple-testimonial-date">
                                        {{ $testimonial->created_at->format('F j, Y') }}
                                    </div>

                                    {{-- Rating --}}
                                    <div class="apple-testimonial-rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star apple-testimonial-star"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="apple-no-testimonials fade-in stagger-2" data-animate>
                <div class="apple-no-testimonials-icon">
                    <i class="fa-regular fa-comment-dots"></i>
                </div>
                <div class="apple-no-testimonials-text">
                    No testimonials available yet. Be the first to share your experience!
                </div>
            </div>
        @endif
    </div>

    <script>
        function initializeAnimations() {
            // Intersection Observer for scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const element = entry.target;

                        if (element.classList.contains('fade-in')) {
                            element.style.animation = element.style.animation || 'fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
                        }

                        observer.unobserve(element);
                    }
                });
            }, observerOptions);

            // Testimonial cards animation observer
            const testimonialObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('animate');
                        }, index * 100); // Stagger testimonial animations
                        testimonialObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            // Observe all elements with data-animate attribute
            document.querySelectorAll('[data-animate]').forEach(el => {
                observer.observe(el);
            });

            // Observe testimonial cards
            document.querySelectorAll('[data-testimonial]').forEach(el => {
                testimonialObserver.observe(el);
            });

            // Add smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';
        }

        // Initialize on DOMContentLoaded
        document.addEventListener('DOMContentLoaded', initializeAnimations);

        // Re-initialize on Livewire navigation
        document.addEventListener('livewire:navigated', initializeAnimations);

        // Also initialize immediately if DOM is already loaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeAnimations);
        } else {
            initializeAnimations();
        }
    </script>
</div>