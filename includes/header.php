<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';

$user = getCurrentUser($db);
$cartCount = $user ? getCartCount($db, $user['id']) : 0;
$wishlistCount = $user ? getWishlistCount($db, $user['id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Bookly' : 'Bookly - Your Book Store'; ?></title>
    <link rel="icon" type="image/jpeg" href="logo1.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/social-share.css">

    <!-- IonIcons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js" defer></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js" defer></script>
    <script src="assets/js/social-share.js" defer></script>
</head>
<body>
    <!-- Header Profile Avatar & Dropdown -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4">
        <div class="container" style="padding-right: 0px; margin-right: 0px;">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="logo2.png" alt="Bookly Logo" style="height: 80px; width: 60px;">
                Shop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'shop.php' ? 'active' : ''; ?>" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>
                </ul>

                <?php if (basename($_SERVER['PHP_SELF']) !== 'shop.php'): ?>
                    <button id="darkModeToggle" class="btn btn-outline-dark btn-sm ms-3" title="Toggle dark mode">
                        <i class="bi bi-moon" style="font-size:1rem; margin:20px; vertical-align:middle;"></i>
                    </button>
                <?php endif; ?>

                <!-- Wishlist Dropdown in Navbar -->
                <li class="wishlist-dropdown dropdown" style="list-style:none; margin-right:10px;">
                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <svg class="wishlist" style="width:22px; height:22px; margin-right:8px; vertical-align:middle;">
                            <use xlink:href="#heart"></use>
                        </svg>
                        <?php if ($wishlistCount > 0): ?>
                            <span class="badge bg-primary rounded-pill"><?php echo $wishlistCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu animate slide dropdown-menu-start dropdown-menu-lg-end p-3">
                        <h4 class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-primary">Your wishlist</span>
                            <span class="badge bg-primary rounded-pill"><?php echo $wishlistCount; ?></span>
                        </h4>
                        <?php if ($wishlistCount > 0): ?>
                            <div class="wishlist-items mb-3" style="max-height: 200px; overflow-y: auto;">
                                <?php
                                $wishlistItems = getWishlistItems($db, $user['id']);
                                foreach (array_slice($wishlistItems, 0, 3) as $item):
                                ?>
                                    <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                                        <div class="flex-shrink-0 me-2">
                                            <?php if ($item['image_path']): ?>
                                                <img src="<?php echo $item['image_path']; ?>" alt="<?php echo $item['name']; ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-book text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 small"><?php echo $item['name']; ?></h6>
                                            <small class="text-muted"><?php echo formatPrice($item['price']); ?></small>
                                        </div>
                                        <button class="btn btn-sm btn-outline-danger" onclick="removeFromWishlist(<?php echo $item['id']; ?>)" title="Remove">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($wishlistItems) > 3): ?>
                                    <p class="text-center text-muted small mb-0">+<?php echo count($wishlistItems) - 3; ?> more items</p>
                                <?php endif; ?>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-sm" onclick="viewWishlist()">View Wishlist</button>
                                <a href="shop.php" class="btn btn-outline-primary btn-sm">Continue Shopping</a>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center">Your wishlist is empty</p>
                            <div class="d-flex flex-wrap justify-content-center">
                                <a href="shop.php" class="w-100 btn btn-primary" type="submit">Continue Shopping</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </li>

                <!-- Cart Dropdown in Navbar -->
                <li class="cart-dropdown dropdown" style="list-style:none;">
                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <svg class="cart" style="width:22px; height:22px; margin-right:8px; vertical-align:middle;">
                            <use xlink:href="#cart"></use>
                        </svg>
                        <span class="fs-6 fw-light">(<?php echo $cartCount; ?>)</span>
                    </a>
                    <div class="dropdown-menu animate slide dropdown-menu-start dropdown-menu-lg-end p-3">
                        <h4 class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-primary">Your cart</span>
                            <span class="badge bg-primary rounded-pill"><?php echo $cartCount; ?></span>
                        </h4>
                        <?php if ($cartCount > 0): ?>
                            <div class="cart-items mb-3" style="max-height: 200px; overflow-y: auto;">
                                <?php
                                $cartItems = getCartItems($db, $user['id']);
                                $total = 0;
                                foreach (array_slice($cartItems, 0, 3) as $item):
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $total += $itemTotal;
                                ?>
                                    <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                                        <div class="flex-shrink-0 me-2">
                                            <?php if ($item['image_path']): ?>
                                                <img src="<?php echo $item['image_path']; ?>" alt="<?php echo $item['name']; ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-book text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 small"><?php echo $item['name']; ?></h6>
                                            <small class="text-muted"><?php echo formatPrice($item['price']); ?> × <?php echo $item['quantity']; ?></small>
                                        </div>
                                        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(<?php echo $item['product_id']; ?>)" title="Remove">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($cartItems) > 3): ?>
                                    <p class="text-center text-muted small mb-0">+<?php echo count($cartItems) - 3; ?> more items</p>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong>Total: <?php echo formatPrice($total); ?></strong>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-sm" onclick="viewCart()">View Cart</button>
                                <a href="shop.php" class="btn btn-outline-primary btn-sm">Continue Shopping</a>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center">Your cart is empty</p>
                            <div class="d-flex flex-wrap justify-content-center">
                                <a href="shop.php" class="w-100 btn btn-primary" type="submit">Continue Shopping</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </li>

                <!-- Profile Dropdown -->
                <?php if ($user): ?>
                    <div id="profileDropdown" class="dropdown me-3">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                            <img id="profileAvatar" src="<?php echo $user['avatar'] ?: 'logo1.png'; ?>" alt="Profile" class="rounded-circle me-2" width="40" height="40">
                            <span id="profileName" class="fw-semibold"><?php echo (isset($user['first_name']) && $user['first_name']) ? $user['first_name'] . ' ' . (isset($user['last_name']) ? $user['last_name'] : '') : $user['username']; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileMenuLink">
                            <li><a class="dropdown-item" href="profile.php">View Profile</a></li>
                            <li><a class="dropdown-item" href="profile.php?edit=true">Edit Profile</a></li>
                            <?php if ($user['role'] === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="admin.php">Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php" id="logoutBtn">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <!-- Login Link (shown when not logged in) -->
                    <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
                <?php endif; ?>

                <!-- Magic Social Share Menu - Now in Header -->
                <div class="social-share-menu" style="display: inline-block; margin-left: 10px;">
                    <div class="menu">
                        <div class="toggle">
                            <ion-icon name="share-social"></ion-icon>
                        </div>
                        <li style="--i:0;--clr:#1877f2">
                            <a href="#" data-social="facebook" target="_blank" title="Share on Facebook">
                                <ion-icon name="logo-facebook"></ion-icon>
                            </a>
                        </li>
                        <li style="--i:1;--clr:#25d366">
                            <a href="#" data-social="whatsapp" target="_blank" title="Share on WhatsApp">
                                <ion-icon name="logo-whatsapp"></ion-icon>
                            </a>
                        </li>
                        <li style="--i:2;--clr:#1da1f2">
                            <a href="#" data-social="twitter" target="_blank" title="Share on Twitter">
                                <ion-icon name="logo-twitter"></ion-icon>
                            </a>
                        </li>
                        <li style="--i:3;--clr:#28a745">
                            <a href="#" data-social="copy" title="Copy Link">
                                <ion-icon name="copy"></ion-icon>
                            </a>
                        </li>
                        <li style="--i:4;--clr:#0a66c2">
                            <a href="#" data-social="linkedin" target="_blank" title="Share on LinkedIn">
                                <ion-icon name="logo-linkedin"></ion-icon>
                            </a>
                        </li>
                        <li style="--i:5;--clr:#c32aa3">
                            <a href="#" data-social="instagram" target="_blank" title="Share on Instagram">
                                <ion-icon name="logo-instagram"></ion-icon>
                            </a>
                        </li>
                        <li style="--i:6;--clr:#1b1e21">
                            <a href="#" data-social="github" target="_blank" title="Share on GitHub">
                                <ion-icon name="logo-github"></ion-icon>
                            </a>
                        </li>
                        <li style="--i:7;--clr:#ff0000">
                            <a href="#" data-social="youtube" target="_blank" title="Share on YouTube">
                                <ion-icon name="logo-youtube"></ion-icon>
                            </a>
                        </li>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M11.5 2.75a8.75 8.75 0 1 0 0 17.5a8.75 8.75 0 0 0 0-17.5M1.25 11.5c0-5.66 4.59-10.25 10.25-10.25S21.75 5.84 21.75 11.5c0 2.56-.939 4.902-2.491 6.698l3.271 3.272a.75.75 0 0 1-1.06 1.06l-3.272-3.271A10.21 10.21 0 0 1 11.5 21.75c-5.66 0-10.25-4.59-10.25-10.25"
                clip-rule="evenodd" />
        </symbol>
        <symbol id="user" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M12 1.25a4.75 4.75 0 1 0 0 9.5a4.75 4.75 0 0 0 0-9.5M8.75 6a3.25 3.25 0 1 1 6.5 0a3.25 3.25 0 0 1-6.5 0M12 12.25c-2.313 0-4.445.526-6.024 1.414C4.42 14.54 3.25 15.866 3.25 17.5v.102c-.001 1.162-.002 2.62 1.277 3.662c.629.512 1.51.877 2.7 1.117c1.192.242 2.747.369 4.773.369s3.58-.127 4.774-.369c1.19-.24 2.07-.605 2.7-1.117c1.279-1.042 1.277-2.5 1.276-3.662V17.5c0-1.634-1.17-2.96-2.725-3.836c-1.58-.888-3.711-1.414-6.025-1.414M4.75 17.5c0-.851.622-1.775 1.961-2.528c1.316-.74 3.184-1.222 5.29-1.222c2.104 0 3.972.482 5.288 1.222c1.34.753 1.961 1.677 1.961 2.528c0 1.308-.04 2.044-.724 2.6c-.37.302-.99.597-2.05.811c-1.057.214-2.502.339-4.476.339c-1.974 0-3.42-.125-4.476-.339c-1.06-.214-1.68-.509-2.05-.81c-.684-.557-.724-1.293-.724-2.601"
                clip-rule="evenodd" />
        </symbol>
        <symbol id="heart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M5.624 4.424C3.965 5.182 2.75 6.986 2.75 9.137c0 2.197.9 3.891 2.188 5.343c1.063 1.196 2.349 2.188 3.603 3.154c.298.23.594.459.885.688c.526.415.995.778 1.448 1.043c.452.264.816.385 1.126.385c.31 0 .674-.12 1.126-.385c.453-.265.922-.628 1.448-1.043c.29-.23.587-.458.885-.687c1.254-.968 2.54-1.959 3.603-3.155c1.289-1.452 2.188-3.146 2.188-5.343c0-2.15-1.215-3.955-2.874-4.713c-1.612-.737-3.778-.542-5.836 1.597a.75.75 0 0 1-1.08 0C9.402 3.882 7.236 3.687 5.624 4.424M12 4.46C9.688 2.39 7.099 2.1 5 3.059C2.786 4.074 1.25 6.426 1.25 9.138c0 2.665 1.11 4.699 2.567 6.339c1.166 1.313 2.593 2.412 3.854 3.382c.286.22.563.434.826.642c.513.404 1.063.834 1.62 1.16c.557.325 1.193.59 1.883.59s1.326-.265 1.883-.59c.558-.326 1.107-.756 1.62-1.16a78.6 78.6 0 0 1 .826-.642c1.26-.97 2.688-2.07 3.854-3.382c1.457-1.64 2.567-3.674 2.567-6.339c0-2.712-1.535-5.064-3.75-6.077c-2.099-.96-4.688-.67-7 1.399"
                clip-rule="evenodd" />
        </symbol>
        <symbol id="cart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
                d="M2.249 2.292a.75.75 0 1 0-.498 1.416l.262.091c.667.235 1.106.39 1.429.549c.303.149.437.27.525.398c.09.132.16.314.2.677c.04.38.041.875.041 1.615V9.76c0 1.453.014 2.5.151 3.3c.146.854.438 1.466.985 2.042c.594.627 1.346.9 2.243 1.026c.858.122 1.948.122 3.293.122h5.406c.742 0 1.366 0 1.87-.062c.537-.065 1.025-.209 1.452-.556c.426-.348.665-.797.837-1.309c.163-.482.289-1.093.439-1.82l.508-2.469l.002-.005l.01-.052c.165-.825.303-1.519.338-2.077c.036-.586-.031-1.164-.413-1.66c-.235-.306-.565-.479-.866-.584a4.617 4.617 0 0 0-1.002-.21c-.687-.076-1.522-.076-2.34-.076H5.667a5.932 5.932 0 0 0-.01-.108c-.054-.497-.17-.95-.453-1.362c-.284-.416-.662-.682-1.102-.899c-.412-.202-.936-.386-1.553-.603zm3.46 4.578h11.38c.856 0 1.61.001 2.205.067c.296.034.517.08.672.134a.56.56 0 0 1 .176.086c.062.082.128.23.102.651c-.027.444-.143 1.036-.321 1.926v.002l-.5 2.42c-.16.783-.27 1.303-.399 1.688c-.123.366-.239.523-.364.625c-.125.102-.303.184-.685.23c-.404.05-.935.051-1.734.051h-5.303c-1.417 0-2.4-.002-3.14-.107c-.716-.101-1.093-.285-1.366-.573c-.32-.338-.493-.668-.595-1.263c-.11-.65-.129-1.558-.129-3.047zM7.5 21.75a2.25 2.25 0 1 1 0-4.5a2.25 2.25 0 0 1 0 4.5m-.75-2.25a.75.75 0 0 0 1.5 0a.75.75 0 0 0-1.5 0m9.75 2.25a2.25 2.25 0 1 1 0-4.5a2.25 2.25 0 0 1 0 4.5m-.75-2.25a.75.75 0 0 0 1.5 0a.75.75 0 0 0-1.5 0"
                clip-rule="evenodd" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="navbar-icon" viewBox="0 0 16 16">
            <path d="M14 10.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-7a.5.5 0 0 0 0 1h7a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0 0 1h11a.5.5 0 0 0 .5-.5z" />
        </symbol>
    </svg>
