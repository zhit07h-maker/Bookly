// Enhanced Social Share Functionality for Bookly
document.addEventListener('DOMContentLoaded', function() {
    // Magic Social Share Menu Toggle Functionality
    const menu = document.querySelector(".social-share-menu .menu");
    const toggle = document.querySelector(".social-share-menu .toggle");

    if (toggle && menu) {
        toggle.addEventListener("click", () => {
            menu.classList.toggle("active");
        });

        // Close menu when clicking outside
        document.addEventListener("click", (e) => {
            if (!menu.contains(e.target) && !toggle.contains(e.target)) {
                menu.classList.remove("active");
            }
        });
    }

    // Enhanced sharing functions
    function shareViaEmail() {
        const subject = encodeURIComponent("Check out Bookly - Your Premier Bookstore");
        const body = encodeURIComponent("I found this amazing bookstore website! Check it out: " + window.location.href);
        const mailtoLink = `mailto:?subject=${subject}&body=${body}`;
        window.location.href = mailtoLink;
    }

    function nativeShare() {
        const shareData = {
            title: 'Bookly - Your Premier Bookstore',
            text: 'Check out this amazing bookstore website!',
            url: window.location.href
        };

        if (navigator.share) {
            navigator.share(shareData)
                .then(() => console.log('Shared successfully'))
                .catch((error) => console.log('Error sharing:', error));
        } else {
            // Fallback to copy to clipboard
            copyToClipboard();
        }
    }

    // Track share analytics
    function trackShare(platform) {
        console.log(`Shared on ${platform}`);
        // You can add analytics tracking here
        // Example: gtag('event', 'share', { method: platform });
    }

    // Enhanced copy to clipboard with better feedback
    function copyToClipboard() {
        const currentUrl = window.location.href;

        // Modern clipboard API
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(currentUrl).then(() => {
                showCopyFeedback('Link copied to clipboard!');
                trackShare('copy');
            }).catch(() => {
                fallbackCopyTextToClipboard(currentUrl);
            });
        } else {
            fallbackCopyTextToClipboard(currentUrl);
        }
    }

    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.top = "0";
        textArea.style.left = "0";
        textArea.style.position = "fixed";
        textArea.style.opacity = "0";

        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
            const successful = document.execCommand('copy');
            if (successful) {
                showCopyFeedback('Link copied to clipboard!');
                trackShare('copy');
            } else {
                showCopyFeedback('Failed to copy link. Please copy manually: ' + text);
            }
        } catch (err) {
            showCopyFeedback('Failed to copy link. Please copy manually: ' + text);
        }

        document.body.removeChild(textArea);
    }

    function showCopyFeedback(message) {
        // Create and show a temporary feedback message
        const feedback = document.createElement('div');
        feedback.textContent = message;
        feedback.style.cssText = `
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
        `;

        document.body.appendChild(feedback);

        // Remove feedback after 3 seconds
        setTimeout(() => {
            feedback.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => {
                if (feedback.parentNode) {
                    feedback.parentNode.removeChild(feedback);
                }
            }, 300);
        }, 3000);
    }

    // Add CSS animations for feedback
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);

    // Social media share functions
    function shareOnFacebook() {
        const url = encodeURIComponent(window.location.href);
        const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
        window.open(shareUrl, '_blank', 'width=600,height=400');
        trackShare('Facebook');
    }

    function shareOnWhatsApp() {
        const text = encodeURIComponent('Check out Bookly - Your Premier Bookstore: ');
        const url = encodeURIComponent(window.location.href);
        const shareUrl = `https://wa.me/?text=${text}${url}`;
        window.open(shareUrl, '_blank');
        trackShare('WhatsApp');
    }

    function shareOnTwitter() {
        const text = encodeURIComponent('Check out Bookly - Your Premier Bookstore! ');
        const url = encodeURIComponent(window.location.href);
        const shareUrl = `https://twitter.com/intent/tweet?text=${text}&url=${url}`;
        window.open(shareUrl, '_blank', 'width=600,height=400');
        trackShare('Twitter');
    }

    function shareOnReddit() {
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent('Bookly - Your Premier Bookstore');
        const shareUrl = `https://www.reddit.com/submit?url=${url}&title=${title}`;
        window.open(shareUrl, '_blank', 'width=600,height=400');
        trackShare('Reddit');
    }

    function shareOnLinkedIn() {
        const url = encodeURIComponent(window.location.href);
        const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
        window.open(shareUrl, '_blank', 'width=600,height=400');
        trackShare('LinkedIn');
    }

    function shareOnInstagram() {
        // Instagram doesn't support direct URL sharing, so copy to clipboard
        copyToClipboard();
        alert('Link copied! You can paste it in Instagram or your preferred app.');
        trackShare('Instagram');
    }

    function shareOnGitHub() {
        // Assuming this is for sharing the repo, but since it's a website, copy link
        copyToClipboard();
        alert('Link copied! Share it on GitHub or your preferred platform.');
        trackShare('GitHub');
    }

    function shareOnYouTube() {
        // YouTube doesn't have direct sharing, copy link
        copyToClipboard();
        alert('Link copied! Share it on YouTube or your preferred platform.');
        trackShare('YouTube');
    }

    // Make functions globally available
    window.shareViaEmail = shareViaEmail;
    window.nativeShare = nativeShare;
    window.copyToClipboard = copyToClipboard;
    window.trackShare = trackShare;
    window.shareOnFacebook = shareOnFacebook;
    window.shareOnWhatsApp = shareOnWhatsApp;
    window.shareOnTwitter = shareOnTwitter;
    window.shareOnReddit = shareOnReddit;
    window.shareOnLinkedIn = shareOnLinkedIn;
    window.shareOnInstagram = shareOnInstagram;
    window.shareOnGitHub = shareOnGitHub;
    window.shareOnYouTube = shareOnYouTube;
});
