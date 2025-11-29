function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            updateTestStatus('test8', isDark ? '✅ Dark mode active' : '✅ Light mode active');
        }

        function checkResponsive() {
            const width = window.innerWidth;
            if (width <= 768) {
                updateTestStatus('test7', '✅ Mobile responsive mode');
            } else {
                updateTestStatus('test7', '✅ Desktop mode');
            }
        }



        // Copy to Clipboard Functionality
        function copyToClipboard() {
            const currentUrl = window.location.href;

            // Modern clipboard API
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(currentUrl).then(() => {
                    showCopyFeedback('Link copied to clipboard!');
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
