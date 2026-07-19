<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#7C3AED">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
    <script>document.documentElement.classList.add('js-anim');</script>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content', 'bsb'); ?></a>

<!-- Loader -->
<div id="loader" aria-hidden="true">
    <div class="loader-ring"></div>
    <div class="loader-text">Business Setup Bahrain</div>
</div>

<!-- Cursor glow -->
<div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>

<header class="site-header" id="site-header">
    <div class="header-inner">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> — Home">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <div class="logo-icon" aria-hidden="true">B</div>
                <div class="logo-text">Business Setup <span>Bahrain</span></div>
            <?php endif; ?>
        </a>

        <nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e('Primary Navigation', 'bsb'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'active' : ''; ?>">Home</a>
            <div class="nav-dropdown">
                <a href="<?php echo esc_url(home_url('/about/')); ?>">About <?php echo bsb_icon('chevron-down'); ?></a>
                <div class="nav-dropdown-menu">
                    <a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a>
                    <a href="<?php echo esc_url(home_url('/why-choose-us/')); ?>">Why Choose Us</a>
                    <a href="<?php echo esc_url(home_url('/our-process/')); ?>">Our Process</a>
                    <a href="<?php echo esc_url(home_url('/our-team/')); ?>">Our Team</a>
                </div>
            </div>
            <div class="nav-dropdown">
                <a href="<?php echo esc_url(home_url('/services/')); ?>">Services <?php echo bsb_icon('chevron-down'); ?></a>
                <div class="nav-dropdown-menu">
                    <a href="<?php echo esc_url(home_url('/services/company-formation/')); ?>">Company Formation</a>
                    <a href="<?php echo esc_url(home_url('/services/commercial-registration/')); ?>">Commercial Registration</a>
                    <a href="<?php echo esc_url(home_url('/services/visa-processing/')); ?>">Visa &amp; Immigration</a>
                    <a href="<?php echo esc_url(home_url('/services/pro-services/')); ?>">PRO Services</a>
                    <a href="<?php echo esc_url(home_url('/services/corporate-banking/')); ?>">Corporate Banking</a>
                    <a href="<?php echo esc_url(home_url('/services/free-zone-setup/')); ?>">Free Zone Setup</a>
                </div>
            </div>
            <a href="<?php echo esc_url(home_url('/industries/')); ?>">Industries</a>
            <a href="<?php echo esc_url(home_url('/pricing/')); ?>">Pricing</a>
            <a href="<?php echo esc_url(home_url('/resources/')); ?>">Resources</a>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
        </nav>

        <div class="header-cta">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="nav-cta">Get Started <?php echo bsb_icon('arrow-right'); ?></a>
        </div>

        <button class="mobile-toggle" id="mobile-toggle" aria-label="<?php esc_attr_e('Toggle menu', 'bsb'); ?>" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<main id="main" role="main">
