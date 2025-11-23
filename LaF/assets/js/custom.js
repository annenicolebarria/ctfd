/**
 * Custom JavaScript for PLMUN Lost and Found Platform
 * Add your custom scripts here
 */

// Example: Initialize tooltips
$(document).ready(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

// Example: Confirmation dialog for delete actions
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

// Example: Auto-hide alerts after 2 seconds
setTimeout(function () {
    $('.alert').fadeOut('slow');
}, 2000);

// Example: Image preview before upload
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $(previewId).attr('src', e.target.result).show();
        }
        reader.readAsDataURL(input.files[0]);
    }
}
