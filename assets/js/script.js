/**
 * Youth Innovation Project #3 - PHP Version
 * Client-side JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    // Dynamic member count handling
    const memberCountSelect = document.getElementById('memberCount');
    const member3Section = document.getElementById('member3Section');

    if (memberCountSelect && member3Section) {
        // Check initial state
        handleMemberCount(memberCountSelect.value);

        memberCountSelect.addEventListener('change', function () {
            handleMemberCount(this.value);
        });
    }

    function handleMemberCount(value) {
        const member3Inputs = member3Section.querySelectorAll('input');
        const labels = member3Section.querySelectorAll('label .required');

        if (value === '2') {
            member3Section.style.opacity = '0.4';
            member3Inputs.forEach(input => {
                input.disabled = true;
                input.required = false;
                input.value = '';
            });
        } else if (value === '3') {
            member3Section.style.opacity = '1';
            member3Inputs.forEach(input => {
                input.disabled = false;
                input.required = true;
            });
        } else {
            member3Section.style.opacity = '1';
            member3Inputs.forEach(input => {
                input.disabled = false;
                input.required = false;
            });
        }
    }

    // Form validation feedback
    const form = document.getElementById('registrationForm');
    if (form) {
        const inputs = form.querySelectorAll('input, select');

        inputs.forEach(input => {
            input.addEventListener('blur', function () {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#ef4444';
                } else {
                    this.style.borderColor = '#e2e8f0';
                }
            });

            input.addEventListener('focus', function () {
                this.style.borderColor = '#1e3a8a';
            });
        });

        // Submit button loading state
        form.addEventListener('submit', function () {
            const submitBtn = form.querySelector('.btn-register');
            if (submitBtn) {
                const btnText = submitBtn.querySelector('.btn-text');
                const btnIcon = submitBtn.querySelector('.btn-icon');

                if (btnText) btnText.textContent = 'กำลังส่งข้อมูล...';
                if (btnIcon) btnIcon.textContent = '⏳';
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.7';
            }
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
