document.addEventListener("DOMContentLoaded", () => {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));

    // If logged in, show name or adjust buttons
    if (currentUser) {
        console.log("Welcome back,", currentUser.name);
    }

    // When user clicks a ticket card
    document.querySelectorAll(".ticket-card").forEach(card => {
        card.addEventListener("click", () => {
            // If not logged in → go to login page
            if (!currentUser) {
                window.location.href = "login.html";
            }
            // If logged in → open ticket purchase page
            else {
                window.location.href = "login.html#ticketForm";
            }
        });
    });
});
function updateDateTime() {
    // Use Australian timezone (Brisbane = AEST, no daylight saving)
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZone: 'Australia/Brisbane' // change to 'Australia/Sydney' or others if needed
    };

    // Display current Australian date and time
    document.getElementById("currentDateTime").textContent =
        now.toLocaleString('en-AU', options) + " (AST)";

    // Get Australian hours/day for open/close logic
    const ausTime = new Date(now.toLocaleString('en-US', { timeZone: 'Australia/Brisbane' }));
    const day = ausTime.getDay(); // 0=Sunday, 6=Saturday
    const hour = ausTime.getHours();

    let isOpen = false;

    // Festival open from 10 PM to 5 AM (Fri–Sun)
    if ((hour >= 22 && day >= 5) || (hour < 5 && (day === 0 || day === 5 || day === 6))) {
        isOpen = true;
    }

    const statusEl = document.getElementById("openingStatus");
    if (isOpen) {
        statusEl.textContent = "🎶 OPEN NOW - PARTY MODE ON 🎶";
        statusEl.classList.add("open");
        statusEl.classList.remove("closed");
    } else {
        statusEl.textContent = "🔒 CLOSED - SEE YOU TONIGHT AT 10PM";
        statusEl.classList.add("closed");
        statusEl.classList.remove("open");
    }
}

// Run immediately and update every second
updateDateTime();
setInterval(updateDateTime, 1000);


const scrollTopBtn = document.getElementById("scrollTopBtn");

window.addEventListener("scroll", () => {
    if (window.scrollY > 200) {
        scrollTopBtn.classList.add("show");
    } else {
        scrollTopBtn.classList.remove("show");
    }
});

scrollTopBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
});

$(document).ready(function () {
    const loggedInUser = JSON.parse(localStorage.getItem('currentUser'));

    if (loggedInUser) {
        // Show welcome message and logout button
        $('#welcomeUser').text(`Welcome, ${loggedInUser.name}`).show();
        $('#logoutBtn').show();
        $('#loginBtn').hide();
    }

    // Logout handler
    $('#logoutBtn').click(function () {
        localStorage.removeItem('currentUser');
        location.reload(); // refresh to show LOGIN again
    });
});



document.addEventListener("DOMContentLoaded", () => {
    const loggedInUser = JSON.parse(localStorage.getItem("currentUser"));

    // Desktop elements
    const welcomeUser = document.getElementById("welcomeUser");
    const userName = document.getElementById("userName");
    const loginBtn = document.getElementById("loginBtn");
    const logoutBtn = document.getElementById("logoutBtn");

    // Mobile elements
    const mobileUserInfo = document.getElementById("mobileUserInfo");
    const mobileWelcomeUser = document.getElementById("mobileWelcomeUser");
    const mobileUserName = document.getElementById("mobileUserName");
    const mobileLoginBtn = document.getElementById("mobileLoginBtn");
    const mobileLogoutBtn = document.getElementById("mobileLogoutBtn");

    // === SHOW CORRECT STATE ===
    if (loggedInUser) {
        // Desktop view
        userName.textContent = loggedInUser.name;
        welcomeUser.style.display = "inline";
        logoutBtn.style.display = "inline-block";
        loginBtn.style.display = "none";

        // Mobile view
        mobileUserName.textContent = loggedInUser.name;
        mobileWelcomeUser.style.display = "inline";
        mobileLogoutBtn.style.display = "inline-block";
        mobileLoginBtn.style.display = "none";
        mobileUserInfo.style.display = "flex";
    } else {
        // Not logged in
        welcomeUser.style.display = "none";
        logoutBtn.style.display = "none";
        loginBtn.style.display = "inline-block";

        mobileWelcomeUser.style.display = "none";
        mobileLogoutBtn.style.display = "none";
        mobileLoginBtn.style.display = "inline-block";
        mobileUserInfo.style.display = "flex";
    }

    // === LOGOUT FUNCTION ===
    const handleLogout = () => {
        localStorage.removeItem("currentUser");
        location.reload();
    };

    logoutBtn.addEventListener("click", handleLogout);
    mobileLogoutBtn.addEventListener("click", handleLogout);
});
document.querySelectorAll("nav a").forEach(link => {
    link.addEventListener("click", () => {
        nav.classList.remove("active");
        burger.classList.remove("active");
    });
});
