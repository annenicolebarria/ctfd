<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iHANDA - Community Corner</title>

    <style>
        * {


            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fdfaf3;
            color: #111;
        }

        .notification {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fffaeb;
            color: #a40000;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            font-weight: bold;
            font-size: 16px;
            text-align: center;
            z-index: 5000;
            display: none;
            min-width: 200px;
        }

        /* ===== HEADER + NAVBAR ===== */
        .header {
            background: #800000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            flex-wrap: wrap;
        }

        .logo {
            width: 150px;
            margin-right: 90px;
            transition: 0.3s;
        }

        .navbar {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
            transition: background 0.3s, color 0.3s;
        }

        .navbar a img {
            width: 47px;
            height: 40px;
            filter: brightness(0) invert(1);
            transition: filter 0.3s;
        }

        .navbar a.active,
        .navbar a:hover {
            background: #fffaeb;
            color: #a40000;
        }

        .navbar a.active img,
        .navbar a:hover img {
            filter: brightness(0) saturate(100%) invert(15%) sepia(92%) saturate(3367%) hue-rotate(356deg) brightness(93%) contrast(96%);
        }

        /* ===== HERO ===== */
        .hero {
            background: #800000;
            color: white;
            text-align: center;
            padding: 60px 20px;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== MAIN CONTENT ===== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Post Form */
        .post-form {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .post-textarea {
            width: 100%;
            min-height: 120px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            resize: vertical;
            margin-bottom: 15px;
        }

        .modal {
            z-index: 9999;
            /* increase from 4000 */
        }

        .post-textarea:focus {
            outline: none;
            border-color: #800000;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .upload-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f5f5f5;
            border: 2px solid #ddd;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            color: #666;
            transition: all 0.3s;
        }

        .upload-btn:hover {
            background: #eee;
            border-color: #800000;
            color: #800000;
        }

        .post-btn {
            background: #800000;
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .post-btn:hover {
            background: #a40000;
        }

        /* Posts Feed */
        .posts-section {
            display: flex;
            gap: 30px;
        }

        .posts-feed {
            flex: 2;
        }

        .sidebar {
            flex: 1;
        }

        /* Individual Post */
        .post {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .post-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #800000;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .user-info h4 {
            font-size: 16px;
            color: #333;
            margin-bottom: 2px;
        }

        .user-info .meta {
            font-size: 12px;
            color: #666;
        }

        .post-content {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
            margin-bottom: 15px;
        }

        .post-actions {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background: #f5f5f5;
            color: #800000;
        }

        .action-btn.liked {
            color: #e74c3c;
        }

        /* Sidebar Tips */
        .tips-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .tips-card h3 {
            font-size: 24px;
            color: #800000;
            margin-bottom: 20px;
            text-align: center;
        }

        .tips-card p {
            font-size: 16px;
            color: #333;
            line-height: 1.6;
            text-align: center;
        }

        /* Bottom CTA */
        .cta-section {
            text-align: center;
            margin-top: 50px;
            padding: 40px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .cta-section h3 {
            font-size: 24px;
            color: #800000;
            margin-bottom: 10px;
        }

        .cta-section p {
            font-size: 18px;
            color: #666;
        }

        /* Back to Top Button */
        #backToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            background: none;
            border: none;
            cursor: pointer;
            display: none;
            padding: 0;
            width: 50px;
            height: 50px;
        }

        #backToTop img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s;
        }

        #backToTop:hover img {
            transform: translateY(-2px);
        }

        /* Dropdown container */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        /* Dropdown button */
        .dropbtn {
            background: #fffaeb;
            color: #a40000;
            padding: 10px 15px;
            font-size: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        /* Dropdown content (hidden by default) */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #fff;
            min-width: 120px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            z-index: 5000;
            top: 40px;
            right: 0;
        }

        /* Links inside dropdown */
        .dropdown-content a {
            color: #800000;
            padding: 10px 15px;
            text-decoration: none;
            display: block;
            font-size: 14px;
        }

        /* Hover effect */
        .dropdown-content a:hover {
            background-color: #f5f5f5;
        }

        /* Show dropdown on button click */
        .dropdown.show .dropdown-content {
            display: block;
        }

        /* RESPONSIVE */
        .hamburger,
        .close-btn {
            display: none;
        }

        @media (max-width: 992px) {
            .posts-section {
                flex-direction: column;
            }

            .hero h1 {
                font-size: 40px;
            }

            .container {
                padding: 30px 15px;
            }

            .navbar a {
                font-size: 13px;
                padding: 8px 10px;
            }

            .navbar a img {
                width: 40px;
                height: 35px;
            }
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 28px;
            color: #fff;
            cursor: pointer;
        }

        .hamburger {
            font-size: 28px;
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            display: none;
            z-index: 3000;
        }

        @media (max-width: 768px) {
            .hamburger {
                display: block;
                margin-left: auto;
            }

            .navbar {
                position: fixed;
                top: 0;
                right: -250px;
                width: 250px;
                height: 100%;
                background: #800000;
                flex-direction: column;
                padding-top: 60px;
                gap: 10px;
                transition: right 0.3s ease;
                z-index: 2000;
            }

            .navbar.active {
                right: 0;
            }

            .navbar a {
                width: 100%;
                padding: 12px 20px;
                font-size: 14px;
                color: #fff;
                text-align: left;
            }

            .navbar a img {
                width: 30px;
                height: 25px;
                margin-right: 10px;
                vertical-align: middle;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 28px;
            }

            .tips-card h3,
            .cta-section h3 {
                font-size: 18px;
            }

            .post-btn {
                padding: 10px 20px;
                font-size: 14px;
            }

            .navbar a img {
                width: 28px;
                height: 25px;
            }
        }
    </style>
</head>

<body>

    <div id="notification" class="notification"></div>


    <header class="header">
        <div class="logo-title">
            <img src="img/logo.jpg" alt="logo" class="logo">
        </div>
        <button class="hamburger" id="hamburger">&#9776;</button>
        <nav class="navbar" id="navbar">
            <button class="close-btn" id="close-btn">&times;</button>
            <a href="../home.html"><img src="img/home.png" alt="">Home</a>
            <a href="../dr.html"><img src="img/disaster.png" alt="">Disaster Recognition</a>
            <a href="../szl.html"><img src="img/locator.png" alt="">Safezone Locator</a>
            <a href="../checklist.html"><img src="img/checklist.png" alt="">Checklist</a>
            <a href="../hotlines.html"><img src="img/hotline.png" alt="">Hotlines</a>
            <a href="#" class="active"><img src="img/community.png" alt="">Community Corner</a>

        </nav>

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
        <!-- Post Form -->
        <div class="post-form">
            <textarea class="post-textarea" placeholder="Share your story, tip, or experience..."
                id="postContent"></textarea>
            <div class="form-actions">
                <label class="upload-btn">
                    📷 Upload
                    <input type="file" id="postImage" style="display: none;" accept="image/*">

                </label>
                <button class="post-btn" onclick="createPost()">POST</button>
            </div>
        </div>

        <!-- Login / SignUp -->
        <button onclick="openLoginModal()"
            style="background:#fffaeb;color:#a40000;border:none;padding:8px 12px;border-radius:6px;cursor:pointer;">Login</button>
        <button onclick="openSignUpModal()"
            style="background:#fffaeb;color:#a40000;border:none;padding:8px 12px;border-radius:6px;cursor:pointer;margin-left:10px;">Sign
            Up</button>

        <div class="posts-section">
            <div class="posts-feed" id="postsFeed">
                <!-- Posts will load here -->
            </div>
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

    <button id="backToTop" title="Go to top">
        <img src="img/up.png" alt="Back to top" />
    </button>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close-login">&times;</span>
            <h2>Login</h2>
            <form id="loginForm">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter username" required>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>

    <!-- Sign Up Modal -->
    <div id="signUpModal" class="modal">
        <div class="modal-content">
            <span class="close-login close-signup">&times;</span>

            <h2>Sign Up</h2>
            <form id="signUpForm">
                <label for="newUsername">Username</label>
                <input type="text" id="newUsername" name="newUsername" placeholder="Enter username" required>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter email" required>
                <label for="newPassword">Password</label>
                <input type="password" id="newPassword" name="newPassword" placeholder="Enter password" required>
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm password"
                    required>
                <button type="submit">Sign Up</button>
            </form>
        </div>
    </div>

    <style>
        .hero-cta {
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        /* Modal background */
        .modal {
            display: none;
            position: fixed;
            z-index: 4000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
        }

        /* Modal content */
        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            position: relative;
        }

        .modal-content h2 {
            margin-bottom: 20px;
            color: #800000;
        }

        .modal-content label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }

        .modal-content input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .modal-content button {
            background-color: #800000;
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .modal-content button:hover {
            background-color: #a40000;
        }

        /* Close button */
        .close-login,
        .close-signup {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 28px;
            color: #800000;
            cursor: pointer;
        }
    </style>
    <script>
        let currentUser = null;

        // Fetch current user
        async function fetchCurrentUser() {
            try {
                const res = await fetch('php/current_user.php');
                const data = await res.json();
                currentUser = data.username;
                updateDropdown();
            } catch (err) {
                console.error('Could not fetch current user', err);
            }
        }

        /* ===== DROPDOWN ===== */
        const dropbtn = document.querySelector('.dropbtn');
        const dropdown = document.querySelector('.dropdown');

        function updateDropdown() {
            const dropdownContent = document.getElementById('dropdownContent');
            if (currentUser) {
                dropbtn.textContent = currentUser + ' ';
                dropdownContent.innerHTML = `<a href="#" onclick="logout()">Logout</a>`;
            } else {
                dropbtn.textContent = 'Get Started';
                dropdownContent.innerHTML = `
            <a href="#" onclick="openLoginModal()">Login</a>
            <a href="#" onclick="openSignUpModal()">Sign Up</a>
        `;
            }
        }

        // Toggle dropdown
        dropbtn.addEventListener('click', () => dropdown.classList.toggle('show'));

        // Close dropdown & modals when clicking outside
        window.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target) && !dropbtn.contains(e.target)) dropdown.classList.remove('show');
            if (e.target === loginModal) loginModal.style.display = 'none';
            if (e.target === signUpModal) signUpModal.style.display = 'none';
        });

        /* ===== MODALS ===== */
        const loginModal = document.getElementById('loginModal');
        const signUpModal = document.getElementById('signUpModal');
        document.querySelectorAll('.close-login').forEach(btn => {
            btn.onclick = () => loginModal.style.display = 'none';
        });

        document.querySelectorAll('.close-signup').forEach(btn => {
            btn.onclick = () => signUpModal.style.display = 'none';
        });


        function openLoginModal() {
            loginModal.style.display = 'flex';
            dropdown.classList.remove('show');
        }
        function openSignUpModal() {
            signUpModal.style.display = 'flex';
            dropdown.classList.remove('show');
        }



        /* ===== LOGIN ===== */
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const res = await fetch('php/login.php', { method: 'POST', body: formData }); // Add 'php/' prefix
            const data = await res.json();

            if (data.status === 'success') {
                currentUser = data.username;
                console.log('Logged in as:', currentUser);
                showNotification('Login successful!');
                loginModal.style.display = 'none';
                updateDropdown();
                loadPosts();
            } else {
                showNotification(data.message);
            }
        });

        /* ===== SIGNUP ===== */
        document.getElementById('signUpForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const password = e.target.newPassword.value;
            const confirmPassword = e.target.confirmPassword.value;
            if (password !== confirmPassword) { alert('Passwords do not match!'); return; }

            const formData = new FormData(e.target);
            const res = await fetch('php/signup.php', { method: 'POST', body: formData }); // Add 'php/' prefix
            const data = await res.json();
            if (data.status === 'success') {
                alert('Sign Up successful!');
                signUpModal.style.display = 'none';
                e.target.reset();
            } else {
                alert(data.message);
            }
        });

        /* ===== LOGOUT ===== */
        function logout() {
            fetch('php/logout.php', { method: 'POST' }) // Add 'php/' prefix
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        currentUser = null;
                        updateDropdown();
                        showNotification('Logged out successfully');
                        loadPosts();
                    } else {
                        showNotification(data.message || 'Logout failed');
                    }
                })
                .catch(() => showNotification('Something went wrong'));
        }

        /* ===== CREATE POST ===== */
        async function createPost() {
            if (!currentUser) {
                showNotification('Please log in/sign up first');
                return;
            }
            const content = document.getElementById('postContent').value.trim();
            const image = document.getElementById('postImage').files[0];
            if (!content && !image) { alert('Write something or upload an image!'); return; }

            const formData = new FormData();
            formData.append('content', content);
            if (image) formData.append('image', image);

            const res = await fetch('php/create_post.php', { method: 'POST', body: formData }); // Add 'php/' prefix
            const data = await res.json();
            if (data.status === 'success') {
                document.getElementById('postContent').value = '';
                document.getElementById('postImage').value = '';
                loadPosts();
            } else alert(data.message);
        }

        /* ===== LOAD POSTS ===== */
        async function loadPosts() {
            const res = await fetch('php/get_posts.php'); // Add 'php/' prefix
            const posts = await res.json();
            const postsFeed = document.getElementById('postsFeed');
            postsFeed.innerHTML = '';

            posts.forEach(p => {
                const div = document.createElement('div');
                div.className = 'post';

                console.log('Post ID:', p.id, 'Post user:', p.username, 'Current user:', currentUser);

                const isOwner = currentUser &&
                    String(p.username).trim().toLowerCase() === String(currentUser).trim().toLowerCase();

                console.log('Is owner?', isOwner);

                const deleteBtn = isOwner
                    ? `<button class="action-btn" onclick="deletePost(${p.id})">🗑 Delete</button>`
                    : '';

                const imgHTML = p.image
                    ? `<img src="php/${p.image}" alt="Post image" style="max-width:100%;border-radius:10px;margin-top:10px;">`
                    : '';

                div.innerHTML = `
    <div class="post-header">
        <div class="avatar">${p.username[0]}</div>
        <div class="user-info">
            <h4>${p.username} <span style="color:#666;font-weight:normal;">${p.email || ''}</span></h4>
            <div class="meta">${p.created_at}</div>
        </div>
    </div>
    <div class="post-content">${p.content}</div>
    ${imgHTML}
    <div class="post-actions">
        <button class="action-btn" onclick="toggleLike(this)">
            <span>❤️</span> <span class="like-count">${p.likes || 0}</span>
        </button>
        <button class="action-btn">
            <span>💬</span> <span>${p.comments || 0}</span>
        </button>
        ${deleteBtn}
    </div>
`;

                postsFeed.appendChild(div);
            });
        }
        /* ===== DELETE POST ===== */
        async function deletePost(postId) {
            console.log('Attempting to delete post:', postId);
            console.log('Current user:', currentUser);

            if (!currentUser) {
                showNotification('You must be logged in to delete posts');
                return;
            }

            if (!confirm("Are you sure you want to delete this post?")) return;

            const formData = new FormData();
            formData.append('post_id', postId);

            try {
                const res = await fetch('php/delete_post.php', { method: 'POST', body: formData }); // Added 'php/' prefix
                const data = await res.json();

                console.log('Delete response:', data);

                if (data.status === 'success') {
                    showNotification('Post deleted successfully');
                    loadPosts();
                } else {
                    showNotification(data.message || 'Delete failed');
                }
            } catch (err) {
                console.error('Delete error:', err);
                showNotification('Error deleting post');
            }
        }
        /* ===== LIKE BUTTON ===== */
        function toggleLike(button) {
            const likeCountSpan = button.querySelector('.like-count');
            let count = parseInt(likeCountSpan.textContent);
            if (button.classList.contains('liked')) {
                button.classList.remove('liked');
                likeCountSpan.textContent = count - 1;
            } else {
                button.classList.add('liked');
                likeCountSpan.textContent = count + 1;
            }
        }

        /* ===== NAVBAR ACTIVE LINK ===== */
        document.querySelectorAll('.navbar a').forEach(link => {
            link.addEventListener('click', function () {
                document.querySelectorAll('.navbar a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        /* ===== TEXTAREA AUTO-RESIZE & CTRL+ENTER ===== */
        const postTextarea = document.getElementById('postContent');
        postTextarea.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.max(120, this.scrollHeight) + 'px';
        });
        postTextarea.addEventListener('keydown', function (e) {
            if (e.ctrlKey && e.key === 'Enter') createPost();
        });

        /* ===== HAMBURGER & CLOSE NAV ===== */
        const hamburger = document.getElementById('hamburger');
        const closeBtn = document.getElementById('close-btn');
        const navbar = document.getElementById('navbar');

        hamburger.addEventListener('click', () => {
            navbar.classList.add('active');
            hamburger.style.display = 'none';
            closeBtn.style.display = 'block';
        });
        closeBtn.addEventListener('click', () => {
            navbar.classList.remove('active');
            closeBtn.style.display = 'none';
            hamburger.style.display = 'block';
        });

        /* ===== BACK TO TOP ===== */
        const backToTopBtn = document.getElementById("backToTop");
        window.onscroll = () => {
            if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                backToTopBtn.style.display = "block";
            } else backToTopBtn.style.display = "none";
        };
        backToTopBtn.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

        /* ===== NOTIFICATION ===== */
        function showNotification(msg) {
            const notif = document.getElementById('notification');
            notif.textContent = msg;
            notif.style.display = 'block';
            setTimeout(() => notif.style.display = 'none', 3000);
        }

        // Initialize
        fetchCurrentUser().then(() => loadPosts());

    </script>
</body>

</html>