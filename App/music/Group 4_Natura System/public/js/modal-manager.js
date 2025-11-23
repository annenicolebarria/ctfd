/**
 * Centralized Modal Management System
 * Handles all modal operations across the application
 */

class ModalManager {
    constructor() {
        this.initialized = false;
        this.eventListenersSetup = false;
        this.init();
    }

    init() {
        // Prevent multiple initializations
        if (this.initialized) {
            console.log('Modal manager already initialized, skipping...');
            return;
        }
        
        this.initialized = true;
        console.log('=== INITIALIZING MODAL MANAGER ===');
        
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setupEventListeners());
        } else {
            this.setupEventListeners();
        }
    }

    setupEventListeners() {
        // Prevent duplicate event listener setup
        if (this.eventListenersSetup) {
            console.log('Event listeners already setup, skipping...');
            return;
        }
        
        this.eventListenersSetup = true;
        console.log('=== SETTING UP EVENT LISTENERS ===');
        
        // Clean up existing event listeners first
        this.cleanupEventListeners();
        
        // Listen for Livewire events
        if (typeof Livewire !== 'undefined') {
            console.log('Setting up Livewire event listeners...');
            
            // Add to Cart Modal
            Livewire.on('openAddToCartModal', (event) => {
                console.log('=== OPENING ADD TO CART MODAL ===');
                console.log('Event data:', event);
                console.log('Modal manager available:', !!this);
                this.openModal('addToCart');
            });

            // Buy Now Modal
            Livewire.on('openBuyNowModal', (event) => {
                console.log('=== OPENING BUY NOW MODAL ===');
                console.log('Event data:', event);
                console.log('Modal manager available:', !!this);
                this.openModal('toBuyNow');
            });

            // Buy Now Modal from Component
            Livewire.on('openBuyNowModalFromComponent', (event) => {
                console.log('=== OPENING BUY NOW MODAL FROM COMPONENT ===');
                console.log('Event data:', event);
                this.openModal('toBuyNow');
            });

            // Cancel Order Modal
            Livewire.on('openCancelModal', () => {
                console.log('=== OPENING CANCEL ORDER MODAL ===');
                console.log('Modal manager available:', !!this);
                console.log('Attempting to open cancelModal');
                this.openModal('cancelModal');
            });

            // Close Modal Event
            Livewire.on('closeModal', () => {
                console.log('=== CLOSING ALL MODALS ===');
                this.closeAllModals();
            });

            // Close Specific Modal Event
            Livewire.on('closeSpecificModal', (event) => {
                console.log('=== CLOSING SPECIFIC MODAL ===');
                console.log('Modal ID:', event.modalId);
                if (event.modalId) {
                    this.closeModal(event.modalId);
                } else {
                    this.closeAllModals();
                }
            });

            // Cleanup Modals Event
            Livewire.on('cleanupModals', () => {
                console.log('=== CLEANING UP MODALS ===');
                this.cleanupModals();
            });

            // Reinitialize modals after Livewire updates
            Livewire.hook('message.processed', (message, component) => {
                console.log('Livewire message processed - reinitializing modals');
                this.setupModalEventListeners();
                this.setupGlobalCloseHandlers();
                this.initUI();
            });
            
            // Also reinitialize on component updates
            Livewire.hook('element.updated', (el, component) => {
                console.log('Livewire element updated - reinitializing UI');
                this.setupGlobalCloseHandlers();
                this.initUI();
            });
            
            // Reinitialize on Livewire navigation
            Livewire.hook('navigated', (url, page) => {
                console.log('Livewire navigated - reinitializing everything');
                this.setupModalEventListeners();
                this.setupGlobalCloseHandlers();
                this.initUI();
            });
            
            // Reinitialize on Livewire load
            Livewire.hook('load', (page) => {
                console.log('Livewire load - reinitializing everything');
                this.setupModalEventListeners();
                this.setupGlobalCloseHandlers();
                this.initUI();
            });
        }

        // Setup modal event listeners for proper cleanup
        this.setupModalEventListeners();
        
        // Setup global close button handler
        this.setupGlobalCloseHandlers();
    }

    setupModalEventListeners() {
        // Remove existing event listeners to prevent duplicates
        $('#addToCart').off('hidden.bs.modal');
        $('#addToCart .btn-close').off('click');
        $('#toBuyNow').off('hidden.bs.modal');
        $('#toBuyNow .btn-close').off('click');
        $('#cancel').off('hidden.bs.modal');
        $('#cancel .btn-close').off('click');

        // Add to Cart Modal
        $('#addToCart').on('hidden.bs.modal', () => {
            console.log('Add to Cart modal closed');
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('closedModal');
            }
        });

        // Add to Cart Modal close button - use event delegation
        $(document).off('click', '#addToCart .btn-close').on('click', '#addToCart .btn-close', (e) => {
            e.preventDefault();
            e.stopPropagation();
            console.log('Add to Cart close button clicked');
            $('#addToCart').modal('hide');
        });

        // Buy Now Modal
        $('#toBuyNow').on('hidden.bs.modal', () => {
            console.log('Buy Now modal closed');
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('closedModal');
            }
        });

        // Buy Now Modal close button - use event delegation
        $(document).off('click', '#toBuyNow .btn-close').on('click', '#toBuyNow .btn-close', (e) => {
            e.preventDefault();
            e.stopPropagation();
            console.log('Buy Now close button clicked');
            $('#toBuyNow').modal('hide');
        });

        // Cancel Order Modal
        $('#cancel').on('hidden.bs.modal', () => {
            console.log('Cancel Order modal closed');
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('closedModal');
            }
        });

        // Cancel Order Modal close button - use event delegation
        $(document).off('click', '#cancel .btn-close').on('click', '#cancel .btn-close', (e) => {
            e.preventDefault();
            e.stopPropagation();
            console.log('Cancel Order close button clicked');
            $('#cancel').modal('hide');
        });
    }

    setupGlobalCloseHandlers() {
        // Global click handler for all close buttons
        $(document).off('click', '.btn-close[data-bs-dismiss="modal"]').on('click', '.btn-close[data-bs-dismiss="modal"]', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Close button clicked:', this);
            
            // Find the parent modal
            const modal = $(this).closest('.modal');
            if (modal.length > 0) {
                const modalId = modal.attr('id');
                console.log('Closing modal:', modalId);
                
                // Use modal manager's close method for better handling
                if (modalManager) {
                    modalManager.closeModal(modalId);
                } else {
                    // Fallback to direct Bootstrap method
                    modal.modal('hide');
                }
            }
        });
        
        // Also handle clicks on modal backdrop
        $(document).off('click', '.modal').on('click', '.modal', function(e) {
            if (e.target === this) {
                console.log('Modal backdrop clicked, closing modal');
                const modalId = $(this).attr('id');
                if (modalManager) {
                    modalManager.closeModal(modalId);
                } else {
                    $(this).modal('hide');
                }
            }
        });
        
        // Handle modal close events for Bootstrap 5
        document.addEventListener('hidden.bs.modal', function(event) {
            console.log('Bootstrap 5 modal hidden event triggered');
            if (modalManager) {
                modalManager.cleanupBackdrop();
            }
            
            // Handle cancel modal close specifically
            if (event.target.id === 'cancelModal') {
                console.log('Cancel modal closed - dispatching closedModal event');
                if (typeof Livewire !== 'undefined') {
                    Livewire.dispatch('closedModal');
                }
            }
        });
        
        // Handle modal close events for jQuery Bootstrap
        if (typeof $ !== 'undefined') {
            $(document).on('hidden.bs.modal', '.modal', function() {
                console.log('jQuery Bootstrap modal hidden event triggered');
                if (modalManager) {
                    modalManager.cleanupBackdrop();
                }
                
                // Handle cancel modal close specifically
                if (this.id === 'cancelModal') {
                    console.log('Cancel modal closed - dispatching closedModal event');
                    if (typeof Livewire !== 'undefined') {
                        Livewire.dispatch('closedModal');
                    }
                }
            });
        }
        
        // Global event listener for Livewire events (fallback)
        if (typeof Livewire !== 'undefined') {
            Livewire.on('openAddToCartModal', (event) => {
                console.log('=== GLOBAL ADD TO CART MODAL EVENT ===');
                console.log('Event data:', event);
                this.openModal('addToCart');
            });
            
            Livewire.on('openBuyNowModal', (event) => {
                console.log('=== GLOBAL BUY NOW MODAL EVENT ===');
                console.log('Event data:', event);
                this.openModal('toBuyNow');
            });
        }
    }

    cleanupEventListeners() {
        console.log('Cleaning up existing event listeners...');
        
        // Remove Livewire event listeners
        if (typeof Livewire !== 'undefined') {
            try {
                // Remove all Livewire event listeners
                Livewire.off('openAddToCartModal');
                Livewire.off('openBuyNowModal');
                Livewire.off('openBuyNowModalFromComponent');
                Livewire.off('openCancelModal');
                Livewire.off('closeModal');
                Livewire.off('closeSpecificModal');
                Livewire.off('cleanupModals');
                console.log('Livewire event listeners cleaned up');
            } catch (error) {
                console.warn('Error cleaning up Livewire listeners:', error);
            }
        }
        
        // Reset the event listeners setup flag
        this.eventListenersSetup = false;
        
        // Remove jQuery event listeners
        if (typeof $ !== 'undefined') {
            $(document).off('click', '#addToCart .btn-close');
            $(document).off('click', '#toBuyNow .btn-close');
            $(document).off('click', '.modal');
            $(document).off('hidden.bs.modal', '.modal');
        }
        
        // Remove DOM event listeners
        document.removeEventListener('hidden.bs.modal', this.handleModalClose);
    }

    openModal(modalId) {
        console.log(`Opening modal: ${modalId}`);
        
        // First, close any existing modals
        this.closeAllModals();
        
        const modalElement = document.getElementById(modalId);
        
        if (modalElement) {
            console.log(`Modal ${modalId} found, initializing...`);
            console.log('Modal element:', modalElement);
            console.log('Modal classes:', modalElement.className);
            console.log('Modal display style:', modalElement.style.display);
            
            try {
                // Try Bootstrap 5 first
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    console.log('Using Bootstrap 5 modal');
                    const bsModal = new bootstrap.Modal(modalElement, {
                        backdrop: true,
                        keyboard: true,
                        focus: true
                    });
                    bsModal.show();
                    console.log('Bootstrap 5 modal shown');
                    return;
                }
                
                // Try jQuery Bootstrap modal
                if (typeof $ !== 'undefined' && $.fn.modal) {
                    console.log('Using jQuery Bootstrap modal');
                    const $modal = $(modalElement);
                    
                    // Destroy existing modal instance if it exists
                    if ($modal.data('bs.modal')) {
                        $modal.modal('dispose');
                    }
                    
                    // Initialize and show modal
                    $modal.modal({
                        backdrop: true,
                        keyboard: true,
                        show: true,
                        focus: true
                    });
                    console.log('jQuery Bootstrap modal shown');
                    return;
                }
                
                // Manual fallback
                console.log('Using manual modal opening');
                modalElement.classList.add('show');
                modalElement.style.display = 'block';
                modalElement.setAttribute('aria-modal', 'true');
                modalElement.setAttribute('role', 'dialog');
                document.body.classList.add('modal-open');
                
                // Add backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
                console.log('Manual modal shown');
                
            } catch (error) {
                console.error(`Error opening modal ${modalId}:`, error);
            }
        } else {
            console.warn(`Modal ${modalId} not found in DOM - this is normal if the modal is not included on the current page`);
        }
    }

    closeModal(modalId) {
        console.log(`Closing modal: ${modalId}`);
        
        const modalElement = document.getElementById(modalId);
        if (modalElement) {
            try {
                // Try Bootstrap 5 first
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const bsModal = bootstrap.Modal.getInstance(modalElement);
                    if (bsModal) {
                        console.log(`Using Bootstrap 5 modal instance for ${modalId}`);
                        bsModal.hide();
                        return;
                    }
                }
                
                // Try jQuery Bootstrap modal
                if (typeof $ !== 'undefined' && $.fn.modal) {
                    const $modal = $(modalElement);
                    console.log(`Using jQuery Bootstrap modal hide for ${modalId}`);
                    $modal.modal('hide');
                    
                    // Ensure backdrop is removed
                    setTimeout(() => {
                        this.cleanupBackdrop();
                    }, 150);
                    return;
                }
                
                // Manual fallback
                console.log(`Using manual fallback for ${modalId}`);
                this.manualCloseModal(modalElement);
                
            } catch (error) {
                console.error(`Error closing modal ${modalId}:`, error);
                // Manual fallback
                this.manualCloseModal(modalElement);
            }
        } else {
            console.warn(`Modal ${modalId} not found in DOM`);
        }
    }
    
    manualCloseModal(modalElement) {
        console.log('Using manual modal close');
        
        // Hide the modal
        modalElement.classList.remove('show');
        modalElement.style.display = 'none';
        modalElement.setAttribute('aria-hidden', 'true');
        modalElement.removeAttribute('aria-modal');
        modalElement.removeAttribute('role');
        
        // Clean up backdrop and body
        this.cleanupBackdrop();
    }
    
    cleanupBackdrop() {
        // Remove all backdrops
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => backdrop.remove());
        
        // Reset body classes and styles
        document.body.classList.remove('modal-open');
        document.body.style.paddingRight = '';
        document.body.style.overflow = '';
        
        console.log('Backdrop cleanup completed');
    }

    closeAllModals() {
        console.log('Closing all modals...');
        
        // Try Bootstrap 5 first
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modals = document.querySelectorAll('.modal.show');
            modals.forEach(modal => {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) {
                    bsModal.hide();
                }
            });
        }
        
        // Try jQuery Bootstrap modal
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('.modal').modal('hide');
        }
        
        // Manual cleanup
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            modal.removeAttribute('aria-modal');
            modal.removeAttribute('role');
        });
        
        // Clean up backdrop and body
        this.cleanupBackdrop();
        
        console.log('All modals closed');
    }

    initUI() {
        console.log('Initializing UI components...');
        
        // Reinitialize Bootstrap tooltips
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            $('[data-bs-toggle="tooltip"]').each(function() {
                new bootstrap.Tooltip(this);
            });
        }
        
        // Reinitialize Bootstrap popovers
        if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
            $('[data-bs-toggle="popover"]').each(function() {
                new bootstrap.Popover(this);
            });
        }
        
        // Ensure modals are properly initialized
        $('.modal').each(function() {
            if (!$(this).data('bs.modal')) {
                $(this).modal({
                    backdrop: true,
                    keyboard: true,
                    show: false
                });
            }
        });
    }

    cleanupModals() {
        console.log('Cleaning up modals...');
        
        // Remove all modal backdrops
        $('.modal-backdrop').remove();
        
        // Remove modal-open class
        $('body').removeClass('modal-open');
        
        // Reset body styles
        $('body').css({
            'padding-right': '',
            'overflow': ''
        });
        
        // Hide all modals
        $('.modal').removeClass('show').css('display', 'none');
        
        // Force cleanup of any stuck Bootstrap modals
        if (typeof bootstrap !== 'undefined') {
            document.querySelectorAll('.modal').forEach(modal => {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) {
                    bsModal.dispose();
                }
            });
        }
        
        console.log('Modal cleanup completed');
}

// Initialize the modal manager
let modalManager = null;

// Function to safely initialize modal manager
function initializeModalManager() {
    if (!modalManager) {
        console.log('=== CREATING NEW MODAL MANAGER ===');
        modalManager = new ModalManager();
        window.modalManager = modalManager; // Make it globally available
        return modalManager;
    } else if (modalManager && !modalManager.eventListenersSetup) {
        console.log('=== REINITIALIZING EXISTING MODAL MANAGER ===');
        modalManager.setupEventListeners();
        return modalManager;
    }
    return modalManager;
}

// Initialize on Livewire init
document.addEventListener('livewire:init', function() {
    console.log('Livewire init - setting up modal manager');
    initializeModalManager();
});

// Also initialize on Livewire navigation
document.addEventListener('livewire:navigated', function() {
    console.log('Livewire navigated - reinitializing modal manager');
    if (modalManager) {
        // Clean up existing listeners first
        modalManager.cleanupEventListeners();
        // Reset initialization flags
        modalManager.initialized = false;
        modalManager.eventListenersSetup = false;
        // Reinitialize everything
        modalManager.init();
        console.log('Modal manager fully reinitialized after navigation');
    } else {
        initializeModalManager();
    }
});

// Fallback initialization if Livewire is already loaded
if (typeof Livewire !== 'undefined' && Livewire.version) {
    console.log('Livewire already loaded - initializing modal manager immediately');
    initializeModalManager();
}

// Also try to initialize on DOM ready as final fallback
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM ready - checking modal manager');
    if (!modalManager) {
        initializeModalManager();
    }
});

// Additional fallback for navigation issues
window.addEventListener('load', function() {
    console.log('Window loaded - final modal manager check');
    if (!modalManager) {
        initializeModalManager();
    }
});

// Additional fallback for navigation issues
window.addEventListener('popstate', function() {
    console.log('Page navigation detected - reinitializing modal manager');
    setTimeout(() => {
        if (modalManager) {
            modalManager.eventListenersSetup = false;
            modalManager.setupModalEventListeners();
            modalManager.setupGlobalCloseHandlers();
            modalManager.initUI();
        } else {
            initializeModalManager();
        }
    }, 100);
});

// Reinitialize on any page change
window.addEventListener('beforeunload', function() {
    console.log('Page unloading - cleaning up modal manager');
    if (modalManager) {
        modalManager.cleanupModals();
    }
});

// Global functions for direct modal access
window.openAddToCartModal = function(productId, productData) {
    console.log('=== GLOBAL ADD TO CART MODAL FUNCTION ===');
    console.log('Product ID:', productId);
    console.log('Product Data:', productData);
    
    if (modalManager) {
        modalManager.openModal('addToCart');
    } else {
        console.error('Modal manager not available');
        // Fallback
        const modal = document.getElementById('addToCart');
        if (modal && typeof bootstrap !== 'undefined') {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    }
};

// Global function to close Buy Now modal
window.closeBuyNowModal = function() {
    console.log('=== CLOSING BUY NOW MODAL VIA GLOBAL FUNCTION ===');
    console.log('Modal manager available:', !!modalManager);
    console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
    console.log('jQuery available:', typeof $ !== 'undefined');
    
    const modal = document.getElementById('toBuyNow');
    if (!modal) {
        console.error('Buy Now modal not found');
        return;
    }
    
    console.log('Modal found:', modal);
    console.log('Modal classes:', modal.className);
    console.log('Modal display:', modal.style.display);
    
    // Try multiple approaches to ensure the modal closes
    try {
        // Method 1: Use modal manager if available
        if (modalManager) {
            console.log('Using modal manager to close');
            modalManager.closeModal('toBuyNow');
            return;
        }
        
        // Method 2: Try Bootstrap modal instance
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) {
                console.log('Using existing Bootstrap modal instance');
                bsModal.hide();
                return;
            }
        }
        
        // Method 3: Try jQuery modal method
        if (typeof $ !== 'undefined' && $.fn.modal) {
            console.log('Using jQuery modal method');
            $(modal).modal('hide');
            return;
        }
        
        // Method 4: Manual fallback
        console.log('Using manual fallback method');
        modal.classList.remove('show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        modal.removeAttribute('aria-modal');
        modal.removeAttribute('role');
        
        // Remove backdrop
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
        
        // Reset body classes and styles
        document.body.classList.remove('modal-open');
        document.body.style.paddingRight = '';
        document.body.style.overflow = '';
        
        console.log('Buy Now modal closed successfully');
        
    } catch (error) {
        console.error('Error closing Buy Now modal:', error);
        // Final fallback - force close
        modal.style.display = 'none';
        document.body.classList.remove('modal-open');
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
    }
};

window.openBuyNowModal = function(productId, productData) {
    console.log('=== GLOBAL BUY NOW MODAL FUNCTION ===');
    console.log('Product ID:', productId);
    console.log('Product Data:', productData);
    
    if (modalManager) {
        modalManager.openModal('toBuyNow');
    } else {
        console.error('Modal manager not available');
        // Fallback
        const modal = document.getElementById('toBuyNow');
        if (modal && typeof bootstrap !== 'undefined') {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    }
};

// Test function for debugging close button
window.testCloseButton = function() {
    console.log('=== TESTING CLOSE BUTTON ===');
    const closeButton = document.querySelector('#toBuyNow .btn-close');
    if (closeButton) {
        console.log('Close button found:', closeButton);
        console.log('Close button onclick:', closeButton.onclick);
        console.log('Close button data-bs-dismiss:', closeButton.getAttribute('data-bs-dismiss'));
        
        // Simulate click
        console.log('Simulating click...');
        closeButton.click();
    } else {
        console.error('Close button not found');
    }
};

// Emergency function to force close all modals and clean up
window.forceCloseAllModals = function() {
    console.log('=== FORCE CLOSING ALL MODALS ===');
    
    // Close all modals
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.classList.remove('show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        modal.removeAttribute('aria-modal');
        modal.removeAttribute('role');
    });
    
    // Remove all backdrops
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => backdrop.remove());
    
    // Reset body
    document.body.classList.remove('modal-open');
    document.body.style.paddingRight = '';
    document.body.style.overflow = '';
    
    console.log('All modals force closed');
};

// Add keyboard shortcut for emergency close (Ctrl+Shift+M)
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.shiftKey && e.key === 'M') {
        console.log('Emergency modal close shortcut triggered');
        window.forceCloseAllModals();
    }
});

// Test function for debugging modal functionality
window.testModalFunctionality = function() {
    console.log('=== TESTING MODAL FUNCTIONALITY ===');
    console.log('Modal manager available:', !!window.modalManager);
    console.log('Livewire available:', typeof Livewire !== 'undefined');
    console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
    console.log('jQuery available:', typeof $ !== 'undefined');
    
    // Test if modals exist in DOM
    const addToCartModal = document.getElementById('addToCart');
    const buyNowModal = document.getElementById('toBuyNow');
    const cancelModal = document.getElementById('cancelModal');
    
    console.log('Add to Cart modal exists:', !!addToCartModal);
    console.log('Buy Now modal exists:', !!buyNowModal);
    console.log('Cancel modal exists:', !!cancelModal);
    
    // Test Livewire events
    if (typeof Livewire !== 'undefined') {
        console.log('Testing Livewire events...');
        try {
            Livewire.dispatch('openAddToCartModal', {
                productId: 1,
                productData: {
                    id: 1,
                    name: 'Test Product',
                    price: 100,
                    stock: 10,
                    status: 'Available',
                    image: 'test.jpg'
                }
            });
            console.log('Add to Cart modal event dispatched');
        } catch (error) {
            console.error('Error dispatching Add to Cart modal event:', error);
        }
    }
    
    return {
        modalManager: !!window.modalManager,
        livewire: typeof Livewire !== 'undefined',
        bootstrap: typeof bootstrap !== 'undefined',
        jquery: typeof $ !== 'undefined',
        addToCartModal: !!addToCartModal,
        buyNowModal: !!buyNowModal,
        cancelModal: !!cancelModal
    };
};
