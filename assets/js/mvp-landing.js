/**
 * Autonomous MVP Landing Page - Interactive Elements
 * Handles form validation, smooth scrolling, and UI interactions
 */

(function() {
    'use strict';

    // Smooth scroll for anchor links
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');
        
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip empty hash or just '#'
                if (href === '#' || href === '') {
                    return;
                }
                
                const targetId = href.substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    e.preventDefault();
                    
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Update URL without jumping
                    if (history.pushState) {
                        history.pushState(null, null, href);
                    }
                }
            });
        });
    }

    // Form validation and submission handling
    function initFormHandling() {
        const form = document.getElementById('preliminary-access-form');
        
        if (!form) return;

        form.addEventListener('submit', function(e) {
            // Let WordPress handle the submission via admin-post.php
            // Just add visual feedback
            const submitBtn = form.querySelector('button[type="submit"]');
            
            if (submitBtn) {
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Submitting...';
                submitBtn.disabled = true;
                
                // Re-enable after a timeout (in case submission fails)
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            }
        });

        // Real-time validation feedback
        const inputs = form.querySelectorAll('.form-input');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateInput(this);
            });
            
            input.addEventListener('input', function() {
                // Remove error state on typing
                if (this.classList.contains('input-error')) {
                    this.classList.remove('input-error');
                    removeErrorMessage(this);
                }
            });
        });
    }

    // Validate individual input
    function validateInput(input) {
        const value = input.value.trim();
        const type = input.type;
        let isValid = true;
        let errorMessage = '';

        if (input.required && !value) {
            isValid = false;
            errorMessage = 'This field is required';
        } else if (type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid email address';
            }
        }

        if (!isValid) {
            input.classList.add('input-error');
            showErrorMessage(input, errorMessage);
        } else {
            input.classList.remove('input-error');
            removeErrorMessage(input);
        }

        return isValid;
    }

    // Show error message
    function showErrorMessage(input, message) {
        removeErrorMessage(input); // Remove existing error first
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-error-message';
        errorDiv.textContent = message;
        
        const formGroup = input.closest('.form-group');
        if (formGroup) {
            formGroup.appendChild(errorDiv);
        }
    }

    // Remove error message
    function removeErrorMessage(input) {
        const formGroup = input.closest('.form-group');
        if (formGroup) {
            const existingError = formGroup.querySelector('.form-error-message');
            if (existingError) {
                existingError.remove();
            }
        }
    }

    // Intersection Observer for fade-in animations
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe sections
        const sections = document.querySelectorAll('.mvp-landing section');
        sections.forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(20px)';
            section.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(section);
        });
    }

    // Add CSS for animations
    function addAnimationStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .animate-fade-in {
                opacity: 1 !important;
                transform: translateY(0) !important;
            }
            
            .input-error {
                border-color: #dc2626 !important;
                background-color: #fef2f2 !important;
            }
            
            .form-error-message {
                color: #dc2626;
                font-size: 0.75rem;
                margin-top: 0.25rem;
                font-weight: 500;
            }
        `;
        document.head.appendChild(style);
    }

    // Initialize all functionality
    function init() {
        // Only run on pages with mvp-landing class
        if (!document.querySelector('.mvp-landing')) {
            return;
        }

        addAnimationStyles();
        initSmoothScroll();
        initFormHandling();
        initScrollAnimations();
    }

    // Run when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
