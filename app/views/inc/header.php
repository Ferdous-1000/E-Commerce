<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($data['title']) ? $data['title'] . ' | ' . SITENAME : SITENAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/style.css">
</head>
<body>

<header class="main-navbar">
    <div class="nav-container">
        <a href="<?php echo URLROOT; ?>" class="nav-brand"><?php echo SITENAME; ?></a>

        <button class="menu-toggle" id="mobile-menu-btn" aria-label="Toggle Navigation">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>

        <nav class="nav-menu" id="nav-menu-container">
            <a href="<?php echo URLROOT; ?>/pages/index" class="nav-link">Home</a>
            <a href="<?php echo URLROOT; ?>/products/index" class="nav-link">Shop</a>
            <a href="<?php echo URLROOT; ?>/pages/contact" class="nav-link">Contact</a>

            <div class="nav-divider"></div>

            <?php if(isset($_SESSION['user_id'])) : ?>
                <a href="<?php echo URLROOT; ?>/cart/index" class="nav-link cart-link">
                    Cart 
                    <span class="badge" id="cart-count">
                        <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                    </span>
                </a>
                
                <a href="<?php echo URLROOT; ?>/auth/profile" class="nav-link">Profile</a>

                <?php if($_SESSION['user_role'] === 'Admin') : ?>
                    <a href="<?php echo URLROOT; ?>/admin/dashboard" class="nav-link admin-highlight">Admin Panel</a>
                <?php endif; ?>

                <a href="<?php echo URLROOT; ?>/auth/logout" class="nav-link logout-btn">Logout (<?php echo $_SESSION['user_username']; ?>)</a>
            <?php else : ?>
                <a href="<?php echo URLROOT; ?>/auth/login" class="nav-link login-link">Login</a>
                <a href="<?php echo URLROOT; ?>/auth/register" class="nav-link register-btn">Sign Up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="app-body-content">