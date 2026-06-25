/* ==========================================================================
   MyShop Frontend Interaction Core Engine
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Open/Close Toggling Logic
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const navMenuContainer = document.getElementById('nav-menu-container');

    if (mobileMenuBtn && navMenuContainer) {
        mobileMenuBtn.addEventListener('click', () => {
            navMenuContainer.classList.toggle('active');
            mobileMenuBtn.classList.toggle('open');
            
            // Decorative conversion for hamburger bars into an X layout
            const bars = mobileMenuBtn.querySelectorAll('.bar');
            if(mobileMenuBtn.classList.contains('open')) {
                bars[0].style.transform = 'rotate(-45deg) translate(-5px, 6px)';
                bars[1].style.opacity = '0';
                bars[2].style.transform = 'rotate(45deg) translate(-5px, -6px)';
            } else {
                bars[0].style.transform = 'none';
                bars[1].style.opacity = '1';
                bars[2].style.transform = 'none';
            }
        });
    }

    // 2. Real-Time Frontend Blank Field Error Toggling Removal
    const validatedInputs = document.querySelectorAll('.form-control');
    validatedInputs.forEach(input => {
        input.addEventListener('input', () => {
            if(input.value.trim() !== '') {
                input.classList.remove('is-invalid');
                const feedback = input.nextElementSibling;
                if(feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.style.display = 'none';
                }
            }
        });
    });
});