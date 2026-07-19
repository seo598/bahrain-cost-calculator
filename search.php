<?php
/**
 * Search Results Template
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Search Results for: "<?php echo esc_html(get_search_query()); ?>"</h1>
        <p><?php global $wp_query; printf('%d result(s) found', $wp_query->found_posts); ?></p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="blog-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="blog-card fade-up">
                        <div class="blog-card-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('blog-card'); ?></a>
                            <?php else : ?>
                                <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--primary),#14366B);"></div>
                            <?php endif; ?>
                        </div>
                        <div class="blog-card-content">
                            <div class="blog-card-meta"><span><?php echo get_the_date(); ?></span></div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <div style="text-align:center; padding:60px 0;">
                <h2>No results found</h2>
                <p style="color:var(--text-light); margin-bottom:24px;">Try searching with different keywords.</p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer();
