/**
 * Simple Add to Cart Test
 * Tests the fixed Add to Cart functionality
 */

window.testAddToCartFixed = function() {
    console.log('=== TESTING FIXED ADD TO CART ===');
    
    // Check if Livewire is available
    if (typeof Livewire === 'undefined') {
        console.error('❌ Livewire is not available');
        return false;
    }
    console.log('✅ Livewire is available');
    
    // Check if Add to Cart modal exists
    const modal = document.getElementById('addToCart');
    if (!modal) {
        console.error('❌ Add to Cart modal not found');
        return false;
    }
    console.log('✅ Add to Cart modal exists');
    
    // Check if Add to Cart buttons exist
    const buttons = document.querySelectorAll('button[wire\\:click*="addToCart"]');
    if (buttons.length === 0) {
        console.error('❌ No Add to Cart buttons found');
        return false;
    }
    console.log(`✅ Found ${buttons.length} Add to Cart buttons`);
    
    // Test the first button
    const firstButton = buttons[0];
    console.log('Testing first Add to Cart button...');
    
    try {
        // Get the product ID from the wire:click attribute
        const wireClick = firstButton.getAttribute('wire:click');
        const productIdMatch = wireClick.match(/addToCart\((\d+)\)/);
        
        if (productIdMatch) {
            const productId = productIdMatch[1];
            console.log('Product ID from button:', productId);
            
            // Test the Livewire method directly
            console.log('Testing Livewire method...');
            firstButton.click();
            
            // Check for errors in console
            setTimeout(() => {
                console.log('Button click completed - check for any errors above');
                
                // Check if modal is visible
                const modalDisplay = modal.style.display;
                const modalClasses = modal.className;
                
                if (modalDisplay === 'block' || modalClasses.includes('show')) {
                    console.log('✅ Modal appears to be open');
                    
                    // Check if product data is loaded
                    const productName = modal.querySelector('small.text-muted');
                    if (productName && productName.textContent.includes('Product:')) {
                        console.log('✅ Product data appears to be loaded');
                        console.log('Product info:', productName.textContent);
                    } else {
                        console.log('⚠️ Product data may not be loaded');
                    }
                } else {
                    console.log('⚠️ Modal may not be open (display: ' + modalDisplay + ', classes: ' + modalClasses + ')');
                }
            }, 1000);
            
        } else {
            console.error('❌ Could not extract product ID from button');
            return false;
        }
        
    } catch (error) {
        console.error('❌ Error testing button:', error);
        return false;
    }
    
    return true;
};

// Auto-test on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== AUTO-TESTING FIXED ADD TO CART ON PAGE LOAD ===');
    setTimeout(() => {
        testAddToCartFixed();
    }, 3000);
});

// Also test on Livewire navigation
document.addEventListener('livewire:navigated', function() {
    console.log('=== AUTO-TESTING FIXED ADD TO CART ON NAVIGATION ===');
    setTimeout(() => {
        testAddToCartFixed();
    }, 2000);
});

