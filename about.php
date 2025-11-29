<?php
$pageTitle = 'About';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$user = getCurrentUser($db);
$cartCount = $user ? getCartCount($db, $user['id']) : 0;
$wishlistCount = $user ? getWishlistCount($db, $user['id']) : 0;

// Get featured products for best selling section
$featuredProducts = getProducts($db, null, null, 'name');
$featuredProducts = array_slice($featuredProducts, 0, 6);
?>

<?php include 'includes/header.php'; ?>

<!-- About Us Section -->
<section id="about-us" class="padding-large" style="background-image: url('images/about_whit.jpg'); background-size: cover; background-position: center;">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 mb-5">
        <div class="section-header">
          <h2 class="section-title display-4 mb-4">About Bookly</h2>
          <p class="lead">Your premier destination for books, knowledge, and literary adventures.</p>
        </div>
        <p class="mb-4">
          Welcome to Bookly, where stories come alive and knowledge finds its home. Since our founding, we've been dedicated to connecting readers with the books they love and introducing them to new worlds of imagination and learning.
        </p>
        <p class="mb-4">
          Our carefully curated collection spans across genres, from timeless classics to contemporary bestsellers, from academic texts to children's picture books. We believe that every reader deserves access to quality literature that inspires, educates, and entertains.
        </p>
        <div class="row mt-5">
          <div class="col-md-6 mb-3">
            <div class="d-flex align-items-center">
              <div class="icon-box bg-primary text-white rounded-circle me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-book"></i>
              </div>
              <div>
                <h5 class="mb-1">10,000+ Books</h5>
                <p class="text-muted mb-0">Extensive collection</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="d-flex align-items-center">
              <div class="icon-box bg-success text-white rounded-circle me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-people"></i>
              </div>
              <div>
                <h5 class="mb-1">50,000+ Readers</h5>
                <p class="text-muted mb-0">Happy customers</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="image-holder">
          <img src="images/banner-image.png" alt="About Bookly" class="img-fluid rounded-3 shadow">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Mission Section -->
<section id="our-mission" class="padding-large bg-light" style="background-image: url('images/about3_whit.jpg'); background-size: cover; background-position: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <h2 class="section-title display-5 mb-4">Our Mission</h2>
        <p class="lead mb-5" style="-webkit-text-fill-color: #637aa8;">
          To make quality literature accessible to everyone, fostering a love for reading and learning that transcends boundaries and connects communities through the power of books.
        </p>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <div class="icon-box bg-primary text-white rounded-circle mx-auto mb-3" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-heart" style="font-size: 1.5rem;"></i>
            </div>
            <h4 class="card-title">Passion for Books</h4>
            <p class="card-text">We're book lovers serving book lovers, with genuine enthusiasm for every title we offer.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <div class="icon-box bg-success text-white rounded-circle mx-auto mb-3" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-shield-check" style="font-size: 1.5rem;"></i>
            </div>
            <h4 class="card-title">Quality Assurance</h4>
            <p class="card-text">Every book is carefully selected and inspected to ensure you receive only the best quality.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <div class="icon-box bg-info text-white rounded-circle mx-auto mb-3" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-truck" style="font-size: 1.5rem;"></i>
            </div>
            <h4 class="card-title">Fast Delivery</h4>
            <p class="card-text">Quick and reliable shipping to get your books to you as soon as possible.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Story Section -->
<section id="our-story" class="padding-large" style="background-image: url('images/about2_whit.jpg'); background-size: cover; background-position: center;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 order-lg-2">
        <div class="section-header">
          <h2 class="section-title display-5 mb-4">Our Story</h2>
        </div>
        <p class="mb-4" style="-webkit-text-fill-color: #637aa8;">
          Bookly began as a small neighborhood bookstore with a simple dream: to create a space where book lovers could discover their next great read. What started as a passion project has grown into a thriving online community of readers.
        </p>
        <p class="mb-4" style="-webkit-text-fill-color: #637aa8;">
          Our founders, avid readers themselves, noticed a gap in the market for a bookstore that truly understood its customers' needs. They wanted to create more than just a place to buy books – they envisioned a destination where readers could explore, discover, and connect.
        </p>
        <p class="mb-4" style="-webkit-text-fill-color: #637aa8;">
          Today, we continue to honor that original vision while embracing modern technology to serve readers worldwide. Every book recommendation, every customer interaction, and every new addition to our catalog is guided by our commitment to fostering a love of reading.
        </p>
        <a href="index.php" class="btn btn-primary btn-lg">Explore Our Collection</a>
      </div>
      <div class="col-lg-6 order-lg-1 mb-5 mb-lg-0">
        <div class="image-holder">
          <img src="images/banner-image2.png" alt="Our Story" class="img-fluid rounded-3 shadow">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Best Selling Items Section -->
<section id="best-selling-items" class="position-relative padding-large">
  <div class="container">
    <div class="section-title d-md-flex justify-content-between align-items-center mb-4">
      <div class="d-flex align-items-center">
        <h3 class="d-flex align-items-center mb-0">Best selling items</h3>
        <small class="text-muted ms-3">
          <a href="admin/add-product.php" class="text-decoration-none" title="Manage products in admin panel">
            <i class="bi bi-gear"></i> Manage Products
          </a>
        </small>
      </div>
      <div class="d-flex gap-2">
        <a href="shop.php" class="btn">View All</a>
      </div>
    </div>
    <div class="position-absolute top-50 end-0 pe-0 pe-xxl-5 me-0 me-xxl-5 swiper-next product-slider-button-next">
      <svg class="chevron-forward-circle d-flex justify-content-center align-items-center p-2" width="80" height="80">
        <use xlink:href="#alt-arrow-right-outline"></use>
      </svg>
    </div>
    <div class="position-absolute top-50 start-0 ps-0 ps-xxl-5 ms-0 ms-xxl-5 swiper-prev product-slider-button-prev">
      <svg class="chevron-back-circle d-flex justify-content-center align-items-center p-2" width="80" height="80">
        <use xlink:href="#alt-arrow-left-outline"></use>
      </svg>
    </div>
    <div class="swiper product-swiper">
      <div class="swiper-wrapper">
        <?php foreach ($featuredProducts as $product): ?>
          <div class="swiper-slide">
            <div class="card position-relative p-4 border rounded-3">
              <?php if (rand(0, 1)): ?>
                <div class="position-absolute">
                  <p class="bg-primary py-1 px-3 fs-6 text-white rounded-2">10% off</p>
                </div>
              <?php endif; ?>
              <img src="<?php echo htmlspecialchars($product['image_path'] ?: 'images/product-item1.png'); ?>" class="img-fluid shadow-sm" alt="product item">
              <h6 class="mt-4 mb-0 fw-bold"><a href="shop.php"><?php echo htmlspecialchars($product['name']); ?></a></h6>
              <div class="review-content d-flex">
                <p class="my-2 me-2 fs-6 text-black-50">Author</p>
                <div class="rating text-warning d-flex align-items-center">
                  <?php for ($i = 0; $i < 5; $i++): ?>
                    <svg class="star star-fill">
                      <use xlink:href="#star-fill"></use>
                    </svg>
                  <?php endfor; ?>
                </div>
              </div>
              <span class="price text-primary fw-bold mb-2 fs-5"><?php echo formatPrice($product['price']); ?></span>
              <div class="card-concern position-absolute start-0 end-0 d-flex gap-2">
                <button type="button" onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-dark" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Add to Cart">
                  <svg class="cart">
                    <use xlink:href="#cart"></use>
                  </svg>
                </button>
                <button type="button" onclick="addToWishlist(<?php echo $product['id']; ?>)" class="btn btn-dark">
                  <svg class="wishlist" style="width: 14px; height: 14px;">
                    <use xlink:href="#heart"></use>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section id="team" class="padding-large bg-light" style="background-color: #191c1a;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center mb-5">
        <h2 class="section-title display-5 mb-4" style="-webkit-text-fill-color: #6a90dc;">Meet Our Team</h2>
        <p class="lead" style="-webkit-text-fill-color: #88a5df;">
          Behind every great bookstore is a team of passionate individuals who live and breathe literature.
        </p>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <div class="avatar mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-person text-white" style="font-size: 2rem;"></i>
            </div>
            <h4 class="card-title">Sarah Johnson</h4>
            <p class="text-muted mb-2">Founder & CEO</p>
            <p class="card-text small">Passionate about connecting readers with their perfect books. Loves mystery novels and historical fiction.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <div class="avatar mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-person text-white" style="font-size: 2rem;"></i>
            </div>
            <h4 class="card-title">Michael Chen</h4>
            <p class="text-muted mb-2">Head of Curation</p>
            <p class="card-text small">Expert in literary trends and emerging authors. Specializes in science fiction and contemporary literature.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <div class="avatar mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-person text-white" style="font-size: 2rem;"></i>
            </div>
            <h4 class="card-title">Emily Rodriguez</h4>
            <p class="text-muted mb-2">Customer Experience Manager</p>
            <p class="card-text small">Dedicated to ensuring every customer has an amazing experience. Avid reader of young adult and fantasy genres.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- About Page Specific Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dark mode background updates for about page
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;

    function updateAboutBackgrounds(isDark) {
        const aboutUs = document.getElementById('about-us');
        const ourMission = document.getElementById('our-mission');
        const ourStory = document.getElementById('our-story');
        const team = document.getElementById('team');

        if (isDark) {
            if (aboutUs) aboutUs.style.backgroundImage = 'url(images/about_dark.jpg)';
            if (ourMission) ourMission.style.backgroundImage = 'url(images/about3_dark.jpg)';
            if (ourStory) ourStory.style.backgroundImage = 'url(images/about2_dark.jpg)';
            if (team) team.style.backgroundColor = '#0f0f0f';
        } else {
            if (aboutUs) aboutUs.style.backgroundImage = 'url(images/about_whit.jpg)';
            if (ourMission) ourMission.style.backgroundImage = 'url(images/about3_whit.jpg)';
            if (ourStory) ourStory.style.backgroundImage = 'url(images/about2_whit.jpg)';
            if (team) team.style.backgroundColor = '#191c1a';
        }
    }

    // Apply initial dark mode state
    if (localStorage.getItem('darkMode') === 'enabled') {
        updateAboutBackgrounds(true);
    }

    // Listen for dark mode toggle
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            const isDark = body.classList.contains('dark-mode');
            updateAboutBackgrounds(isDark);
        });
    }

    // Cart and wishlist functions for about page
    function addToCart(productId) {
        <?php if (!$user): ?>
            alert('Please login to add items to cart');
            window.location.href = 'login.php';
            return;
        <?php endif; ?>

        fetch('ajax/cart.php?action=add&product_id=' + productId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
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

        fetch('ajax/wishlist.php?action=add&product_id=' + productId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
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

    // Make functions global
    window.addToCart = addToCart;
    window.addToWishlist = addToWishlist;
});
</script>

<!-- About Page Specific Styles -->
<style>
/* About page specific styles */
#about-us, #our-mission, #our-story {
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
}

#team {
    transition: background-color 0.3s ease;
}

/* Dark mode styles for about page */
.dark-mode #about-us {
    background-image: url('images/about_dark.jpg') !important;
}

.dark-mode #our-mission {
    background-image: url('images/about3_dark.jpg') !important;
}

.dark-mode #our-story {
    background-image: url('images/about2_dark.jpg') !important;
}

.dark-mode #team {
    background-color: #0f0f0f !important;
}

/* Dark mode styles for social share menu */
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

/* Responsive design */
@media (max-width: 768px) {
    .social-share-menu {
        right: 15px;
        bottom: 20px;
        top: auto;
        transform: none;
    }
}
</style>
