/**
 * DasgrowX - Global JavaScript
 * Production-level Startup SaaS Platform
 * Utilities, Interactions, and Animations
 */

// ============================================
// DOCUMENT READY
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    initNavbar();
    initScrollToTop();
    initAOS();
    initFormValidation();
    initWhatsAppButton();
    initLiveChat();
});

// ============================================
// NAVBAR SCROLL EFFECT
// ============================================

function initNavbar() {
    const navbar = document.querySelector('.navbar');

    if (!navbar) return;

    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

// ============================================
// SCROLL TO TOP BUTTON
// ============================================

function initScrollToTop() {
    // Create scroll-to-top button
    const scrollBtn = document.createElement('button');
    scrollBtn.id = 'scrollToTop';
    scrollBtn.innerHTML = '↑';
    scrollBtn.className = 'scroll-to-top';
    document.body.appendChild(scrollBtn);

    // Add styles
    const style = document.createElement('style');
    style.textContent = `
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #00d4ff, #0099cc);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            display: none;
            z-index: 999;
            box-shadow: 0 5px 20px rgba(0, 212, 255, 0.3);
            transition: all 0.3s ease;
        }

        .scroll-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.5);
        }

        .scroll-to-top.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    `;
    document.head.appendChild(style);

    // Show/hide button
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    });

    // Scroll to top on click
    scrollBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// ============================================
// AOS ANIMATION INITIALIZATION
// ============================================

function initAOS() {
    // Check if AOS library is loaded
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    }
}

// ============================================
// FORM VALIDATION
// ============================================

function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                return false;
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const fields = form.querySelectorAll('[required]');

    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });

    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    const type = field.type;

    // Remove previous error
    field.classList.remove('is-invalid');
    const errorMsg = field.parentElement.querySelector('.invalid-feedback');
    if (errorMsg) {
        errorMsg.remove();
    }

    // Check if empty
    if (!value) {
        showFieldError(field, 'This field is required');
        return false;
    }

    // Email validation
    if (type === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showFieldError(field, 'Please enter a valid email');
            return false;
        }
    }

    // Phone validation
    if (type === 'tel') {
        const phoneRegex = /^[\d\s\-\+\(\)]+$/;
        if (!phoneRegex.test(value) || value.replace(/\D/g, '').length < 10) {
            showFieldError(field, 'Please enter a valid phone number');
            return false;
        }
    }

    return true;
}

function showFieldError(field, message) {
    field.classList.add('is-invalid');
    const errorMsg = document.createElement('div');
    errorMsg.className = 'invalid-feedback';
    errorMsg.textContent = message;
    field.parentElement.appendChild(errorMsg);
}

// ============================================
// WHATSAPP BUTTON
// ============================================

function initWhatsAppButton() {
    const whatsappBtn = document.createElement('a');
    whatsappBtn.href = 'https://wa.me/919155726625?text=Hello%20DasgrowX';
    whatsappBtn.target = '_blank';
    whatsappBtn.className = 'whatsapp-btn';
    whatsappBtn.innerHTML = '<i class="fab fa-whatsapp"></i>';
    document.body.appendChild(whatsappBtn);

    const style = document.createElement('style');
    style.textContent = `
        .whatsapp-btn {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25d366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            z-index: 998;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .whatsapp-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.5);
        }
    `;
    document.head.appendChild(style);
}

// ============================================
// LIVE CHAT POPUP
// ============================================

function initLiveChat() {
    const chatBtn = document.createElement('button');
    chatBtn.className = 'chat-btn';
    chatBtn.innerHTML = '<i class="fas fa-comments"></i>';
    document.body.appendChild(chatBtn);

    const chatBox = document.createElement('div');
    chatBox.className = 'chat-box';
    chatBox.innerHTML = `
        <div class="chat-header">
            <h5>Chat with us</h5>
            <button class="chat-close">&times;</button>
        </div>
        <div class="chat-messages">
            <div class="chat-message bot">
                <p>Hello! 👋 How can we help you today?</p>
            </div>
        </div>
        <div class="chat-input">
            <input type="text" placeholder="Type your message..." id="chatInput">
            <button id="chatSend">Send</button>
        </div>
    `;
    document.body.appendChild(chatBox);
    const style = document.createElement('style');
    style.textContent = `
        .chat-btn {
            position: fixed;
            bottom: 30px;
            right: 100px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #00d4ff, #0099cc);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            z-index: 998;
            box-shadow: 0 5px 20px rgba(0, 212, 255, 0.3);
            transition: all 0.3s ease;
        }

        .chat-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.5);
        }

        .chat-box {
            position: fixed;
            bottom: 100px;
            right: 100px;
            width: 350px;
            height: 500px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: none;
            flex-direction: column;
            z-index: 998;
            animation: slideUp 0.3s ease;
        }

        .chat-box.active {
            display: flex;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chat-header {
            background: linear-gradient(135deg, #00d4ff, #0099cc);
            color: white;
            padding: 1rem;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header h5 {
            margin: 0;
            font-size: 1rem;
        }

        .chat-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .chat-message {
            display: flex;
            margin-bottom: 0.5rem;
        }

        .chat-message.bot p {
            background: #f0f0f0;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            max-width: 80%;
            margin: 0;
            font-size: 0.9rem;
        }

        .chat-message.user p {
            background: linear-gradient(135deg, #00d4ff, #0099cc);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            max-width: 80%;
            margin: 0;
            font-size: 0.9rem;
            margin-left: auto;
        }

        .chat-input {
            display: flex;
            padding: 1rem;
            gap: 0.5rem;
            border-top: 1px solid #e0e0e0;
        }

        .chat-input input {
            flex: 1;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.5rem;
            font-size: 0.9rem;
        }

        .chat-input button {
            background: linear-gradient(135deg, #00d4ff, #0099cc);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            cursor: pointer;
            font-weight: 600;
        }
    `;
    document.head.appendChild(style);

    // Chat functionality
    chatBtn.addEventListener('click', function() {
        chatBox.classList.toggle('active');
    });

    const chatClose = chatBox.querySelector('.chat-close');
    chatClose.addEventListener('click', function() {
        chatBox.classList.remove('active');
    });

    const chatSend = chatBox.querySelector('#chatSend');
    const chatInput = chatBox.querySelector('#chatInput');
    const chatMessages = chatBox.querySelector('.chat-messages');

    chatSend.addEventListener('click', function() {
        const message = chatInput.value.trim();
        if (message) {
            // Add user message
            const userMsg = document.createElement('div');
            userMsg.className = 'chat-message user';
            userMsg.innerHTML = `<p>${message}</p>`;
            chatMessages.appendChild(userMsg);

            chatInput.value = '';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Simulate bot response
            setTimeout(function() {
                const botMsg = document.createElement('div');
                botMsg.className = 'chat-message bot';
                botMsg.innerHTML = `<p>Thanks for your message! Our team will get back to you soon.</p>`;
                chatMessages.appendChild(botMsg);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 500);
        }
    });

    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            chatSend.click();
        }
    });
}

// ============================================
// UTILITY FUNCTIONS
// ============================================

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '400px';
    notification.style.right = '20px';
    notification.style.background = '#FFF';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    document.body.appendChild(notification);

    setTimeout(function() {
        notification.remove();
    }, 3000);
}

// Format date
function formatDate(date) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(date).toLocaleDateString('en-US', options);
}

// Debounce function
function debounce(func, delay) {
    let timeoutId;
    return function(...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func(...args), delay);
    };
}

// Throttle function
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func(...args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Get URL parameter
function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    const results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showNotification('Copied to clipboard!', 'success');
    }).catch(function(err) {
        showNotification('Failed to copy', 'danger');
    });
}

// ============================================
// EXPORT FUNCTIONS
// ============================================

window.showNotification = showNotification;
window.formatDate = formatDate;
window.debounce = debounce;
window.throttle = throttle;
window.getUrlParameter = getUrlParameter;
window.copyToClipboard = copyToClipboard;






