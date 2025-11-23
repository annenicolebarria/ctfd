<div>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.95);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        @keyframes glow {
            0% {
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            }

            50% {
                box-shadow: 0 8px 32px rgba(0, 113, 227, 0.15);
            }

            100% {
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            }
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .parallax {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        html,
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            background: #fff !important;
            color: #1d1d1f !important;
            font-size: 17px !important;
            line-height: 1.47 !important;
            margin: 0;
            padding: 0;
        }

        .apple-section {
            max-width: 100%;
            width: 100%;
            margin: 0 auto;
            padding: clamp(8px, 4vw, 32px);
            overflow: hidden;
        }

        .apple-hero,
        .apple-feature-row,
        .apple-section-title,
        .apple-features,
        .apple-footer {
            max-width: 100%;
            width: 100%;
            margin-left: 0;
            margin-right: 0;
            padding-left: clamp(8px, 4vw, 32px);
            padding-right: clamp(8px, 4vw, 32px);
        }

        .apple-hero {
            text-align: center;
            padding: clamp(40px, 10vw, 120px) clamp(8px, 4vw, 32px);
            position: relative;
            background: #fff;
            overflow: hidden;
            max-width: 100%;
            width: 100%;
            margin: 0 auto;
        }

        .apple-hero-text {
            max-width: 600px;
            margin: 0 auto 60px;
            animation: fadeIn 1s ease-out;
        }

        .apple-hero h1 {
            font-size: 56px;
            font-weight: 700;
            margin: 0 0 18px 0;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .apple-hero p {
            font-size: 24px;
            color: #6e6e73;
            margin-bottom: 32px;
            line-height: 1.4;
        }

        .apple-hero-img {
            margin: 0 auto;
            max-width: 1000px;
            animation: scaleIn 1.2s ease-out;
            transition: transform 0.5s ease;
        }

        .apple-hero-img:hover {
            transform: scale(1.02);
        }

        .apple-hero-img img {
            width: 100%;
            max-width: 100%;
            border-radius: 20px;
            height: auto;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            animation: glow 3s infinite;
        }

        .apple-hero-img img:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        .apple-section-title {
            font-size: 48px;
            font-weight: 700;
            margin: 80px 0 40px;
            text-align: center;
            letter-spacing: -0.02em;
            animation: fadeIn 1s ease-out;
        }

        .apple-feature-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 80px 24px;
            max-width: 1200px;
            margin: 0 auto;
            gap: 60px;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Fallback: Show content after 2 seconds if JavaScript fails */
        .apple-feature-row {
            animation: fallbackShow 0.1s ease-in-out 2s forwards;
        }

        @keyframes fallbackShow {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .apple-feature-row.visible {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }

        .apple-feature-row.reverse {
            flex-direction: row-reverse;
        }

        .apple-feature-img {
            flex: 1;
            transition: transform 0.5s ease;
        }

        .apple-feature-img:hover {
            transform: scale(1.05);
        }

        .apple-feature-img img {
            width: 100%;
            max-width: 100%;
            border-radius: 20px;
            height: auto;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .apple-feature-img img:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        .apple-feature-text {
            flex: 1;
            padding: 0 20px;
            opacity: 0;
            transform: translateX(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fallbackShowText 0.1s ease-in-out 2.2s forwards;
        }

        @keyframes fallbackShowText {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .apple-feature-text.visible {
            opacity: 1 !important;
            transform: translateX(0) !important;
        }

        .apple-feature-text h2 {
            font-size: 40px;
            font-weight: 700;
            margin: 0 0 16px;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .apple-feature-text p {
            font-size: 21px;
            color: #6e6e73;
            line-height: 1.4;
        }

        .apple-btn {
            background: #0071e3;
            color: #fff;
            padding: 18px 35px;
            border-radius: 980px;
            font-size: 17px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .apple-btn:hover {
            background: #0077ed;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(0, 113, 227, 0.2);
        }

        .apple-btn:active {
            transform: scale(0.98);
        }

        .apple-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 60px 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .apple-feature {
            text-align: center;
            padding: 40px 20px;
            transition: all 0.3s ease;
            border-radius: 20px;
        }

        .apple-feature:hover {
            transform: translateY(-5px);
            background: rgba(0, 0, 0, 0.02);
        }

        .apple-feature-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
            transition: color 0.3s ease;
        }

        .apple-feature:hover .apple-feature-title {
            color: #0071e3;
        }

        .apple-feature-desc {
            color: #6e6e73;
            font-size: 17px;
            line-height: 1.4;
        }

        .apple-footer {
            background: #f5f5f7;
            padding: 60px 24px;
            text-align: center;
            margin-top: 80px;
        }

        @media (max-width: 900px) {

            .apple-section,
            .apple-hero,
            .apple-feature-row,
            .apple-section-title,
            .apple-features,
            .apple-footer {
                max-width: 100vw;
                width: 100vw;
                padding-left: 8px;
                padding-right: 8px;
            }

            .apple-hero h1 {
                font-size: 40px;
            }

            .apple-hero p {
                font-size: 21px;
            }

            .apple-feature-row {
                flex-direction: column;
                padding: 40px 24px;
            }

            .apple-feature-row.reverse {
                flex-direction: column;
            }

            .apple-feature-text h2 {
                font-size: 32px;
            }

            .apple-feature-text p {
                font-size: 19px;
            }
        }
    </style>

    <div class="apple-section">
        <div class="apple-hero">
            <div class="apple-hero-text">
                <h1>NATURA</h1>
                <p>Your Trusted Partner in Dental Excellence</p>
                <a href="/products" class="apple-btn">Shop Now</a>
            </div>
            <div class="apple-hero-img">
                <img src="/images/smile.png" alt="Smiling Woman Teeth"
                    style="width: 100%; height: auto; border-radius: 20px; box-shadow: 0 8px 32px rgba(0,0,0,0.08); animation: glow 3s infinite;">
            </div>
        </div>

        <div class="apple-section-title">WORLD CLASS PRODUCTS</div>

        <div class="apple-feature-row">
            <div class="apple-feature-img">
                <img src="https://aaoinfo.org/wp-content/uploads/2018/02/Are_My_Teeth_Supposed_to_Touch_Image.jpeg"
                    alt="Smiling Woman Closeup">
            </div>
            <div class="apple-feature-text">
                <h2>Century of Trusted Expertise</h2>
                <p>With more than 100 years in the dental industry, our company has built a legacy of excellence and
                    trust.
                    Our longstanding presence reflects our unwavering commitment to providing dental professionals with
                    reliable and effective products.
                    This extensive experience ensures that we understand the evolving needs of dental practices and are
                    equipped to meet them with precision.</p>
            </div>
        </div>

        <div class="apple-feature-row reverse">
            <div class="apple-feature-img">
                <img src="https://evansondds.com/wp-content/uploads/NaturalTeeth2.jpg"
                    alt="Smiling Woman with White Teeth">
            </div>
            <div class="apple-feature-text">
                <h2>Commitment to Superior Quality</h2>
                <p>At Natura, we are dedicated to delivering products that meet the highest standards of quality.
                    Our commitment to excellence is reflected in every detail, from the selection of materials to the
                    rigorous testing of our products. We believe that superior quality is not just a promise—it is a
                    standard that we uphold with every product we create.</p>
            </div>
        </div>

        <div class="apple-feature-row">
            <div class="apple-feature-img">
                <img src="https://irp-cdn.multiscreensite.com/74e995b78a304d649882de9214472f43/dms3rep/multi/blog11-19-19.png"
                    alt="Smiling Man Teeth">
            </div>
            <div class="apple-feature-text">
                <h2>Exceptional Customer Support</h2>
                <p>At Natura, we are committed to providing exceptional customer support.
                    Our dedicated team is here to assist you with any questions or concerns you may have.
                    We believe in building long-lasting relationships with our customers and are dedicated to
                    ensuring that you have a seamless shopping experience.</p>
            </div>
        </div>

        <div class="apple-section-title">Why Choose Natura System?</div>
        <div class="apple-features">
            <div class="apple-feature">
                <div class="apple-feature-title">
                    <i class="fa-solid fa-tooth" style="color:#23272e; font-size:2rem; margin-bottom:8px;"></i><br>
                    Smart Dental Design
                </div>
                <div class="apple-feature-desc">Innovative solutions for modern dental practices and patient care.</div>
            </div>
            <div class="apple-feature">
                <div class="apple-feature-title">
                    <i class="fa-solid fa-cube" style="color:#23272e; font-size:2rem; margin-bottom:8px;"></i><br>
                    Built to Last
                </div>
                <div class="apple-feature-desc">Premium materials and German engineering for long-term reliability.
                </div>
            </div>
            <div class="apple-feature">
                <div class="apple-feature-title">
                    <i class="fa-solid fa-layer-group"
                        style="color:#23272e; font-size:2rem; margin-bottom:8px;"></i><br>
                    Space Optimized
                </div>
                <div class="apple-feature-desc">Efficient products for clinics and labs of all sizes.</div>
            </div>
            <div class="apple-feature">
                <div class="apple-feature-title">
                    <i class="fa-solid fa-truck-fast" style="color:#23272e; font-size:2rem; margin-bottom:8px;"></i><br>
                    Easy Ordering
                </div>
                <div class="apple-feature-desc">Fast delivery, simple process, and hassle-free returns.</div>
            </div>
            <div class="apple-feature">
                <div class="apple-feature-title">
                    <i class="fa-solid fa-leaf" style="color:#23272e; font-size:2rem; margin-bottom:8px;"></i><br>
                    Eco Friendly
                </div>
                <div class="apple-feature-desc">Sustainably sourced, environmentally conscious dental solutions.</div>
            </div>
            <div class="apple-feature">
                <div class="apple-feature-title">
                    <i class="fa-solid fa-user-doctor"
                        style="color:#23272e; font-size:2rem; margin-bottom:8px;"></i><br>
                    Expert Support
                </div>
                <div class="apple-feature-desc">Responsive assistance from dental professionals and product experts.
                </div>
            </div>
        </div>

        <footer class="apple-footer">
            <div>Join our newsletter for exclusive deals!</div>
            <form style="margin: 24px 0;">
                <input type="email" placeholder="Your email address"
                    style="padding:12px 20px; border-radius:980px; border:1px solid #ccc; font-size:17px; margin-right:12px;">
                <button class="apple-btn">Subscribe</button>
            </form>
            <div style="margin-top: 24px; color: #86868b;">
                &copy; 2024 Natura &nbsp; | &nbsp; <a href="#" style="color: #06c;">Privacy Policy</a> &nbsp; | &nbsp;
                <a href="#" style="color: #06c;">Terms & Conditions</a>
            </div>
        </footer>

        <script>
            function initializeAnimations() {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        }
                    });
                }, {
                    threshold: 0.1
                });

                // Clear any existing observers
                document.querySelectorAll('.apple-feature-row, .apple-feature-text, .apple-feature').forEach((el) => {
                    observer.observe(el);
                });

                // Parallax effect for hero image
                const handleScroll = () => {
                    const scrolled = window.pageYOffset;
                    const heroImg = document.querySelector('.apple-hero-img');
                    if (heroImg) {
                        heroImg.style.transform = `translateY(${scrolled * 0.1}px)`;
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