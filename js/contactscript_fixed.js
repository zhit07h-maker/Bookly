// Magic Social Share Menu Toggle Functionality (for both floating and footer menus)
document.addEventListener('DOMContentLoaded', function() {
  const floatingMenu = document.querySelector(".social-share-menu .menu");
  const floatingToggle = document.querySelector(".social-share-menu .toggle");

  const footerMenu = document.querySelector(".social-share-menu-footer .menu");
  const footerToggle = document.querySelector(".social-share-menu-footer .toggle");

  // Floating menu functionality
  if (floatingToggle && floatingMenu) {
    floatingToggle.addEventListener("click", () => {
      floatingMenu.classList.toggle("active");
    });

    // Close menu when clicking outside
    document.addEventListener("click", (e) => {
      if (!floatingMenu.contains(e.target) && !floatingToggle.contains(e.target)) {
        floatingMenu.classList.remove("active");
      }
    });
  }

  // Footer menu functionality
  if (footerToggle && footerMenu) {
    footerToggle.addEventListener("click", () => {
      footerMenu.classList.toggle("active");
    });

    // Close menu when clicking outside
    document.addEventListener("click", (e) => {
      if (!footerMenu.contains(e.target) && !footerToggle.contains(e.target)) {
        footerMenu.classList.remove("active");
      }
    });
  }
});

// Fade-in animation for contact form and info
document.addEventListener('DOMContentLoaded', function() {
  setTimeout(function() {
    const contactInfoAnim = document.getElementById('contactInfoAnim');
    const contactFormAnim = document.getElementById('contactFormAnim');

    if (contactInfoAnim) {
      contactInfoAnim.classList.add('visible');
    }
    if (contactFormAnim) {
      contactFormAnim.classList.add('visible');
    }
  }, 200);

  // Dark mode toggle logic
  const darkModeToggle = document.getElementById('darkModeToggle');
  const body = document.body;
  const toggleIcon = document.querySelector('#darkModeToggle i');
  const contactSection = document.getElementById('contact-us');
  const businessHoursSection = document.getElementById('business-hours');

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

  function updateContactBackground(isDark) {
    if (contactSection) {
      if (isDark) {
        contactSection.style.backgroundImage = "url('images/contact_us_dark.jpg')";
      } else {
        contactSection.style.backgroundImage = "url('images/contact_us_whit.jpg')";
      }
      contactSection.style.backgroundSize = 'cover';
      contactSection.style.backgroundPosition = 'center';
      contactSection.style.backgroundRepeat = 'no-repeat';
    }
    if (businessHoursSection) {
      if (isDark) {
        businessHoursSection.style.backgroundImage = "url('images/contact_dark.jpg')";
      } else {
        businessHoursSection.style.backgroundImage = "url('images/contact_whit.jpg')";
      }
      businessHoursSection.style.backgroundSize = 'cover';
      businessHoursSection.style.backgroundPosition = 'center';
      businessHoursSection.style.backgroundRepeat = 'no-repeat';
    }
  }

  if (localStorage.getItem('darkMode') === 'enabled') {
    body.classList.add('dark-mode');
    updateToggleIcon(true);
    updateContactBackground(true);
    console.log('Dark mode enabled on page load');
  } else {
    updateToggleIcon(false);
    updateContactBackground(false);
  }

  if (darkModeToggle) {
    darkModeToggle.addEventListener('click', function() {
      body.classList.toggle('dark-mode');
      const isDark = body.classList.contains('dark-mode');
      updateToggleIcon(isDark);
      updateContactBackground(isDark);

      // Explicitly change font colors using JS
      if (isDark) {
        document.body.style.color = '#87bde8e8';
        document.body.style.backgroundColor = 'black';
        localStorage.setItem('darkMode', 'enabled');
        console.log('Dark mode enabled');
      } else {
        document.body.style.color = 'black';
        document.body.style.backgroundColor = '';
        localStorage.setItem('darkMode', 'disabled');
        console.log('Dark mode disabled');
      }
    });
  }

  // Add keydown event listener for Ctrl+D to toggle dark mode
  document.addEventListener('keydown', function(event) {
    if (event.ctrlKey && (event.key === 'd' || event.key === 'D')) {
      event.preventDefault();
      const darkModeToggle = document.getElementById('darkModeToggle');
      if (darkModeToggle) {
        darkModeToggle.click();
      }
    }
  });
});

// Contact form handling
document.addEventListener('DOMContentLoaded', function() {
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();

      // Get form data
      const firstName = document.getElementById('firstName').value;
      const lastName = document.getElementById('lastName').value;
      const email = document.getElementById('email').value;
      const subject = document.getElementById('subject').value;
      const message = document.getElementById('message').value;

      // Simple validation
      if (!firstName || !lastName || !email || !subject || !message) {
        alert('Please fill in all fields.');
        return;
      }

      // Simulate form submission
      alert('Thank you for your message! We will get back to you soon.');
      this.reset();
    });
  }

  // Show profile avatar and dropdown if user is logged in
  const profileDropdown = document.getElementById('profileDropdown');
  const profileAvatar = document.getElementById('profileAvatar');
  const profileName = document.getElementById('profileName');

  let user = null;
  try {
    user = JSON.parse(sessionStorage.getItem('user'));
  } catch(e) {}

  if (user && typeof user.username === 'string' && user.username.trim().length > 0) {
    if (profileDropdown) profileDropdown.style.display = 'block';
    if (profileName) {
      profileName.textContent = user.firstName ? `${user.firstName} ${user.lastName || ''}`.trim() : user.username;
      profileName.style.display = 'inline-block';
    }
    if (profileAvatar && user.avatar) profileAvatar.src = user.avatar;
  } else {
    if (profileName) profileName.style.display = 'none';
    // Redirect to login if not authenticated
    window.location.href = 'login.html';
  }

  const logoutBtn = document.getElementById('logoutBtn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', function(e) {
      e.preventDefault();
      sessionStorage.removeItem('user');
      localStorage.removeItem('user');
      window.location.href = 'login.html';
    });
  }
});
