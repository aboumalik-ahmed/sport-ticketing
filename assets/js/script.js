/**
 * Script JavaScript principal - Billetterie Sportive
 */

// ========== Navigation Mobile ==========
document.addEventListener('DOMContentLoaded', function() {
    
    // Hamburger menu
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Animation du hamburger
            this.classList.toggle('active');
        });
        
        // Fermer le menu si on clique en dehors
        document.addEventListener('click', function(e) {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('active');
                hamburger.classList.remove('active');
            }
        });
    }
    
    // ========== Flash Message Auto-close ==========
    const closeFlashButtons = document.querySelectorAll('.close-flash');
    
    closeFlashButtons.forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.flash-message').style.display = 'none';
        });
    });
    
    // Auto-close après 5 secondes
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.style.transition = 'opacity 0.5s ease';
            message.style.opacity = '0';
            setTimeout(() => {
                message.style.display = 'none';
            }, 500);
        }, 5000);
    });
    
    // ========== Form Validation ==========
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                    
                    // Ajouter un message d'erreur
                    if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('error-message')) {
                        const errorMsg = document.createElement('small');
                        errorMsg.classList.add('error-message');
                        errorMsg.style.color = 'var(--danger-color)';
                        errorMsg.textContent = 'Ce champ est requis';
                        field.parentNode.insertBefore(errorMsg, field.nextSibling);
                    }
                } else {
                    field.classList.remove('error');
                    const errorMsg = field.nextElementSibling;
                    if (errorMsg && errorMsg.classList.contains('error-message')) {
                        errorMsg.remove();
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                const firstError = form.querySelector('.error');
                if (firstError) {
                    firstError.focus();
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
        
        // Enlever l'erreur lors de la saisie
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('error');
                const errorMsg = this.nextElementSibling;
                if (errorMsg && errorMsg.classList.contains('error-message')) {
                    errorMsg.remove();
                }
            });
        });
    });
    
    // ========== Email Validation ==========
    const emailInputs = document.querySelectorAll('input[type="email"]');
    
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (this.value && !emailRegex.test(this.value)) {
                this.classList.add('error');
                
                if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('error-message')) {
                    const errorMsg = document.createElement('small');
                    errorMsg.classList.add('error-message');
                    errorMsg.style.color = 'var(--danger-color)';
                    errorMsg.textContent = 'Email invalide';
                    this.parentNode.insertBefore(errorMsg, this.nextSibling);
                }
            }
        });
    });
    
    // ========== Password Confirmation ==========
    const passwordConfirm = document.querySelector('input[name="confirm_password"]');
    const password = document.querySelector('input[name="password"]');
    
    if (passwordConfirm && password) {
        passwordConfirm.addEventListener('input', function() {
            if (this.value !== password.value) {
                this.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                this.setCustomValidity('');
            }
        });
    }
    
    // ========== Phone Number Formatting ==========
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            // Permettre seulement les chiffres, espaces, +, et -
            let value = this.value.replace(/[^\d\s\+\-]/g, '');
            this.value = value;
        });
    });
    
    // ========== Date Input - Min Date Today ==========
    const dateInputs = document.querySelectorAll('input[type="datetime-local"]');
    const today = new Date();
    const minDate = today.toISOString().slice(0, 16);
    
    dateInputs.forEach(input => {
        if (input.hasAttribute('min') && !input.getAttribute('min')) {
            input.setAttribute('min', minDate);
        }
    });
    
    // ========== Confirmation Dialogs ==========
    const confirmButtons = document.querySelectorAll('[data-confirm]');
    
    confirmButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm');
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // ========== Table Row Click ==========
    const clickableRows = document.querySelectorAll('tr[data-href]');
    
    clickableRows.forEach(row => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function() {
            window.location.href = this.getAttribute('data-href');
        });
    });
    
    // ========== Smooth Scroll ==========
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // ========== Tooltips ==========
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.cssText = `
                position: absolute;
                background: var(--dark-color);
                color: white;
                padding: 0.5rem 1rem;
                border-radius: var(--border-radius);
                font-size: 0.875rem;
                z-index: 1000;
                white-space: nowrap;
                box-shadow: var(--shadow-lg);
            `;
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            
            this._tooltip = tooltip;
        });
        
        element.addEventListener('mouseleave', function() {
            if (this._tooltip) {
                this._tooltip.remove();
                delete this._tooltip;
            }
        });
    });
    
    // ========== Loading State for Buttons ==========
    const loadingButtons = document.querySelectorAll('[data-loading]');
    
    loadingButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.form && this.form.checkValidity()) {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Chargement...';
                this.disabled = true;
                
                // Restaurer après 10 secondes (au cas où)
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 10000);
            }
        });
    });
    
    // ========== Character Counter ==========
    const textareas = document.querySelectorAll('textarea[maxlength]');
    
    textareas.forEach(textarea => {
        const maxLength = textarea.getAttribute('maxlength');
        const counter = document.createElement('small');
        counter.style.cssText = 'display: block; text-align: right; color: var(--secondary-color); margin-top: 0.25rem;';
        textarea.parentNode.insertBefore(counter, textarea.nextSibling);
        
        function updateCounter() {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = `${remaining} caractères restants`;
            
            if (remaining < 20) {
                counter.style.color = 'var(--danger-color)';
            } else {
                counter.style.color = 'var(--secondary-color)';
            }
        }
        
        updateCounter();
        textarea.addEventListener('input', updateCounter);
    });
    
    // ========== Auto-resize Textarea ==========
    const autoResizeTextareas = document.querySelectorAll('textarea[data-autoresize]');
    
    autoResizeTextareas.forEach(textarea => {
        textarea.style.overflow = 'hidden';
        
        function resize() {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }
        
        textarea.addEventListener('input', resize);
        resize();
    });
    
    // ========== Price Formatting ==========
    const priceInputs = document.querySelectorAll('input[data-price]');
    
    priceInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                const price = parseFloat(this.value);
                if (!isNaN(price)) {
                    this.value = price.toFixed(2);
                }
            }
        });
    });
    
    // ========== Copy to Clipboard ==========
    const copyButtons = document.querySelectorAll('[data-copy]');
    
    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const text = this.getAttribute('data-copy');
            
            navigator.clipboard.writeText(text).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Copié!';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            }).catch(err => {
                console.error('Erreur de copie:', err);
            });
        });
    });
    
    // ========== Search Filter (Live Search) ==========
    const searchInputs = document.querySelectorAll('[data-search]');
    
    searchInputs.forEach(input => {
        const targetSelector = input.getAttribute('data-search');
        const targets = document.querySelectorAll(targetSelector);
        
        input.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            targets.forEach(target => {
                const text = target.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    target.style.display = '';
                } else {
                    target.style.display = 'none';
                }
            });
        });
    });
    
    // ========== Print Functionality ==========
    const printButtons = document.querySelectorAll('[data-print]');
    
    printButtons.forEach(button => {
        button.addEventListener('click', function() {
            window.print();
        });
    });
    
    // ========== Image Preview for File Upload ==========
    const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    
    imageInputs.forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    let preview = input.parentNode.querySelector('.image-preview');
                    
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.className = 'image-preview';
                        preview.style.cssText = 'margin-top: 1rem;';
                        input.parentNode.appendChild(preview);
                    }
                    
                    preview.innerHTML = `
                        <img src="${e.target.result}" 
                             style="max-width: 200px; max-height: 200px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                    `;
                };
                
                reader.readAsDataURL(file);
            }
        });
    });
    
    // ========== Dynamic Table Sorting ==========
    const sortableHeaders = document.querySelectorAll('th[data-sort]');
    
    sortableHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        header.innerHTML += ' <i class="fas fa-sort" style="opacity: 0.3;"></i>';
        
        header.addEventListener('click', function() {
            const table = this.closest('table');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            const columnIndex = Array.from(this.parentNode.children).indexOf(this);
            const currentSort = this.getAttribute('data-sort-direction') || 'asc';
            const newSort = currentSort === 'asc' ? 'desc' : 'asc';
            
            // Reset all headers
            sortableHeaders.forEach(h => {
                h.querySelector('i').className = 'fas fa-sort';
                h.querySelector('i').style.opacity = '0.3';
            });
            
            // Update current header
            const icon = this.querySelector('i');
            icon.className = newSort === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
            icon.style.opacity = '1';
            this.setAttribute('data-sort-direction', newSort);
            
            // Sort rows
            rows.sort((a, b) => {
                const aValue = a.children[columnIndex].textContent.trim();
                const bValue = b.children[columnIndex].textContent.trim();
                
                // Try to parse as number
                const aNum = parseFloat(aValue.replace(/[^\d.-]/g, ''));
                const bNum = parseFloat(bValue.replace(/[^\d.-]/g, ''));
                
                if (!isNaN(aNum) && !isNaN(bNum)) {
                    return newSort === 'asc' ? aNum - bNum : bNum - aNum;
                }
                
                // String comparison
                return newSort === 'asc' 
                    ? aValue.localeCompare(bValue)
                    : bValue.localeCompare(aValue);
            });
            
            // Reappend sorted rows
            rows.forEach(row => tbody.appendChild(row));
        });
    });
    
    // ========== Accordion ==========
    const accordionHeaders = document.querySelectorAll('[data-accordion]');
    
    accordionHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        
        header.addEventListener('click', function() {
            const target = document.querySelector(this.getAttribute('data-accordion'));
            
            if (target) {
                const isOpen = target.style.display === 'block';
                
                // Close all accordions
                document.querySelectorAll('[data-accordion]').forEach(h => {
                    const t = document.querySelector(h.getAttribute('data-accordion'));
                    if (t) {
                        t.style.display = 'none';
                    }
                });
                
                // Toggle current
                target.style.display = isOpen ? 'none' : 'block';
            }
        });
    });
    
    // ========== Back to Top Button ==========
    const backToTop = document.createElement('button');
    backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTop.className = 'back-to-top';
    backToTop.style.cssText = `
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 50px;
        height: 50px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow-lg);
        z-index: 1000;
        transition: var(--transition);
    `;
    document.body.appendChild(backToTop);
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTop.style.display = 'flex';
        } else {
            backToTop.style.display = 'none';
        }
    });
    
    backToTop.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    backToTop.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
    });
    
    backToTop.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
    
    // ========== Local Storage for Form Data ==========
    const saveFormButtons = document.querySelectorAll('[data-save-form]');
    
    saveFormButtons.forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            const formData = {};
            const inputs = form.querySelectorAll('input, select, textarea');
            
            inputs.forEach(input => {
                if (input.type !== 'password' && input.name) {
                    formData[input.name] = input.value;
                }
            });
            
            localStorage.setItem('savedForm', JSON.stringify(formData));
            
            alert('Formulaire sauvegardé!');
        });
    });
    
    const loadFormButtons = document.querySelectorAll('[data-load-form]');
    
    loadFormButtons.forEach(button => {
        button.addEventListener('click', function() {
            const savedData = localStorage.getItem('savedForm');
            
            if (savedData) {
                const form = this.closest('form');
                const formData = JSON.parse(savedData);
                
                Object.keys(formData).forEach(name => {
                    const input = form.querySelector(`[name="${name}"]`);
                    if (input) {
                        input.value = formData[name];
                    }
                });
                
                alert('Formulaire chargé!');
            } else {
                alert('Aucune donnée sauvegardée');
            }
        });
    });
    
    // ========== Dark Mode Toggle (Bonus) ==========
    const darkModeToggle = document.querySelector('[data-dark-mode]');
    
    if (darkModeToggle) {
        const isDarkMode = localStorage.getItem('darkMode') === 'true';
        
        if (isDarkMode) {
            document.body.classList.add('dark-mode');
        }
        
        darkModeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('darkMode', isDark);
        });
    }
    
    // ========== Form Progress Indicator ==========
    const multiStepForms = document.querySelectorAll('[data-multistep]');
    
    multiStepForms.forEach(form => {
        const steps = Array.from(form.querySelectorAll('[data-step]'));
        let currentStep = 0;
        
        // Create progress indicator
        const progressBar = document.createElement('div');
        progressBar.className = 'form-progress';
        progressBar.style.cssText = `
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        `;
        
        steps.forEach((step, index) => {
            const indicator = document.createElement('div');
            indicator.style.cssText = `
                flex: 1;
                height: 4px;
                background: ${index === 0 ? 'var(--primary-color)' : 'var(--border-color)'};
                margin: 0 0.25rem;
                transition: var(--transition);
            `;
            progressBar.appendChild(indicator);
        });
        
        form.insertBefore(progressBar, form.firstChild);
        
        // Show only first step
        steps.forEach((step, index) => {
            step.style.display = index === 0 ? 'block' : 'none';
        });
        
        // Navigation buttons
        form.querySelectorAll('[data-next]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentStep < steps.length - 1) {
                    steps[currentStep].style.display = 'none';
                    currentStep++;
                    steps[currentStep].style.display = 'block';
                    
                    // Update progress
                    progressBar.children[currentStep].style.background = 'var(--primary-color)';
                }
            });
        });
        
        form.querySelectorAll('[data-prev]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentStep > 0) {
                    steps[currentStep].style.display = 'none';
                    progressBar.children[currentStep].style.background = 'var(--border-color)';
                    currentStep--;
                    steps[currentStep].style.display = 'block';
                }
            });
        });
    });
    
    // ========== Animation on Scroll ==========
    const animateOnScroll = document.querySelectorAll('[data-animate]');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = entry.target.getAttribute('data-animate') || 'fadeInUp 0.5s ease';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    animateOnScroll.forEach(element => {
        observer.observe(element);
    });
    
    // ========== Lazy Loading Images ==========
    const lazyImages = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    lazyImages.forEach(img => {
        imageObserver.observe(img);
    });
    
    console.log('✅ Application JavaScript initialisée');
});

// ========== CSS Animations ==========
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .error {
        border-color: var(--danger-color) !important;
        animation: shake 0.5s;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
`;
document.head.appendChild(style);