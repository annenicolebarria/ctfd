<!-- Welcome Section -->
<div class="welcome-section text-center py-5">
    <h1 class="display-4 mb-4">WELCOME TO NATURA</h1>
    <p class="lead mb-4">Your Trusted Partner in Dental Excellence</p>
    <div class="welcome-buttons">
        <a href="/products" class="btn btn-primary btn-lg mx-2">Explore Products</a>
        <a href="/about-us" class="btn btn-outline-primary btn-lg mx-2">Learn More</a>
    </div>
</div>

<!-- World Class Products Section -->
<div class="features-section">
    <h2 class="section-title text-center mb-5">WORLD CLASS PRODUCTS</h2>
    
    <!-- Feature 1 -->
    <div class="feature-card">
        <div class="feature-image">
            <img src="/images/smiling-woman-closeup.jpg" alt="Smiling Woman Closeup" class="img-fluid">
        </div>
        <div class="feature-content">
            <h3>Century of Trusted Expertise</h3>
            <p>With more than 100 years in the dental industry, our company has built a legacy of excellence and trust. Our longstanding presence reflects our unwavering commitment to providing dental professionals with reliable and effective products. This extensive experience ensures that we understand the evolving needs of dental practices and are equipped to meet them with precision.</p>
        </div>
    </div>

    <!-- Feature 2 -->
    <div class="feature-card reverse">
        <div class="feature-image">
            <img src="/images/smiling-woman-teeth.jpg" alt="Smiling Woman with White Teeth" class="img-fluid">
        </div>
        <div class="feature-content">
            <h3>Commitment to Superior Quality</h3>
            <p>At Natura, we are dedicated to delivering products that meet the highest standards of quality. Our commitment to excellence is reflected in every detail, from the selection of materials to the rigorous testing of our products. We believe that superior quality is not just a promise—it is a standard that we uphold with every product we create.</p>
        </div>
    </div>

    <!-- Feature 3 -->
    <div class="feature-card">
        <div class="feature-image">
            <img src="/images/smiling-man-teeth.jpg" alt="Smiling Man Teeth" class="img-fluid">
        </div>
        <div class="feature-content">
            <h3>Exceptional Customer Support</h3>
            <p>At Natura, we are committed to providing exceptional customer support. Our dedicated team is here to assist you with any questions or concerns you may have. We believe in building long-lasting relationships with our customers and are dedicated to ensuring that you have a seamless shopping experience.</p>
        </div>
    </div>
</div>

<!-- Why Choose Us Section -->
<div class="why-choose-us">
    <h2 class="section-title text-center mb-5">Why Choose Natura System?</h2>
    <div class="benefits-grid">
        <div class="benefit-card">
            <i class="fa-solid fa-tooth" style="color: var(--socia-text); font-size:2rem; margin-bottom:8px;"></i>
            <h4>Smart Dental Design</h4>
            <p>Innovative solutions for modern dental practices and patient care.</p>
        </div>
        <div class="benefit-card">
            <i class="fa-solid fa-cube" style="color: var(--socia-text); font-size:2rem; margin-bottom:8px;"></i>
            <h4>Built to Last</h4>
            <p>Premium materials and German engineering for long-term reliability.</p>
        </div>
        <div class="benefit-card">
            <i class="fa-solid fa-layer-group" style="color: var(--socia-text); font-size:2rem; margin-bottom:8px;"></i>
            <h4>Space Optimized</h4>
            <p>Efficient products for clinics and labs of all sizes.</p>
        </div>
        <div class="benefit-card">
            <i class="fa-solid fa-truck-fast" style="color: var(--socia-text); font-size:2rem; margin-bottom:8px;"></i>
            <h4>Easy Ordering</h4>
            <p>Fast delivery, simple process, and hassle-free returns.</p>
        </div>
        <div class="benefit-card">
            <i class="fa-solid fa-leaf" style="color: var(--socia-text); font-size:2rem; margin-bottom:8px;"></i>
            <h4>Eco Friendly</h4>
            <p>Sustainably sourced, environmentally conscious dental solutions.</p>
        </div>
        <div class="benefit-card">
            <i class="fa-solid fa-user-doctor" style="color: var(--socia-text); font-size:2rem; margin-bottom:8px;"></i>
            <h4>Expert Support</h4>
            <p>Responsive assistance from dental professionals and product experts.</p>
        </div>
    </div>
</div>

<style>
/* Base styles */
.welcome-section {
    background: var(--socia-card);
    color: var(--socia-text);
    padding: 4rem 2rem;
    border-radius: var(--socia-radius);
    box-shadow: var(--socia-shadow);
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.welcome-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, var(--socia-blue), var(--socia-card));
    opacity: 0.1;
    z-index: 0;
}

.welcome-section * {
    position: relative;
    z-index: 1;
}

/* Section Titles */
.section-title {
    color: var(--socia-text);
    font-weight: 800;
    letter-spacing: 2px;
    position: relative;
    padding-bottom: 1rem;
    margin-bottom: 3rem;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: var(--socia-blue);
    border-radius: 2px;
}

/* Feature Cards */
.features-section {
    padding: 4rem 0;
}

.feature-card {
    display: flex;
    align-items: center;
    gap: 3rem;
    margin-bottom: 4rem;
    padding: 2rem;
    background: var(--socia-card);
    border-radius: var(--socia-radius);
    box-shadow: var(--socia-shadow);
}

.feature-card.reverse {
    flex-direction: row-reverse;
}

.feature-image {
    flex: 1;
    border-radius: var(--socia-radius);
    overflow: hidden;
}

.feature-image img {
    width: 100%;
    height: auto;
    transition: transform 0.3s ease;
}

.feature-card:hover .feature-image img {
    transform: scale(1.05);
}

.feature-content {
    flex: 1;
    padding: 2rem;
}

.feature-content h3 {
    color: var(--socia-text);
    font-weight: 700;
    margin-bottom: 1.5rem;
}

.feature-content p {
    color: var(--socia-text);
    font-size: 1.1rem;
    line-height: 1.6;
    opacity: 0.9;
}

/* Benefits Grid */
.why-choose-us {
    padding: 4rem 0;
    background: var(--socia-card);
    border-radius: var(--socia-radius);
    margin-top: 4rem;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    padding: 2rem;
}

.benefit-card {
    text-align: center;
    padding: 2rem;
    background: var(--socia-bg);
    border-radius: var(--socia-radius);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.benefit-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--socia-shadow);
}

.benefit-card i {
    font-size: 2.5rem;
    color: var(--socia-blue);
    margin-bottom: 1.5rem;
}

.benefit-card h4 {
    color: var(--socia-text);
    font-weight: 700;
    margin-bottom: 1rem;
}

.benefit-card p {
    color: var(--socia-text);
    font-size: 1rem;
    line-height: 1.5;
    opacity: 0.9;
}


/* Responsive Design */
@media (max-width: 992px) {
    .feature-card, .feature-card.reverse {
        flex-direction: column;
    }

    .feature-content {
        padding: 2rem 0;
    }

    .benefits-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
}

@media (max-width: 768px) {
    .welcome-section {
        padding: 3rem 1rem;
    }

    .section-title {
        font-size: 1.8rem;
    }

    .feature-content h3 {
        font-size: 1.5rem;
    }

    .feature-content p {
        font-size: 1rem;
    }

    .benefits-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
}

html, body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    background: var(--socia-bg) !important;
    color: var(--socia-text) !important;
    font-size: 17px !important;
    line-height: 1.47 !important;
    margin: 0;
    padding: 0;
}

.apple-section {
    background: var(--socia-bg);
    color: var(--socia-text);
}

.apple-hero {
    background: var(--socia-card);
    color: var(--socia-text);
}

.apple-hero h1 {
    color: var(--socia-text);
}

.apple-hero p {
    color: var(--socia-text);
    opacity: 0.8;
}

.apple-btn {
    background: var(--socia-blue);
    color: #fff;
}

.apple-btn:hover {
    background: var(--socia-link-hover);
}

.apple-section-title {
    color: var(--socia-text);
}

.apple-feature-text h2 {
    color: var(--socia-text);
}

.apple-feature-text p {
    color: var(--socia-text);
    opacity: 0.8;
}

.apple-feature {
    background: var(--socia-card);
}

.apple-feature:hover {
    background: var(--socia-gray);
}

.apple-feature-title {
    color: var(--socia-text);
}

.apple-feature:hover .apple-feature-title {
    color: var(--socia-link);
}

.apple-feature-desc {
    color: var(--socia-text);
    opacity: 0.8;
}

.apple-footer {
    background: var(--socia-card);
    color: var(--socia-text);
}

.apple-footer input {
    background: var(--socia-bg);
    color: var(--socia-text);
    border-color: var(--socia-border);
}

.apple-footer a {
    color: var(--socia-link);
}

</style> 