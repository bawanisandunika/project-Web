<?php
// logout.php — logs the user out (UC05) and returns to the home page.
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';

logout_user();

// Start a fresh session so a goodbye message can be shown.
session_start();
flash('success', 'You have been logged out.');
header('Location: index.php');
exit;
