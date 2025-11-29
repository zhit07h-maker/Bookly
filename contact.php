<?php
$pageTitle = 'Contact';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$user = $db ? getCurrentUser($db) : null;
$cartCount = $user && $db ? getCartCount($db, $user['id']) : 0;
$wishlistCount = $user && $db ? getWishlistCount($db, $user['id']) : 0;

// Handle contact form submission
$message = '';
$messageType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $messageText = trim($_POST['message'] ?? '');

    if (empty($firstName) || empty($lastName) || empty($email) || empty($subject) || empty($messageText)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        // In a real application, you would send an email or save to database
        // For now, just show success message
        $message = 'Thank you for your message! We will get back to you soon.';
        $messageType = 'success';
    }
}
?>

<?php include 'includes/header.php'; ?>

<style>
	/* Fade-in Animation Styles */
	.fade-in {
		opacity: 0;
		transform: translateY(30px);
		transition: opacity 0.8s ease, transform 0.8s ease;
	}

	.fade-in.visible {
		opacity: 1;
		transform: translateY(0);
	}

	.re-option.copy:hover {
		color: #28a745;
	}

	/* Magic Social Share Menu Styles */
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
  </style>

<section id="contact-us" class="padding-large" style="position: relative; color: white; padding-top: 7em; padding-bottom: 7em; background-image: url('Bookly-1.0.0/images/stationery_background.jpg'); background-size: cover; background-position: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center mb-5">
        <h2 class="section-title display-4 mb-4 contact-title-bg" style="-webkit-text-fill-color: #c5843b;"><b>Contact Us</b></h2>
        <p class="lead" style="-webkit-text-fill-color: #c5843b;">We'd love to hear from you. Get in touch with us for any questions, suggestions, or just to say hello!</p>
        <?php if ($message): ?>
          <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-8 mb-5 fade-in" id="contactFormAnim">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-5">
            <h4 class="card-title mb-4">Send us a Message</h4>
            <form id="contactForm" method="POST" action="">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="firstName" class="form-label">First Name</label>
                  <input type="text" class="form-control" id="firstName" name="firstName" required value="<?php echo htmlspecialchars($_POST['firstName'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                  <label for="lastName" class="form-label">Last Name</label>
                  <input type="text" class="form-control" id="lastName" name="lastName" required value="<?php echo htmlspecialchars($_POST['lastName'] ?? ''); ?>">
                </div>
                <div class="col-12">
                  <label for="email" class="form-label">Email Address</label>
                  <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                <div class="col-12">
                  <label for="subject" class="form-label">Subject</label>
                  <input type="text" class="form-control" id="subject" name="subject" required value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                </div>
                <div class="col-12">
                  <label for="message" class="form-label">Message</label>
                  <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" name="contact_submit" class="btn btn-primary btn-lg">Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-4 fade-in" id="contactInfoAnim">
        <div class="contact-info">
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-primary text-white rounded-circle me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div>
                  <h5 class="mb-1">Address</h5>
                  <p class="text-muted mb-0" style="-webkit-text-fill-color: #c5843b;">123 Book Street<br>Literary District, City 12345</p>
                </div>
              </div>
            </div>
          </div>
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-success text-white rounded-circle me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                  <i class="bi bi-telephone"></i>
                </div>
                <div>
                  <h5 class="mb-1">Phone</h5>
                  <p class="text-muted mb-0" style="-webkit-text-fill-color: #c5843b;">+91 98765 43210<br>+91 98765 43211</p>
                </div>
              </div>
            </div>
          </div>
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-info text-white rounded-circle me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                  <i class="bi bi-envelope"></i>
                </div>
                <div>
                  <h5 class="mb-1">Email</h5>
                  <p class="text-muted mb-0"  style="-webkit-text-fill-color: #c5843b;">info@bookly.com<br>support@bookly.com</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section id="business-hours" class="padding-large bg-light" style="background-image: url('Bookly-1.0.0/images/contact_dark.jpg'); background-size: cover; background-position: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center mb-5">
        <h2 class="section-title display-5 mb-4" style="-webkit-text-fill-color: #6a90dc;">Business Hours</h2>
        <p class="lead" style="-webkit-text-fill-color: #6a90dc;">Visit us during our operating hours or contact us anytime online.</p>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-5">
            <div class="hours-list">
              <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                <span class="fw-semibold">Monday - Friday</span>
                <span class="text-muted" style="-webkit-text-fill-color: #c5843b;">9:00 AM - 8:00 PM</span>
              </div>
              <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                <span class="fw-semibold">Saturday</span>
                <span class="text-muted" style="-webkit-text-fill-color: #c5843b;">10:00 AM - 6:00 PM</span>
              </div>
              <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                <span class="fw-semibold">Sunday</span>
                <span class="text-muted" style="-webkit-text-fill-color: #c5843b;">12:00 PM - 5:00 PM</span>
              </div>
              <div class="d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">Holidays</span>
                <span class="text-muted" style="-webkit-text-fill-color: #c5843b;">Closed</span>
              </div>
            </div>
            <div class="mt-5 p-2 bg-primary bg-opacity-10 rounded" >
              <p class="mb-0 text-center" style="-webkit-text-fill-color: #c5843b;">
                <i class="bi bi-info-circle me-2" style="-webkit-text-fill-color: #c5843b;"></i>
                Online orders are processed 24/7
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="faq" class="padding-large">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center mb-5">
        <h2 class="section-title display-5 mb-4" style="-webkit-text-fill-color: #6a90dc;">Frequently Asked Questions</h2>
        <p class="lead" style="-webkit-text-fill-color: #6a90dc;">Find answers to common questions about our services and policies.</p>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion" id="faqAccordion">
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How long does shipping take?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body" style="background-color: #a395dadf;">
                We offer standard shipping (3-5 business days) and express shipping (1-2 business days). All orders are processed within 24 hours of placement.
              </div>
            </div>
          </div>
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                What is your return policy?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                We accept returns within 30 days of purchase. Books must be in original condition. Return shipping is free for defective items.
              </div>
            </div>
          </div>
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                Do you offer international shipping?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Yes, we ship to most countries worldwide. International shipping rates and delivery times vary by destination.
              </div>
            </div>
          </div>
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                Can I track my order?
              </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Yes, you'll receive a tracking number via email once your order ships. You can track your package on our website or the carrier's site.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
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
</script>

<script src="Bookly-1.0.0/js/share.js"></script>
<script type="text/javascript" src="Bookly-1.0.0/js/contactscript.js"></script>
<script type="text/javascript" src="Bookly-1.0.0/js/enhanced-share.js"></script>

<script src='https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js'></script>
<script src='https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js'></script>