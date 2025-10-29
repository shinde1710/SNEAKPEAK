document.addEventListener('DOMContentLoaded', function() {
    // Initialize image gallery
    initImageGallery();
    
    // Handle size selection
    const sizeOptions = document.querySelectorAll('.size-option:not(.disabled)');
    const variantInput = document.getElementById('selected-variant-id');
    const addToCartBtn = document.querySelector('.add-to-cart-btn');
    const sizeError = document.getElementById('sizeError');
    
    sizeOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove selected class from all options
            sizeOptions.forEach(opt => opt.classList.remove('selected'));
            
            // Add selected class to clicked option
            this.classList.add('selected');
            
            // Update hidden input with selected variant ID
            variantInput.value = this.getAttribute('data-variant-id');
            
            // Enable add to cart button
            addToCartBtn.disabled = false;
            
            // Hide error message if shown
            if (sizeError) {
                sizeError.style.display = 'none';
            }
        });
    });
    
    // Handle quantity buttons
    const quantityInput = document.getElementById('quantity');
    
    if (quantityInput) {
        // Update quantity when plus/minus buttons are clicked
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const currentValue = parseInt(quantityInput.value) || 0;
                const max = parseInt(quantityInput.getAttribute('max')) || 10;
                const min = parseInt(quantityInput.getAttribute('min')) || 1;
                
                if (this.classList.contains('decrement') && currentValue > min) {
                    quantityInput.value = currentValue - 1;
                } else if (this.classList.contains('increment') && currentValue < max) {
                    quantityInput.value = currentValue + 1;
                }
            });
        });
        
        // Validate quantity input
        quantityInput.addEventListener('change', function() {
            const value = parseInt(this.value);
            const max = parseInt(this.getAttribute('max')) || 10;
            const min = parseInt(this.getAttribute('min')) || 1;
            
            if (isNaN(value) || value < min) {
                this.value = min;
            } else if (value > max) {
                this.value = max;
            }
        });
    }
    
    // Handle wishlist button
    const wishlistBtn = document.querySelector('.wishlist-btn');
    if (wishlistBtn) {
        wishlistBtn.addEventListener('click', async function() {
            // This is a placeholder - you'll need to implement the actual wishlist functionality
            const icon = this.querySelector('i');
            const isActive = icon.classList.contains('fas');
            
            if (isActive) {
                icon.classList.remove('fas', 'text-danger');
                icon.classList.add('far');
                showToast('success', 'Removed from wishlist');
            } else {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-danger');
                showToast('success', 'Added to wishlist');
            }
        });
    }
});

// Initialize image gallery
function initImageGallery() {
    const mainImage = document.getElementById('mainImage');
    const thumbnails = document.querySelectorAll('.gallery-thumbs img');
    
    if (mainImage && thumbnails.length > 0) {
        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Update main image
                mainImage.src = this.src;
                
                // Update active thumbnail
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    }
}

// Show toast notification
function showToast(type, message) {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    const toast = document.createElement('div');
    
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <span>${message}</span>
        <button type="button" class="close" aria-label="Close">&times;</button>
    `;
    
    toast.querySelector('.close').addEventListener('click', function() {
        hideToast(toast);
    });
    
    toastContainer.appendChild(toast);
    
    // Auto-remove toast after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            hideToast(toast);
        }
    }, 5000);
}

// Hide toast with animation
function hideToast(toast) {
    toast.style.animation = 'slideOut 0.3s ease-in';
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 300);
}

// Create toast container if it doesn't exist
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    document.body.appendChild(container);
    return container;
}
