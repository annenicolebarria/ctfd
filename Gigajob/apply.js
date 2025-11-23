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
// Load job details from localStorage
const currentJob = JSON.parse(localStorage.getItem('currentJob'));

if (currentJob) {
    // Update job title and company
    const jobTitle = document.querySelector('.job-title');
    const companyName = document.querySelector('.company-name');

    if (jobTitle) jobTitle.textContent = currentJob.title;
    if (companyName) companyName.textContent = currentJob.company;

    // Update job summary
    const summaryText = document.querySelector('.job-summary-section p');
    if (summaryText) summaryText.textContent = currentJob.summary;

    // Update job responsibilities
    const responsibilitiesList = document.querySelector('.job-responsibilities-section ul');
    if (responsibilitiesList && currentJob.responsibilities) {
        responsibilitiesList.innerHTML = currentJob.responsibilities
            .map(resp => `<li>${resp}</li>`)
            .join('');
    }
}

// Handle form submission
const applicationForm = document.querySelector('.application-form');
if (applicationForm) {
    applicationForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const resume = document.getElementById('resume').value;
        const coverLetter = document.getElementById('cover-letter').value;
        const contact = document.getElementById('contact').value;

        if (resume && contact) {
            // Save application to localStorage with current job details
            if (currentJob) {
                let applications = JSON.parse(localStorage.getItem('applications') || '[]');

                // Check if already applied to this job
                const existingIndex = applications.findIndex(app => app.company === currentJob.company);

                if (existingIndex === -1) {
                    applications.push({
                        title: currentJob.title,
                        company: currentJob.company,
                        logo: currentJob.logo,
                        location: currentJob.location,
                        salary: currentJob.salary,
                        appliedDate: new Date().toISOString()
                    });
                    localStorage.setItem('applications', JSON.stringify(applications));
                }

                // Save the current company to show its conversation when messages page loads
                localStorage.setItem('activeConversation', currentJob.company);
            }

            // Show custom modal
            const modal = document.getElementById('successModal');
            const okBtn = document.getElementById('okBtn');
            modal.classList.add('active');

            // Handle OK button click
            const handleOk = () => {
                modal.classList.remove('active');
                okBtn.removeEventListener('click', handleOk);
                setTimeout(() => {
                    window.location.href = 'messages.html';
                }, 200);
            };

            okBtn.addEventListener('click', handleOk);            // Also allow closing by clicking overlay
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    handleOk();
                }
            });
        } else {
            alert('Please fill in all required fields.');
        }
    });
}

// Handle see more button
const seeMoreBtn = document.querySelector('.see-more-button');
const jobSummarySection = document.querySelector('.job-summary-section');
const jobResponsibilitiesSection = document.querySelector('.job-responsibilities-section');

if (seeMoreBtn && jobSummarySection && jobResponsibilitiesSection) {
    let expanded = false;
    seeMoreBtn.addEventListener('click', function () {
        if (!expanded) {
            // Show more details
            jobSummarySection.innerHTML += `<h3>Additional Details:</h3><p>Shift: Morning/Evening<br>Benefits: Free drinks, Employee discount, Flexible schedule<br>Requirements: High school graduate, Good communication skills</p>`;
            jobResponsibilitiesSection.innerHTML += `<li>Assist in inventory and restocking</li><li>Participate in team meetings and training</li>`;
            seeMoreBtn.innerHTML = `See less job description <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F29D38" stroke-width="2"><polyline points="18 15 12 9 6 15"></polyline></svg>`;
            expanded = true;
        } else {
            // Hide extra details
            location.reload(); // reload to reset to original
        }
    });
}

// Handle settings button
const settingsBtn = document.getElementById('settingsDropdownBtn');
const dropdown = document.getElementById('settingsDropdown');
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

// Handle navigation links (allow all to work)
// No preventDefault or alert, so all links work as expected

const resumeSelect = document.getElementById('resume');
if (resumeSelect) {
    let resumes = JSON.parse(localStorage.getItem('resumes') || '[]');
    if (resumes.length > 0) {
        resumeSelect.innerHTML = resumes.map(r => `<option>${r}</option>`).join('');
    }
}
