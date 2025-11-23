// Real-time notification handling
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Echo for real-time notifications
    if (typeof Echo !== 'undefined') {
        // Listen for notification broadcasts
        Echo.channel('notifications')
            .listen('.notification.received', (e) => {
                console.log('Notification received:', e);
                
                // Show browser notification if permission is granted
                if (Notification.permission === 'granted') {
                    showBrowserNotification(e);
                } else if (Notification.permission !== 'denied') {
                    Notification.requestPermission().then(permission => {
                        if (permission === 'granted') {
                            showBrowserNotification(e);
                        }
                    });
                }
                
                // Update notification center if it exists
                if (window.Livewire) {
                    Livewire.dispatch('refreshNotifications');
                }
                
                // Show toast notification
                showToastNotification(e);
            });
    }
    
    // Request notification permission on page load
    if (Notification.permission === 'default') {
        Notification.requestPermission();
    }
});

function showBrowserNotification(notification) {
    const notificationObj = new Notification(notification.title, {
        body: notification.message,
        icon: '/images/natura_logo.png',
        badge: '/images/natura_logo.png',
        tag: 'natura-notification',
        requireInteraction: false,
        silent: false
    });
    
    // Auto close after 5 seconds
    setTimeout(() => {
        notificationObj.close();
    }, 5000);
    
    // Handle click on notification
    notificationObj.onclick = function() {
        window.focus();
        notificationObj.close();
        
        // Dispatch event to open notification center
        if (window.Livewire) {
            Livewire.dispatch('toggleNotifications');
        }
    };
}

function showToastNotification(notification) {
    // Check if toastr is available
    if (typeof toastr !== 'undefined') {
        toastr.info(notification.message, notification.title, {
            closeButton: true,
            progressBar: true,
            timeOut: 5000,
            extendedTimeOut: 2000,
            positionClass: 'toast-top-right'
        });
    } else {
        // Fallback to simple alert
        console.log(`Notification: ${notification.title} - ${notification.message}`);
    }
}

// Function to refresh notification count
function refreshNotificationCount() {
    if (window.Livewire) {
        Livewire.dispatch('refreshNotifications');
    }
}

// Refresh notifications every 30 seconds as fallback
setInterval(refreshNotificationCount, 30000);
