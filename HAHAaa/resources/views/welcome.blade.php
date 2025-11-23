<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
    <style>
        html, body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #fff;
            color: #1d1d1f;
            font-size: 17px;
            margin: 0;
            padding: 0;
        }
        .navbar {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px 0 0 0;
            background: #fff;
        }
        .navbar a {
            color: #1d1d1f;
            text-decoration: none;
            font-weight: 500;
            margin: 0 22px;
            font-size: 15px;
            position: relative;
            padding-bottom: 4px;
        }
        .navbar a:hover {
            color: #06c;
        }
        .navbar a::after {
            content: '';
            display: block;
            width: 0;
            height: 2px;
            background: #06c;
            transition: width 0.3s;
            position: absolute;
            left: 0;
            bottom: 0;
        }
        .navbar a:hover::after {
            width: 100%;
        }
        .hero {
            text-align: center;
            padding: 80px 0 40px 0;
        }
        .hero h1 {
            font-size: 56px;
            font-weight: 700;
            margin: 0 0 18px 0;
            letter-spacing: -0.02em;
        }
        .hero p {
            font-size: 24px;
            color: #6e6e73;
            margin-bottom: 32px;
        }
        .hero .btn {
            background: #0071e3;
            color: #fff;
            padding: 14px 38px;
            border-radius: 980px;
            font-size: 19px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .hero .btn:hover {
            background: #005bb5;
        }
        .section {
            max-width: 1100px;
            margin: 0 auto;
            padding: 60px 24px 0 24px;
        }
        .section-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 32px;
            text-align: center;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 40px;
            margin-bottom: 60px;
        }
        .card {
            background: #f5f5f7;
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 24px;
            text-align: center;
            transition: box-shadow 0.2s, transform 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .card-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 16px;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }
        .card .btn {
            margin-top: 18px;
            background: #1d1d1f;
            color: #fff;
            padding: 10px 24px;
            border-radius: 18px;
            font-size: 16px;
            border: none;
        }
        .card:hover {
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            transform: translateY(-4px) scale(1.01);
        }
        .features {
            display: flex;
            justify-content: space-between;
            gap: 32px;
            margin: 48px 0;
            flex-wrap: wrap;
        }
        .feature {
            flex: 1 1 180px;
            background: #fff;
            border-radius: 12px;
            padding: 32px 16px;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.03);
        }
        .feature-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .feature-desc {
            color: #6e6e73;
            font-size: 15px;
        }
        .footer {
            background: #343a40;
            padding: 32px 0 16px 0;
            text-align: center;
            color: #ffffff;
            font-size: 15px;
            margin-top: 60px;
        }
        .footer-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }
        @media (max-width: 900px) {
            .features { flex-direction: column; gap: 18px; }
            .navbar { flex-direction: column; padding: 18px 8px; }
            .hero h1 { font-size: 36px; }
            .card-image { height: 130px; }
            .card-grid { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; }
        }
        @media (max-width: 600px) {
            .card-image { height: 120px; }
            .card-grid { grid-template-columns: 1fr; gap: 20px; }
            .section { padding: 40px 16px 0 16px; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="#">Store</a>
        <a href="#">Mac</a>
        <a href="#">iPad</a>
        <a href="#">iPhone</a>
        <a href="#">Watch</a>
        <a href="#">AirPods</a>
        <a href="#">Accessories</a>
        <a href="#">Support</a>
    </nav>
    <div class="hero">
        <h1>Elevate Your Space</h1>
        <p>Function meets style. Discover essentials that blend design and innovation.</p>
        <a href="#" class="btn">Shop Now</a>
    </div>
    <div class="section">
        <div class="section-title">Shop Home Must-Haves</div>
        <div class="card-grid">
            <div class="card">
                <img src="{{ asset('images/Luxopal_CLH.jpg') }}" alt="Minimal Kitchen Organizer" class="card-image">
                <div style="font-size:20px;font-weight:600;margin:12px 0;">Minimal Kitchen Organizer</div>
                <a href="#" class="btn">Shop Now</a>
            </div>
            <div class="card">
                <img src="{{ asset('images/Cosmocryl.jpg') }}" alt="Smart Sensor Light" class="card-image">
                <div style="font-size:20px;font-weight:600;margin:12px 0;">Smart Sensor Light</div>
                <a href="#" class="btn">Shop Now</a>
            </div>
            <div class="card">
                <img src="{{ asset('images/vacuum.jpg') }}" alt="Space-Saving Shoe Rack" class="card-image">
                <div style="font-size:20px;font-weight:600;margin:12px 0;">Space-Saving Shoe Rack</div>
                <a href="#" class="btn">Shop Now</a>
            </div>
            <div class="card">
                <img src="{{ asset('images/photo.jpg') }}" alt="Self-Watering Indoor Planter" class="card-image">
                <div style="font-size:20px;font-weight:600;margin:12px 0;">Self-Watering Indoor Planter</div>
                <a href="#" class="btn">Shop Now</a>
            </div>
        </div>
    </div>
    <div class="section">
        <div class="section-title">Why Shop With Us?</div>
        <div class="features">
            <div class="feature">
                <div class="feature-title">Smart Design</div>
                <div class="feature-desc">Aesthetic and practical solutions for modern living.</div>
            </div>
            <div class="feature">
                <div class="feature-title">Built to Last</div>
                <div class="feature-desc">High-quality materials for long-term use.</div>
            </div>
            <div class="feature">
                <div class="feature-title">Space Optimized</div>
                <div class="feature-desc">Perfect for small and large homes alike.</div>
            </div>
            <div class="feature">
                <div class="feature-title">Easy Shop</div>
                <div class="feature-desc">Fast shipping & easy returns.</div>
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="footer-content">
            <div class="row p-2">
                <div class="col-md-4">
                    <h5>NATURA Company</h5>
                    <p>Your trusted partner in dental and manufacturing solutions, providing quality products and services.</p>
                </div>

                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt"></i> Filinvest Technology Park, Ciudad de Calamba, Punta, Calamba, Philippines</li>
                        <li><i class="fas fa-phone"></i> Phone: 0917 186 5354</li>
                        <li><i class="fas fa-envelope"></i> Email: mydummy.2022.2023@gmail.com</li>
                    </ul>
                </div>

                <div class="col-md-4 text-center">
                    <h5>Follow Us</h5>
                    <ul class="list-inline social-icons">
                        <li class="list-inline-item">
                            <a href="https://facebook.com/1down" id="facebook" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://twitter.com" id="twitter" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://youtube.com" id="youtube" target="_blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://gmail.com" id="gmail" target="_blank">
                                <i class="fab fa-google"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://instagram.com" id="instagram" target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <p style="font-size: 12px;" class="text-center mt-3">Current date and time: <span class="border-bottom"><span id="date"></span>
                            <span id="time"></span></span></p>
                    <hr>
                    <p>&copy; 2024 - 2025 <strong>LANCE MICHO IBIG</strong>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const timeOptions = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: true 
            };
            
            document.getElementById('date').textContent = now.toLocaleDateString('en-US', options);
            document.getElementById('time').textContent = now.toLocaleTimeString('en-US', timeOptions);
        }
        
        // Update time immediately and then every second
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html> 