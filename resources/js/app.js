import 'mdb-ui-kit';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// CSRF Token Setup
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

// Theme Management
document.addEventListener('DOMContentLoaded', function() {
    // Initialize theme from cookie
    const theme = getCookie('theme') || 'light';
    document.documentElement.setAttribute('data-mdb-theme', theme);
    updateThemeIcon(theme);
});

function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
}

function updateThemeIcon(theme) {
    const icon = document.querySelector('.fa-moon, .fa-sun');
    if (icon) {
        icon.classList.remove('fa-moon', 'fa-sun');
        icon.classList.add(theme === 'dark' ? 'fa-sun' : 'fa-moon');
    }
}

// Search Suggestions
const searchInput = document.querySelector('input[name="q"]');
if (searchInput) {
    let timeout = null;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        const query = this.value;
        
        if (query.length < 2) {
            hideSuggestions();
            return;
        }
        
        timeout = setTimeout(() => {
            fetch(`/search/suggestions?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => showSuggestions(data));
        }, 300);
    });
}

function showSuggestions(products) {
    let container = document.getElementById('search-suggestions');
    
    if (!container) {
        container = document.createElement('div');
        container.id = 'search-suggestions';
        container.className = 'position-absolute bg-white border rounded shadow-lg mt-1 w-100';
        container.style.zIndex = '1000';
        searchInput.parentElement.appendChild(container);
    }
    
    if (products.length === 0) {
        container.innerHTML = '<div class="p-3 text-muted">No results found</div>';
        return;
    }
    
    container.innerHTML = products.map(product => `
        <a href="/products/${product.slug}" class="d-block p-2 text-decoration-none text-dark hover-bg-light">
            <strong>${product.name}</strong>
            <small class="text-muted d-block">${product.brand.name}</small>
        </a>
    `).join('');
}

function hideSuggestions() {
    const container = document.getElementById('search-suggestions');
    if (container) {
        container.remove();
    }
}

// Click outside to close suggestions
document.addEventListener('click', function(e) {
    if (searchInput && !searchInput.contains(e.target)) {
        hideSuggestions();
    }
});

// Add to Cart with AJAX
window.addToCart = function(variantId, quantity = 1) {
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            variant_id: variantId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Item added to cart!', 'success');
            updateCartCount();
        } else {
            showNotification(data.message || 'Error adding to cart', 'error');
        }
    })
    .catch(error => {
        showNotification('Error adding to cart', 'error');
    });
};

// Add to Wishlist
window.addToWishlist = function(productId) {
    fetch('/wishlist/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Added to wishlist!', 'success');
        } else {
            showNotification(data.message || 'Error adding to wishlist', 'error');
        }
    });
};

// Update Cart Count
function updateCartCount() {
    fetch('/api/cart/count')
        .then(response => response.json())
        .then(data => {
            const badges = document.querySelectorAll('.badge-notification');
            badges.forEach(badge => {
                badge.textContent = data.count;
                badge.style.display = data.count > 0 ? 'inline-block' : 'none';
            });
        });
}

// Show Notification
function showNotification(message, type = 'info') {
    const alertClass = type === 'success' ? 'alert-success' : 
                       type === 'error' ? 'alert-danger' : 'alert-info';
    
    const alert = document.createElement('div');
    alert.className = `alert ${alertClass} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
    alert.style.zIndex = '9999';
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 3000);
}

// Image Gallery
window.initImageGallery = function() {
    const thumbs = document.querySelectorAll('.gallery-thumbs img');
    const mainImage = document.querySelector('.gallery-main img');
    
    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            thumbs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            mainImage.src = this.src;
        });
    });
};

// Size Selector
window.initSizeSelector = function() {
    const sizeOptions = document.querySelectorAll('.size-option');
    
    sizeOptions.forEach(option => {
        option.addEventListener('click', function() {
            if (this.classList.contains('disabled')) return;
            
            sizeOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
            
            const variantId = this.dataset.variantId;
            document.getElementById('selected-variant-id').value = variantId;
        });
    });
};

// Quantity Stepper
window.updateQuantity = function(input, delta) {
    const current = parseInt(input.value) || 1;
    const min = parseInt(input.min) || 1;
    const max = parseInt(input.max) || 999;
    const newValue = Math.max(min, Math.min(max, current + delta));
    input.value = newValue;
};

// Lazy Loading Images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img.lazy').forEach(img => {
        imageObserver.observe(img);
    });
}

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Form Validation
const forms = document.querySelectorAll('.needs-validation');
forms.forEach(form => {
    form.addEventListener('submit', function(e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});

// Auto-hide alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        if (!alert.classList.contains('alert-permanent')) {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }
    });
}, 5000);
