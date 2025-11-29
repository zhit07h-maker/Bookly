// Dark mode toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;

    if (!darkModeToggle) return;

    // Check for saved theme preference or default to light mode
    const currentTheme = localStorage.getItem('theme') || 'light';
    body.classList.add(currentTheme + '-mode');

    // Update button icon based on current theme
    updateToggleIcon(currentTheme);

    darkModeToggle.addEventListener('click', function() {
        const currentTheme = body.classList.contains('dark-mode') ? 'dark' : 'light';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';

        body.classList.remove(currentTheme + '-mode');
        body.classList.add(newTheme + '-mode');

        localStorage.setItem('theme', newTheme);
        updateToggleIcon(newTheme);
    });

    function updateToggleIcon(theme) {
        const icon = darkModeToggle.querySelector('i');
        if (icon) {
            if (theme === 'dark') {
                icon.className = 'bi bi-moon-fill';
            } else {
                icon.className = 'bi bi-moon-stars';
            }
        }
    }

    // Add keyboard shortcut (Ctrl + D) to toggle dark mode
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key.toLowerCase() === 'd') {
            e.preventDefault();
            darkModeToggle.click();
        }
    });
});

// Profile dropdown functionality (adapt for PHP sessions)
document.addEventListener('DOMContentLoaded', function() {
    const profileDropdown = document.getElementById('profileDropdown');
    const profileAvatar = document.getElementById('profileAvatar');
    const profileName = document.getElementById('profileName');
    const logoutBtn = document.getElementById('logoutBtn');

    // For PHP, assume user data is available via PHP variables; here simulate with session-like check
    // In actual PHP, echo user data from session
    let user = null;
    // Simulate: In PHP, this would be <?php echo json_encode($_SESSION['user'] ?? null); ?>
    // For now, placeholder; replace with actual user data

    if (user && user.username) {
        if (profileDropdown) profileDropdown.style.display = 'block';
        if (profileName) {
            profileName.textContent = user.firstName ? `${user.firstName} ${user.lastName || ''}`.trim() : user.username;
            profileName.style.display = 'inline-block';
        }
        if (profileAvatar && user.avatar) profileAvatar.src = user.avatar;
    } else {
        // Redirect to login if not authenticated (in PHP, handle server-side)
        if (profileName) profileName.style.display = 'none';
        // window.location.href = '../login.php'; // Uncomment in PHP context
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // In PHP, redirect to logout.php
            window.location.href = '../logout.php';
        });
    }
});
