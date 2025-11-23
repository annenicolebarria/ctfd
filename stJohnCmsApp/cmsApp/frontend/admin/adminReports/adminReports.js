document.addEventListener('DOMContentLoaded', () => {
    
    const handleReportGeneration = (event) => {
        event.preventDefault(); // Stop the form from traditional submission

        const form = event.target.closest('form');
        if (!form) return;

        const button = event.target.closest('.generate-report-btn');
        if (!button) return;
        
        const reportType = form.dataset.reportType;
        const format = button.dataset.format;
        
        let startDate = '';
        let endDate = '';
        let url = `/stJohnCmsApp/cms.api/generateReport.php?type=${reportType}&format=${format}`;

        // Check if date inputs exist for this form
        const startDateInput = form.querySelector(`input[id*="TimeframeStart"]`);
        const endDateInput = form.querySelector(`input[id*="TimeframeEnd"]`);

        if (startDateInput && endDateInput) {
            startDate = startDateInput.value;
            endDate = endDateInput.value;

            if (!startDate || !endDate) {
                alert(`Please select both a Start Date and an End Date for the ${reportType} Report.`);
                return;
            }
            if (new Date(startDate) > new Date(endDate)) {
                alert('The Start Date cannot be after the End Date. Please check your date range.');
                return;
            }
            // Append dates to the URL
            url += `&start=${startDate}&end=${endDate}`;
        }
        
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Generating...';

        // --- Backend API Call ---
        fetch(url, {
            method: 'GET',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin'
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.blob();
        })
        .then(blob => {
            // Restore button text
            button.disabled = false;
            button.innerHTML = `<i class="fas fa-file-pdf"></i> PDF`;
            if(form.querySelector('label')) { // If form has labels, it's not the full-width button
                 button.innerHTML = `<i class="fas fa-file-pdf"></i> PDF`;
            } else {
                 button.innerHTML = `<i class="fas fa-file-pdf"></i> Generate PDF of All Clients`;
            }

            const downloadUrl = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = downloadUrl;
            a.download = `${reportType}_report_${new Date().toISOString().slice(0,10)}.pdf`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(downloadUrl);
            a.remove();
            alert('Report downloaded successfully!');
            
        })
        .catch(error => {
            // Restore button text
            button.disabled = false;
            if(form.querySelector('label')) {
                 button.innerHTML = `<i class="fas fa-file-pdf"></i> PDF`;
            } else {
                 button.innerHTML = `<i class="fas fa-file-pdf"></i> Generate PDF of All Clients`;
            }
            
            console.error('Report generation error:', error);
            alert(`❌ Error generating report:\n\n${error.message}\n\nPlease try again. If the problem persists, contact the system administrator.`);
        });
    };

    // Initialize listeners for ALL report buttons
    document.querySelectorAll('.generate-report-btn').forEach(button => {
        button.addEventListener('click', handleReportGeneration);
    });

    // Logout functionality
    const logoutLinks = document.querySelectorAll('#logoutLinkDesktop, #logoutLinkMobile');
    logoutLinks.forEach(link => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            if (confirm('Are you sure you want to log out?')) {
                window.location.href = link.getAttribute('href');
            }
        });
    });
});