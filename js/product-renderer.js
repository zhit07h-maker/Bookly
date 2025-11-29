/**
 * Product Renderer for Index Page
 * Renders products from admin panel into the best selling items section
 */

class ProductRenderer {
    constructor() {
        this.products = [];
        this.swiperContainer = null;
        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.loadAndRenderProducts());
        } else {
            this.loadAndRenderProducts();
        }
    }

    loadAndRenderProducts() {
        this.loadProductsFromStorage();
        this.findSwiperContainer();
        this.renderProducts();
        this.initializeSwiper();
    }

    loadProductsFromStorage() {
        try {
            this.products = JSON.parse(localStorage.getItem('products')) || [];
            console.log('Loaded products:', this.products.length);
        } catch (error) {
            console.error('Error loading products from localStorage:', error);
            this.products = [];
        }
    }

    findSwiperContainer() {
        this.swiperContainer = document.querySelector('#best-selling-items .swiper-wrapper');
        if (!this.swiperContainer) {
            console.error('Swiper container not found');
        }
    }

    renderProducts() {
        if (!this.swiperContainer || this.products.length === 0) {
            this.renderNoProducts();
            return;
        }

        // Clear existing content
        this.swiperContainer.innerHTML = '';

        // Group products by category
        const categoryMap = {};
        this.products.forEach((product, index) => {
            const category = product.category || 'Uncategorized';
            if (!categoryMap[category]) {
                categoryMap[category] = [];
            }
            categoryMap[category].push({ product, index });
        });

        // Render each category as a section with its products
        Object.keys(categoryMap).forEach(category => {
            // Add a slide for the category name
            const categorySlide = document.createElement('div');
            categorySlide.className = 'swiper-slide';
            categorySlide.innerHTML = `<div class="card border-0 bg-transparent"><h4 class="text-primary fw-bold mb-3">${this.escapeHtml(category)}</h4></div>`;
            this.swiperContainer.appendChild(categorySlide);

            // Add slides for each product in this category
            categoryMap[category].forEach(({ product, index }) => {
                const productSlide = this.createProductSlide(product, index);
                this.swiperContainer.appendChild(productSlide);
            });
        });

        console.log('Rendered products grouped by category:', Object.keys(categoryMap));
    }

    createProductSlide(product, index) {
        const slide = document.createElement('div');
        slide.className = 'swiper-slide';

        const hasDiscount = Math.random() > 0.7; // Random discount for demo
        const discountPercent = hasDiscount ? Math.floor(Math.random() * 30) + 10 : 0;
        const originalPrice = parseFloat(product.price);
        const discountedPrice = hasDiscount ? originalPrice * (1 - discountPercent / 100) : originalPrice;

        slide.innerHTML = `
            <div class="card position-relative p-4 border rounded-3">
                ${hasDiscount ? `
                    <div class="position-absolute">
                        <p class="bg-primary py-1 px-3 fs-6 text-white rounded-2">${discountPercent}% off</p>
                    </div>
                ` : ''}
                ${this.createProductImage(product)}
                <h6 class="mt-4 mb-0 fw-bold">
                    <a href="#" onclick="viewProduct(${index})">${this.escapeHtml(product.name)}</a>
                </h6>
                <div class="review-content d-flex">
                    <p class="my-2 me-2 fs-6 text-black-50">Bookly Store</p>
                    ${this.createRatingStars()}
                </div>
                <span class="price text-primary fw-bold mb-2 fs-5">
                    ${hasDiscount ? `
                        <span class="text-decoration-line-through text-muted me-2">₹${originalPrice.toFixed(2)}</span>
                        ₹${discountedPrice.toFixed(2)}
                    ` : `₹${originalPrice.toFixed(2)}`}
                </span>
                <div class="card-concern position-absolute start-0 end-0 d-flex gap-2">
                    <button type="button" class="btn btn-dark" onclick="addToCart(${index})" 
                            data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Add to Cart">
                        <svg class="cart">
                            <use xlink:href="#cart"></use>
                        </svg>
                    </button>
                    <button type="button" class="btn btn-dark" onclick="addToWishlist(${index})"
                            data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Add to Wishlist">
                        <svg class="wishlist">
                            <use xlink:href="#heart"></use>
                        </svg>
                    </button>
                </div>
            </div>
        `;

        return slide;
    }

    createProductImage(product) {
        if (product.image) {
            return `<img src="${product.image}" class="img-fluid shadow-sm" alt="${this.escapeHtml(product.name)}" style="height: 200px; object-fit: cover; width: 100%;">`;
        } else {
            // Use a placeholder image or default book image
            return `
                <div class="img-fluid shadow-sm d-flex align-items-center justify-content-center bg-light" 
                     style="height: 200px; width: 100%; border-radius: 8px;">
                    <div class="text-center text-muted">
                        <svg width="60" height="60" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16">
                            <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                        </svg>
                        <p class="mt-2 mb-0 small">No Image</p>
                    </div>
                </div>
            `;
        }
    }

    createRatingStars(rating = 5) {
        let starsHtml = '<div class="rating text-warning d-flex align-items-center">';
        for (let i = 0; i < 5; i++) {
            if (i < rating) {
                starsHtml += `
                    <svg class="star star-fill">
                        <use xlink:href="#star-fill"></use>
                    </svg>
                `;
            } else {
                starsHtml += `
                    <svg class="star">
                        <use xlink:href="#star-empty"></use>
                    </svg>
                `;
            }
        }
        starsHtml += '</div>';
        return starsHtml;
    }

    renderNoProducts() {
        if (!this.swiperContainer) return;

        this.swiperContainer.innerHTML = `
            <div class="swiper-slide">
                <div class="card position-relative p-4 border rounded-3 text-center">
                    <div class="py-5">
                        <svg width="80" height="80" fill="currentColor" class="bi bi-box-seam text-muted mb-3" viewBox="0 0 16 16">
                            <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2l-2.218-.887zm3.564 1.426L5.596 5 8 5.961 14.154 3.5l-2.404-.961zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923l6.5 2.6zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.629 13.09a1 1 0 0 1-.629-.928V3.5a.5.5 0 0 1 .314-.464L7.443.184z"/>
                        </svg>
                        <h5 class="text-muted">No Products Available</h5>
                        <p class="text-muted mb-3">Add products through the admin panel to see them here.</p>
                        <a href="admin1.html" class="btn btn-primary">Go to Admin Panel</a>
                    </div>
                </div>
            </div>
        `;
    }

    initializeSwiper() {
        // Reinitialize Swiper if it exists
        if (window.Swiper && this.swiperContainer) {
            // Destroy existing swiper instance if any
            const existingSwiper = document.querySelector('#best-selling-items .swiper');
            if (existingSwiper && existingSwiper.swiper) {
                existingSwiper.swiper.destroy(true, true);
            }

            // Initialize new swiper
            setTimeout(() => {
                new Swiper('#best-selling-items .swiper', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    navigation: {
                        nextEl: '.product-slider-button-next',
                        prevEl: '.product-slider-button-prev',
                    },
                    breakpoints: {
                        576: {
                            slidesPerView: 2,
                        },
                        768: {
                            slidesPerView: 3,
                        },
                        992: {
                            slidesPerView: 4,
                        },
                        1200: {
                            slidesPerView: 5,
                        }
                    }
                });
            }, 100);
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    refreshProducts() {
        this.loadAndRenderProducts();
    }
}

// Global functions for product interactions
function viewProduct(index) {
    const products = JSON.parse(localStorage.getItem('products')) || [];
    const product = products[index];
    if (product) {
        alert(`Viewing: ${product.name}\nPrice: ₹${product.price}\nDescription: ${product.desc}`);
        // In a real application, this would navigate to a product detail page
    }
}

// Only define addToCart if we're not on shop.php (to avoid conflicts)
if (!window.location.pathname.includes('shop.php')) {
    function addToCart(index) {
        console.log('addToCart called with index:', index);

        try {
            const products = JSON.parse(localStorage.getItem('products')) || [];
            console.log('Products loaded:', products.length, 'products');

            // Validate index
            if (index < 0 || index >= products.length) {
                console.error('Invalid product index:', index, 'Available products:', products.length);
                showNotification('Invalid product selection!', 'error');
                return;
            }

            const product = products[index];
            console.log('Product at index', index, ':', product);

            if (!product) {
                console.error('Product not found at index:', index);
                showNotification('Product not found!', 'error');
                return;
            }

            if (!product.name) {
                console.error('Product missing name:', product);
                showNotification('Invalid product data!', 'error');
                return;
            }

            // Get existing cart or create new one
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            console.log('Current cart:', cart);

            // Create cart item with all product details
            const cartItem = {
                id: Date.now() + Math.random(), // Unique ID for cart item
                name: product.name,
                price: parseFloat(product.price) || 0,
                desc: product.desc || '',
                image: product.image || null,
                quantity: 1,
                addedAt: new Date().toISOString(),
                originalIndex: index
            };

            // Check if product already in cart (by name)
            const existingItemIndex = cart.findIndex(item => item.name === product.name);
            if (existingItemIndex !== -1) {
                // Increase quantity if product already exists
                cart[existingItemIndex].quantity += 1;
                console.log('Updated quantity for existing item:', cart[existingItemIndex]);
                showNotification(`${product.name} quantity updated in cart! (${cart[existingItemIndex].quantity})`, 'success');
            } else {
                // Add new item to cart
                cart.push(cartItem);
                console.log('Added new item to cart:', cartItem);
                showNotification(`${product.name} added to cart!`, 'success');
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            console.log('Cart saved to localStorage:', cart);

            // Update cart count and dropdown in navbar
            updateCartCount();
            updateCartDropdown();

        } catch (error) {
            console.error('Error in addToCart:', error);
            showNotification('Error adding product to cart!', 'error');
        }
    }
}

function addToWishlist(index) {
    const products = JSON.parse(localStorage.getItem('products')) || [];
    const product = products[index];
    if (product) {
        // Get existing wishlist or create new one
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

        // Create wishlist item with all product details
        const wishlistItem = {
            id: Date.now() + Math.random(), // Unique ID for wishlist item
            name: product.name,
            price: parseFloat(product.price),
            desc: product.desc,
            image: product.image || null,
            addedAt: new Date().toISOString(),
            originalIndex: index
        };

        // Check if product already in wishlist (by name)
        const existingItem = wishlist.find(item => item.name === product.name);
        if (!existingItem) {
            wishlist.push(wishlistItem);
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            showNotification(`${product.name} added to wishlist!`, 'success');

            // Update wishlist count and dropdown in navbar
            updateWishlistCount();
            updateWishlistDropdown();
        } else {
            showNotification(`${product.name} is already in your wishlist!`, 'info');
        }
    }
}

function showNotification(message, type = 'info') {
    // Map error type to Bootstrap alert type
    const alertType = type === 'error' ? 'danger' : type;

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${alertType} alert-dismissible fade show position-fixed`;
    notification.style.cssText = `
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    `;
    notification.innerHTML = `
        <i class="bi bi-${alertType === 'success' ? 'check-circle' : alertType === 'danger' ? 'exclamation-triangle' : 'info-circle'}"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;

    document.body.appendChild(notification);

    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Initialize the product renderer
window.productRenderer = new ProductRenderer();

// Make functions globally available
window.addToCart = addToCart;
window.addToWishlist = addToWishlist;
window.viewProduct = viewProduct;

// Helper functions for cart and wishlist management
function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

    // Update cart count in navbar
    const cartCountElements = document.querySelectorAll('.cart-dropdown .fs-6');
    cartCountElements.forEach(element => {
        element.textContent = `(${totalItems})`;
    });

    // Update cart badge
    const cartBadges = document.querySelectorAll('.cart-dropdown .badge');
    cartBadges.forEach(badge => {
        badge.textContent = totalItems;
    });
}

function updateWishlistCount() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    const totalItems = wishlist.length;

    // Update wishlist badge
    const wishlistBadges = document.querySelectorAll('.wishlist-dropdown .badge');
    wishlistBadges.forEach(badge => {
        badge.textContent = totalItems;
    });
}

function updateCartDropdown() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartDropdowns = document.querySelectorAll('.cart-dropdown .dropdown-menu');

    cartDropdowns.forEach(dropdown => {
        if (cart.length === 0) {
            dropdown.innerHTML = `
                <h4 class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-primary">Your cart</span>
                    <span class="badge bg-primary rounded-pill">0</span>
                </h4>
                <p class="text-muted text-center">Your cart is empty</p>
                <div class="d-flex flex-wrap justify-content-center">
                    <a href="shop.html" class="w-100 btn btn-primary" type="submit">Continue Shopping</a>
                </div>
            `;
        } else {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (parseFloat(item.price || 0) * item.quantity), 0);

            let cartItemsHtml = '';
            cart.slice(0, 3).forEach(item => { // Show only first 3 items
                cartItemsHtml += `
                    <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                        <div class="flex-shrink-0 me-2">
                            ${item.image ?
                                `<img src="${item.image}" alt="${item.name}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">` :
                                `<div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-book text-muted"></i></div>`
                            }
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 small">${item.name}</h6>
                            <small class="text-muted">₹${parseFloat(item.price || 0).toFixed(2)} × ${item.quantity}</small>
                        </div>
                        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('${item.id}')" title="Remove">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                `;
            });

            dropdown.innerHTML = `
                <h4 class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-primary">Your cart</span>
                    <span class="badge bg-primary rounded-pill">${totalItems}</span>
                </h4>
                <div class="cart-items mb-3" style="max-height: 200px; overflow-y: auto;">
                    ${cartItemsHtml}
                    ${cart.length > 3 ? `<p class="text-center text-muted small mb-0">+${cart.length - 3} more items</p>` : ''}
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong>Total: ₹${totalPrice.toFixed(2)}</strong>
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary btn-sm" onclick="viewCart()">View Cart</button>
                    <a href="shop.html" class="btn btn-outline-primary btn-sm">Continue Shopping</a>
                </div>
            `;
        }
    });
}

function updateWishlistDropdown() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    const wishlistDropdowns = document.querySelectorAll('.wishlist-dropdown .dropdown-menu');

    wishlistDropdowns.forEach(dropdown => {
        if (wishlist.length === 0) {
            dropdown.innerHTML = `
                <h4 class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-primary">Your wishlist</span>
                    <span class="badge bg-primary rounded-pill">0</span>
                </h4>
                <p class="text-muted text-center">Your wishlist is empty</p>
                <div class="d-flex flex-wrap justify-content-center">
                    <a href="shop.html" class="w-100 btn btn-primary" type="submit">Continue Shopping</a>
                </div>
            `;
        } else {
            let wishlistItemsHtml = '';
            wishlist.slice(0, 3).forEach(item => { // Show only first 3 items
                wishlistItemsHtml += `
                    <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                        <div class="flex-shrink-0 me-2">
                            ${item.image ?
                                `<img src="${item.image}" alt="${item.name}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">` :
                                `<div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-book text-muted"></i></div>`
                            }
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 small">${item.name}</h6>
                            <small class="text-muted">₹${parseFloat(item.price || 0).toFixed(2)}</small>
                        </div>
                        <button class="btn btn-sm btn-outline-danger" onclick="removeFromWishlist('${item.id}')" title="Remove">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                `;
            });

            dropdown.innerHTML = `
                <h4 class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-primary">Your wishlist</span>
                    <span class="badge bg-primary rounded-pill">${wishlist.length}</span>
                </h4>
                <div class="wishlist-items mb-3" style="max-height: 200px; overflow-y: auto;">
                    ${wishlistItemsHtml}
                    ${wishlist.length > 3 ? `<p class="text-center text-muted small mb-0">+${wishlist.length - 3} more items</p>` : ''}
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary btn-sm" onclick="viewWishlist()">View Wishlist</button>
                    <a href="shop.html" class="btn btn-outline-primary btn-sm">Continue Shopping</a>
                </div>
            `;
        }
    });
}

// Additional helper functions

function removeFromCart(cartItemId) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart = cart.filter(item => String(item.id) !== String(cartItemId));
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    updateCartDropdown();
    showNotification('Item removed from cart!', 'success');
}
function viewCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
        showNotification('Your cart is empty!', 'info');
        return;
    }

    // For now, show cart contents in alert (can be replaced with modal or cart page)
    let cartSummary = 'Cart Contents:\n\n';
    let total = 0;

    cart.forEach(item => {
        const itemPrice = parseFloat(item.price || 0);
        const itemTotal = itemPrice * item.quantity;
        cartSummary += `${item.name}\n₹${itemPrice.toFixed(2)} × ${item.quantity} = ₹${itemTotal.toFixed(2)}\n\n`;
        total += itemTotal;
    });

    cartSummary += `Total: ₹${total.toFixed(2)}`;
    alert(cartSummary);
}

function viewWishlist() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    if (wishlist.length === 0) {
        showNotification('Your wishlist is empty!', 'info');
        return;
    }

    // For now, show wishlist contents in alert (can be replaced with modal or wishlist page)
    let wishlistSummary = 'Wishlist Contents:\n\n';

    wishlist.forEach(item => {
        const itemPrice = parseFloat(item.price || 0);
        wishlistSummary += `${item.name}\n₹${itemPrice.toFixed(2)}\n\n`;
    });

    alert(wishlistSummary);
}

function removeFromWishlist(productName) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    wishlist = wishlist.filter(item => String(item.id) !== String(productName));
    localStorage.setItem('wishlist', JSON.stringify(wishlist));

    updateWishlistCount();
    updateWishlistDropdown();
    showNotification(`Item removed from wishlist!`, 'success');
}

// Test function to verify cart functionality
function testAddToCart() {
    console.log('Testing add to cart functionality...');
    const products = JSON.parse(localStorage.getItem('products')) || [];
    console.log('Available products:', products);

    if (products.length > 0) {
        console.log('Testing with first product:', products[0]);
        addToCart(0);
    } else {
        console.log('No products available for testing');
        // Initialize demo data if no products exist
        if (typeof initializeDemoData === 'function') {
            initializeDemoData();
            setTimeout(() => {
                const newProducts = JSON.parse(localStorage.getItem('products')) || [];
                if (newProducts.length > 0) {
                    console.log('Demo data loaded, testing with first product:', newProducts[0]);
                    addToCart(0);
                }
            }, 100);
        }
    }
}

// Make test function globally available
window.testAddToCart = testAddToCart;

// Function to clean up existing cart data with string prices
function cleanupCartData() {
    try {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const cleanedCart = cart.map(item => ({
            ...item,
            price: parseFloat(item.price || 0) // Ensure price is always a number
        }));
        localStorage.setItem('cart', JSON.stringify(cleanedCart));
        console.log('Cart data cleaned up');
    } catch (error) {
        console.error('Error cleaning up cart data:', error);
    }
}

// Function to clean up existing wishlist data with string prices
function cleanupWishlistData() {
    try {
        const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        const cleanedWishlist = wishlist.map(item => ({
            ...item,
            price: parseFloat(item.price || 0) // Ensure price is always a number
        }));
        localStorage.setItem('wishlist', JSON.stringify(cleanedWishlist));
        console.log('Wishlist data cleaned up');
    } catch (error) {
        console.error('Error cleaning up wishlist data:', error);
    }
}

// Initialize cart and wishlist counts on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing cart and wishlist...');

    // Clean up existing data first
    cleanupCartData();
    cleanupWishlistData();

    updateCartCount();
    updateWishlistCount();
    updateCartDropdown();
    updateWishlistDropdown();

    // Test cart functionality after a short delay
    setTimeout(() => {
        console.log('Running cart test...');
        testAddToCart();
    }, 1000);
});

// Listen for storage changes to update products in real-time
window.addEventListener('storage', (e) => {
    if (e.key === 'products') {
        window.productRenderer.refreshProducts();
    } else if (e.key === 'cart') {
        updateCartCount();
        updateCartDropdown();
    } else if (e.key === 'wishlist') {
        updateWishlistCount();
        updateWishlistDropdown();
    }
});
