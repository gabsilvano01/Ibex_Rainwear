
import '../css/app.css';

import './bootstrap';

import './slider';
import './popup';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/*
|--------------------------------------------------------------------------
| IBEX AJAX WISHLIST & CART
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', () => {
    const wishlistForms = [
        '.recommended-wishlist-form',
        '.ibex-wishlist-form',
    ].join(',');

    const cartForms = [
        '.recommended-cart-form',
        '.ibex-cart-form',
    ].join(',');

    /*
    |--------------------------------------------------------------------------
    | UPDATE BADGE
    |--------------------------------------------------------------------------
    */

    function updateBadge(selector, count) {
        document.querySelectorAll(selector).forEach((badge) => {
            badge.textContent = count;
            badge.classList.toggle('empty', Number(count) <= 0);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | TOAST MESSAGE
    |--------------------------------------------------------------------------
    */

    function showMessage(message, type = 'success') {
        let toast = document.querySelector('.ibex-action-toast');

        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'ibex-action-toast';
            document.body.appendChild(toast);
        }

        toast.textContent = message;

        toast.classList.remove('success', 'error', 'show');
        toast.classList.add(type, 'show');

        window.clearTimeout(toast.hideTimer);

        toast.hideTimer = window.setTimeout(() => {
            toast.classList.remove('show');
        }, 2600);
    }

    /*
    |--------------------------------------------------------------------------
    | ICON POP ANIMATION
    |--------------------------------------------------------------------------
    */

    function animateNavbarIcon(target) {
        if (!target) return;

        target.classList.remove('ibex-icon-pop');

        void target.offsetWidth;

        target.classList.add('ibex-icon-pop');

        window.setTimeout(() => {
            target.classList.remove('ibex-icon-pop');
        }, 550);
    }

    /*
    |--------------------------------------------------------------------------
    | FLYING PRODUCT ANIMATION
    |--------------------------------------------------------------------------
    | Gambar bergerak naik melengkung menuju ikon navbar.
    |--------------------------------------------------------------------------
    */

    function animateToNavbar(form, targetSelector) {
        const target = document.querySelector(targetSelector);

        const card = form.closest(
            'article, .recommended-product-card, .ibex-product-card, .product-card'
        );

        const image = card?.querySelector(
            '.ibex-product-image, .recommended-product-image img, img'
        );

        if (!target) return;

        const targetRect = target.getBoundingClientRect();

        if (!targetRect.width || !targetRect.height) return;

        const endX = targetRect.left + targetRect.width / 2;
        const endY = targetRect.top + targetRect.height / 2;

        let startX;
        let startY;
        let imageUrl;

        if (image) {
            const imageRect = image.getBoundingClientRect();

            if (!imageRect.width || !imageRect.height) return;

            startX = imageRect.left + imageRect.width / 2;
            startY = imageRect.top + imageRect.height / 2;
            imageUrl = image.currentSrc || image.src;
        } else {
            const button = form.querySelector('button');

            if (!button) return;

            const buttonRect = button.getBoundingClientRect();

            startX = buttonRect.left + buttonRect.width / 2;
            startY = buttonRect.top + buttonRect.height / 2;
        }

        const flyingElement = document.createElement(
            imageUrl ? 'img' : 'div'
        );

        if (imageUrl) {
            flyingElement.src = imageUrl;
            flyingElement.alt = '';
        }

        flyingElement.className = 'ibex-flying-product';

        Object.assign(flyingElement.style, {
            position: 'fixed',
            left: `${startX - 45}px`,
            top: `${startY - 45}px`,
            width: '90px',
            height: '90px',
            objectFit: 'contain',
            borderRadius: '12px',
            zIndex: '999999',
            pointerEvents: 'none',
            opacity: '1',
            margin: '0',
            padding: '0',
            boxShadow: '0 5px 20px rgba(0,0,0,0.18)',
            background: '#fff',
        });

        document.body.appendChild(flyingElement);

        const middleX = (startX + endX) / 2;
        const middleY = Math.min(startY, endY) - 150;

        const animation = flyingElement.animate(
            [
                {
                    left: `${startX - 45}px`,
                    top: `${startY - 45}px`,
                    width: '90px',
                    height: '90px',
                    opacity: 1,
                    transform: 'rotate(0deg) scale(1)',
                    offset: 0,
                },
                {
                    left: `${middleX - 25}px`,
                    top: `${middleY - 25}px`,
                    width: '50px',
                    height: '50px',
                    opacity: 0.95,
                    transform: 'rotate(-12deg) scale(0.9)',
                    offset: 0.55,
                },
                {
                    left: `${endX - 12}px`,
                    top: `${endY - 12}px`,
                    width: '24px',
                    height: '24px',
                    opacity: 0,
                    transform: 'rotate(15deg) scale(0.2)',
                    offset: 1,
                },
            ],
            {
                duration: 950,
                easing: 'cubic-bezier(0.22, 0.8, 0.25, 1)',
                fill: 'forwards',
            }
        );

        animation.onfinish = () => {
            flyingElement.remove();
            animateNavbarIcon(target);
        };

        animation.oncancel = () => {
            flyingElement.remove();
        };
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX SUBMISSION
    |--------------------------------------------------------------------------
    */

    async function submitAjaxForm(form, type) {
        if (form.dataset.ajaxBusy === 'true') return;

        form.dataset.ajaxBusy = 'true';

        const button = form.querySelector(
            'button[type="submit"]'
        );

        if (button) {
            button.disabled = true;
        }

        try {
            const response = await fetch(form.action, {
                method: form.method || 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {
                let message = data.message || 'Permintaan gagal diproses.';

                if (data.errors) {
                    const firstError = Object.values(data.errors).flat()[0];

                    if (firstError) {
                        message = firstError;
                    }
                }

                throw new Error(message);
            }

            /*
            |--------------------------------------------------------------------------
            | WISHLIST
            |--------------------------------------------------------------------------
            */

            if (type === 'wishlist') {
                const icon = button?.querySelector('i');

                button?.classList.toggle('is-active', data.added);

                if (icon) {
                    icon.classList.toggle('fa-solid', data.added);
                    icon.classList.toggle('fa-regular', !data.added);
                }

                button?.setAttribute(
                    'aria-label',
                    data.added
                        ? 'Hapus dari wishlist'
                        : 'Tambah ke wishlist'
                );

                button?.setAttribute(
                    'title',
                    data.added
                        ? 'Hapus dari Wishlist'
                        : 'Tambah ke Wishlist'
                );

                updateBadge('.wishlist-badge', data.count);

                if (data.added) {
                    animateToNavbar(
                        form,
                        '.navbar-wishlist-link'
                    );
                }

                showMessage(data.message);
            }

            /*
            |--------------------------------------------------------------------------
            | CART
            |--------------------------------------------------------------------------
            */

            if (type === 'cart') {
                updateBadge('.cart-badge', data.count);

                animateToNavbar(
                    form,
                    '.navbar-cart-link'
                );

                showMessage(data.message);
            }

        } catch (error) {
            showMessage(
                error.message || 'Terjadi kesalahan. Silakan coba lagi.',
                'error'
            );

        } finally {
            form.dataset.ajaxBusy = 'false';

            if (button) {
                button.disabled = false;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EVENT DELEGATION
    |--------------------------------------------------------------------------
    */

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;

        if (form.matches(wishlistForms)) {
            event.preventDefault();

            submitAjaxForm(form, 'wishlist');

            return;
        }

        if (form.matches(cartForms)) {
            event.preventDefault();

            submitAjaxForm(form, 'cart');
        }
    });
});
