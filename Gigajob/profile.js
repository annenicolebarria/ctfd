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
// Modal functions
function showEditModal(title, currentValue, isTextarea, callback) {
    const modal = document.getElementById('editModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalInput = document.getElementById('modalInput');
    const modalTextarea = document.getElementById('modalTextarea');
    const saveBtn = document.getElementById('saveBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    modalTitle.textContent = title;

    if (isTextarea) {
        modalInput.style.display = 'none';
        modalTextarea.style.display = 'block';
        modalTextarea.value = currentValue;
    } else {
        modalInput.style.display = 'block';
        modalTextarea.style.display = 'none';
        modalInput.value = currentValue;
    }

    modal.classList.add('active');

    const handleSave = () => {
        const newValue = isTextarea ? modalTextarea.value : modalInput.value;
        if (newValue.trim()) {
            callback(newValue);
        }
        modal.classList.remove('active');
        saveBtn.removeEventListener('click', handleSave);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    const handleCancel = () => {
        modal.classList.remove('active');
        saveBtn.removeEventListener('click', handleSave);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    saveBtn.addEventListener('click', handleSave);
    cancelBtn.addEventListener('click', handleCancel);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleCancel();
        }
    });
}

function showInfoModal(title, message) {
    const modal = document.getElementById('infoModal');
    const infoTitle = document.getElementById('infoTitle');
    const infoMessage = document.getElementById('infoMessage');
    const okBtn = document.getElementById('infoOkBtn');

    infoTitle.textContent = title;
    infoMessage.textContent = message;
    modal.classList.add('active');

    const handleOk = () => {
        modal.classList.remove('active');
        okBtn.removeEventListener('click', handleOk);
    };

    okBtn.addEventListener('click', handleOk);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleOk();
        }
    });
}

// Handle edit details button - Open edit all modal
const editDetailsBtn = document.querySelector('.edit-details-btn');
if (editDetailsBtn) {
    editDetailsBtn.addEventListener('click', function () {
        showEditAllModal();
    });
}

// Handle edit icon buttons - Make sections editable
const editIconBtns = document.querySelectorAll('.edit-icon-btn');
editIconBtns.forEach(btn => {
    btn.addEventListener('click', function () {
        const sectionCard = this.closest('.section-card');
        const sectionName = sectionCard.querySelector('h2').textContent;

        if (sectionName === 'About') {
            const aboutText = sectionCard.querySelector('.about-text');
            const currentText = aboutText.textContent;
            showEditModal('Edit About', currentText, true, (newValue) => {
                aboutText.textContent = newValue;
            });
        } else if (sectionName === 'Work Experience') {
            showWorkExpModal();
        } else if (sectionName === 'Resume') {
            showResumeModal();
        }
    });
});

// Show Work Experience Modal
function showWorkExpModal() {
    const modal = document.getElementById('workExpModal');
    const saveBtn = document.getElementById('workExpSaveBtn');
    const cancelBtn = document.getElementById('workExpCancelBtn');

    modal.classList.add('active');

    const handleSave = () => {
        const jobTitle = document.getElementById('expJobTitle').value.trim();
        const company = document.getElementById('expCompany').value.trim();
        const duration = document.getElementById('expDuration').value.trim();
        const responsibilities = document.getElementById('expResponsibilities').value.trim();

        if (jobTitle && company && duration) {
            // Find the Work Experience section card
            const workExpSection = Array.from(document.querySelectorAll('.section-card'))
                .find(card => card.querySelector('h2').textContent === 'Work Experience');

            // Create new experience item
            const newExpItem = document.createElement('div');
            newExpItem.className = 'experience-item';
            newExpItem.style.marginTop = '2rem';
            newExpItem.innerHTML = `
                <div class="experience-header">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #F29D38 0%, #e08d28 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.2rem; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); flex-shrink: 0;">
                        ${company.charAt(0).toUpperCase()}
                    </div>
                    <div class="experience-info">
                        <h3 class="job-title-exp">${jobTitle}</h3>
                        <p class="company-name-exp">${company}</p>
                        <p class="job-duration">${duration}</p>
                    </div>
                    <button class="delete-exp-btn" title="Delete this experience">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                    </button>
                </div>
                <ul class="job-responsibilities">
                    ${responsibilities.split('\n').filter(r => r.trim()).map(r => `<li>${r.trim()}</li>`).join('')}
                </ul>
            `;

            // Find first experience item and insert before it, or append to section
            const firstExpItem = workExpSection.querySelector('.experience-item');
            if (firstExpItem) {
                firstExpItem.parentNode.insertBefore(newExpItem, firstExpItem);
            } else {
                workExpSection.appendChild(newExpItem);
            }

            // Clear form
            document.getElementById('expJobTitle').value = '';
            document.getElementById('expCompany').value = '';
            document.getElementById('expDuration').value = '';
            document.getElementById('expResponsibilities').value = '';

            modal.classList.remove('active');

            showInfoModal('Success', 'Work experience added successfully!');
        } else {
            showInfoModal('Required Fields', 'Please fill in Job Title, Company, and Duration.');
        }

        saveBtn.removeEventListener('click', handleSave);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    const handleCancel = () => {
        modal.classList.remove('active');
        saveBtn.removeEventListener('click', handleSave);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    saveBtn.addEventListener('click', handleSave);
    cancelBtn.addEventListener('click', handleCancel);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleCancel();
        }
    });
}

// Show Resume Upload Modal
function showResumeModal() {
    const modal = document.getElementById('resumeModal');
    const uploadBtn = document.getElementById('resumeUploadBtn');
    const cancelBtn = document.getElementById('resumeCancelBtn');
    const fileInput = document.getElementById('resumeFileInput');

    modal.classList.add('active');

    const handleUpload = () => {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            const fileName = file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB

            if (file.size > 5 * 1024 * 1024) {
                showInfoModal('File Too Large', 'Please select a file smaller than 5MB.');
                return;
            }

            // Update resume display
            document.querySelector('.file-name').textContent = fileName;
            const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            document.querySelector('.file-date').textContent = `Added ${today}`;

            // Save resume filename to localStorage
            let resumes = JSON.parse(localStorage.getItem('resumes') || '[]');
            if (!resumes.includes(fileName)) {
                resumes.push(fileName);
                localStorage.setItem('resumes', JSON.stringify(resumes));
            }

            modal.classList.remove('active');
            fileInput.value = '';

            showInfoModal('Success', 'Resume uploaded successfully!');
        }
        uploadBtn.removeEventListener('click', handleUpload);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    const handleCancel = () => {
        modal.classList.remove('active');
        fileInput.value = '';
        uploadBtn.removeEventListener('click', handleUpload);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    uploadBtn.addEventListener('click', handleUpload);
    cancelBtn.addEventListener('click', handleCancel);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleCancel();
        }
    });
}

// Handle settings button (right side)


// Handle navigation links
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#') {
            e.preventDefault();
            const linkText = this.textContent;
            showInfoModal('Coming Soon', `"${linkText}" page is under development.`);
        }
    });
});

// Show Edit All Modal
function showEditAllModal() {
    const modal = document.getElementById('editAllModal');
    const saveBtn = document.getElementById('editAllSaveBtn');
    const cancelBtn = document.getElementById('editAllCancelBtn');

    // Pre-fill current values
    document.getElementById('editName').value = document.querySelector('.profile-name').textContent;
    document.getElementById('editLocation').value = document.querySelector('.profile-location').textContent.trim();
    document.getElementById('editEmail').value = document.querySelector('.profile-email').textContent.trim();
    document.getElementById('editPhone').value = document.querySelector('.profile-phone').textContent.trim();

    modal.classList.add('active');

    const handleSave = () => {
        const name = document.getElementById('editName').value.trim();
        const location = document.getElementById('editLocation').value.trim();
        const email = document.getElementById('editEmail').value.trim();
        const phone = document.getElementById('editPhone').value.trim();

        if (name && location && email && phone) {
            document.querySelector('.profile-name').textContent = name;
            document.querySelector('.profile-location').childNodes[2].textContent = ' ' + location;
            document.querySelector('.profile-email').childNodes[2].textContent = ' ' + email;
            document.querySelector('.profile-phone').childNodes[2].textContent = ' ' + phone;

            modal.classList.remove('active');
            showInfoModal('Success', 'Profile details updated successfully!');
        } else {
            showInfoModal('Required Fields', 'Please fill in all fields.');
        }

        saveBtn.removeEventListener('click', handleSave);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    const handleCancel = () => {
        modal.classList.remove('active');
        saveBtn.removeEventListener('click', handleSave);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    saveBtn.addEventListener('click', handleSave);
    cancelBtn.addEventListener('click', handleCancel);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleCancel();
        }
    });
}

// Handle delete work experience buttons
document.addEventListener('click', function (e) {
    if (e.target.closest('.delete-exp-btn')) {
        const expItem = e.target.closest('.experience-item');
        const jobTitle = expItem.querySelector('.job-title-exp').textContent;

        showConfirmModal(
            'Delete Work Experience',
            `Are you sure you want to delete "${jobTitle}"?`,
            () => {
                expItem.remove();
                showInfoModal('Deleted', 'Work experience removed successfully.');
            }
        );
    }
});

// Handle delete resume button
const deleteResumeBtn = document.querySelector('.delete-resume-btn');
if (deleteResumeBtn) {
    deleteResumeBtn.addEventListener('click', function () {
        showConfirmModal(
            'Delete Resume',
            'Are you sure you want to delete your resume?',
            () => {
                document.querySelector('.file-name').textContent = 'No resume uploaded';
                document.querySelector('.file-date').textContent = '';
                showInfoModal('Deleted', 'Resume removed successfully.');
            }
        );
    });
}

// Confirmation Modal
function showConfirmModal(title, message, onConfirm) {
    const modal = document.createElement('div');
    modal.className = 'modal-overlay active';
    modal.innerHTML = `
        <div class="modal-content">
            <h2>${title}</h2>
            <p style="margin: 1rem 0; color: #666;">${message}</p>
            <div class="modal-buttons">
                <button class="cancel-btn" id="confirmCancelBtn">Cancel</button>
                <button class="confirm-btn" id="confirmOkBtn" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">Delete</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    const handleConfirm = () => {
        onConfirm();
        modal.remove();
    };

    const handleCancel = () => {
        modal.remove();
    };

    modal.querySelector('#confirmOkBtn').addEventListener('click', handleConfirm);
    modal.querySelector('#confirmCancelBtn').addEventListener('click', handleCancel);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleCancel();
        }
    });
}

// Handle upload avatar button
const uploadAvatarBtn = document.querySelector('.upload-avatar-btn');
if (uploadAvatarBtn) {
    uploadAvatarBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        showAvatarModal();
    });
}

// Show Avatar Upload Modal
function showAvatarModal() {
    const modal = document.getElementById('avatarModal');
    const uploadBtn = document.getElementById('avatarUploadBtn');
    const cancelBtn = document.getElementById('avatarCancelBtn');
    const fileInput = document.getElementById('avatarFileInput');

    modal.classList.add('active');

    const handleUpload = () => {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            const fileName = file.name;

            if (file.size > 2 * 1024 * 1024) {
                showInfoModal('File Too Large', 'Please select an image smaller than 2MB.');
                return;
            }

            if (!file.type.startsWith('image/')) {
                showInfoModal('Invalid File', 'Please select a valid image file.');
                return;
            }

            // Read and display the image
            const reader = new FileReader();
            reader.onload = function (e) {
                const avatarDiv = document.querySelector('.profile-avatar');
                avatarDiv.innerHTML = `
                    <img src="${e.target.result}" alt="Profile Picture" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
                `;
            };
            reader.readAsDataURL(file);

            modal.classList.remove('active');
            fileInput.value = '';

            showInfoModal('Success', 'Profile picture updated successfully!');
        }

        uploadBtn.removeEventListener('click', handleUpload);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    const handleCancel = () => {
        modal.classList.remove('active');
        fileInput.value = '';
        uploadBtn.removeEventListener('click', handleUpload);
        cancelBtn.removeEventListener('click', handleCancel);
    };

    uploadBtn.addEventListener('click', handleUpload);
    cancelBtn.addEventListener('click', handleCancel);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            handleCancel();
        }
    });
}
