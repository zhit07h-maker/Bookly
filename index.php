<?php
$pageTitle = 'Home';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$user = getCurrentUser($db);
$cartCount = $user ? getCartCount($db, $user['id']) : 0;
$wishlistCount = $user ? getWishlistCount($db, $user['id']) : 0;

// Get dynamic products for various sections
$featuredProducts = getProducts($db, null, null, 'name', 3);
$latestProducts = getProducts($db, null, null, 'newest', 3);
$bestReviewedProducts = getProducts($db, null, null, 'name', 3); // Assuming no review sort, use name
$onSaleProducts = getProducts($db, null, null, 'price_low', 3);
$latestPostsProducts = getProducts($db, null, null, 'newest', 4);
?>

<?php include 'includes/header.php'; ?>

<!-- Preloader -->
<div id="preloader" class="preloader-container">
    <div class="book">
        <div class="inner">
            <div class="left"></div>
            <div class="middle"></div>
            <div class="right"></div>
        </div>
        <ul>
            <li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li>
        </ul>
    </div>
</div>

<!-- Search Popup -->
<div class="search-popup">
    <div class="search-popup-container">
        <form role="search" method="get" class="search-form" action="shop.php">
            <input type="search" id="search-form" class="search-field" placeholder="Type and press enter" value="" name="search" />
            <button type="submit" class="search-submit">
                <svg class="search"><use xlink:href="#search"></use></svg>
            </button>
        </form>
        <h5 class="cat-list-title">Browse Categories</h5>
        <ul class="cat-list">
            <?php
            $categories = getCategories($db);
            foreach ($categories as $category): ?>
                <li class="cat-list-item">
                    <a href="shop.php?category=<?php echo urlencode($category); ?>" title="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<!-- Product Details Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img id="productModalImage" src="" alt="Product Image" class="img-fluid rounded">
                    </div>
                    <div class="col-md-6">
                        <h3 id="productModalName" class="mb-3"></h3>
                        <p class="text-muted mb-2"><strong>Category:</strong> <span id="productModalCategory"></span></p>
                        <p class="text-primary fs-4 fw-bold mb-3" id="productModalPrice"></p>
                        <p id="productModalDescription" class="mb-4"></p>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary" id="productModalAddToCart">
                                <svg class="cart me-2" width="16" height="16"><use xlink:href="#cart"></use></svg>
                                Add to Cart
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="productModalAddToWishlist">
                                <svg class="wishlist me-2" width="16" height="16"><use xlink:href="#heart"></use></svg>
                                Add to Wishlist
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Billboard -->
<section id="billboard" class="position-relative d-flex align-items-center py-5 bg-light-gray fade-in" style="background-image: url(images/banner-image-bg.jpg); background-size: cover; background-repeat: no-repeat; background-position: center; height: 800px;">
    <div class="position-absolute end-0 pe-0 pe-xxl-5 me-0 me-xxl-5 swiper-next main-slider-button-next">
        <svg class="chevron-forward-circle d-flex justify-content-center align-items-center p-2" width="80" height="80"><use xlink:href="#alt-arrow-right-outline"></use></svg>
    </div>
    <div class="position-absolute start-0 ps-0 ps-xxl-5 ms-0 ms-xxl-5 swiper-prev main-slider-button-prev">
        <svg class="chevron-back-circle d-flex justify-content-center align-items-center p-2" width="80" height="80"><use xlink:href="#alt-arrow-left-outline"></use></svg>
    </div>
    <div class="swiper main-swiper">
        <div class="swiper-wrapper d-flex align-items-center">
            <div class="swiper-slide">
                <div class="container">
                    <div class="row d-flex flex-column-reverse flex-md-row align-items-center">
                        <div class="col-md-5 offset-md-1 mt-5 mt-md-0 text-center text-md-start">
                            <div class="banner-content">
                                <h2>The Fine Print Book Collection</h2>
                                <p>Best Offer Save 30%. Grab it now!</p>
                                <a href="shop.php" class="btn mt-3">Shop Collection</a>
                            </div>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="image-holder">
                                <img src="images/banner-image2.png" class="img-fluid" alt="banner">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="container">
                    <div class="row d-flex flex-column-reverse flex-md-row align-items-center">
                        <div class="col-md-5 offset-md-1 mt-5 mt-md-0 text-center text-md-start">
                            <div class="banner-content">
                                <h2>How Innovation works</h2>
                                <p>Discount available. Grab it now!</p>
                                <a href="shop.php" class="btn mt-3">Shop Product</a>
                            </div>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="image-holder">
                                <img src="images/banner-image1.png" class="img-fluid" alt="banner">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="container">
                    <div class="row d-flex flex-column-reverse flex-md-row align-items-center">
                        <div class="col-md-5 offset-md-1 mt-5 mt-md-0 text-center text-md-start">
                            <div class="banner-content">
                                <h2>Your Heart is the Sea</h2>
                                <p>Limited stocks available. Grab it now!</p>
                                <a href="shop.php" class="btn mt-3">Shop Collection</a>
                            </div>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="image-holder">
                                <img src="images/banner-image.png" class="img-fluid" alt="banner">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Services -->
<section id="company-services" class="padding-large pb-0 animate fade-in">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 pb-3 pb-lg-0">
                <div class="icon-box d-flex">
                    <div class="icon-box-icon pe-3 pb-3">
                        <svg class="cart-outline"><use xlink:href="#cart-outline"></use></svg>
                    </div>
                    <div class="icon-box-content">
                        <h4 class="card-title mb-1 text-capitalize text-dark" style="-webkit-text-fill-color: rgb(103, 150, 222);">Free delivery</h4>
                        <p style="-webkit-text-fill-color: rgb(103, 150, 222);">Consectetur adipi elit lorem ipsum dolor sit amet.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 pb-3 pb-lg-0">
                <div class="icon-box d-flex">
                    <div class="icon-box-icon pe-3 pb-3">
                        <svg class="quality"><use xlink:href="#quality"></use></svg>
                    </div>
                    <div class="icon-box-content">
                        <h4 class="card-title mb-1 text-capitalize text-dark" style="-webkit-text-fill-color: rgb(103, 150, 222);">Quality guarantee</h4>
                        <p style="-webkit-text-fill-color: rgb(103, 150, 222);">Dolor sit amet orem ipsu mcons ectetur adipi elit.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 pb-3 pb-lg-0">
                <div class="icon-box d-flex">
                    <div class="icon-box-icon pe-3 pb-3">
                        <svg class="price-tag"><use xlink:href="#price-tag"></use></svg>
                    </div>
                    <div class="icon-box-content">
                        <h4 class="card-title mb-1 text-capitalize text-dark" style="-webkit-text-fill-color: rgb(103, 150, 222);">Daily offers</h4>
                        <p style="-webkit-text-fill-color: rgb(103, 150, 222);">Amet consectetur adipi elit loreme ipsum dolor sit.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 pb-3 pb-lg-0">
                <div class="icon-box d-flex">
                    <div class="icon-box-icon pe-3 pb-3">
                        <svg class="shield-plus"><use xlink:href="#shield-plus"></use></svg>
                    </div>
                    <div class="icon-box-content">
                        <h4 class="card-title mb-1 text-capitalize text-dark" style="-webkit-text-fill-color: rgb(103, 150, 222);">100% secure payment</h4>
                        <p style="-webkit-text-fill-color: rgb(103, 150, 222);">Rem Lopsum dolor sit amet, consectetur adipi elit.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Limited Offer -->
<section id="limited-offer" class="padding-large" style="background-image: url(images/banner-image-bg-1.jpg); background-size: cover; background-repeat: no-repeat; background-position: center; height: 800px;">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-md-6 text-center">
                <div class="image-holder">
                    <img src="images/banner-image3.png" class="img-fluid" alt="banner">
                </div>
            </div>
            <div class="col-md-5 offset-md-1 mt-5 mt-md-0 text-center text-md-start">
                <h2>30% Discount on all items. Hurry Up !!!</h2>
                <div id="countdown-clock" class="text-dark d-flex align-items-center my-3">
                    <div class="time d-grid pe-3"><span class="days fs-1 fw-normal"></span><small>Days</small></div>
                    <span class="fs-1 text-primary">:</span>
                    <div class="time d-grid pe-3 ps-3"><span class="hours fs-1 fw-normal"></span><small>Hrs</small></div>
                    <span class="fs-1 text-primary">:</span>
                    <div class="time d-grid pe-3 ps-3"><span class="minutes fs-1 fw-normal"></span><small>Min</small></div>
                    <span class="fs-1 text-primary">:</span>
                    <div class="time d-grid ps-3"><span class="seconds fs-1 fw-normal"></span><small>Sec</small></div>
                </div>
                <a href="shop.php" class="btn mt-3">Shop Collection</a>
            </div>
        </div>
    </div>
</section>

<!-- Items Listing -->
<section id="items-listing" class="padding-large">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4 mb-lg-0 col-lg-3">
                <div class="featured border rounded-3 p-4">
                    <div class="section-title overflow-hidden mb-5 mt-2">
                        <h3 class="d-flex flex-column mb-0">Featured</h3>
                    </div>
                    <div class="items-lists">
                        <?php foreach ($featuredProducts as $product): ?>
                            <div class="item d-flex">
                                <?php if ($product['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="img-fluid shadow-sm" alt="product item">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center bg-light" style="width: 60px; height: 60px;">
                                        <i class="bi bi-book text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="item-content ms-3">
                                    <h6 class="mb-0 fw-bold"><a href="shop.php"><?php echo htmlspecialchars($product['name']); ?></a></h6>
                                    <div class="review-content d-flex">
                                        <p class="my-2 me-2 fs-6 text-black-50"><?php echo htmlspecialchars($product['category']); ?></p>
                                        <div class="rating text-warning d-flex align-items-center">
                                            <?php for ($i = 0; $i < 5; $i++): ?>
                                                <svg class="star star-fill"><use xlink:href="#star-fill"></use></svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <span class="price text-primary fw-bold mb-2 fs-5"><?php echo formatPrice($product['price']); ?></span>
                                </div>
                            </div>
                            <hr class="gray-400">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 mb-lg-0 col-lg-3">
                <div class="latest-items border rounded-3 p-4">
                    <div class="section-title overflow-hidden mb-5 mt-2">
                        <h3 class="d-flex flex-column mb-0">Latest items</h3>
                    </div>
                    <div class="items-lists">
                        <?php foreach ($latestProducts as $product): ?>
                            <div class="item d-flex">
                                <?php if ($product['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="img-fluid shadow-sm" alt="product item">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center bg-light" style="width: 60px; height: 60px;">
                                        <i class="bi bi-book text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="item-content ms-3">
                                    <h6 class="mb-0 fw-bold"><a href="shop.php"><?php echo htmlspecialchars($product['name']); ?></a></h6>
                                    <div class="review-content d-flex">
                                        <p class="my-2 me-2 fs-6 text-black-50"><?php echo htmlspecialchars($product['category']); ?></p>
                                        <div class="rating text-warning d-flex align-items-center">
                                            <?php for ($i = 0; $i < 5; $i++): ?>
                                                <svg class="star star-fill"><use xlink:href="#star-fill"></use></svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <span class="price text-primary fw-bold mb-2 fs-5"><?php echo formatPrice($product['price']); ?></span>
                                </div>
                            </div>
                            <hr class="gray-400">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 mb-lg-0 col-lg-3">
                <div class="best-reviewed border rounded-3 p-4">
                    <div class="section-title overflow-hidden mb-5 mt-2">
                        <h3 class="d-flex flex-column mb-0">Best reviewed</h3>
                    </div>
                    <div class="items-lists">
                        <?php foreach ($bestReviewedProducts as $product): ?>
                            <div class="item d-flex">
                                <?php if ($product['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="img-fluid shadow-sm" alt="product item">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center bg-light" style="width: 60px; height: 60px;">
                                        <i class="bi bi-book text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="item-content ms-3">
                                    <h6 class="mb-0 fw-bold"><a href="shop.php"><?php echo htmlspecialchars($product['name']); ?></a></h6>
                                    <div class="review-content d-flex">
                                        <p class="my-2 me-2 fs-6 text-black-50"><?php echo htmlspecialchars($product['category']); ?></p>
                                        <div class="rating text-warning d-flex align-items-center">
                                            <?php for ($i = 0; $i < 5; $i++): ?>
                                                <svg class="star star-fill"><use xlink:href="#star-fill"></use></svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <span class="price text-primary fw-bold mb-2 fs-5"><?php echo formatPrice($product['price']); ?></span>
                                </div>
                            </div>
                            <hr class="gray-400">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4 mb-lg-0 col-lg-3">
                <div class="on-sale border rounded-3 p-4">
                    <div class="section-title overflow-hidden mb-5 mt-2">
                        <h3 class="d-flex flex-column mb-0">On sale</h3>
                    </div>
                    <div class="items-lists">
                        <?php foreach ($onSaleProducts as $product): ?>
                            <div class="item d-flex">
                                <?php if ($product['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="img-fluid shadow-sm" alt="product item">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center bg-light" style="width: 60px; height: 60px;">
                                        <i class="bi bi-book text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="item-content ms-3">
                                    <h6 class="mb-0 fw-bold"><a href="shop.php"><?php echo htmlspecialchars($product['name']); ?></a></h6>
                                    <div class="review-content d-flex">
                                        <p class="my-2 me-2 fs-6 text-black-50"><?php echo htmlspecialchars($product['category']); ?></p>
                                        <div class="rating text-warning d-flex align-items-center">
                                            <?php for ($i = 0; $i < 5; $i++): ?>
                                                <svg class="star star-fill"><use xlink:href="#star-fill"></use></svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <span class="price text-primary fw-bold mb-2 fs-5"><s class="text-black-50"><?php echo formatPrice($product['price'] * 1.2); ?></s> <?php echo formatPrice($product['price']); ?></span>
                                </div>
                            </div>
                            <hr class="gray-400">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Customer Reviews -->
<section id="customers-reviews" class="position-relative padding-large" style="background-image: url(images/banner-image-bg.jpg); background-size: cover; background-repeat: no-repeat; background-position: center; height: 600px;">
    <div class="container offset-md-3 col-md-6">
        <div class="position-absolute top-50 end-0 pe-0 pe-xxl-5 me-0 me-xxl-5 swiper-next testimonial-button-next">
            <svg class="chevron-forward-circle d-flex justify-content-center align-items-center p-2" width="80" height="80"><use xlink:href="#alt-arrow-right-outline"></use></svg>
        </div>
        <div class="position-absolute top-50 start-0 ps-0 ps-xxl-5 ms-0 ms-xxl-5 swiper-prev testimonial-button-prev">
            <svg class="chevron-back-circle d-flex justify-content-center align-items-center p-2" width="80" height="80"><use xlink:href="#alt-arrow-left-outline"></use></svg>
        </div>
        <div class="section-title mb-4 text-center">
            <h3 class="mb-4">Customers reviews</h3>
        </div>
        <div class="swiper testimonial-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="card position-relative text-left p-5 border rounded-3">
                        <blockquote>"I stumbled upon this bookstore while visiting the city, and it instantly became my favorite spot. The cozy atmosphere, friendly staff, and wide selection of books make every visit a delight!"</blockquote>
                        <div class="rating text-warning d-flex align-items-center">
                            <?php for ($i = 0; $i < 5; $i++): ?><svg class="star star-fill"><use xlink:href="#star-fill"></use></svg><?php endfor; ?>
                        </div>
                        <h5 class="mt-1 fw-normal">Emma Chamberlin</h5>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="card position-relative text-left p-5 border rounded-3">
                        <blockquote>"As an avid reader, I'm always on the lookout for new releases, and this bookstore never disappoints. They always have the latest titles, and their recommendations have introduced me to some incredible reads!"</blockquote>
                        <div class="rating text-warning d-flex align-items-center">
                            <?php for ($i = 0; $i < 5; $i++): ?><svg class="star star-fill"><use xlink:href="#star-fill"></use></svg><?php endfor; ?>
                        </div>
                        <h5 class="mt-1 fw-normal">Thomas John</h5>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="card position-relative text-left p-5 border rounded-3">
                        <blockquote>"I ordered a few books online from this store, and I was impressed by the quick delivery and careful packaging. It's clear that they prioritize customer satisfaction, and I'll definitely be shopping here again!"</blockquote>
                        <div class="rating text-warning d-flex align-items-center">
                            <?php for ($i = 0; $i < 5; $i++): ?><svg class="star star-fill"><use xlink:href="#star-fill"></use></svg><?php endfor; ?>
                        </div>
                        <h5 class="mt-1 fw-normal">Kevin Bryan</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Posts -->
<section id="latest-posts" class="padding-large">
    <div class="container">
        <div class="section-title d-md-flex justify-content-between align-items-center mb-4">
            <h3 class="d-flex align-items-center">Latest posts</h3>
            <a href="shop.php" class="btn">View All</a>
        </div>
        <div class="row" id="latestPostsRow">
            <?php foreach ($latestPostsProducts as $product): ?>
                <div class="col-md-3 posts mb-4">
                    <?php if ($product['image_path']): ?>
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="product image" class="img-fluid rounded-3">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light rounded-3" style="height: 200px;">
                            <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                        </div>
                    <?php endif; ?>
                    <a href="shop.php?category=<?php echo urlencode($product['category']); ?>" class="fs-6 text-primary"><?php echo htmlspecialchars($product['category']); ?></a>
                    <h4 class="card-title mb-2 text-capitalize text-dark"><a href="shop.php"><?php echo htmlspecialchars($product['name']); ?></a></h4>
                    <p class="mb-2"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?> <span class="text-primary fw-bold"><?php echo formatPrice($product['price']); ?></span></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Instagram -->
<section id="instagram">
    <div class="container">
        <div class="text-center mb-4">
            <h3>Instagram</h3>
        </div>
        <div class="row">
            <?php for ($i = 1; $i <= 6; $i++): ?>
                <div class="col-md-2">
                    <figure class="instagram-item position-relative rounded-3">
                        <a href="https://templatesjungle.com/" class="image-link position-relative">
                            <div class="icon-overlay position-absolute d-flex justify-content-center">
                                <svg class="instagram"><use xlink:href="#instagram"></use></svg>
                            </div>
                            <img src="images/insta-item<?php echo $i; ?>.jpg" alt="instagram" class="img-fluid rounded-3 insta-image">
                        </a>
                    </figure>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>


<?php include 'includes/footer.php'; ?>

<!-- Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Countdown timer
    const countdownClock = document.getElementById('countdown-clock');
    if (countdownClock) {
        const targetDate = new Date();
        targetDate.setDate(targetDate.getDate() + 7); // 7 days from now

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.querySelector('.days').textContent = days;
            document.querySelector('.hours').textContent = hours;
            document.querySelector('.minutes').textContent = minutes;
            document.querySelector('.seconds').textContent = seconds;

            if (distance < 0) {
                clearInterval(countdownInterval);
                document.querySelector('.days').textContent = '0';
                document.querySelector('.hours').textContent = '0';
                document.querySelector('.minutes').textContent = '0';
                document.querySelector('.seconds').textContent = '0';
            }
        }

        updateCountdown();
        const countdownInterval = setInterval(updateCountdown, 1000);
    }

    // Preloader
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', function() {
            preloader.style.display = 'none';
        });
    }

    // Cart and wishlist functions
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

<!-- IonIcons for Social Share Menu -->
<script src='https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js'></script>
<script src='https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js'></script>
</body>
</html>
