<div>
    <style>
        /* Apple Website Terms Design */
        .apple-terms-page {
            background: #ffffff;
            font-family: "SF Pro Display", -apple-system, BlinkMacSystemFont, "Helvetica Neue", sans-serif;
            color: #1d1d1f;
            line-height: 1.47059;
            font-weight: 400;
            letter-spacing: -0.022em;
        }
        
        .apple-terms-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid #d2d2d7;
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 0;
        }
        
        .apple-terms-nav-content {
            max-width: 980px;
            margin: 0 auto;
            padding: 0 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 52px;
        }
        
        .apple-terms-breadcrumb {
            font-size: 12px;
            color: #86868b;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .apple-terms-breadcrumb:hover {
            color: #0066cc;
            text-decoration: none;
        }
        
        .apple-terms-container {
            max-width: 980px;
            margin: 0 auto;
            padding: 0 22px;
        }
        
        .apple-terms-hero {
            padding: 52px 0 28px 0;
            text-align: left;
        }
        
        .apple-terms-hero-title {
            font-size: 48px;
            line-height: 1.08349;
            font-weight: 600;
            letter-spacing: -0.003em;
            color: #1d1d1f;
            margin: 0 0 4px 0;
        }
        
        .apple-terms-hero-subtitle {
            font-size: 21px;
            line-height: 1.381;
            font-weight: 400;
            letter-spacing: 0.011em;
            color: #86868b;
            margin: 0;
        }
        
        .apple-terms-content {
            padding-bottom: 100px;
        }
        
        .apple-terms-section {
            margin-bottom: 40px;
        }
        
        .apple-terms-section-title {
            font-size: 24px;
            line-height: 1.16667;
            font-weight: 600;
            letter-spacing: 0.009em;
            color: #1d1d1f;
            margin: 40px 0 16px 0;
        }
        
        .apple-terms-subsection-title {
            font-size: 19px;
            line-height: 1.21053;
            font-weight: 600;
            letter-spacing: 0.012em;
            color: #1d1d1f;
            margin: 32px 0 12px 0;
        }
        
        .apple-terms-text {
            font-size: 17px;
            line-height: 1.47059;
            font-weight: 400;
            letter-spacing: -0.022em;
            color: #1d1d1f;
            margin: 0 0 16px 0;
        }
        
        .apple-terms-list {
            margin: 16px 0;
            padding: 0;
            list-style: none;
        }
        
        .apple-terms-list li {
            font-size: 17px;
            line-height: 1.47059;
            font-weight: 400;
            letter-spacing: -0.022em;
            color: #1d1d1f;
            margin: 8px 0;
            padding-left: 20px;
            position: relative;
        }
        
        .apple-terms-list li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #86868b;
        }
        
        .apple-terms-highlight {
            font-weight: 600;
            color: #1d1d1f;
        }
        
        .apple-terms-callout {
            background: #f5f5f7;
            border-radius: 18px;
            padding: 24px;
            margin: 24px 0;
        }
        
        .apple-terms-callout-title {
            font-size: 19px;
            line-height: 1.21053;
            font-weight: 600;
            letter-spacing: 0.012em;
            color: #1d1d1f;
            margin: 0 0 8px 0;
        }
        
        .apple-terms-callout-text {
            font-size: 17px;
            line-height: 1.47059;
            font-weight: 400;
            letter-spacing: -0.022em;
            color: #1d1d1f;
            margin: 0;
        }
        
        .apple-terms-link {
            color: #0066cc;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .apple-terms-link:hover {
            color: #0066cc;
            text-decoration: underline;
        }
        
        .apple-terms-footer {
            border-top: 1px solid #d2d2d7;
            padding: 40px 0;
            text-align: center;
        }
        
        .apple-terms-footer-text {
            font-size: 12px;
            line-height: 1.33337;
            font-weight: 400;
            letter-spacing: -0.01em;
            color: #86868b;
            margin: 0 0 8px 0;
        }
        
        .apple-terms-back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #0071e3;
            color: #ffffff;
            border: none;
            border-radius: 980px;
            padding: 12px 24px;
            font-size: 17px;
            line-height: 1.23536;
            font-weight: 400;
            letter-spacing: -0.022em;
            text-decoration: none;
            transition: all 0.2s ease;
            margin: 24px 0;
        }
        
        .apple-terms-back-button:hover {
            background: #0077ed;
            color: #ffffff;
            text-decoration: none;
            transform: scale(1.02);
        }
        
        .apple-terms-date {
            font-size: 14px;
            line-height: 1.42859;
            font-weight: 400;
            letter-spacing: -0.016em;
            color: #86868b;
            text-align: right;
            margin: 40px 0 0 0;
        }
        
        /* Responsive Design */
        @media (max-width: 1068px) {
            .apple-terms-container {
                padding: 0 40px;
            }
            
            .apple-terms-nav-content {
                padding: 0 40px;
            }
        }
        
        @media (max-width: 734px) {
            .apple-terms-container {
                padding: 0 16px;
            }
            
            .apple-terms-nav-content {
                padding: 0 16px;
            }
            
            .apple-terms-hero {
                padding: 40px 0 24px 0;
            }
            
            .apple-terms-hero-title {
                font-size: 32px;
                line-height: 1.125;
                font-weight: 600;
                letter-spacing: 0.004em;
            }
            
            .apple-terms-hero-subtitle {
                font-size: 19px;
                line-height: 1.21053;
                font-weight: 400;
                letter-spacing: 0.012em;
            }
            
            .apple-terms-section-title {
                font-size: 21px;
                line-height: 1.19048;
                font-weight: 600;
                letter-spacing: 0.011em;
            }
            
            .apple-terms-subsection-title {
                font-size: 17px;
                line-height: 1.23536;
                font-weight: 600;
                letter-spacing: -0.022em;
            }
        }
    </style>

    <div class="apple-terms-page">
        <!-- Navigation -->
        <nav class="apple-terms-nav">
            <div class="apple-terms-nav-content">
                <a href="/" wire:navigate class="apple-terms-breadcrumb">Natura</a>
                <a href="/" wire:navigate class="apple-terms-breadcrumb">← Back to Home</a>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="apple-terms-container">
            <!-- Hero Section -->
            <div class="apple-terms-hero">
                <h1 class="apple-terms-hero-title">Legal</h1>
                <p class="apple-terms-hero-subtitle">Terms and Conditions</p>
            </div>

            <!-- Content -->
            <div class="apple-terms-content">
                <!-- Introduction -->
                <section class="apple-terms-section">
                    <p class="apple-terms-text">
                        Welcome to <span class="apple-terms-highlight">Natura Dental System</span>. These Terms and Conditions govern your use of our dental product ordering platform and services. By accessing or using our platform, you agree to be bound by these Terms.
                    </p>
                    <p class="apple-terms-text">
                        Natura specializes in providing high-quality dental products and services to dental professionals and clinics. Our platform facilitates the ordering, customization, and delivery of dental products throughout the Philippines.
                    </p>
                </section>

                <!-- Acceptance -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Acceptance of Terms</h2>
                    <p class="apple-terms-text">
                        By creating an account, placing orders, or using any part of our service, you acknowledge that you have read, understood, and agree to be bound by these Terms. If you do not agree to these Terms, please do not use our services.
                    </p>
                    
                    <div class="apple-terms-callout">
                        <h3 class="apple-terms-callout-title">Professional Use Only</h3>
                        <p class="apple-terms-callout-text">
                            Our services are intended for licensed dental professionals only. By using our platform, you confirm that you are a qualified dental professional or authorized representative of a dental practice.
                        </p>
                    </div>
                </section>

                <!-- User Accounts -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">User Accounts</h2>
                    
                    <h3 class="apple-terms-subsection-title">Account Registration</h3>
                    <p class="apple-terms-text">
                        To access our services, you must create an account by providing accurate and complete information. You are responsible for:
                    </p>
                    <ul class="apple-terms-list">
                        <li>Maintaining the confidentiality of your account credentials</li>
                        <li>All activities that occur under your account</li>
                        <li>Notifying us immediately of any unauthorized use</li>
                        <li>Providing accurate professional credentials and contact information</li>
                    </ul>

                    <h3 class="apple-terms-subsection-title">Account Verification</h3>
                    <p class="apple-terms-text">
                        We may require verification of your professional credentials before activating your account or processing orders. This may include verification of your dental license and practice information.
                    </p>
                </section>

                <!-- Products and Orders -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Products and Orders</h2>
                    
                    <h3 class="apple-terms-subsection-title">Product Information</h3>
                    <p class="apple-terms-text">
                        We strive to provide accurate product descriptions, specifications, and pricing. However, we reserve the right to modify product specifications, discontinue products, correct pricing errors, and update product availability in real-time.
                    </p>

                    <h3 class="apple-terms-subsection-title">Order Process</h3>
                    <p class="apple-terms-text">
                        When placing an order, you must provide accurate product specifications including tooth type, shade, jaw side, correct delivery address, valid payment information, and any special instructions or requirements.
                    </p>

                    <h3 class="apple-terms-subsection-title">Order Confirmation</h3>
                    <p class="apple-terms-text">
                        Orders are subject to acceptance by Natura. We reserve the right to refuse or cancel orders for any reason, including but not limited to product availability, pricing errors, or suspected fraudulent activity.
                    </p>
                </section>

                <!-- Pricing and Payment -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Pricing and Payment</h2>
                    
                    <p class="apple-terms-text">
                        All prices are displayed in Philippine Pesos (PHP) and are subject to change without notice. Prices include applicable taxes unless otherwise stated.
                    </p>

                    <h3 class="apple-terms-subsection-title">Payment Methods</h3>
                    <ul class="apple-terms-list">
                        <li>Cash on Delivery (COD)</li>
                        <li>Bank Transfer</li>
                        <li>Credit and Debit Cards (where available)</li>
                        <li>Digital Payment Platforms</li>
                    </ul>

                    <p class="apple-terms-text">
                        Payment is due upon order confirmation unless otherwise agreed. For COD orders, payment must be made upon delivery. Late payments may result in order cancellation or account suspension.
                    </p>
                </section>

                <!-- Delivery and Shipping -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Delivery and Shipping</h2>
                    
                    <p class="apple-terms-text">
                        We currently deliver within the Philippines. Delivery times and costs vary by location and product type. Standard delivery timeframes are estimates and may vary due to product customization requirements, geographic location, weather conditions, courier availability, and public holidays.
                    </p>

                    <p class="apple-terms-text">
                        Risk of loss and title for products pass to you upon delivery. You are responsible for inspecting products upon receipt and reporting any damage or discrepancies within 24 hours.
                    </p>
                </section>

                <!-- Returns and Refunds -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Returns and Refunds</h2>
                    
                    <p class="apple-terms-text">
                        Due to the custom nature of dental products, returns are only accepted for manufacturing defects, incorrect product specifications due to our error, damage during shipping, or products not meeting agreed specifications.
                    </p>

                    <p class="apple-terms-text">
                        To initiate a return, you must contact our customer service within 7 days of delivery and provide your order number, product details, reason for return, supporting documentation or photos, and original packaging where applicable.
                    </p>
                </section>

                <!-- Privacy and Data Protection -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Privacy and Data Protection</h2>
                    
                    <p class="apple-terms-text">
                        Your privacy is important to us. Our collection, use, and protection of your personal information is governed by our Privacy Policy. By using our services, you consent to the collection and use of your information as described in our Privacy Policy.
                    </p>
                </section>

                <!-- Limitation of Liability -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Limitation of Liability</h2>
                    
                    <p class="apple-terms-text">
                        To the maximum extent permitted by law, Natura shall not be liable for any indirect, incidental, special, consequential, or punitive damages, including but not limited to loss of profits, data, or business interruption.
                    </p>

                    <p class="apple-terms-text">
                        Our total liability for any claim arising from these Terms or your use of our services shall not exceed the amount paid by you for the specific product or service giving rise to the claim.
                    </p>
                </section>

                <!-- Governing Law -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Governing Law</h2>
                    
                    <p class="apple-terms-text">
                        These Terms are governed by and construed in accordance with the laws of the Republic of the Philippines. Any disputes arising from these Terms shall be subject to the exclusive jurisdiction of the courts of the Philippines.
                    </p>
                </section>

                <!-- Changes to Terms -->
                <section class="apple-terms-section">
                    <h2 class="apple-terms-section-title">Changes to Terms</h2>
                    
                    <p class="apple-terms-text">
                        We reserve the right to modify these Terms at any time. Changes will be effective immediately upon posting on our platform. Your continued use of our services after any changes constitutes acceptance of the new Terms.
                    </p>
                </section>

                <!-- Contact -->
                <section class="apple-terms-section">
                    <div class="apple-terms-callout">
                        <h3 class="apple-terms-callout-title">Questions?</h3>
                        <p class="apple-terms-callout-text">
                            If you have any questions about these Terms and Conditions, please <a href="/feedbacks" wire:navigate class="apple-terms-link">contact us</a> through our feedback page or customer service.
                        </p>
                    </div>
                </section>

                <!-- Back Button -->
                <a href="/" wire:navigate class="apple-terms-back-button">
                    ← Back to Home
                </a>

                <!-- Date -->
                <p class="apple-terms-date">
                    Last updated {{ date('F j, Y') }}
                </p>
            </div>
        </div>

        <!-- Footer -->
        <footer class="apple-terms-footer">
            <div class="apple-terms-container">
                <p class="apple-terms-footer-text">
                    Copyright © {{ date('Y') }} Natura Dental System. All rights reserved.
                </p>
                <p class="apple-terms-footer-text">
                    <a href="/feedbacks" wire:navigate class="apple-terms-link">Contact Us</a> | 
                    <a href="/about-us" wire:navigate class="apple-terms-link">About</a> | 
                    <a href="/" wire:navigate class="apple-terms-link">Home</a>
                </p>
            </div>
        </footer>
    </div>
</div> 