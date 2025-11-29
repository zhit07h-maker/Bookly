<footer id="footer" class="bg-dark text-white padding-large">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-menu">
                        <img src="logo2.png" class="logo" style="height:130px;width:100px;">
                        <p class="mb-8 text-white-50">Your premier destination for books, knowledge, and literary adventures. Connecting readers with their perfect books since day one.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-menu">
                        <h5 class="widget-title mb-3">Quick Links</h5>
                        <ul class="menu-list list-unstyled">
                            <li class="menu-item mb-2">
                                <a href="index.php" class="text-white-50">Home</a>
                            </li>
                            <li class="menu-item mb-2">
                                <a href="about.php" class="text-white-50">About</a>
                            </li>
                            <li class="menu-item mb-2">
                                <a href="shop.php" class="text-white-50">Shop</a>
                            </li>
                            <li class="menu-item mb-2">
                                <a href="contact.php" class="text-white-50">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-menu">
                        <h5 class="widget-title mb-3">Customer Service</h5>
                        <ul class="menu-list list-unstyled">
                            <li class="menu-item mb-2">
                                <a href="profile.php" class="text-white-50">My Account</a>
                            </li>
                            <li class="menu-item mb-2">
                                <a href="shop.php?wishlist=1" class="text-white-50">Wishlist</a>
                            </li>
                            <li class="menu-item mb-2">
                                <a href="#" class="text-white-50">Track Order</a>
                            </li>
                            <li class="menu-item mb-2">
                                <a href="contact.php" class="text-white-50">Help & Support</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-menu">
                        <h5 class="widget-title mb-3">Newsletter</h5>
                        <p class="text-white-50 mb-3">Subscribe to get updates on new releases and offers.</p>
                        <form action="ajax/newsletter.php" method="post" class="newsletter-form">
                            <div class="input-group mb-2">
                                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                                <button class="btn btn-primary" type="submit">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-menu">
                        <h5 class="widget-title mb-3">Contact Info</h5>
                        <div class="contact-info">
                            <p class="mb-2 text-white-50">
                                <i class="bi bi-geo-alt me-2"></i>
                                123 Book Street, Literary District
                            </p>
                            <p class="mb-2 text-white-50">
                                <i class="bi bi-telephone me-2"></i>
                                +91 98765 43210
                            </p>
                            <p class="mb-2 text-white-50">
                                <i class="bi bi-envelope me-2"></i>
                                info@bookly.com
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-md-12 text-md-end">
                    <?php if (isset($user) && $user['role'] === 'admin'): ?>
                        <a href="admin.php" class="text-white-50 text-decoration-none">
                            <i class="bi bi-gear me-1"></i>Admin Panel
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <hr class="my-4">

        <!-- Footer Social Icons -->
        <div class="footer-social-share text-center mb-4">
            <h6 class="text-white mb-3">Follow Us</h6>
            <div class="fixed-social-icons">
                <div class="social-icon-row">
                    <a href="#" class="social-icon" data-social="facebook" target="_blank" title="Follow us on Facebook">
                        <ion-icon name="logo-facebook"></ion-icon>
                    </a>
                    <a href="#" class="social-icon" data-social="twitter" target="_blank" title="Follow us on Twitter">
                        <ion-icon name="logo-twitter"></ion-icon>
                    </a>
                    <a href="#" class="social-icon" data-social="instagram" target="_blank" title="Follow us on Instagram">
                        <ion-icon name="logo-instagram"></ion-icon>
                    </a>
                    <a href="#" class="social-icon" data-social="linkedin" target="_blank" title="Follow us on LinkedIn">
                        <ion-icon name="logo-linkedin"></ion-icon>
                    </a>
                    <a href="#" class="social-icon" data-social="youtube" target="_blank" title="Follow us on YouTube">
                        <ion-icon name="logo-youtube"></ion-icon>
                    </a>
                    <a href="#" class="social-icon" data-social="github" target="_blank" title="Follow us on GitHub">
                        <ion-icon name="logo-github"></ion-icon>
                    </a>
                    <a href="#" class="social-icon" data-social="whatsapp" target="_blank" title="Contact us on WhatsApp">
                        <ion-icon name="logo-whatsapp"></ion-icon>
                    </a>
                    <a href="#" class="social-icon" data-social="copy" title="Copy our link">
                        <ion-icon name="copy"></ion-icon>
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center text-white-50">
            © 2025 Bookly. All rights reserved.
        </div>
    </footer>

    <!-- Scripts -->
    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script type="text/javascript" src="assets/js/script.js"></script>
    <script type="text/javascript" src="js/product-renderer.js"></script>

    <!-- Dark mode and other JS functionality -->
    <script>
        // Dark mode toggle logic
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const body = document.body;
            const toggleIcon = document.querySelector('#darkModeToggle i');

            function updateBackgroundImages(isDark) {
                const billboard = document.getElementById('billboard');
                const limitedOffer = document.getElementById('limited-offer');
                const customersReviews = document.getElementById('customers-reviews');
                const contactUs = document.getElementById('contact-us');
                if (isDark) {
                    if (billboard) billboard.style.backgroundImage = 'url(images/black-image-bg.jpg)';
                    if (limitedOffer) limitedOffer.style.backgroundImage = 'url(images/black-image-bg.jpg)';
                    if (customersReviews) customersReviews.style.backgroundImage = 'url(images/black-image-bg.jpg)';
                    if (contactUs) contactUs.style.backgroundImage = "url('images/dark_modein_about.jpg')";
                } else {
                    if (billboard) billboard.style.backgroundImage = 'url(images/banner-image-bg.jpg)';
                    if (limitedOffer) limitedOffer.style.backgroundImage = 'url(images/banner-image-bg-1.jpg)';
                    if (customersReviews) customersReviews.style.backgroundImage = 'url(images/banner-image-bg.jpg)';
                    if (contactUs) contactUs.style.backgroundImage = "url('images/stationery_background.jpg')";
                }
            }

            function updateToggleIcon(isDark) {
                if (toggleIcon) {
                    toggleIcon.style.color = isDark ? 'white' : 'black';
                    if (isDark) {
                        toggleIcon.className = 'bi bi-moon-fill';
                    } else {
                        toggleIcon.className = 'bi bi-moon-stars';
                    }
                }
            }

            if (localStorage.getItem('darkMode') === 'enabled') {
                body.classList.add('dark-mode');
                updateBackgroundImages(true);
                updateToggleIcon(true);
            } else {
                updateToggleIcon(false);
            }

            if (darkModeToggle) {
                darkModeToggle.addEventListener('click', function() {
                    body.classList.toggle('dark-mode');
                    const isDark = body.classList.contains('dark-mode');
                    updateBackgroundImages(isDark);
                    updateToggleIcon(isDark);

                    if (isDark) {
                        localStorage.setItem('darkMode', 'enabled');
                    } else {
                        localStorage.setItem('darkMode', 'disabled');
                    }
                });
            }

            // Add keyboard shortcut (Ctrl + D or Cmd + D) to toggle dark mode
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'd') {
                    e.preventDefault();
                    if (darkModeToggle) darkModeToggle.click();
                }
            });
        });

        // Newsletter subscription handling
        $(document).ready(function() {
            $('.newsletter-form').on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $submitBtn = $form.find('button[type="submit"]');
                const $input = $form.find('input[name="email"]');
                const email = $input.val().trim();
                
                // Reset previous messages
                $form.find('.alert').remove();
                
                if (!email) {
                    showNewsletterMessage('Email is required', 'error');
                    return;
                }
                
                if (!isValidEmail(email)) {
                    showNewsletterMessage('Invalid email format', 'error');
                    return;
                }
                
                // Disable button and show loading
                $submitBtn.prop('disabled', true).html('Subscribing...');
                
                $.ajax({
                    url: 'ajax/newsletter.php',
                    method: 'POST',
                    data: { email: email },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showNewsletterMessage(response.message, 'success');
                            $input.val(''); // Clear input
                        } else {
                            showNewsletterMessage(response.message, 'error');
                        }
                    },
                    error: function() {
                        showNewsletterMessage('An error occurred. Please try again.', 'error');
                    },
                    complete: function() {
                        $submitBtn.prop('disabled', false).html('Subscribe');
                    }
                });
            });
            
            function isValidEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }
            
            function showNewsletterMessage(message, type) {
                const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                const alertHtml = `<div class="alert ${alertClass} alert-dismissible fade show mt-2" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
                $('.newsletter-form').after(alertHtml);
            }
        });

        // Cart and wishlist functions
        function removeFromCart(productId) {
            if (confirm('Remove this item from cart?')) {
                fetch('ajax/cart.php?action=remove&product_id=' + productId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Error removing item from cart');
                        }
                    });
            }
        }

        function removeFromWishlist(productId) {
            if (confirm('Remove this item from wishlist?')) {
                fetch('ajax/wishlist.php?action=remove&product_id=' + productId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Error removing item from wishlist');
                        }
                    });
            }
        }

        function viewCart() {
            // For now, redirect to shop page with cart view
            window.location.href = 'shop.php?view=cart';
        }

        function viewWishlist() {
            window.location.href = 'shop.php?view=wishlist';
        }
    </script>

    <!-- p Styles -->
    <style>
       .social-share-menu {
            position: fixed;
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            z-index: 1000;
        }

        .social-share-menu .menu {
            position: relative;
            width: 280px;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .social-share-menu .toggle {
            position: relative;
            height: 60px;
            width: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            box-shadow: 0 3px 4px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 2rem;
            cursor: pointer;
            transition: 1.25s;
            z-index: 5;
        }

        .social-share-menu .menu.active .toggle {
            transform: rotate(360deg);
            box-shadow: 0 6px 8px rgba(0,0,0,0.15),
              0 0 0 2px #333,
              0 0 0 8px #fff;
        }

        .social-share-menu .menu li {
            position: absolute;
            left: 0;
            list-style: none;
            transition: 0.5s;
            transform: rotate(calc(360deg/8 * var(--i)));
            transform-origin: 140px;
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
            width: 60px;
            height: 60px;
            background-color: #FFF;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 1.75rem;
            color: var(--clr);
            box-shadow: 0 3px 4px rgba(0,0,0,0.15);
            transition: 0.5s;
            text-decoration: none;
        }

        .social-share-menu .menu li:hover a {
            font-size: 2.5rem;
            box-shadow: 0 0 0 2px var(--clr),
              0 0 0 6px #fff;
        }

        @media (max-width: 768px) {
            .social-share-menu {
                right: 15px;
                bottom: 20px;
                top: auto;
                transform: none;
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

      /* Magic Social Share Menu Styles - Header Navigation Position */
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
          right: -10px; /* Adjust position for smaller screens */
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
          display: none; /* Hide on mobile for better navbar space */
        }
      }

      /* Ensure menu doesn't interfere with content below */
      .social-share-menu .menu {
        max-height: 200px;
        overflow: hidden;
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

      /* Enhanced Social Share Menu Animations */
      @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
      }

      @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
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

        /* Magic Social Share Menu Footer Styles */
.social-share-menu-footer {
    position: relative;
    display: inline-block;
}

.social-share-menu-footer .menu {
    position: relative;
    width: 200px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.social-share-menu-footer .toggle {
    position: relative;
    height: 50px;
    width: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    box-shadow: 0 3px 4px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.5rem;
    cursor: pointer;
    transition: 1.25s;
    z-index: 5;
}

.social-share-menu-footer .menu.active .toggle {
    transform: rotate(360deg);
    box-shadow: 0 6px 8px rgba(0,0,0,0.15),
      0 0 0 2px #333,
      0 0 0 8px #fff;
}

.social-share-menu-footer .menu li {
    position: absolute;
    left: 0;
    list-style: none;
    transition: 0.5s;
    transform: rotate(calc(360deg/8 * var(--i)));
    transform-origin: 100px;
    scale: 0;
    transition-delay: calc(0.05s * var(--i));
}

.social-share-menu-footer .menu.active li {
    scale: 1;
}

.social-share-menu-footer .menu li a {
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
    font-size: 1.5rem;
    color: var(--clr);
    box-shadow: 0 3px 4px rgba(0,0,0,0.15);
    transition: 0.5s;
    text-decoration: none;
}

.social-share-menu-footer .menu li:hover a {
    font-size: 2rem;
    box-shadow: 0 0 0 2px var(--clr),
      0 0 0 6px #fff;
}

/* Dark Mode Styles for Social Share Menu */
.dark-mode .social-share-menu-footer .toggle {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    box-shadow: 0 3px 4px rgba(255,107,107,0.3);
}

.dark-mode .social-share-menu-footer .menu li a {
    background-color: #2c2c2c;
    color: var(--clr);
    box-shadow: 0 3px 4px rgba(0,0,0,0.3);
}

.dark-mode .social-share-menu-footer .menu li:hover a {
    background-color: var(--clr);
    color: white;
    box-shadow: 0 0 0 2px var(--clr),
      0 0 0 6px #2c2c2c;
}

.dark-mode .social-share-menu-footer .menu.active .toggle {
    box-shadow: 0 6px 8px rgba(255,107,107,0.3),
      0 0 0 2px #ff6b6b,
      0 0 0 8px #2c2c2c;
}

/* Additional Dark Mode Enhancements for Footer Social Menu */
.dark-mode .footer-social-share h6 {
    color: #ff6b6b;
    text-shadow: 0 0 10px rgba(255,107,107,0.5);
}

.dark-mode .footer-social-share {
    background: linear-gradient(135deg, rgba(255,107,107,0.1) 0%, rgba(238,90,36,0.1) 100%);
    padding: 20px;
    border-radius: 15px;
    border: 1px solid rgba(255,107,107,0.2);
}

/* Colorful animations for dark mode */
.dark-mode .social-share-menu-footer .menu li {
    animation: pulse 2s infinite;
    animation-delay: calc(0.1s * var(--i));
}

@keyframes pulse {
    0%, 100% {
        transform: rotate(calc(360deg/8 * var(--i))) scale(1);
    }
    50% {
        transform: rotate(calc(360deg/8 * var(--i))) scale(1.1);
    }
}

.dark-mode .social-share-menu-footer .menu li a {
    background: linear-gradient(135deg, #2c2c2c 0%, #3c3c3c 100%);
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.dark-mode .social-share-menu-footer .menu li a:hover {
    background: linear-gradient(135deg, var(--clr) 0%, var(--clr) 100%);
    border: 2px solid rgba(255,255,255,0.8);
    transform: scale(1.2);
    box-shadow: 0 0 20px rgba(255,107,107,0.6);
}

/* Fixed Social Icons in Footer Styles */
.fixed-social-icons {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.social-icon-row {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.social-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.social-icon:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    background: rgba(255, 255, 255, 0.2);
}

.social-icon ion-icon {
    font-size: 1.5rem;
}

/* Dark Mode Styles for Fixed Footer Social Icons */
.dark-mode .social-icon {
    background: rgba(255, 107, 107, 0.1);
    border: 1px solid rgba(255, 107, 107, 0.3);
    color: #ff6b6b;
}

.dark-mode .social-icon:hover {
    background: rgba(255, 107, 107, 0.2);
    box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    transform: translateY(-3px) scale(1.1);
}

.dark-mode .footer-social-share h6 {
    color: #ff6b6b;
    text-shadow: 0 0 10px rgba(255, 107, 107, 0.5);
}

    /* Responsive Design for Fixed Social Icons */
@media (max-width: 768px) {
    .social-icon-row {
        gap: 10px;
    }

    .social-icon {
        width: 40px;
        height: 40px;
    }

    .social-icon ion-icon {
        font-size: 1.2rem;
    }

    .fixed-social-icons {
        gap: 8px;
    }
}

@media (max-width: 480px) {
    .social-icon-row {
        justify-content: center;
        flex-wrap: wrap;
    }

    .social-icon {
        width: 35px;
        height: 35px;
    }

    .social-icon ion-icon {
        font-size: 1rem;
    }
}


/* Dark Mode Styles for Header Social Share Menu */


/* Fade-in Animation Styles */

    /* Logo styling */
    .logo-dimensions {
        height: 80px;
        width: 60px;
    }

    /* Icon styling */
    .icon-small {
        font-size: 1rem;
        vertical-align: middle;
    }

    /* Dropdown styling */
    .dropdown-no-style {
        list-style: none;
    }

    .dropdown-margin-right {
        margin-right: 10px;
    }

    /* Display utilities */
    .hidden {
        display: none;
    }

    /* SVG icon sizing */
    .svg-icon-small {
        width: 22px;
        height: 22px;
    }

    .svg-icon-medium {
        width: 14px;
        height: 14px;
    }

    .svg-icon-large {
        width: 20px;
        height: 20px;
    }

    /* Margin utilities */
    .margin-right-small {
        margin-right: 8px;
    }

    .margin-right-medium {
        margin-right: 12px;
    }

    /* Color utilities */
    .text-primary-blue {
        -webkit-text-fill-color: rgb(103, 150, 222);
        color: rgb(103, 150, 222);
    }

    /* Background image utilities */
    .bg-banner {
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
    }

    .bg-dark-banner {
        background-image: url(images/black-image-bg.jpg);
    }

    .bg-light-banner {
        background-image: url(images/banner-image-bg.jpg);
    }

    .bg-offer-banner {
        background-image: url(images/banner-image-bg-1.jpg);
    }

    /* Section heights */
    .section-tall {
        height: 800px;
    }

    .section-medium {
        height: 600px;
    }

    /* Rating stars */
    .rating-stars {
        display: flex;
        align-items: center;
    }

    /* Card concern buttons */
    .card-buttons {
        position: absolute;
        start: 0;
        end: 0;
        display: flex;
        gap: 2px;
    }

    /* Preloader styling */
    .preloader-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    /* Search popup */
    .search-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 10000;
    }

    .search-popup-container {
        background: white;
        padding: 40px;
        border-radius: 10px;
        width: 90%;
        max-width: 600px;
    }

    /* Company services */
    .company-services {
        padding: 60px 0;
    }

    /* Product slider */
    .product-slider {
        position: relative;
    }

    /* Items listing */
    .items-listing {
        padding: 60px 0;
    }

    /* Categories section */
    .categories-section {
        padding: 40px 0;
    }

    /* Customer reviews */
    .customer-reviews {
        padding: 60px 0;
        position: relative;
    }

    /* Latest posts */
    .latest-posts {
        padding: 60px 0;
    }

    /* Instagram section */
    .instagram-section {
        padding: 60px 0;
    }

    /* Footer */
    .footer {
        padding: 60px 0;
        background: #212529;
    }

    /* Responsive utilities */
    @media (max-width: 768px) {
        .logo-dimensions {
            height: 60px;
            width: 45px;
        }

        .section-tall {
            height: 600px;
        }

        .section-medium {
            height: 400px;
        }
    }

    @media (max-width: 480px) {
        .logo-dimensions {
            height: 50px;
            width: 38px;
        }

        .section-tall {
            height: 500px;
        }
    }
    </style>

    <!-- Footer Social Icons JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const pageTitle = document.title;

            // Handle footer social icon clicks
            document.querySelectorAll('.social-icon').forEach(icon => {
                icon.addEventListener('click', function(e) {
                    e.preventDefault();
                    const platform = this.dataset.social;
                    let shareUrl = '';

                    switch (platform) {
                        case 'facebook':
                            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`;
                            break;
                        case 'whatsapp':
                            shareUrl = `https://wa.me/?text=${encodeURIComponent(pageTitle + ' ' + currentUrl)}`;
                            break;
                        case 'twitter':
                            shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(currentUrl)}&text=${encodeURIComponent(pageTitle)}`;
                            break;
                        case 'linkedin':
                            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentUrl)}`;
                            break;
                        case 'instagram':
                            shareUrl = `https://www.instagram.com/`;
                            showFeedback('Instagram sharing: Link copied to clipboard!', 'success');
                            navigator.clipboard.writeText(currentUrl);
                            return;
                        case 'github':
                            shareUrl = `https://github.com/`;
                            showFeedback('GitHub: Link copied to clipboard!', 'success');
                            navigator.clipboard.writeText(currentUrl);
                            return;
                        case 'youtube':
                            shareUrl = `https://www.youtube.com/`;
                            showFeedback('YouTube: Link copied to clipboard!', 'success');
                            navigator.clipboard.writeText(currentUrl);
                            return;
                        case 'copy':
                            navigator.clipboard.writeText(currentUrl).then(() => {
                                showFeedback('Link copied to clipboard!', 'success');
                            }).catch(err => {
                                console.error('Failed to copy: ', err);
                                showFeedback('Failed to copy link.', 'error');
                            });
                            return;
                        default:
                            return;
                    }

                    if (shareUrl) {
                        window.open(shareUrl, '_blank', 'noopener,noreferrer');
                    }
                });
            });

            // Feedback notification function
            function showFeedback(message, type) {
                const feedback = document.createElement('div');
                feedback.className = `share-feedback ${type === 'error' ? 'bg-danger' : 'bg-success'}`;
                feedback.textContent = message;
                document.body.appendChild(feedback);

                setTimeout(() => {
                    feedback.classList.add('remove');
                    setTimeout(() => {
                        feedback.remove();
                    }, 300);
                }, 3000);
            }
        });
    </script>
</body>
</html>
