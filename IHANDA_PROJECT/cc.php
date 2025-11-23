<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iHANDA - Community Corner</title>
    <link rel="stylesheet" href="cc.css">
</head>

<body>

    <div id="notification" class="notification"></div>

    <header class="header">
        <div class="logo-title">
            <img src="img/logo.jpg" alt="logo" class="logo">
        </div>
        <!-- Hamburger button for mobile -->
        <button class="hamburger" id="hamburger">&#9776;</button>

        <nav class="navbar" id="navbar">
            <button id="close-btn" class="close-btn">&times;</button>
            <a href="home.html"><img src="img/home.png" alt="">Home</a>
            <a href="dr.html"><img src="img/disaster.png" alt="">Disaster Recognition</a>
            <a href="szl.html"><img src="img/locator.png" alt="">Safezone Locator</a>
            <a href="checklist.html"><img src="img/checklist.png" alt="">Checklist</a>
            <a href="hotlines.html"><img src="img/hotline.png" alt="">Hotlines</a>
            <a href="#" class="active"><img src="img/community.png" alt="">Community Corner</a>
        </nav>

        <!-- NEW: dark overlay -->
        <div id="nav-backdrop" class="nav-backdrop" hidden></div>

    </header>

    <section class="hero">
        <h1>COMMUNITY CORNER</h1>
        <p>A space to share stories, tips, and experiences on disaster preparedness.</p>
        <div class="hero-cta">
            <div class="dropdown" id="userDropdown">
                <button class="dropbtn" id="dropbtn">Get Started</button>
                <div class="dropdown-content" id="dropdownContent">
                    <a href="#" onclick="openLoginModal()">Login</a>
                    <a href="#" onclick="openSignUpModal()">Sign Up</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="post-form">
            <textarea class="post-textarea" id="postContent" placeholder="Share your story..."></textarea>
            <div class="form-actions">
                <label class="upload-btn" id="uploadLabel">
                    📷 Upload <input type="file" id="postImage" style="display:none" accept="image/*" multiple>
                </label>
                <button class="post-btn" onclick="createPost()">POST</button>
                <button id="addMoreBtn" class="add-more-btn">➕ Add More</button>

            </div>
            <div id="imagePreviews" style="margin-top: 10px; display: flex; gap: 10px; flex-wrap: wrap;"></div>
        </div>
    </div>


    <div class="posts-section">
        <div class="posts-feed" id="postsFeed"></div>
        <div class="sidebar">
            <div class="tips-card">
                <h3>TIPS</h3>
                <p>Always store bottled water before a typhoon hits.</p>
            </div>
        </div>
    </div>

    <div class="cta-section">
        <h3>Your experience could save lives.</h3>
        <p>Share it with the community today.</p>
    </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close-login">&times;</span>
            <h2>Login</h2>
            <form id="loginForm">
                <label>Username</label>
                <input type="text" id="loginUser" name="username" required>
                <label>Password</label>
                <input type="password" id="loginPass" name="password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>

    <!-- Sign Up Modal -->
    <div id="signUpModal" class="modal">
        <div class="modal-content">
            <span class="close-signup">&times;</span>
            <h2>Sign Up</h2>
            <form id="signUpForm">
                <label>Username</label>
                <input type="text" id="newUser" name="username" required>
                <label>Email</label>
                <input type="email" id="newEmail" name="email" required>
                <label>Password</label>
                <input type="password" id="newPass" name="password" required>
                <label>Confirm Password</label>
                <input type="password" id="confirmPass" name="confirm_password" required>
                <button type="submit">Sign Up</button>
            </form>
        </div>
    </div>

    <button id="backToTop"><img src="img/up.png" alt="top"></button>
    <script src="cc.js"></script>
</body>

</html>