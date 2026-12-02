<?php // includes/footer.php — shared page footer. ?>
</main>
<footer class="site-footer">
    <div class="container">
        <p><strong>GreenLeaf Nursery &amp; Agro Equipment Store</strong> — your trusted source for plants, seedlings, and gardening supplies.</p>
        <p>Plants, seedlings, gardening tools and agro equipment. Cash on Delivery only. Prices in Sri Lankan Rupees (LKR).</p>
        <p><a href="<?php echo e($base_prefix ?? ''); ?>index.php">Home</a> &middot;
           <a href="<?php echo e($base_prefix ?? ''); ?>products.php">Shop Products</a> &middot;
           <a href="<?php echo e($base_prefix ?? ''); ?>cart.php">Cart</a> &middot;
           <a href="<?php echo e($base_prefix ?? ''); ?>login.php">Login</a> &middot;
           <a href="<?php echo e($base_prefix ?? ''); ?>register.php">Register</a></p>
        <p class="small">&copy; <?php echo date('Y'); ?> GreenLeaf Nursery &amp; Agro Equipment Store. All rights reserved.</p>
    </div>
</footer>
<?php if (!empty($page_scripts)): ?>
    <?php foreach ((array) $page_scripts as $script): ?>
        <script src="<?php echo e($script); ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
