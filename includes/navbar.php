<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$prefix = isset($path_prefix) ? $path_prefix : '';
?>
<!-- Luxury Top Navigation -->
<header class="public-navbar" id="navbar">
    <div class="nav-wrapper">
        <!-- Logo -->
        <a href="<?php echo $prefix; ?>index.php" class="brand-logo" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
            <img src="<?php echo $prefix; ?>assets/images/cloud-closet-logo.png" alt="Cloud Closet Logo" style="width: 70px; height: 70px; object-fit: contain; background: transparent; border: none; box-shadow: none; display: block;">
            <div class="logo-text-group" style="display: flex; flex-direction: column; justify-content: center;">
                <span class="logo-main" style="font-family: var(--font-heading, 'Playfair Display', Georgia, serif); font-size: 1.35rem; font-weight: 700; letter-spacing: 0.5px; color: var(--text-primary, #0f172a); line-height: 1.15;">CLOUD CLOSET</span>
                <span class="logo-tag" style="font-size: 0.72rem; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; color: var(--color-magenta, #e11d48); line-height: 1.2;">Luxury Editorial Rental</span>
            </div>
        </a>

        <!-- Center Navigation Links -->
        <nav class="nav-links-container" id="nav-menu">
            <ul class="nav-menu-list">
                <li><a href="<?php echo $prefix; ?>index.php" class="nav-link active">Home</a></li>
                <li><a href="<?php echo $prefix; ?>index.php#browse" class="nav-link">Collection</a></li>
                <li><a href="<?php echo $prefix; ?>index.php#how-it-works" class="nav-link">How It Works</a></li>
                <li><a href="<?php echo $prefix; ?>index.php#about" class="nav-link">About</a></li>
            </ul>
        </nav>

        <!-- Right Role Action Buttons -->
        <div class="nav-action-buttons">
            <?php if (isset($_SESSION['vendor_id'])): ?>
                <a href="<?php echo $prefix; ?>vendor/dashboard.php" class="btn btn-sm btn-outline-magenta">
                    <i class="fa-solid fa-shop"></i> Vendor Portal
                </a>
                <a href="<?php echo $prefix; ?>vendor/logout.php" class="btn btn-sm btn-subtle">Logout</a>
            <?php elseif (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo $prefix; ?>user/dashboard.php" class="btn btn-sm btn-magenta">
                    <i class="fa-regular fa-user"></i> My Dashboard
                </a>
                <a href="<?php echo $prefix; ?>logout.php" class="btn btn-sm btn-subtle">Logout</a>
            <?php else: ?>
                <a href="<?php echo $prefix; ?>login.php" class="btn btn-sm btn-subtle" id="nav-login-btn">
                    <i class="fa-regular fa-user"></i> Login
                </a>
                <a href="<?php echo $prefix; ?>register-choice.php" class="btn btn-sm btn-magenta" id="nav-register-btn">
                    Get Started
                </a>
            <?php endif; ?>

            <!-- Mobile Hamburger Toggle -->
            <button class="mobile-nav-toggle" id="nav-toggle" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>
</header>
