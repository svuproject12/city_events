/*
 * Contact Page - contact.php
*/

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const messageInput = document.getElementById('message');
    
    const root = document.documentElement;
    const toggleBtn = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'green') {
        root.setAttribute('data-theme', 'green');
    }
    if (toggleBtn) {
        // Update toggle button icon based on theme
        const updateIcon = () => {
            const theme = root.getAttribute('data-theme');
            toggleBtn.querySelector('i').className = theme === 'green' ? 'fas fa-leaf' : 'fas fa-palette';
        };
        updateIcon();
        toggleBtn.addEventListener('click', function() {
            const current = root.getAttribute('data-theme');
            if (current === 'green') {
                root.removeAttribute('data-theme');
                localStorage.setItem('theme', 'default');
            } else {
                root.setAttribute('data-theme', 'green');
                localStorage.setItem('theme', 'green');
            }
            updateIcon();
        });
    }

    // Email validation helper
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Show error message for input
    function showError(input, message) {
        input.classList.add('is-invalid');
        const errorDiv = document.getElementById(input.id + 'Error');
        if (errorDiv) errorDiv.textContent = message;
    }
    
    // Hide error message for input
    function hideError(input) {
        input.classList.remove('is-invalid');
        const errorDiv = document.getElementById(input.id + 'Error');
        if (errorDiv) errorDiv.textContent = '';
    }
    
    // Name validation
    if (nameInput) {
        nameInput.addEventListener('blur', function() {
            const name = this.value.trim();
            if (name.length < 2) {
                showError(this, 'الاسم يجب أن يكون على الأقل حرفين');
            } else {
                hideError(this);
            }
        });
    }
    
    // Email validation
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            if (!email) {
                showError(this, 'البريد الإلكتروني مطلوب');
            } else if (!isValidEmail(email)) {
                showError(this, 'صيغة البريد الإلكتروني غير صحيحة');
            } else {
                hideError(this);
            }
        });
    }
    
    // Message validation
    if (messageInput) {
        messageInput.addEventListener('blur', function() {
            const message = this.value.trim();
            if (message.length < 10) {
                showError(this, 'الرسالة يجب أن تكون على الأقل 10 أحرف');
            } else {
                hideError(this);
            }
        });
    }
    
    // Contact form submit validation
    if (form && nameInput && emailInput && messageInput) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            const name = nameInput.value.trim();
            if (name.length < 2) {
                showError(nameInput, 'الاسم يجب أن يكون على الأقل حرفين');
                isValid = false;
            }
            
            const email = emailInput.value.trim();
            if (!email) {
                showError(emailInput, 'البريد الإلكتروني مطلوب');
                isValid = false;
            } else if (!isValidEmail(email)) {
                showError(emailInput, 'صيغة البريد الإلكتروني غير صحيحة');
                isValid = false;
            }
            
            const message = messageInput.value.trim();
            if (message.length < 10) {
                showError(messageInput, 'الرسالة يجب أن تكون على الأقل 10 أحرف');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                alertDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>
                    يرجى تصحيح الأخطاء في النموذج قبل الإرسال
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                form.insertBefore(alertDiv, form.firstChild);
            }
        });
    }
    
    // Hide error on input for contact form
    [nameInput, emailInput, messageInput].filter(Boolean).forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                hideError(this);
            }
        });
    });

    
    
    // === About Page Animations ===
    const teamCards = document.querySelectorAll('.team-member-card');
    const partnerCards = document.querySelectorAll('.partner-card');
    const policyCards = document.querySelectorAll('.policy-card');
    
    teamCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 200);
    });
    
    partnerCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateX(30px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateX(0)';
        }, (teamCards.length * 200) + (index * 150));
    });
    
    policyCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateX(-30px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateX(0)';
        }, (teamCards.length * 200) + (partnerCards.length * 150) + (index * 100));
    });
    
    const internalLinks = document.querySelectorAll('a[href^="#"]');
    internalLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    const allCards = document.querySelectorAll('.vision-card, .mission-card, .values-card, .team-member-card, .partner-card, .policy-card');
    allCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // === Login & Signup validation ===
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');

    if (loginForm) {
        const loginUsername = document.getElementById('loginUsername');
        const loginPassword = document.getElementById('loginPassword');

        loginUsername.addEventListener('blur', function() {
            const v = this.value.trim();
            if (!v) {
                showError(this, 'اسم المستخدم مطلوب');
            } else {
                hideError(this);
            }
        });
        loginPassword.addEventListener('blur', function() {
            const v = this.value.trim();
            if (v.length < 5) {
                showError(this, 'كلمة المرور يجب أن تكون 5 أحرف على الأقل');
            } else {
                hideError(this);
            }
        });
        loginForm.addEventListener('submit', function(e) {
            let ok = true;
            if (!loginUsername.value.trim()) { showError(loginUsername, 'اسم المستخدم مطلوب'); ok = false; }
            if (loginPassword.value.trim().length < 5) { showError(loginPassword, 'كلمة المرور يجب أن تكون 5 أحرف على الأقل'); ok = false; }
            if (!ok) {
                e.preventDefault();
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show mt-3';
                alertDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>
                    يرجى تصحيح الأخطاء في النموذج قبل الإرسال
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                loginForm.insertBefore(alertDiv, loginForm.firstChild);
            }
        });
    }

    if (signupForm) {
        const signupUsername = document.getElementById('signupUsername');
        const signupPassword = document.getElementById('signupPassword');
        const signupConfirm  = document.getElementById('signupConfirm');

        signupUsername.addEventListener('blur', function() {
            const v = this.value.trim();
            if (!v) { showError(this, 'اسم المستخدم مطلوب'); } else { hideError(this); }
        });
        signupPassword.addEventListener('blur', function() {
            const v = this.value.trim();
            if (v.length < 5) { showError(this, 'كلمة المرور يجب أن تكون 5 أحرف على الأقل'); } else { hideError(this); }
        });
        signupConfirm.addEventListener('blur', function() {
            const v = this.value.trim();
            if (v !== signupPassword.value.trim()) { showError(this, 'كلمتا المرور غير متطابقتين'); } else { hideError(this); }
        });
        signupForm.addEventListener('submit', function(e) {
            let ok = true;
            if (!signupUsername.value.trim()) { showError(signupUsername, 'اسم المستخدم مطلوب'); ok = false; }
            if (signupPassword.value.trim().length < 5) { showError(signupPassword, 'كلمة المرور يجب أن تكون 5 أحرف على الأقل'); ok = false; }
            if (signupConfirm.value.trim() !== signupPassword.value.trim()) { showError(signupConfirm, 'كلمتا المرور غير متطابقتين'); ok = false; }
            if (!ok) {
                e.preventDefault();
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show mt-3';
                alertDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>
                    يرجى تصحيح الأخطاء في النموذج قبل الإرسال
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                signupForm.insertBefore(alertDiv, signupForm.firstChild);
            }
        });
    }

    // === Add/Edit Event: image preview and date-time helpers ===
    const addEventForm = document.getElementById('addEventForm');
    const editEventForm = document.getElementById('editEventForm');
    const eventDate = document.getElementById('eventDate');
    const eventTime = document.getElementById('eventTime');
    const eventDateTime = document.getElementById('eventDateTime');
    const imageFile = document.getElementById('image_file');
    const imageUrl = document.getElementById('image_url');
    const imagePreview = document.getElementById('image_preview');

    if (addEventForm || editEventForm) {
        const pad = (n) => (n < 10 ? '0' + n : '' + n);
        if (addEventForm) {
            const now = new Date();
            // Set default event date to today if empty
            if (eventDate && !eventDate.value) {
                eventDate.value = `${now.getFullYear()}-${pad(now.getMonth()+1)}-${pad(now.getDate())}`;
            }
            // Set default event time to one hour from now if empty
            if (eventTime && !eventTime.value) {
                const inHour = new Date(now.getTime() + 60*60*1000);
                eventTime.value = `${pad(inHour.getHours())}:${pad(inHour.getMinutes())}`;
            }
        }
        if (imageFile) {
            imageFile.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const url = URL.createObjectURL(file);
                    if (imagePreview) { imagePreview.src = url; imagePreview.style.display = 'block'; }
                }
            });
        }
        if (imageUrl) {
            imageUrl.addEventListener('input', function() {
                const v = this.value.trim();
                if (imagePreview) {
                    if (v) { imagePreview.src = v; imagePreview.style.display = 'block'; }
                    else if (!imageFile || !imageFile.files || !imageFile.files[0]) { imagePreview.style.display = 'none'; }
                }
            });
        }
        const hookForm = addEventForm || editEventForm;
        hookForm.addEventListener('submit', function() {
            if (eventDate && eventTime && eventDateTime) {
                const d = eventDate.value; const t = eventTime.value;
                if (d && t) { eventDateTime.value = `${d} ${t}:00`; }
            }
        });
    }

    // === Scroll to top button ===
    const scrollBtn = document.getElementById('scrollTopBtn');
    if (scrollBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 200) {
                scrollBtn.style.display = 'flex';
            } else {
                scrollBtn.style.display = 'none';
            }
        });
        scrollBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
