// prototype/custom/js/validation.js — client-only prototype script.
// No database, no browser storage of any kind (no web storage
// or cookies). Demo product data lives in this file only, and form
// submits show a demonstration message instead of saving anything.
// Validation rules are identical to the live site and to the server:
//   name >= 2 chars; valid email; Sri Lankan phone; address >= 10 chars;
//   password >= 8 chars with one uppercase, one lowercase, one digit;
//   confirm password must match.
(function () {
    'use strict';

    // ---- Demo product data (prototype only) ----
    var PRODUCTS = [
        { id: 1, name: 'Mango Plant (Grafted)', category: 'Plants', price: 850.00, stock: 25, desc: 'Grafted mango plant, about 2 feet tall, ready for planting.' },
        { id: 2, name: 'Rose Plant (Red)', category: 'Plants', price: 450.00, stock: 40, desc: 'Healthy red rose plant in a nursery bag.' },
        { id: 3, name: 'Tomato Seedlings (Pack of 10)', category: 'Seedlings', price: 350.00, stock: 60, desc: 'Pack of 10 healthy tomato seedlings, ready to transplant.' },
        { id: 4, name: 'Garden Hand Trowel', category: 'Gardening Tools', price: 550.00, stock: 35, desc: 'Strong steel hand trowel with a comfortable grip.' },
        { id: 5, name: 'Watering Can (10 Litre)', category: 'Watering Accessories', price: 1100.00, stock: 15, desc: '10 litre plastic watering can with a rose head.' },
        { id: 6, name: 'Organic Compost (5kg Bag)', category: 'Agro Equipment', price: 750.00, stock: 2, desc: '5kg bag of organic compost to improve soil fertility. Low stock.' },
        { id: 7, name: 'Wheelbarrow (Steel)', category: 'Agro Equipment', price: 12500.00, stock: 0, desc: 'Steel wheelbarrow for carrying soil and garden waste. Out of stock.' },
        { id: 8, name: 'Pruning Shears', category: 'Gardening Tools', price: 950.00, stock: 20, desc: 'Sharp pruning shears for small branches and trimming.' }
    ];

    function money(n) { return 'Rs. ' + n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
    function stockLabel(stock) {
        if (stock <= 0) return { text: 'Out of Stock', cls: 'stock-out' };
        if (stock <= 5) return { text: 'Low Stock — only ' + stock + ' left', cls: 'stock-low' };
        return { text: 'In Stock', cls: 'stock-in' };
    }

    // Render the catalogue grid from demo data (catalogue.html / index.html).
    var grid = document.getElementById('product-grid');
    if (grid) {
        var q = (new URLSearchParams(location.search).get('q') || '').toLowerCase();
        var cat = new URLSearchParams(location.search).get('category') || '';
        var html = '';
        PRODUCTS.forEach(function (p) {
            if (q && (p.name + ' ' + p.desc).toLowerCase().indexOf(q) === -1) return;
            if (cat && p.category !== cat) return;
            var s = stockLabel(p.stock);
            html += '<article class="card"><div class="tile" aria-hidden="true">' + p.name.charAt(0) + '</div>' +
                '<p>' + p.category + '</p><h3>' + p.name + '</h3><p>' + p.desc + '</p>' +
                '<p class="price">' + money(p.price) + '</p>' +
                '<p class="' + s.cls + '">' + s.text + '</p>' +
                '<p><a class="btn" href="product.html?id=' + p.id + '">View Product (Prototype)</a></p></article>';
        });
        grid.innerHTML = html || '<p>No products found matching your search. <a href="catalogue.html">Clear filters</a> to see all products.</p>';
    }

    // Render one product (product.html?id=N).
    var detail = document.getElementById('product-detail');
    if (detail) {
        var id = parseInt(new URLSearchParams(location.search).get('id') || '1', 10);
        var p = null;
        PRODUCTS.forEach(function (x) { if (x.id === id) p = x; });
        if (!p) { detail.innerHTML = '<p>Product not found in this demo.</p>'; }
        else {
            var s = stockLabel(p.stock);
            detail.innerHTML = '<div class="tile" aria-hidden="true">' + p.name.charAt(0) + '</div>' +
                '<p>' + p.category + '</p><h1>' + p.name + '</h1><p class="price">' + money(p.price) + '</p>' +
                '<p class="' + s.cls + '">' + s.text + '</p><p>' + p.desc + '</p>' +
                (p.stock <= 0
                    ? '<p><button class="btn" disabled>Add to Cart — Out of Stock (Prototype)</button></p>'
                    : '<p><label for="quantity">Quantity</label> <input id="quantity" type="number" value="1" min="1" max="' + p.stock + '" style="width:80px"></p>' +
                      '<p><button class="btn" type="button" id="add-btn">Add to Cart (Prototype)</button></p>' +
                      '<p class="notice" id="add-msg" hidden>This is a demonstration only. Nothing was added and no data was saved.</p>');
            var btn = document.getElementById('add-btn');
            if (btn) btn.addEventListener('click', function () {
                document.getElementById('add-msg').hidden = false;
            });
        }
    }

    // ---- Registration validation (register.html) ----
    var form = document.getElementById('register-form');
    if (!form) return;

    function showError(fieldId, message) {
        var el = document.getElementById(fieldId + '-error');
        var input = document.getElementById(fieldId);
        if (el) el.textContent = message || '';
        if (input) input.classList.toggle('input-error', Boolean(message));
    }
    function isEmpty(v) { return v.trim() === ''; }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        var name = document.getElementById('full_name').value;
        var email = document.getElementById('email').value;
        var phone = document.getElementById('phone').value;
        var address = document.getElementById('address').value;
        var password = document.getElementById('password').value;
        var confirm = document.getElementById('confirm_password').value;

        // Per-field messages.
        showError('full_name', name.trim().length < 2 ? 'Please enter your full name (at least 2 characters).' : '');
        showError('email', /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim()) ? '' : 'Please enter a valid email address.');
        showError('phone', /^(?:\+94\d{9}|0\d{9}|\d{9})$/.test(phone.trim().replace(/[\s-]/g, '')) ? '' : 'Please enter a valid Sri Lankan phone number (for example 0771234567).');
        showError('address', address.trim().length < 10 ? 'Please enter your full address (at least 10 characters).' : '');
        var pwMsg = '';
        if (password.length < 8) pwMsg = 'Password must be at least 8 characters long.';
        else if (!/[A-Z]/.test(password)) pwMsg = 'Password must contain at least one uppercase letter.';
        else if (!/[a-z]/.test(password)) pwMsg = 'Password must contain at least one lowercase letter.';
        else if (!/[0-9]/.test(password)) pwMsg = 'Password must contain at least one digit.';
        showError('password', pwMsg);
        showError('confirm_password', (confirm !== '' && confirm === password) ? '' : 'Passwords do not match.');

        // Error summary in the brief's order:
        // 1 empty fields, 2 bad email, 3 weak password, 4 mismatched
        // confirmation, 5 short phone/address.
        var summary = [];
        ['full_name', 'email', 'phone', 'address', 'password', 'confirm_password'].forEach(function (id) {
            var v = document.getElementById(id).value;
            if (isEmpty(v)) summary.push('Please fill in: ' + id.replace('_', ' ') + '.');
        });
        if (!isEmpty(email) && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim())) summary.push('Please enter a valid email address.');
        if (!isEmpty(password) && pwMsg) summary.push(pwMsg);
        if (!isEmpty(password) && !isEmpty(confirm) && confirm !== password) summary.push('Passwords do not match.');
        if (!isEmpty(phone) && !/^(?:\+94\d{9}|0\d{9}|\d{9})$/.test(phone.trim().replace(/[\s-]/g, ''))) summary.push('Please enter a valid Sri Lankan phone number (at least 9 digits).');
        if (!isEmpty(address) && address.trim().length < 10) summary.push('Please enter your full address (at least 10 characters).');

        var box = document.getElementById('error-summary');
        var demo = document.getElementById('demo-message');
        if (summary.length > 0) {
            if (demo) demo.hidden = true;
            box.hidden = false;
            box.innerHTML = '<h2>Please fix the following errors:</h2><ol>' +
                summary.map(function (m) { return '<li>' + m + '</li>'; }).join('') + '</ol>';
            box.focus();
        } else {
            box.hidden = true;
            if (demo) {
                demo.hidden = false;
                demo.textContent = 'This is a demonstration only. No account was created and no data was saved.';
            }
            form.reset();
        }
    });

    // Login / cart demo buttons: show the demo message, save nothing.
    document.querySelectorAll('[data-demo-button]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var msg = document.getElementById('demo-message');
            if (msg) { msg.hidden = false; msg.textContent = 'This is a demonstration only. No data was saved and no order was placed.'; }
            else { alert('This is a demonstration only. No data was saved.'); }
        });
    });
})();
