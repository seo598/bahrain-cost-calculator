<?php
/**
 * 404 Error Page
 */
get_header(); ?>

<section class="error-404">
    <div class="container">
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>The page you're looking for doesn't exist or has been moved. Let us help you find what you need.</p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                Back to Home
                <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span>
            </a>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-outline">
                Contact Us
            </a>
        </div>
    </div>
</section>

<?php get_footer();
