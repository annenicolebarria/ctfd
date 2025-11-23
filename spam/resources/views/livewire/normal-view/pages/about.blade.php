<div class="about-section">
    <style>
        body, .about-section {
            background: #f5f6fa !important;
        }
        .about-section {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            color: #23272e !important;
            font-size: 17px !important;
            line-height: 1.47 !important;
            padding-bottom: 40px;
        }
        .about-section h2, .about-section h3, .about-section h4, .about-section strong {
            color: #23272e;
            font-family: inherit;
        }
        .about-section h2.socia-section-title {
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 2rem;
        }
        .about-section ul {
            padding-left: 0;
            margin: 0 auto;
            max-width: 1100px;
            width: 100%;
        }
        .about-section li {
            margin-bottom: 40px;
            font-size: 17px;
            color: #23272e;
            width: 100%;
            list-style: none;
        }
        .socia-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 32px rgba(0,0,0,0.08);
            padding: 32px 36px;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 40px;
            width: 100%;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .socia-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 48px rgba(0,0,0,0.15);
        }
        .socia-card.reverse {
            flex-direction: row-reverse;
        }
        .about-img {
            width: 340px;
            height: 220px;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            flex-shrink: 0;
            object-fit: cover;
            background: #fff;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .socia-card:hover .about-img {
            transform: scale(1.05);
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }
        .about-content-text {
            flex: 1 1 0%;
            font-size: 1.15rem;
        }
        .about-section .text-center.mb-4 {
            margin-bottom: 2.5rem !important;
        }
        .about-section .text-muted {
            color: #6e6e73 !important;
        }
        
        /* Apple-style Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .slide-in-left {
            opacity: 0;
            transform: translateX(-50px);
            animation: slideInLeft 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .slide-in-right {
            opacity: 0;
            transform: translateX(50px);
            animation: slideInRight 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            animation: scaleIn 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
        .stagger-5 { animation-delay: 0.5s; }
        .stagger-6 { animation-delay: 0.6s; }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes scaleIn {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .hero-image {
            animation: pulse 3s ease-in-out infinite;
        }
        
        @media (max-width: 1100px) {
            .about-section ul {
                max-width: 100%;
            }
            .socia-card {
                padding: 24px 10px;
            }
        }
        @media (max-width: 900px) {
            .socia-card, .socia-card.reverse {
                flex-direction: column !important;
                align-items: flex-start !important;
                padding: 18px 4px;
            }
            .about-img {
                margin-bottom: 16px;
                width: 100%;
                height: auto;
                max-width: 100%;
            }
        }
        
        .modern-timeline {
            position: relative;
            max-width: 900px;
            margin: 0 auto 40px auto;
            padding: 40px 0 20px 0;
        }
        .modern-timeline:before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, #0071e3, #00a8ff);
            border-radius: 2px;
            animation: drawLine 2s ease-out forwards;
        }
        
        @keyframes drawLine {
            from { height: 0; }
            to { height: 100%; }
        }
        
        .timeline-event {
            position: relative;
            width: 50%;
            padding: 20px 40px;
            box-sizing: border-box;
            opacity: 0;
            transform: translateY(30px);
        }
        
        .timeline-event.animate {
            animation: timelineSlideIn 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        @keyframes timelineSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .timeline-event.left {
            left: 0;
            text-align: right;
        }
        .timeline-event.right {
            left: 50%;
            text-align: left;
        }
        .timeline-event .timeline-content {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 18px 28px;
            position: relative;
            display: inline-block;
            min-width: 220px;
            max-width: 350px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .timeline-event .timeline-content:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }
        
        .timeline-event.left .timeline-content {
            margin-right: 0;
        }
        .timeline-event.right .timeline-content {
            margin-left: 0;
        }
        .timeline-event h4 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #0071e3;
            font-weight: 700;
            font-size: 1.2rem;
        }
        .timeline-event:after {
            content: '';
            position: absolute;
            top: 32px;
            width: 24px;
            height: 24px;
            background: #fff;
            border: 4px solid #0071e3;
            border-radius: 50%;
            z-index: 1;
            transition: all 0.3s ease;
        }
        
        .timeline-event.animate:after {
            animation: pulseCircle 0.6s ease-out;
        }
        
        @keyframes pulseCircle {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .timeline-event.left:after {
            right: -12px;
        }
        .timeline-event.right:after {
            left: -12px;
        }
        @media (max-width: 900px) {
            .modern-timeline:before {
                left: 20px;
                transform: none;
            }
            .timeline-event {
                width: 100%;
                padding-left: 60px;
                padding-right: 20px;
                text-align: left !important;
            }
            .timeline-event.left, .timeline-event.right {
                left: 0;
            }
            .timeline-event.left .timeline-content, .timeline-event.right .timeline-content {
                margin: 0;
            }
            .timeline-event:after {
                left: 0;
            }
        }

        .testimonial-card .card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .testimonial-card .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .testimonial-text {
            font-size: 1rem;
            line-height: 1.6;
            color: #4a4a4a;
        }

        .testimonial-author {
            border-top: 1px solid #eee;
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .testimonial-author h5 {
            color: #23272e;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .col-md-6 {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
        }
    </style>
    
    <h2 class="text-center mb-4 socia-section-title fade-in" data-animate>About Natura</h2>
    <div class="text-center mb-4 fade-in stagger-1" data-animate>
        <img src="/images/history.jpg" alt="Historic Factory Workroom" class="hero-image" style="max-width: 100%; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.10);">
        <div class="text-muted mt-2" style="font-size: 0.95rem;">Historic photo: Early days of factory production</div>
    </div>
    <div class="d-flex justify-content-center align-items-center mb-4" style="gap: 32px; flex-wrap: wrap;">
      
    </div>
    <ul class="list-unstyled mb-5">
        <li class="mb-3 about-content-text fade-in stagger-2" data-animate style="text-align: center;">
            <strong>Over a Century of Dental Innovation.</strong> Since 1890, Natura System has been at the forefront of dental technology. Founded by Dr. Josef Hoddes in Bad Nauheim, Germany, our journey began with the creation of high-quality porcelain teeth. Our commitment to excellence has only grown stronger over the decades.
        </li>
        <li class="slide-in-left stagger-3" data-animate>
            <div class="socia-card">
                <img src="/images/scientist.jpg" alt="Historic Scientist" class="about-img">
                <div class="about-content-text">
                    <strong>Nature is Our Guide:</strong>
                    Inspired by the beauty and function of nature, we design dental products that blend aesthetics, durability, and comfort. Our motto, "Nature is our guide," drives every innovation and every product we create.
                </div>
            </div>
        </li>
        <li class="slide-in-right stagger-4" data-animate>
            <div class="socia-card reverse">
                <img src="/images/vacuum.jpg" alt="Vacuum-fired Porcelain Teeth" class="about-img">
                <div class="about-content-text">
                    <strong>Pioneers in Dental Materials:</strong>
                    From the first vacuum-fired porcelain teeth to the development of advanced acrylics and cross-linked artificial teeth, Natura System has consistently set new standards in dental materials and technology.
                </div>
            </div>
        </li>
        <li class="slide-in-left stagger-5" data-animate>
            <div class="socia-card">
                <img src="/images/people.webp" alt="Global Customers" class="about-img">
                <div class="about-content-text">
                    <strong>Global Reach, Local Care:</strong>
                    With a presence in Germany and the Philippines, we serve thousands of satisfied customers worldwide. Our products are trusted by dental professionals for their proven quality and reliability.
                </div>
            </div>
        </li>
        <li class="slide-in-right stagger-6" data-animate>
            <div class="socia-card reverse">
                <img src="/images/univ.jpg" alt="University Collaboration" class="about-img">
                <div class="about-content-text">
                    <strong>Driven by Research & Collaboration:</strong>
                    We partner with leading universities and dental experts to develop multifunctional solutions like the Luxopal CLH and Orbital series, ensuring our customers always benefit from the latest advancements.
                </div>
            </div>
        </li>
        <li class="slide-in-left" data-animate style="animation-delay: 0.7s;">
            <div class="socia-card">
                <img src="/images/photo.jpg" alt="Committed to the Future" class="about-img">
                <div class="about-content-text">
                    <strong>Committed to the Future:</strong>
                    As we celebrate over 100 years of innovation, we remain dedicated to shaping the future of dental care—combining tradition, technology, and a passion for healthy, beautiful smiles.
                </div>
            </div>
        </li>
    </ul>
    <div class="text-center fade-in" data-animate style="color: #6e6e73; font-size: 1rem; animation-delay: 0.8s;">
        <em>IN A TIME OF UNCERTAINTY WE OFFER QUALITY AND RELIABILITY THAT EXCEED NORMAL STANDARDS</em>
    </div>

    <div class="container-fluid mt-5">
        <div class="row">
            <!-- About Us Section -->
            <div class="col-md-12 pe-md-4" style="margin: 0 auto; float: none;">
                <h3 class="text-center mt-5 mb-4 fade-in" data-animate>Our Journey: A Timeline of Innovation</h3>
                <div class="modern-timeline" style="margin: 0 auto;">
                    <div class="timeline-event left" data-timeline>
                        <div class="timeline-content">
                            <h4>1890</h4>
                            <p>Dr. Josef Hoddes earns his Doctorate in Dental Sciences, laying the foundation for Natura System.</p>
                        </div>
                    </div>
                    <div class="timeline-event right" data-timeline>
                        <div class="timeline-content">
                            <h4>1895</h4>
                            <p>First dental office in Bad Nauheim, Germany.</p>
                        </div>
                    </div>
                    <div class="timeline-event left" data-timeline>
                        <div class="timeline-content">
                            <h4>1899-1901</h4>
                            <p>Development of anterior and posterior porcelain teeth. The NATURA™ brand is born.</p>
                        </div>
                    </div>
                    <div class="timeline-event right" data-timeline>
                        <div class="timeline-content">
                            <h4>1911</h4>
                            <p>Registration of Zahnfabrik Bad Nauheim and the Natura trademark.</p>
                        </div>
                    </div>
                    <div class="timeline-event left" data-timeline>
                        <div class="timeline-content">
                            <h4>1928</h4>
                            <p>First vacuum-fired porcelain tooth, a leap in dental technology.</p>
                        </div>
                    </div>
                    <div class="timeline-event right" data-timeline>
                        <div class="timeline-content">
                            <h4>1932-1936</h4>
                            <p>Introduction of acrylic teeth and the first cross-linked artificial teeth.</p>
                        </div>
                    </div>
                    <div class="timeline-event left" data-timeline>
                        <div class="timeline-content">
                            <h4>1940s</h4>
                            <p>Launch of nature-like fluorescent acrylic and porcelain teeth.</p>
                        </div>
                    </div>
                    <div class="timeline-event right" data-timeline>
                        <div class="timeline-content">
                            <h4>1956</h4>
                            <p>First cross-linked artificial teeth made of acrylic.</p>
                        </div>
                    </div>
                    <div class="timeline-event left" data-timeline>
                        <div class="timeline-content">
                            <h4>1964</h4>
                            <p>Standardization of the Nauheim System for acrylic and porcelain teeth.</p>
                        </div>
                    </div>
                    <div class="timeline-event right" data-timeline>
                        <div class="timeline-content">
                            <h4>1983</h4>
                            <p>Expansion to the Philippines: Zahnfabrik (Phils.) Inc. opens in Manila.</p>
                        </div>
                    </div>
                    <div class="timeline-event left" data-timeline>
                        <div class="timeline-content">
                            <h4>1994</h4>
                            <p>Introduction of CAD-CAM engraving technology.</p>
                        </div>
                    </div>
                    <div class="timeline-event right" data-timeline>
                        <div class="timeline-content">
                            <h4>2004</h4>
                            <p>Launch of the new Natura System for the Philippines.</p>
                        </div>
                    </div>
                    <div class="timeline-event left" data-timeline>
                        <div class="timeline-content">
                            <h4>2010-2013</h4>
                            <p>Release of abrasion-resistant Luxopal CLH and multifunctional Orbital series.</p>
                        </div>
                    </div>
                    <div class="timeline-event right" data-timeline>
                        <div class="timeline-content">
                            <h4>Today</h4>
                            <p>Natura System continues to innovate, combining tradition, research, and a passion for dental excellence.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                        
                        // Add animation classes based on element's existing classes
                        if (element.classList.contains('fade-in')) {
                            element.style.animation = element.style.animation || 'fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
                        } else if (element.classList.contains('slide-in-left')) {
                            element.style.animation = 'slideInLeft 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
                        } else if (element.classList.contains('slide-in-right')) {
                            element.style.animation = 'slideInRight 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
                        } else if (element.classList.contains('scale-in')) {
                            element.style.animation = 'scaleIn 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
                        }
                        
                        observer.unobserve(element);
                    }
                });
            }, observerOptions);

            // Timeline animation observer
            const timelineObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('animate');
                        }, index * 200); // Stagger timeline animations
                        timelineObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            // Observe all elements with data-animate attribute
            document.querySelectorAll('[data-animate]').forEach(el => {
                observer.observe(el);
            });

            // Observe timeline events
            document.querySelectorAll('[data-timeline]').forEach(el => {
                timelineObserver.observe(el);
            });

            // Add smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';

            // Add parallax effect to hero image
            const handleScroll = () => {
                const scrolled = window.pageYOffset;
                const heroImage = document.querySelector('.hero-image');
                if (heroImage) {
                    const rate = scrolled * -0.5;
                    heroImage.style.transform = `translateY(${rate}px)`;
                }
            };

            // Remove existing scroll listener and add new one
            window.removeEventListener('scroll', handleScroll);
            window.addEventListener('scroll', handleScroll);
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
