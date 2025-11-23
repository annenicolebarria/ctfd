let currentUser = null;
const postImageInput = document.getElementById('postImage');
const uploadLabel = document.getElementById('uploadLabel');
const addMoreBtn = document.getElementById('addMoreBtn');
const imagePreviews = document.getElementById('imagePreviews');

let uploadedFiles = [];

const dropbtn = document.getElementById("dropbtn");
const dropdown = document.getElementById("userDropdown");
const dropdownContent = document.getElementById("dropdownContent");

function updateDropdown() {
    if (currentUser) {
        dropbtn.textContent = currentUser.username;
        dropdownContent.innerHTML = `<a href="#" onclick="logout()">Logout</a>`;
    } else {
        dropbtn.textContent = "Get Started";
        dropdownContent.innerHTML = `<a href="#" onclick="openLoginModal()">Login</a>
                                     <a href="#" onclick="openSignUpModal()">Sign Up</a>`;
    }
}

// Close dropdown on link click
dropdownContent.addEventListener('click', (e) => {
    if (e.target.tagName === 'A') {
        dropdown.classList.remove('show');
    }
});

function showNotification(msg) {
    const notif = document.getElementById("notification");
    notif.textContent = msg;
    notif.style.display = "block";
    setTimeout(() => notif.style.display = "none", 1000);
}

// Check session on page load
async function checkSession() {
    try {
        const response = await fetch('check_session.php');
        const data = await response.json();
        if (data.logged_in) {
            currentUser = data.user;
            updateDropdown();
        }
        loadPosts();
    } catch (error) {
        console.error('Session check failed:', error);
        loadPosts();
    }
}

// Sign up form
document.getElementById("signUpForm").onsubmit = async (e) => {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    try {
        const response = await fetch('signup.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        showNotification(data.message);

        if (data.success) {
            currentUser = data.user;
            updateDropdown();
            document.getElementById("signUpModal").style.display = "none";
            form.reset();
            loadPosts();
        }
    } catch (error) {
        showNotification('Signup failed. Please try again.');
    }
};

async function loadComments(postId, commentsContainer, showAll = false) {
    try {
        const res = await fetch(`get_comments.php?post_id=${postId}`);
        const data = await res.json();

        if (data.success) {
            commentsContainer.innerHTML = '';
            let commentsToShow = data.comments;

            if (!showAll && commentsToShow.length > 5) {
                commentsToShow = commentsToShow.slice(0, 5);
            }

            commentsToShow.forEach(c => {
                const div = document.createElement('div');
                div.className = 'comment';
                div.innerHTML = `<strong>${c.username}:</strong> ${c.content} <span class="comment-time">${c.created_at}</span>`;
                commentsContainer.appendChild(div);
            });

            if (!showAll && data.comments.length > 5) {
                const seeMoreBtn = document.createElement('button');
                seeMoreBtn.textContent = "See more comments";
                seeMoreBtn.className = "see-more-btn";
                seeMoreBtn.onclick = () => loadComments(postId, commentsContainer, true);
                commentsContainer.appendChild(seeMoreBtn);
            }
        }
    } catch (e) {
        console.error(e);
    }
}


// Submit comment
async function submitComment(postId, input) {
    if (!currentUser) {
        showNotification('Please login first');
        return;
    }

    const content = input.value.trim();
    if (!content) return;

    const commentsContainer = input.closest('.post').querySelector('.comments');

    // Optimistically add comment at the top
    const tempDiv = document.createElement('div');
    tempDiv.className = 'comment';
    tempDiv.innerHTML = `<strong>${currentUser.username}:</strong> ${content} <span class="comment-time">Just now</span>`;
    commentsContainer.prepend(tempDiv);

    input.value = '';

    const formData = new FormData();
    formData.append('post_id', postId);
    formData.append('content', content);

    try {
        const res = await fetch('create_comment.php', { method: 'POST', body: formData });
        const data = await res.json();
        showNotification(data.message);

        if (data.success) {
            loadComments(postId, commentsContainer);
        } else {
            tempDiv.remove();
        }
    } catch (e) {
        console.error('Failed to submit comment:', e);
        tempDiv.remove();
    }
}

// Login form
if (document.getElementById("loginForm")) {
    document.getElementById("loginForm").onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData();
        formData.append('username', document.getElementById('loginUser').value.trim());
        formData.append('password', document.getElementById('loginPass').value);

        try {
            const response = await fetch('login.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            showNotification(data.message);
            if (data.success) {
                currentUser = data.user;
                document.getElementById("loginModal").style.display = "none";
                document.getElementById("loginForm").reset();
                updateDropdown();
                loadPosts();
            }
        } catch (error) {
            showNotification('Login failed. Please try again.');
        }
    };
}

async function logout() {
    try {
        const response = await fetch('logout.php');
        const data = await response.json();
        if (data.success) {
            currentUser = null;
            updateDropdown();
            showNotification('Logged out successfully');
            loadPosts();
        }
    } catch (error) {
        showNotification('Logout failed');
    }
}

// createPost function with proper order
async function createPost() {
    const content = document.getElementById('postContent').value.trim();

    if (!content && uploadedFiles.length === 0) {
        showNotification("Please write something or upload an image");
        return;
    }

    const formData = new FormData();
    formData.append('content', content);

    uploadedFiles.forEach(file => formData.append('images[]', file));

    try {
        const response = await fetch('create_post.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        showNotification(data.message);

        // Success check is now AFTER the API call
        if (data.success) {
            document.getElementById('postContent').value = '';
            uploadedFiles = [];
            updateImagePreviews();
            uploadLabel.style.display = 'inline-block';
            addMoreBtn.style.display = 'none';
            loadPosts();
        }
    } catch (error) {
        showNotification('Failed to create post');
    }
}

// Load posts
async function loadPosts() {
    try {
        const response = await fetch('get_posts.php');
        const data = await response.json();

        if (data.success) {
            const postsFeed = document.getElementById('postsFeed');
            postsFeed.innerHTML = '';

            data.posts.forEach(p => {
                const div = document.createElement("div");
                div.className = "post";
                div.dataset.id = p.id;

                // 🔹 Dito ilalagay yung image parsing
                let imagesHTML = "";
                if (p.image) {
                    try {
                        const imageArray = JSON.parse(p.image);
                        if (Array.isArray(imageArray)) {
                            imagesHTML = imageArray.map(img =>
                                `<img src="${img}" style="max-width:50%;border-radius:10px;margin-bottom:15px;">`
                            ).join("");
                        }
                    } catch (e) {
                        imagesHTML = `<img src="${p.image}" style="max-width:100%;border-radius:10px;margin-bottom:15px;">`;
                    }
                }

                let commentsHTML = `
<div class="comment-section">
    <div class="comments" id="commentsContainer${p.id}"></div>
    <div class="comment-form">
        <input type="text" placeholder="Write a comment..." id="commentInput${p.id}">
        <button class="comment-btn">Comment</button>
    </div>
</div>`;

                div.innerHTML = `
<div class="post-header">
    <div class="avatar">${p.username[0].toUpperCase()}</div>
    <div class="user-info">
        <h4>${p.username} <span style="color:#666;font-weight:normal;">${p.email}</span></h4>
        <div class="meta">${p.created_at}</div>
    </div>
</div>
<div class="post-content">${p.content}</div>

${imagesHTML}   <!-- 🔹 Eto na yung bagong images -->

<div class="post-actions">
    <button class="action-btn ${p.user_liked ? "liked" : ""}" onclick="toggleLike(${p.id})">
        ❤️ <span class="like-count">${p.likes}</span>
    </button>
    ${p.is_owner ? `<button class="action-btn" onclick="deletePost(${p.id})">🗑 Delete</button>` : ""}
</div>
${commentsHTML}
`;

                postsFeed.appendChild(div);

                loadComments(p.id, document.getElementById(`commentsContainer${p.id}`));
            });
        }
    } catch (error) {
        console.error('Failed to load posts:', error);
    }
}

// Event delegation for comment buttons
document.getElementById('postsFeed').addEventListener('click', (e) => {
    if (e.target.classList.contains('comment-btn')) {
        const postDiv = e.target.closest('.post');
        const postId = postDiv.dataset.id;
        const input = postDiv.querySelector('input[type="text"]');
        submitComment(postId, input);
    }
});

// Dropdown toggle on click
if (dropbtn && dropdown) {
    dropbtn.addEventListener("click", () => {
        dropdown.classList.toggle("show");
    });
}

// Close dropdown on click outside
window.addEventListener("click", (e) => {
    if (!dropdown.contains(e.target) && e.target !== dropbtn) {
        dropdown.classList.remove("show");
    }
});

async function toggleLike(postId) {
    if (!currentUser) {
        showNotification("Please login first");
        return;
    }

    const formData = new FormData();
    formData.append('post_id', postId);

    try {
        const response = await fetch('toggle_like.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        if (data.success) loadPosts();
        else showNotification(data.message);
    } catch (error) {
        showNotification('Failed to like post');
    }
}

async function deletePost(postId) {
    if (!confirm("Delete this post?")) return;

    const formData = new FormData();
    formData.append('post_id', postId);

    try {
        const response = await fetch('delete_post.php', { method: 'POST', body: formData });
        const data = await response.json();
        showNotification(data.message);
        if (data.success) loadPosts();
    } catch (error) {
        showNotification('Failed to delete post');
    }
}

// Hamburger & Close button for mobile menu
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
const navbarCloseBtn = document.getElementById('close-btn');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        navbar.classList.add('active');
        hamburger.style.display = 'none';
        navbarCloseBtn.style.display = 'block';
    });
}

if (navbarCloseBtn) {
    navbarCloseBtn.addEventListener('click', () => {
        navbar.classList.remove('active');
        navbarCloseBtn.style.display = 'none';
        hamburger.style.display = 'block';
    });
}

// Modal handling
const loginModal = document.getElementById("loginModal");
const signUpModal = document.getElementById("signUpModal");

if (loginModal) document.querySelector(".close-login").onclick = () => loginModal.style.display = "none";
if (signUpModal) document.querySelector(".close-signup").onclick = () => signUpModal.style.display = "none";

function openLoginModal() { if (loginModal) loginModal.style.display = "flex"; }
function openSignUpModal() { if (signUpModal) signUpModal.style.display = "flex"; }
function closeModal(modal) { modal.style.display = "none"; }

[loginModal, signUpModal].forEach(modal => {
    modal.addEventListener('click', e => {
        if (e.target === modal) closeModal(modal);
    });
});

document.addEventListener('keydown', e => {
    if (e.key === "Escape") [loginModal, signUpModal].forEach(modal => closeModal(modal));
});


uploadLabel.addEventListener('click', () => {
    postImageInput.click();
});

addMoreBtn.addEventListener('click', () => {
    postImageInput.click();
});


postImageInput.addEventListener('change', (e) => {
    const files = Array.from(e.target.files);

    if (files.length === 0) return;

    uploadedFiles = uploadedFiles.concat(files);
    updateImagePreviews();

    uploadLabel.style.display = 'none';
    addMoreBtn.style.display = 'inline-block';

    // Clear input to allow re-uploading the same file
    postImageInput.value = '';
});

//  updateImagePreviews with proper index handling
function updateImagePreviews() {
    imagePreviews.innerHTML = '';

    uploadedFiles.forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = (evt) => {
            const wrapper = document.createElement('div');
            wrapper.style.position = 'relative';
            wrapper.style.display = 'inline-block';

            const img = document.createElement('img');
            img.src = evt.target.result;
            img.style.width = '80px';
            img.style.height = '80px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';

            const removeBtn = document.createElement('button');
            removeBtn.textContent = '×';
            removeBtn.style.position = 'absolute';
            removeBtn.style.top = '0';
            removeBtn.style.right = '0';
            removeBtn.style.background = 'rgba(0,0,0,0.5)';
            removeBtn.style.color = 'white';
            removeBtn.style.border = 'none';
            removeBtn.style.borderRadius = '50%';
            removeBtn.style.cursor = 'pointer';
            removeBtn.style.width = '20px';
            removeBtn.style.height = '20px';
            removeBtn.style.fontSize = '16px';
            removeBtn.style.lineHeight = '18px';
            removeBtn.style.padding = '0';

            //  Use data attribute to store actual index
            removeBtn.dataset.fileIndex = idx;
            removeBtn.addEventListener('click', (e) => {
                const indexToRemove = parseInt(e.target.dataset.fileIndex);
                uploadedFiles.splice(indexToRemove, 1);
                updateImagePreviews();

                if (uploadedFiles.length === 0) {
                    uploadLabel.style.display = 'inline-block';
                    addMoreBtn.style.display = 'none';
                }
            });

            wrapper.appendChild(img);
            wrapper.appendChild(removeBtn);
            imagePreviews.appendChild(wrapper);
        };
        reader.readAsDataURL(file);
    });
}

// Back to top
const backToTop = document.getElementById("backToTop");
if (backToTop) {
    window.onscroll = () => backToTop.style.display = window.scrollY > 200 ? "block" : "none";
    backToTop.onclick = () => window.scrollTo({ top: 0, behavior: "smooth" });
}

// Initialize
checkSession();