// assets/js/validation.js — client-side registration validation.
// Mirrors the server-side rules in includes/functions.php exactly:
//   full name: at least 2 characters
//   email: valid email format
//   phone: Sri Lankan — 9 digits, or 10 digits starting with 0, or +94 + 9 digits
//   address: at least 10 characters
//   password: minimum 8 characters, one uppercase, one lowercase, one digit
//   confirm password: must match the password
// Server-side validation still runs on every submit; JavaScript is only
// a convenience. No data is stored anywhere by this script — no
// No browser storage is used for form data.

(function () {
    'use strict';

    var form = document.getElementById('register-form');
    if (!form) return;

    function showError(fieldId, message) {
        var errorEl = document.getElementById(fieldId + '-error');
        var input = document.getElementById(fieldId);
        if (errorEl) errorEl.textContent = message || '';
        if (input) input.classList.toggle('input-error', Boolean(message));
        if (input) input.setAttribute('aria-invalid', message ? 'true' : 'false');
    }

    function validateName(value) {
        return value.trim().length >= 2 ? '' : 'Please enter your full name (at least 2 characters).';
    }
    function validateEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim()) ? '' : 'Please enter a valid email address.';
    }
    function validatePhone(value) {
        var clean = value.trim().replace(/[\s-]/g, '');
        return /^(?:\+94\d{9}|0\d{9}|\d{9})$/.test(clean)
            ? '' : 'Please enter a valid Sri Lankan phone number (for example 0771234567 or +94771234567).';
    }
    function validateAddress(value) {
        return value.trim().length >= 10 ? '' : 'Please enter your full address (at least 10 characters).';
    }
    function validatePassword(value) {
        if (value.length < 8) return 'Password must be at least 8 characters long.';
        if (!/[A-Z]/.test(value)) return 'Password must contain at least one uppercase letter.';
        if (!/[a-z]/.test(value)) return 'Password must contain at least one lowercase letter.';
        if (!/[0-9]/.test(value)) return 'Password must contain at least one digit.';
        return '';
    }
    function validateConfirm(password, confirm) {
        return confirm === password && confirm !== '' ? '' : 'Passwords do not match.';
    }

    var fields = [
        { id: 'full_name', check: function (v) { return validateName(v); } },
        { id: 'email', check: function (v) { return validateEmail(v); } },
        { id: 'phone', check: function (v) { return validatePhone(v); } },
        { id: 'address', check: function (v) { return validateAddress(v); } },
        { id: 'password', check: function (v) { return validatePassword(v); } }
    ];

    // Live inline errors as the user leaves each field.
    fields.forEach(function (f) {
        var input = document.getElementById(f.id);
        if (input) {
            input.addEventListener('blur', function () { showError(f.id, f.check(input.value)); });
        }
    });
    var confirmInput = document.getElementById('confirm_password');
    if (confirmInput) {
        confirmInput.addEventListener('blur', function () {
            showError('confirm_password', validateConfirm(
                document.getElementById('password').value, confirmInput.value));
        });
    }

    form.addEventListener('submit', function (event) {
        var errors = [];
        fields.forEach(function (f) {
            var input = document.getElementById(f.id);
            var message = f.check(input.value);
            showError(f.id, message);
            if (message) errors.push(message);
        });
        var confirmMessage = validateConfirm(
            document.getElementById('password').value, confirmInput.value);
        showError('confirm_password', confirmMessage);
        if (confirmMessage) errors.push(confirmMessage);

        var summary = document.getElementById('error-summary');
        if (errors.length > 0) {
            event.preventDefault();
            if (summary) {
                summary.hidden = false;
                summary.innerHTML = '<h2>Please fix the following errors:</h2><ul>' +
                    errors.map(function (m) { return '<li>' + m + '</li>'; }).join('') + '</ul>';
                summary.focus();
            }
        }
    });
})();
