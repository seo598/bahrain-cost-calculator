<?php
/**
 * Single Post Template
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1><?php the_title(); ?></h1>
        <p style="font-size:14px; margin-top:12px;">
            <?php echo get_the_date(); ?> &middot; <?php echo esc_html(get_the_author()); ?>
            <?php
            $cats = get_the_category();
            if ($cats) : ?>
                &middot; <?php echo esc_html($cats[0]->name); ?>
            <?php endif; ?>
        </p>
    </div>
</section>

<article class="single-post">
    <?php if (has_post_thumbnail()) : ?>
        <div style="margin-bottom:40px; border-radius:var(--radius-lg); overflow:hidden;">
            <?php the_post_thumbnail('full'); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content">
        <?php the_content(); ?>
    </div>

    <?php
    $tags = get_the_tags();
    if ($tags) : ?>
        <div style="margin-top:40px; padding-top:24px; border-top:1px solid var(--border);">
            <strong style="font-size:14px; color:var(--primary);">Tags: </strong>
            <?php foreach ($tags as $tag) : ?>
                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" style="display:inline-block; background:var(--bg-light); padding:4px 12px; border-radius:20px; font-size:13px; color:var(--text-light); margin:4px 4px 4px 0; border:1px solid var(--border);">
                    <?php echo esc_html($tag->name); ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Author Box -->
    <div style="margin-top:40px; padding:32px; background:var(--bg-light); border-radius:var(--radius-lg); border:1px solid var(--border);">
        <div style="display:flex; gap:20px; align-items:center;">
            <?php echo get_avatar(get_the_author_meta('ID'), 64, '', '', ['style' => 'border-radius:50%;']); ?>
            <div>
                <h4 style="font-size:16px; margin-bottom:4px;"><?php echo esc_html(get_the_author()); ?></h4>
                <p style="font-size:14px; color:var(--text-light); margin-bottom:0;">
                    <?php echo esc_html(get_the_author_meta('description') ?: 'Business setup expert at Business Setup Bahrain.'); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Related Posts -->
    <?php
    $related = new WP_Query([
        'posts_per_page' => 3,
        'post__not_in'   => [get_the_ID()],
        'orderby'        => 'rand',
    ]);

    if ($related->have_posts()) : ?>
        <div style="margin-top:60px;">
            <h3 style="margin-bottom:24px;">Related Articles</h3>
            <div class="blog-grid">
                <?php while ($related->have_posts()) : $related->the_post(); ?>
                    <article class="blog-card">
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
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
    <?php endif; ?>
</article>

<?php get_footer();
