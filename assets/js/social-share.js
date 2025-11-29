document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.querySelector('.social-share-menu .toggle');
    const menu = document.querySelector('.social-share-menu .menu');
    const currentUrl = window.location.href;
    const pageTitle = document.title;

    if (toggle && menu) {
        // Toggle menu
        toggle.addEventListener('click', function() {
            menu.classList.toggle('active');
        });

        // Handle social share clicks
        menu.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (!link || !link.dataset.social) return;

            const platform = link.dataset.social;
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
                case 'reddit':
                    shareUrl = `https://www.reddit.com/submit?url=${encodeURIComponent(currentUrl)}&title=${encodeURIComponent(pageTitle)}`;
                    break;
                case 'linkedin':
                    shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentUrl)}`;
                    break;
                case 'instagram':
                    shareUrl = `https://www.instagram.com/`;
                    // Instagram doesn't support direct web sharing; open profile or alert
                    alert('Instagram sharing is best done via the app. Link copied to clipboard.');
                    navigator.clipboard.writeText(currentUrl);
                    break;
                case 'github':
                    shareUrl = `https://github.com/`;
                    alert('GitHub sharing: Visit GitHub and share the link manually. Link copied.');
                    navigator.clipboard.writeText(currentUrl);
                    break;
                case 'youtube':
                    shareUrl = `https://www.youtube.com/`;
                    alert('YouTube sharing: Upload or share via YouTube. Link copied.');
                    navigator.clipboard.writeText(currentUrl);
                    break;
                default:
                    return;
            }

            if (shareUrl && platform !== 'copy') {
                window.open(shareUrl, '_blank', 'noopener,noreferrer');
            }

            // Close menu after click
            menu.classList.remove('active');
        });
    }

    // Global copy function if needed elsewhere
    window.copyToClipboard = function() {
        navigator.clipboard.writeText(currentUrl).then(() => {
            alert('Page link copied to clipboard!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
            alert('Failed to copy link.');
        });
    };
});
