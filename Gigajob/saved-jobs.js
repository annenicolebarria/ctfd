document.addEventListener('DOMContentLoaded', function () {
    const settingsBtn = document.getElementById('settingsDropdownBtn');
    const dropdown = document.getElementById('settingsDropdown');
    const logoutBtn = document.getElementById('logoutBtn');

    if (settingsBtn && dropdown) {
        settingsBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        document.addEventListener('click', function (e) {
            if (!settingsBtn.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    }
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function (e) {
            e.preventDefault();
            window.location.href = 'index.html';
        });
    }
});
// Load saved jobs from localStorage
function loadSavedJobs() {
    let savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
    // Force logo for Cashier job to img/1.png
    savedJobs = savedJobs.map(job => {
        if (job.title === 'Cashier') {
            return {
                ...job, logo: 'img/1.png', responsibilities: [
                    'Prepare and serve Starbucks beverages',
                    'Greet customers warmly',
                    'Handle cash register transactions',
                    'Maintain cleanliness',
                    'Follow health and safety guidelines'
                ]
            };
        }
        if (job.title === 'Lawnmower') {
            return {
                ...job, responsibilities: [
                    'Mow the lawn',
                    'Trim edges',
                    'Remove grass clippings',
                    'Water plants',
                    'Report lawn issues'
                ]
            };
        }
        if (job.title === 'Barista') {
            return {
                ...job, responsibilities: [
                    'Prepare coffee drinks',
                    'Take customer orders',
                    'Maintain cleanliness',
                    'Stock supplies',
                    'Provide customer service'
                ]
            };
        }
        return job;
    });
    const grid = document.querySelector('.saved-jobs-grid');

    if (savedJobs.length === 0) {
        showEmptyState();
        return;
    }

    grid.innerHTML = savedJobs.map(job => `
        <div class="job-card" data-job-title="${job.title}">
            <img src="${job.logo}" alt="${job.company}" class="company-logo">
            <div class="job-info">
                <h3 class="job-title">${job.title}</h3>
                <p class="company-name">${job.company}</p>
                <p class="job-details">${job.salary}  •  ${job.location}</p>
                <p class="job-type">${job.type}</p>
                <button class="see-desc-btn" style="margin-top:0.5rem; padding:0.4rem 1rem; border-radius:8px; background:#F29D38; color:#fff; border:none;">See All Job Description</button>
            </div>
            <div class="job-actions">
                <button class="apply-btn">Apply</button>
                <button class="remove-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </button>
            </div>
        </div>
    `).join('');

    // Reattach event listeners
    attachEventListeners();
    // Attach see-desc-btn listeners
    setTimeout(() => {
        document.querySelectorAll('.see-desc-btn').forEach((btn, idx) => {
            btn.onclick = function () {
                showJobDescriptionModal(savedJobs[idx]);
            };
        });
    }, 100);
}

// Show notification modal
function showNotification(message) {
    const notificationModal = document.getElementById('notificationModal');
    const notificationMessage = document.getElementById('notificationMessage');
    notificationMessage.textContent = message;
    notificationModal.style.display = 'block';
    setTimeout(() => {
        notificationModal.style.display = 'none';
    }, 1800);
}

// Attach event listeners to dynamically loaded content
function attachEventListeners() {
    // Handle apply button clicks
    const applyButtons = document.querySelectorAll('.apply-btn');
    applyButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Save job to localStorage before navigating
            const jobCard = this.closest('.job-card');
            const jobTitle = jobCard.querySelector('.job-title').textContent;
            let savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
            const jobData = savedJobs.find(job => job.title === jobTitle);
            if (jobData) {
                localStorage.setItem('currentJob', JSON.stringify(jobData));
            }
            showNotification('Job saved successfully!');
            setTimeout(() => {
                window.location.href = 'apply.html';
            }, 1800);
        });
    });

    // Handle remove button clicks
    const removeButtons = document.querySelectorAll('.remove-btn');
    removeButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.stopPropagation();
            const jobCard = this.closest('.job-card');
            const jobTitle = jobCard.querySelector('.job-title').textContent;
            showConfirmModal(jobTitle, jobCard);
        });
    });
}

// Show confirmation modal
function showConfirmModal(jobTitle, jobCard) {
    const modal = document.getElementById('confirmModal');
    const message = document.getElementById('modalMessage');
    const confirmBtn = document.getElementById('confirmBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    message.textContent = `Are you sure you want to remove "${jobTitle}" from your saved jobs?`;
    modal.classList.add('active');

    // Handle confirm
    const handleConfirm = () => {
        // Remove from localStorage
        let savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
        savedJobs = savedJobs.filter(job => job.title !== jobTitle);
        localStorage.setItem('savedJobs', JSON.stringify(savedJobs));

        // Animate removal
        jobCard.style.transition = 'opacity 0.3s, transform 0.3s';
        jobCard.style.opacity = '0';
        jobCard.style.transform = 'scale(0.9)';

        setTimeout(() => {
            jobCard.remove();
            // Check if no more jobs left
            const remainingJobs = document.querySelectorAll('.job-card');
            if (remainingJobs.length === 0) {
                showEmptyState();
            }
        }, 300);

        modal.classList.remove('active');
        confirmBtn.removeEventListener('click', handleConfirm);
        cancelBtn.removeEventListener('click', handleCancel);
        showNotification('Job removed from saved list!');
    };

    // Handle cancel
    const handleCancel = () => {
        modal.classList.remove('active');
        confirmBtn.removeEventListener('click', handleConfirm);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    confirmBtn.addEventListener('click', handleConfirm);
    cancelBtn.addEventListener('click', handleCancel);

    // Close on overlay click
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleCancel();
        }
    });
}

// Show job description modal
function showJobDescriptionModal(job) {
    let modal = document.getElementById('jobDescriptionModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'jobDescriptionModal';
        modal.style.position = 'fixed';
        modal.style.top = '50%';
        modal.style.left = '50%';
        modal.style.transform = 'translate(-50%, -50%)';
        modal.style.background = '#fff';
        modal.style.boxShadow = '0 4px 24px rgba(0,0,0,0.15)';
        modal.style.borderRadius = '16px';
        modal.style.padding = '2rem 2.5rem';
        modal.style.zIndex = '9999';
        modal.style.textAlign = 'left';
        modal.innerHTML = `
            <h2 style='margin-bottom:0.5rem;'>${job.title} - ${job.company}</h2>
            <p><strong>Location:</strong> ${job.location}</p>
            <p><strong>Salary:</strong> ${job.salary}</p>
            <p><strong>Type:</strong> ${job.type}</p>
            <p><strong>Responsibilities:</strong></p>
            <ul>${(job.responsibilities || ['No details available']).map(r => `<li>${r}</li>`).join('')}</ul>
            <button id='closeJobDescBtn' style='margin-top:1rem; padding:0.5rem 1.2rem; border-radius:8px; background:#F29D38; color:#fff; border:none;'>Close</button>
        `;
        document.body.appendChild(modal);
        document.getElementById('closeJobDescBtn').onclick = function () {
            modal.remove();
        };
    }
}

// Load saved jobs on page load
loadSavedJobs();

// Show empty state when no jobs are saved
function showEmptyState() {
    const grid = document.querySelector('.saved-jobs-grid');
    grid.innerHTML = `
        <div class="empty-state">
            <h2>No saved jobs yet</h2>
            <p>Start browsing and save jobs you're interested in!</p>
            <button class="browse-jobs-btn" onclick="window.location.href='home.html'">Browse Jobs</button>
        </div>
    `;
}

// Handle settings button


// Handle navigation links
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        const linkHref = this.getAttribute('href');

        // Only prevent default and show alert for links without actual href
        if (linkHref === '#') {
            e.preventDefault();
            const linkText = this.textContent;
            alert(`Navigating to: ${linkText}`);
        }
    });
});
