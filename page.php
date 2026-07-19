<?php
/**
 * Default Page Template
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1><?php the_title(); ?></h1>
    </div>
</section>

<article class="single-post">
    <div class="entry-content">
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</article>

<?php get_footer();
