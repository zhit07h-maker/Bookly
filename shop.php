<?php
$pageTitle = 'Shop';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$user = getCurrentUser($db);
$cartCount = $user ? getCartCount($db, $user['id']) : 0;
$wishlistCount = $user ? getWishlistCount($db, $user['id']) : 0;

// Get categories
$categories = getCategories($db);

// Get current category, search, sort from URL
$currentCategory = isset($_GET['category']) ? sanitize($_GET['category']) : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : null;
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'name';

// Get products
$products = getProducts($db, $currentCategory, $search, $sort);
?>

<?php include 'includes/header.php'; ?>

<style>
/* Magic Social Share Menu Styles */
.social-share-menu {
  position: relative;
  display: inline-block;
  z-index: 1000;
  margin-left: 10px;
}

.social-share-menu .menu {
  position: absolute;
  top: 100%;
  right: 0;
  width: 200px;
  height: 200px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 10px;
  background: transparent;
}

.dark-mode .social-share-menu .menu {
   background: transparent;
}

.social-share-menu .toggle {
  position: relative;
  height: 45px;
  width: 45px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 50%;
  box-shadow: 0 2px 3px rgba(0,0,0,0.15);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 1.5rem;
  cursor: pointer;
  transition: 1.25s;
  z-index: 5;
}

.social-share-menu .menu.active .toggle {
  transform: rotate(360deg);
  box-shadow: 0 4px 6px rgba(0,0,0,0.15),
    0 0 0 2px #333,
    0 0 0 6px #fff;
}

.social-share-menu .menu li {
  position: absolute;
  left: 0;
  list-style: none;
  transition: 0.5s;
  transform: rotate(calc(360deg/8 * var(--i)));
  transform-origin: 100px;
  scale: 0;
  transition-delay: calc(0.05s * var(--i));
}

.social-share-menu .menu.active li {
  scale: 1;
}

.social-share-menu .menu li a {
  position: relative;
  display: flex;
  transform: rotate(calc(360deg/-8 * var(--i)));
  width: 45px;
  height: 45px;
  background-color: #FFF;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  font-size: 1.25rem;
  color: var(--clr);
  box-shadow: 0 2px 3px rgba(0,0,0,0.15);
  transition: 0.5s;
  text-decoration: none;
}

.social-share-menu .menu li:hover a {
  font-size: 1.75rem;
  box-shadow: 0 0 0 2px var(--clr),
    0 0 0 4px #fff;
}

/* Responsive Design for Header Social Share Menu */
@media (max-width: 992px) {
  .social-share-menu {
    margin-left: 5px;
  }

  .social-share-menu .menu {
    width: 180px;
    height: 180px;
    right: -10px;
  }

  .social-share-menu .toggle {
    height: 40px;
    width: 40px;
    font-size: 1.25rem;
  }

  .social-share-menu .menu li a {
    width: 40px;
    height: 40px;
    font-size: 1rem;
  }

  .social-share-menu .menu li:hover a {
    font-size: 1.5rem;
  }
}

@media (max-width: 768px) {
  .social-share-menu {
    display: none;
  }
}

/* Dark Mode Styles */
.dark-mode .social-share-menu .toggle {
  background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
  box-shadow: 0 3px 4px rgba(255,107,107,0.3);
}

.dark-mode .social-share-menu .menu li a {
  background-color: #2c2c2c;
  color: var(--clr);
  box-shadow: 0 3px 4px rgba(0,0,0,0.3);
}

.dark-mode .social-share-menu .menu li:hover a {
  background-color: var(--clr);
  color: white;
  box-shadow: 0 0 0 2px var(--clr),
    0 0 0 6px #2c2c2c;
}

/* Copy feedback notification */
.share-feedback {
  position: fixed;
  top: 20px;
  right: 20px;
  background: #28a745;
  color: white;
  padding: 12px 20px;
  border-radius: 5px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  z-index: 10000;
  font-family: Arial, sans-serif;
  font-size: 14px;
  animation: slideIn 0.3s ease;
}

.share-feedback.remove {
  animation: slideOut 0.3s ease;
}

@keyframes slideIn {
  from { transform: translateX(100%); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

@keyframes slideOut {
  from { transform: translateX(0); opacity: 1; }
  to { transform: translateX(100%); opacity: 0; }
}

/* Padding large class */
.padding-large {
  padding: 7rem 0;
}

@media (max-width: 768px) {
  .padding-large {
    padding: 4rem 0;
  }
}
</style>

<!-- Shop Header -->
<section id="shop-header" class="padding-large" style="background-image: url('images/stationery_background.jpg'); background-size: cover; background-position: center;">
  <script>
    (function() {
      const shopHeader = document.getElementById('shop-header');
      const darkModeToggleBtn = document.getElementById('darkModeToggle');
      const body = document.body;

      function updateShopHeaderBackground(isDark) {
        if (shopHeader) {
          if (isDark) {
            shopHeader.style.backgroundImage = "url('images/dark_modein_about.jpg')";
            shopHeader.style.backgroundRepeat = "no-repeat";
            shopHeader.style.backgroundSize = "cover";
            shopHeader.style.backgroundPosition = "center";
          } else {
            shopHeader.style.backgroundImage = "url('images/stationery_background.jpg')";
            shopHeader.style.backgroundRepeat = "no-repeat";
            shopHeader.style.backgroundSize = "cover";
            shopHeader.style.backgroundPosition = "center";
          }
        }
      }

      if (localStorage.getItem('darkMode') === 'enabled') {
        updateShopHeaderBackground(true);
      } else {
        updateShopHeaderBackground(false);
      }

      if (darkModeToggleBtn) {
        darkModeToggleBtn.addEventListener('click', function() {
          const isDark = body.classList.contains('dark-mode');
          updateShopHeaderBackground(isDark);
        });
      }
    })();
  </script>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="section-header text-white">
          <h1 class="section-title display-4 mb-4">Welcome to MyShop</h1>
          <p class="lead" style="-webkit-text-fill-color: rgb(103, 150, 222);">Discover your next great read from our carefully curated selection of books across all genres.</p>
        </div>
      </div>
      <div class="col-lg-6 text-lg-end">
        <div class="shop-stats">
          <div class="row">
            <div class="col-6">
              <div class="stat-item text-center">
                <h3 class="display-6 text-primary mb-1" id="total-products"><?php echo count($products); ?></h3>
                <p class="display-9 text-primary mb-1">Books Available</p>
              </div>
            </div>
            <div class="col-6">
              <div class="stat-item text-center">
                <h3 class="display-6 text-success mb-1">24/7</h3>
                <p class="display-9 text-success mb-1">Online Shopping</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Shop Filters -->
<section id="shop-filters" class="py-4 bg-white border-bottom">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="d-flex align-items-center">
          <label for="sortBy" class="form-label me-3 mb-0">Sort by:</label>
          <select id="sortBy" class="form-select" style="width: auto;">
            <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name (A-Z)</option>
            <option value="name-desc">Name (Z-A)</option>
            <option value="price">Price (Low to High)</option>
            <option value="price-desc">Price (High to Low)</option>
          </select>
        </div>
      </div>
      <div class="col-lg-6 text-lg-end">
        <div class="d-flex align-items-center justify-content-lg-end">
          <label for="searchProducts" class="form-label me-3 mb-0">Search:</label>
          <div class="input-group" style="width: 250px;">
            <input type="text" id="searchProducts" class="form-control" placeholder="Search books..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
            <button class="btn btn-outline-secondary animate__animated animate__pulse animate__infinite" type="button" id="searchButton">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Shop Page Content -->
<div class="container my-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-4 fw-bold text-center">Our Book Collection</h1>
            <p class="text-muted text-center">Discover your next favorite read from our curated selection</p>
        </div>
    </div>

    <!-- Search and Sort -->
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search books..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>
        </div>
        <div class="col-md-4">
            <select name="sort" class="form-select" onchange="changeSort(this.value)">
                <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Sort by Name</option>
                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
            </select>
        </div>
    </div>

    <!-- Category Tabs -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-tabs justify-content-center" id="categoryTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link <?php echo !$currentCategory ? 'active' : ''; ?>" href="?<?php echo http_build_query(array_merge($_GET, ['category' => null])); ?>" role="tab">All Books</a>
                </li>
                <?php foreach ($categories as $category): ?>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link <?php echo $currentCategory === $category ? 'active' : ''; ?>" href="?<?php echo http_build_query(array_merge($_GET, ['category' => $category])); ?>" role="tab"><?php echo htmlspecialchars($category); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    <h4>No books found</h4>
                    <p>Try adjusting your search or browse all categories.</p>
                    <a href="shop.php" class="btn btn-primary">Browse All Books</a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 product-card">
                        <div class="card-img-wrapper">
                            <?php if ($product['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 250px;">
                                    <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . (strlen($product['description']) > 100 ? '...' : ''); ?></p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0"><?php echo formatPrice($product['price']); ?></span>
                                    <small class="text-muted"><?php echo htmlspecialchars($product['category']); ?></small>
                                </div>
                                <div class="d-flex gap-2 mt-2">
<button class="btn btn-add-cart btn-custom flex-fill" onclick="addToCart(<?php echo $product['id']; ?>)">
    <i class="bi bi-cart-plus"></i> Add to Cart
</button>
<button class="btn btn-wishlist-outline btn-custom" onclick="addToWishlist(<?php echo $product['id']; ?>)">
    <i class="bi bi-heart"></i> Wishlist
</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Custom Styles for Shop -->
<style>
.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.card-img-wrapper {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.card-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .card-img-wrapper img {
    transform: scale(1.05);
}

.hover-overlay {
    background: rgba(0,0,0,0.7);
    transition: opacity 0.3s ease;
}

.product-card:hover .hover-overlay {
    opacity: 1 !important;
}

.nav-tabs .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 500;
}

.nav-tabs .nav-link.active,
.nav-tabs .nav-link:hover {
    background-color: #007bff;
    color: white;
    border-radius: 0.375rem;
}

/* Custom Button Styles */
.btn-custom {
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-custom:before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-custom:hover:before {
    left: 100%;
}

.btn-add-cart {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-add-cart:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    color: white;
}

.btn-wishlist {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    border: 2px solid transparent;
    color: white;
    box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
}

.btn-wishlist:hover {
    background: linear-gradient(135deg, #e55a5a 0%, #d64f20 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 107, 107, 0.6);
    border-color: rgba(255, 107, 107, 0.8);
    color: white;
}

.btn-wishlist-outline {
    border: 2px solid #ff6b6b;
    color: #ff6b6b;
    background: transparent;
    box-shadow: none;
}

.btn-wishlist-outline:hover {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 107, 107, 0.6);
}

/* Button Group Hover Effects */
.product-card:hover .btn-add-cart {
    animation: pulse 2s infinite;
}

.product-card:hover .btn-wishlist {
    animation: shake 0.5s;
}

@keyframes pulse {
    0% { box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); }
    50% { box-shadow: 0 4px 25px rgba(102, 126, 234, 0.8); }
    100% { box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-2px); }
    75% { transform: translateX(2px); }
}

/* Responsive Button Styles */
@media (max-width: 768px) {
    .product-card .btn {
        font-size: 0.8rem;
        padding: 0.375rem 0.5rem;
    }

    .btn-custom {
        font-size: 0.75rem;
        padding: 0.5rem 1rem;
        letter-spacing: 0.25px;
    }
}
</style>

<!-- JavaScript for Shop Functionality -->
<script>
function changeSort(sortValue) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortValue);
    window.location.href = url.toString();
}

function addToCart(productId) {
    <?php if (!$user): ?>
        alert('Please login to add items to cart');
        window.location.href = 'login.php';
        return;
    <?php endif; ?>

    fetch('ajax/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        credentials: 'include',
        body: `action=add&product_id=${productId}&quantity=1`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in header
            const cartBadge = document.querySelector('.cart-dropdown .badge');
            if (cartBadge) {
                cartBadge.textContent = data.cart_count || data.cartCount || 0;
            }
            alert('Added to cart successfully!');
        } else {
            alert('Error adding to cart: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding to cart');
    });
}

function addToWishlist(productId) {
    <?php if (!$user): ?>
        alert('Please login to add items to wishlist');
        window.location.href = 'login.php';
        return;
    <?php endif; ?>

    console.log('Adding to wishlist:', productId);

    fetch('ajax/wishlist.php?action=add&product_id=' + productId, {
        credentials: 'include'
    })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // Update wishlist count in header
                const wishlistBadge = document.querySelector('.wishlist-dropdown .badge');
                if (wishlistBadge) {
                    wishlistBadge.textContent = data.wishlist_count || data.wishlistCount || 0;
                    console.log('Updated wishlist badge to:', data.wishlist_count || data.wishlistCount || 0);
                } else {
                    console.log('Wishlist badge not found');
                }
                alert('Added to wishlist successfully!');
            } else {
                alert('Error adding to wishlist: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error adding to wishlist');
        });
}

// Shop page specific functionality
class ShopManager {
    constructor() {
        this.products = <?php echo json_encode($products); ?>;
        this.filteredProducts = [...this.products];
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.updateProductCount();
    }

    setupEventListeners() {
        // Sort functionality
        const sortBy = document.getElementById('sortBy');
        if (sortBy) {
            sortBy.addEventListener('change', (e) => {
                this.sortProducts(e.target.value);
            });
        }

        // Search functionality
        const searchProducts = document.getElementById('searchProducts');
        const searchButton = document.getElementById('searchButton');

        if (searchProducts) {
            searchProducts.addEventListener('input', (e) => {
                this.searchProducts(e.target.value);
            });
        }

        if (searchButton) {
            searchButton.addEventListener('click', (e) => {
                this.searchProducts(searchProducts ? searchProducts.value : '');
            });
        }
    }

    sortProducts(sortBy) {
        switch (sortBy) {
            case 'name':
                this.filteredProducts.sort((a, b) => a.name.localeCompare(b.name));
                break;
            case 'name-desc':
                this.filteredProducts.sort((a, b) => b.name.localeCompare(a.name));
                break;
            case 'price':
                this.filteredProducts.sort((a, b) => parseFloat(a.price) - parseFloat(b.price));
                break;
            case 'price-desc':
                this.filteredProducts.sort((a, b) => parseFloat(b.price) - parseFloat(a.price));
                break;
        }
        this.renderProducts();
    }

    searchProducts(query) {
        if (!query.trim()) {
            this.filteredProducts = [...this.products];
        } else {
            this.filteredProducts = this.products.filter(product =>
                product.name.toLowerCase().includes(query.toLowerCase()) ||
                product.description.toLowerCase().includes(query.toLowerCase())
            );
        }
        this.renderProducts();
    }

    renderProducts() {
        const grid = document.querySelector('.row:last-of-type'); // Products grid
        const noProducts = document.getElementById('no-products-message');

        if (!grid) return;

        if (this.filteredProducts.length === 0) {
            grid.innerHTML = '<div class="col-12 text-center"><div class="alert alert-info"><h4>No books found</h4><p>Try adjusting your search or browse all categories.</p><a href="shop.php" class="btn btn-primary">Browse All Books</a></div></div>';
            return;
        }

        grid.innerHTML = '';

        this.filteredProducts.forEach((product) => {
            const col = document.createElement('div');
            col.className = 'col-lg-3 col-md-4 col-sm-6 mb-4';

            const hasDiscount = Math.random() > 0.7;
            const discountPercent = hasDiscount ? Math.floor(Math.random() * 30) + 10 : 0;
            const originalPrice = parseFloat(product.price);
            const discountedPrice = hasDiscount ? originalPrice * (1 - discountPercent / 100) : originalPrice;

            col.innerHTML = `
                <div class="card h-100 product-card">
                    ${hasDiscount ? `
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-danger">${discountPercent}% OFF</span>
                        </div>
                    ` : ''}
                    <div class="card-img-wrapper">
                        ${product.image_path ? `
                            <img src="${this.escapeHtml(product.image_path)}" class="card-img-top" alt="${this.escapeHtml(product.name)}">
                        ` : `
                            <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 250px;">
                                <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                            </div>
                        `}
                        <div class="card-img-overlay d-flex align-items-center justify-content-center opacity-0 hover-overlay">
                            <button class="btn btn-primary me-2" onclick="addToCart(${product.id})">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                            <button class="btn btn-outline-light" onclick="addToWishlist(${product.id})">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">${this.escapeHtml(product.name)}</h5>
                        <p class="card-text text-muted small">${this.escapeHtml(product.description.substring(0, 100))}${product.description.length > 100 ? '...' : ''}</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center">
                                ${hasDiscount ? `
                                    <span class="text-decoration-line-through text-muted me-2">₹${originalPrice.toFixed(2)}</span>
                                    <span class="h5 text-primary mb-0">₹${discountedPrice.toFixed(2)}</span>
                                ` : `
                                    <span class="h5 text-primary mb-0">₹${originalPrice.toFixed(2)}</span>
                                `}
                                <small class="text-muted">${this.escapeHtml(product.category)}</small>
                            </div>
                            <div class="d-flex gap-2 mt-2">
                                <button class="btn btn-primary flex-fill" onclick="addToCart(${product.id})">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                                <button class="btn btn-outline-danger" onclick="addToWishlist(${product.id})">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            grid.appendChild(col);
        });

        this.updateProductCount();
    }

    updateProductCount() {
        const countElement = document.getElementById('total-products');
        if (countElement) {
            countElement.textContent = this.filteredProducts.length;
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Initialize shop manager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.shopManager = new ShopManager();
});
</script>

<?php include 'includes/footer.php'; ?>
