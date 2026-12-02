// assets/js/cart.js — kept intentionally minimal.
// Cart quantity changes are plain HTML forms handled by cart.php, so the
// cart works with JavaScript disabled. This file only adds a small
// convenience: confirming before an item is removed from the cart.
(function () {
    'use strict';
    document.querySelectorAll('[data-confirm-remove]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Remove this item from your cart?')) {
                event.preventDefault();
            }
        });
    });
})();
