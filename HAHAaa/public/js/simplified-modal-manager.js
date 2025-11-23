/**
 * Simplified Modal Management for Cart and Buy Now functionality
 * This replaces the complex modal-manager.js with a simpler, more reliable solution
 */

document.addEventListener('livewire:navigated', function() {
    console.log('=== SIMPLIFIED MODAL MANAGER INITIALIZED ===');
    
    // Initialize modal functionality
    initializeModals();
    
    // Setup Livewire event listeners
    setupLivewireListeners();
});

function initializeModals() {
    console.log('Initializing modals...');
    
    // Clean up any existing modals
    cleanupModals();
    
    // Setup modal event listeners
    setupModalEventListeners();
}

function setupLivewireListeners() {
    if (typeof Livewire === 'undefined') {
        console.warn('Livewire not available');
        return;
    }
    
    console.log('Setting up Livewire listeners...');
    
    // Add to Cart Modal
    Livewire.on('openAddToCartModal', (event) => {
        console.log('=== ADD TO CART MODAL EVENT ===');
        console.log('Event data:', event);
        openModal('addToCart');
    });
    
    // Buy Now Modal
    Livewire.on('openBuyNowModal', (event) => {
        console.log('=== BUY NOW MODAL EVENT ===');
        console.log('Event data:', event);
        openModal('toBuyNow');
    });
    
    // Close Modal Event
    Livewire.on('closeModal', () => {
        console.log('=== CLOSE MODAL EVENT ===');
        closeAllModals();
    });
    
    // Close Specific Modal Event
    Livewire.on('closeSpecificModal', (event) => {
        console.log('=== CLOSE SPECIFIC MODAL EVENT ===');
        console.log('Modal ID:', event.modalId);
        if (event.modalId) {
            closeModal(event.modalId);
        } else {
            closeAllModals();
        }
    });
}

function setupModalEventListeners() {
    // Add to Cart Modal
    const addToCartModal = document.getElementById('addToCart');
    if (addToCartModal) {
        // Close button
        const closeBtn = addToCartModal.querySelector('.btn-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                closeModal('addToCart');
            });
        }
        
        // Modal close event
        addToCartModal.addEventListener('hidden.bs.modal', () => {
            console.log('Add to Cart modal closed');
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('closedModal');
            }
        });
    }
    
    // Buy Now Modal
    const buyNowModal = document.getElementById('toBuyNow');
    if (buyNowModal) {
        // Close button
        const closeBtn = buyNowModal.querySelector('.btn-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                closeModal('toBuyNow');
            });
        }
        
        // Modal close event
        buyNowModal.addEventListener('hidden.bs.modal', () => {
            console.log('Buy Now modal closed');
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('closedModal');
            }
        });
    }
}

function openModal(modalId) {
    console.log(`Opening modal: ${modalId}`);
    
    // First close any existing modals
    closeAllModals();
    
    const modalElement = document.getElementById(modalId);
    if (!modalElement) {
        console.warn(`Modal ${modalId} not found`);
        return;
    }
    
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
            return;
        }
        
        // Try jQuery Bootstrap modal
        if (typeof $ !== 'undefined' && $.fn.modal) {
            console.log('Using jQuery Bootstrap modal');
            $(modalElement).modal({
                backdrop: true,
                keyboard: true,
                show: true,
                focus: true
            });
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
        
    } catch (error) {
        console.error(`Error opening modal ${modalId}:`, error);
    }
}

function closeModal(modalId) {
    console.log(`Closing modal: ${modalId}`);
    
    const modalElement = document.getElementById(modalId);
    if (!modalElement) {
        console.warn(`Modal ${modalId} not found`);
        return;
    }
    
    try {
        // Try Bootstrap 5 first
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const bsModal = bootstrap.Modal.getInstance(modalElement);
            if (bsModal) {
                bsModal.hide();
                return;
            }
        }
        
        // Try jQuery Bootstrap modal
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $(modalElement).modal('hide');
            return;
        }
        
        // Manual fallback
        modalElement.classList.remove('show');
        modalElement.style.display = 'none';
        modalElement.setAttribute('aria-hidden', 'true');
        modalElement.removeAttribute('aria-modal');
        modalElement.removeAttribute('role');
        
        // Clean up backdrop and body
        cleanupBackdrop();
        
    } catch (error) {
        console.error(`Error closing modal ${modalId}:`, error);
    }
}

function closeAllModals() {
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
    cleanupBackdrop();
}

function cleanupBackdrop() {
    // Remove all backdrops
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => backdrop.remove());
    
    // Reset body classes and styles
    document.body.classList.remove('modal-open');
    document.body.style.paddingRight = '';
    document.body.style.overflow = '';
}

function cleanupModals() {
    console.log('Cleaning up modals...');
    
    // Remove all modal backdrops
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => backdrop.remove());
    
    // Remove modal-open class
    document.body.classList.remove('modal-open');
    
    // Reset body styles
    document.body.style.paddingRight = '';
    document.body.style.overflow = '';
    
    // Hide all modals
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.classList.remove('show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        modal.removeAttribute('aria-modal');
        modal.removeAttribute('role');
    });
}

// Global functions for direct access
window.openAddToCartModal = function(productId, productData) {
    console.log('=== GLOBAL ADD TO CART MODAL FUNCTION ===');
    console.log('Product ID:', productId);
    console.log('Product Data:', productData);
    openModal('addToCart');
};

window.openBuyNowModal = function(productId, productData) {
    console.log('=== GLOBAL BUY NOW MODAL FUNCTION ===');
    console.log('Product ID:', productId);
    console.log('Product Data:', productData);
    openModal('toBuyNow');
};

window.closeBuyNowModal = function() {
    console.log('=== CLOSING BUY NOW MODAL VIA GLOBAL FUNCTION ===');
    closeModal('toBuyNow');
};

// Emergency function to force close all modals
window.forceCloseAllModals = function() {
    console.log('=== FORCE CLOSING ALL MODALS ===');
    cleanupModals();
};

// Test function for debugging
window.testModalFunctionality = function() {
    console.log('=== TESTING MODAL FUNCTIONALITY ===');
    console.log('Livewire available:', typeof Livewire !== 'undefined');
    console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
    console.log('jQuery available:', typeof $ !== 'undefined');
    
    // Test if modals exist in DOM
    const addToCartModal = document.getElementById('addToCart');
    const buyNowModal = document.getElementById('toBuyNow');
    
    console.log('Add to Cart modal exists:', !!addToCartModal);
    console.log('Buy Now modal exists:', !!buyNowModal);
    
    return {
        livewire: typeof Livewire !== 'undefined',
        bootstrap: typeof bootstrap !== 'undefined',
        jquery: typeof $ !== 'undefined',
        addToCartModal: !!addToCartModal,
        buyNowModal: !!buyNowModal
    };
};

// Initialize on page load as well
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM ready - initializing simplified modal manager');
    initializeModals();
    setupLivewireListeners();
});

// Also initialize if Livewire is already loaded
if (typeof Livewire !== 'undefined' && Livewire.version) {
    console.log('Livewire already loaded - initializing simplified modal manager');
    initializeModals();
    setupLivewireListeners();
}
