document.addEventListener('DOMContentLoaded', function () {
    // ...existing code...
    const settingsBtn = document.getElementById('settingsDropdownBtn');
    const dropdown = document.getElementById('settingsDropdown');
    const logoutBtn = document.getElementById('logoutBtn');

    settingsBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.toggle('show');
    });

    document.addEventListener('click', function (e) {
        if (!settingsBtn.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });

    logoutBtn.addEventListener('click', function (e) {
        e.preventDefault();
        window.location.href = 'index.html';
    });
});
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('postJobForm');
    const modal = document.getElementById('postConfirmModal');
    const okBtn = document.getElementById('postConfirmBtn');

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        modal.classList.add('active');
    });

    okBtn.addEventListener('click', function () {
        modal.classList.remove('active');
        form.reset();
    });

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.classList.remove('active');
        }
    });
});
