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
// Job details data
const jobDetails = {
    'Cashier': {
        logo: 'img/5.png',
        banner: 'img/5.png',
        title: 'Cashier',
        company: 'Starbucks Philippines',
        location: 'C. Raymundo, Pasig',
        salary: '₱300/hr',
        summary: 'As a Starbucks Cashier/Barista, you will provide friendly, high-quality service to customers while preparing and serving beverages and food items according to Starbucks standards. You will be part of a team that creates a welcoming environment and ensures a positive customer experience.',
        responsibilities: [
            'Prepare and serve Starbucks beverages (coffee, tea, and other drinks) according to company recipes and standards.',
            'Greet customers warmly and provide excellent customer service.',
            'Handle cash register transactions accurately and efficiently.',
            'Maintain cleanliness and organization of the store, including workstations, dining area, and equipment.',
            'Follow all health and safety guidelines, including proper food handling and hygiene.'
        ]
    },
    'Lawnmower': {
        logo: 'img/2.png',
        banner: '',
        title: 'Lawnmower',
        company: 'Mr. Reyes',
        location: 'Cainta, Rizal',
        salary: '₱750/day',
        summary: 'Looking for a reliable individual to maintain and mow the lawn at a residential property. This is a one-time or recurring gig opportunity for someone with experience in lawn care and landscaping.',
        responsibilities: [
            'Mow the lawn using provided or personal lawn mowing equipment.',
            'Trim edges and ensure clean, neat lines around pathways and flower beds.',
            'Remove grass clippings and debris from the lawn area.',
            'Water plants and lawn if needed.',
            'Report any lawn issues or damages to the homeowner.'
        ]
    },
    'Babysitter': {
        logo: 'img/3.png',
        banner: '',
        title: 'Babysitter',
        company: 'Mrs. Cruz',
        location: 'Cainta, Rizal',
        salary: '₱650/day',
        summary: 'Seeking a responsible and caring babysitter to look after two children (ages 3 and 6) during weekdays. The ideal candidate should be patient, trustworthy, and have experience with young children.',
        responsibilities: [
            'Supervise and ensure the safety of children at all times.',
            'Prepare and serve meals and snacks for the children.',
            'Engage children in age-appropriate activities and play.',
            'Assist with homework and educational activities.',
            'Maintain a clean and organized environment for the children.',
            'Follow parents\' instructions regarding routines and discipline.'
        ]
    },
    'Barista': {
        logo: 'img/4.png',
        banner: '',
        title: 'Barista',
        company: 'Seattle\'s Best Coffee',
        location: 'Cainta, Rizal',
        salary: '₱650/day',
        summary: 'Join our team at Seattle\'s Best Coffee as a Barista! You will be responsible for crafting high-quality coffee beverages and providing exceptional customer service in a fast-paced café environment.',
        responsibilities: [
            'Prepare and serve a variety of coffee drinks including espresso, cappuccino, and specialty beverages.',
            'Take customer orders and handle cash and card transactions accurately.',
            'Maintain cleanliness of the coffee bar and equipment.',
            'Stock and organize coffee supplies and merchandise.',
            'Provide friendly and efficient customer service.',
            'Follow food safety and sanitation guidelines.'
        ]
    }
};

// Handle job card clicks
const jobCards = document.querySelectorAll('.job-card');
const detailPanel = document.querySelector('.job-detail-card');

jobCards.forEach(card => {
    card.addEventListener('click', function () {
        // Remove active class from all cards
        jobCards.forEach(c => c.classList.remove('active'));
        // Add active class to clicked card
        this.classList.add('active');

        // Get job title from the card
        const jobTitle = this.querySelector('.job-title').textContent;
        const job = jobDetails[jobTitle];

        if (job && detailPanel) {
            // Update detail panel content
            detailPanel.innerHTML = `
                <div class="job-header-banner">
                    ${job.banner ? `<img src="${job.banner}" alt="Banner" class="banner-image">` : ''}
                </div>
                
                <div class="job-detail-content">
                    <img src="${job.logo}" alt="${job.company}" class="detail-company-logo">
                    
                    <h2 class="detail-job-title">${job.title}</h2>
                    <p class="detail-company-name">${job.company}</p>
                    
                    <div class="detail-info">
                        <div class="info-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>${job.location}</span>
                        </div>
                        <div class="info-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>${job.salary}</span>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button class="apply-button">Apply</button>
                        <button class="save-button">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F29D38" stroke-width="2">
                                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                            </svg>
                            Save
                        </button>
                    </div>
                    
                    <div class="job-description">
                        <h3>Job Summary:</h3>
                        <p>${job.summary}</p>
                        
                        <h3>Key Responsibilities:</h3>
                        <ul>
                            ${job.responsibilities.map(resp => `<li>${resp}</li>`).join('')}
                        </ul>
                    </div>
                </div>
            `;

            // Re-attach event listeners for new buttons
            attachDetailPanelListeners();
        }
    });
});

// Function to save job to localStorage
function saveJobToStorage(jobData) {
    let savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');

    // Check if job already exists
    const existingIndex = savedJobs.findIndex(job => job.title === jobData.title);

    if (existingIndex === -1) {
        savedJobs.push(jobData);
        localStorage.setItem('savedJobs', JSON.stringify(savedJobs));
        return true;
    }
    return false;
}

// Function to remove job from localStorage
function removeJobFromStorage(jobTitle) {
    let savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
    savedJobs = savedJobs.filter(job => job.title !== jobTitle);
    localStorage.setItem('savedJobs', JSON.stringify(savedJobs));
}

// Function to check if job is saved
function isJobSaved(jobTitle) {
    const savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
    return savedJobs.some(job => job.title === jobTitle);
}

// Function to attach listeners to detail panel buttons
function attachDetailPanelListeners() {
    // Handle save button
    const saveButton = document.querySelector('.save-button');
    if (saveButton) {
        const jobTitle = document.querySelector('.detail-job-title').textContent;
        const svg = saveButton.querySelector('svg');

        // Check if already saved and update UI
        if (isJobSaved(jobTitle)) {
            svg.setAttribute('fill', '#F29D38');
        }

        saveButton.addEventListener('click', function () {
            const isFilled = svg.getAttribute('fill') === '#F29D38';
            const jobData = jobDetails[jobTitle];

            if (!isFilled) {
                // Save job
                const saved = saveJobToStorage({
                    title: jobData.title,
                    company: jobData.company,
                    logo: jobData.logo,
                    location: jobData.location,
                    salary: jobData.salary,
                    type: getJobType(jobTitle)
                });

                if (saved) {
                    svg.setAttribute('fill', '#F29D38');
                    showNotification('Job saved successfully!');
                }
            } else {
                // Remove job
                removeJobFromStorage(jobTitle);
                svg.setAttribute('fill', 'none');
                showNotification('Job removed from saved list');
            }
        });
    }

    // Handle apply button
    const applyButton = document.querySelector('.apply-button');
    if (applyButton) {
        applyButton.addEventListener('click', function () {
            const jobTitle = document.querySelector('.detail-job-title').textContent;
            const jobData = jobDetails[jobTitle];

            // Save current job to localStorage for apply page
            localStorage.setItem('currentJob', JSON.stringify(jobData));

            window.location.href = 'apply.html';
        });
    }
}

// Helper function to get job type from HTML
function getJobType(jobTitle) {
    const jobCard = Array.from(document.querySelectorAll('.job-card')).find(
        card => card.querySelector('.job-title').textContent === jobTitle
    );
    return jobCard ? jobCard.querySelector('.job-type').textContent : 'Part-time • Onsite';
}

// Initial attach for default content
attachDetailPanelListeners();

// Handle bookmark buttons
const bookmarkButtons = document.querySelectorAll('.bookmark-button');
bookmarkButtons.forEach(button => {
    button.addEventListener('click', function (e) {
        e.stopPropagation();
        const svg = this.querySelector('svg');
        const jobCard = this.closest('.job-card');
        const jobTitle = jobCard.querySelector('.job-title').textContent;
        const isFilled = svg.getAttribute('fill') === '#F29D38';

        if (!isFilled) {
            // Save job
            const jobData = jobDetails[jobTitle];
            const saved = saveJobToStorage({
                title: jobData.title,
                company: jobData.company,
                logo: jobData.logo,
                location: jobData.location,
                salary: jobData.salary,
                type: jobCard.querySelector('.job-type').textContent
            });

            if (saved) {
                svg.setAttribute('fill', '#F29D38');
            }
        } else {
            // Remove job
            removeJobFromStorage(jobTitle);
            svg.setAttribute('fill', 'none');
        }
    });

    // Check if job is already saved on page load
    const jobCard = button.closest('.job-card');
    const jobTitle = jobCard.querySelector('.job-title').textContent;
    const svg = button.querySelector('svg');
    if (isJobSaved(jobTitle)) {
        svg.setAttribute('fill', '#F29D38');
    }
});

// Handle save button in detail panel
// (Removed - now handled by attachDetailPanelListeners)

// Handle apply button
// (Removed - now handled by attachDetailPanelListeners)

// Handle search functionality
const findJobsButton = document.querySelector('.find-jobs-button');
const searchInput = document.querySelector('.search-input');
const locationInput = document.querySelector('.location-input');

if (findJobsButton) {
    findJobsButton.addEventListener('click', performSearch);
}

// Allow search on Enter key
if (searchInput) {
    searchInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });

    // Reset search when input is cleared
    searchInput.addEventListener('input', function () {
        if (this.value.trim() === '' && locationInput.value.trim() === '') {
            showAllJobs();
        }
    });
}

if (locationInput) {
    locationInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });

    // Reset search when input is cleared
    locationInput.addEventListener('input', function () {
        if (this.value.trim() === '' && searchInput.value.trim() === '') {
            showAllJobs();
        }
    });
}

function showAllJobs() {
    jobCards.forEach(card => {
        card.style.display = 'flex';
    });
}

function performSearch() {
    const searchValue = searchInput.value.trim().toLowerCase();
    const locationValue = locationInput.value.trim().toLowerCase();

    jobCards.forEach(card => {
        const jobTitle = card.querySelector('.job-title').textContent.toLowerCase();
        const companyName = card.querySelector('.company-name').textContent.toLowerCase();
        const jobDetails = card.querySelector('.job-details').textContent.toLowerCase();

        const matchesSearch = !searchValue ||
            jobTitle.includes(searchValue) ||
            companyName.includes(searchValue);

        const matchesLocation = !locationValue ||
            jobDetails.includes(locationValue);

        if (matchesSearch && matchesLocation) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

// Handle filter button
const filterButton = document.querySelector('.filter-button');
if (filterButton) {
    filterButton.addEventListener('click', function () {
        alert('Filter functionality - Coming soon!');
    });
}

// Handle navigation links
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        const linkHref = this.getAttribute('href');

        // Only prevent default and show alert for links without actual href
        if (linkHref === '#') {
            e.preventDefault();
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');

            const linkText = this.textContent;
            alert(`Navigating to: ${linkText}`);
        }
    });
});

// Handle settings button

function showNotification(message) {
    const notificationModal = document.getElementById('notificationModal');
    const notificationMessage = document.getElementById('notificationMessage');
    notificationMessage.textContent = message;
    notificationModal.style.display = 'block';
    setTimeout(() => {
        notificationModal.style.display = 'none';
    }, 1800);
}

