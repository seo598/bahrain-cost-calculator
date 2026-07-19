<?php
/**
 * Main Index Template — Blog listing
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Blog &amp; Guides</h1>
        <p>Expert insights on business setup, regulations, and market opportunities in Bahrain.</p>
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
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('blog-card'); ?>
                                </a>
                            <?php else : ?>
                                <div style="width:100%; height:100%; background:linear-gradient(135deg, var(--primary), #14366B); display:flex; align-items:center; justify-content:center;">
                                    <div style="color:var(--secondary); opacity:0.3; width:48px; height:48px;"><?php echo bsb_icon('document'); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="blog-card-content">
                            <div class="blog-card-meta">
                                <span><?php echo get_the_date(); ?></span>
                                <?php
                                $cats = get_the_category();
                                if ($cats) : ?>
                                    <span><?php echo esc_html($cats[0]->name); ?></span>
                                <?php endif; ?>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div style="text-align:center; margin-top:48px;">
                <?php
                the_posts_pagination([
                    'mid_size'  => 2,
                    'prev_text' => '&laquo; Previous',
                    'next_text' => 'Next &raquo;',
                ]);
                ?>
            </div>

        <?php else : ?>
            <div style="text-align:center; padding:60px 0;">
                <h2>No posts yet</h2>
                <p style="color:var(--text-light);">Check back soon for expert guides on business setup in Bahrain.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer();
