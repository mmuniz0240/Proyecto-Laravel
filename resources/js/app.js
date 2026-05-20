import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    // --- Access Pages (Login/Register) ---
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    if (togglePassword && password) {
        togglePassword.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
        });
    }

    const togglePasswordConfirm = document.querySelector('#togglePasswordConfirm');
    const passwordConfirm = document.querySelector('#password_confirmation');
    if (togglePasswordConfirm && passwordConfirm) {
        togglePasswordConfirm.addEventListener('click', () => {
            const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirm.setAttribute('type', type);
        });
    }

    // Payment Page Logic
    const paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        // Plan Selection via Event Delegation
        const planContainer = document.querySelector('.row-cols-md-3'); // Parent of col/cards
        if (planContainer) {
            planContainer.addEventListener('click', function (e) {
                const card = e.target.closest('.plan-card');
                if (!card) return;

                // Determine plan value based on card index or data attribute (need to add data attribute or infer)
                // Let's assume we add data-plan to HTML, or infer from text.
                // Re-implementing simplified logic: finding plan name.
                let planValue = '';
                const title = card.querySelector('h4').innerText.trim().toLowerCase();
                if (title === 'básico') planValue = 'basic';
                else if (title === 'estándar') planValue = 'standard';
                else if (title === 'premium') planValue = 'premium';

                document.getElementById('selectedPlan').value = planValue;

                // UI Updates
                document.querySelectorAll('.plan-card').forEach(c => {
                    c.classList.remove('selected');
                    const icon = c.querySelector('.selection-indicator i');
                    if (icon) icon.className = 'far fa-circle fa-2x';
                });
                card.classList.add('selected');

                // Button Update
                const btn = document.getElementById('payButton');
                if (btn) {
                    btn.disabled = false;
                    btn.innerText = 'Pagar y Suscribirse';
                }
            });
        }

        // Input Formatting
        const cardNumber = document.getElementById('cardNumber');
        if (cardNumber) {
            cardNumber.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, '');
                let formattedValue = '';
                for (let i = 0; i < value.length; i++) {
                    if (i > 0 && i % 4 === 0) formattedValue += ' ';
                    formattedValue += value[i];
                }
                e.target.value = formattedValue;
            });
        }

        const expiration = document.getElementById('expiration');
        if (expiration) {
            expiration.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                e.target.value = value;
            });
        }

        const cvv = document.getElementById('cvv');
        if (cvv) {
            cvv.addEventListener('input', function (e) {
                e.target.value = e.target.value.replace(/\D/g, '').substring(0, 3);
            });
        }
    }

    // Movie List Logic
    const scrollContainer = document.getElementById('movieScroll');
    if (scrollContainer) {
        const prevBtn = document.getElementById('scrollPrev');
        const nextBtn = document.getElementById('scrollNext');

        const updateButtons = () => {
            // Logic to show/hide buttons
            if (!prevBtn || !nextBtn) return;

            if (scrollContainer.scrollLeft <= 0) {
                prevBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'flex';
            }

            if (scrollContainer.scrollLeft + scrollContainer.clientWidth >= scrollContainer.scrollWidth - 1) {
                nextBtn.style.display = 'none';
            } else {
                nextBtn.style.display = 'flex';
            }
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                scrollContainer.scrollBy({ left: -scrollContainer.clientWidth, behavior: 'smooth' });
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                scrollContainer.scrollBy({ left: scrollContainer.clientWidth, behavior: 'smooth' });
            });
        }

        scrollContainer.addEventListener('scroll', updateButtons);
        window.addEventListener('resize', updateButtons);
        updateButtons();

        // AJAX Filtering
        const categoryLinks = document.querySelectorAll('.category-link');
        categoryLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('href');

                categoryLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(response => response.text())
                    .then(html => {
                        scrollContainer.innerHTML = html;
                        scrollContainer.scrollLeft = 0;
                        updateButtons();
                        window.history.pushState({}, '', url);
                    })
                    .catch(error => console.error('Error:', error));
            });
        });
    }
});

