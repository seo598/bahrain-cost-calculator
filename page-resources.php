<?php
/**
 * Template Name: Resources Hub
 * Recommended page slug: resources
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Resources</h1>
        <p>Guides, answers, and tools to help you understand and navigate business setup in the Kingdom of Bahrain.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Explore</span>
            <h2>Everything You Need to Get Informed</h2>
            <p>Browse our knowledge base, read the latest insights, or get in touch for tailored advice.</p>
        </div>
        <div class="services-grid stagger-children">
            <?php
            $resources = [
                ['document', 'Blog & Insights', 'Latest articles on company formation, licensing, visas, and doing business in Bahrain.', home_url('/blog/')],
                ['briefcase', 'Guides & Downloads', 'In-depth setup guides and checklists you can download and follow step by step.', home_url('/blog/')],
                ['scale', 'FAQ Hub', 'Clear answers to the most common questions on entities, tax, visas, and compliance.', home_url('/faq/')],
                ['banknote', 'Pricing & Packages', 'Transparent setup packages and add-on services with itemised, no-surprise pricing.', home_url('/pricing/')],
                ['globe', 'Free Zones', 'Compare Bahrain\'s free zones and find the right one for your industry and customs needs.', home_url('/free-zones/')],
                ['users', 'Talk to an Expert', 'Book a free consultation with a specialist for advice tailored to your business.', home_url('/contact/')],
            ];
            foreach ($resources as $r) : ?>
                <a href="<?php echo esc_url($r[3]); ?>" class="service-card fade-up" style="display:block;">
                    <div class="service-icon"><?php echo bsb_icon($r[0]); ?></div>
                    <h3><?php echo esc_html($r[1]); ?></h3>
                    <p><?php echo esc_html($r[2]); ?></p>
                    <span class="bento-link" style="margin-top:14px; display:inline-flex;">Open <?php echo bsb_icon('arrow-right'); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Latest blog posts -->
<?php
$latest = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true]);
if ($latest->have_posts()) : ?>
<section class="section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">From the Blog</span>
            <h2>Latest Insights</h2>
            <p>Fresh articles and updates from our team of business setup specialists.</p>
        </div>
        <div class="services-grid stagger-children">
            <?php while ($latest->have_posts()) : $latest->the_post(); ?>
                <article class="service-card fade-up" style="padding:0; overflow:hidden;">
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>" class="blog-card-image"><?php the_post_thumbnail('blog-card'); ?></a>
                    <?php endif; ?>
                    <div class="blog-card-content" style="padding:24px;">
                        <div class="blog-card-meta"><?php echo esc_html(get_the_date()); ?></div>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                        <a href="<?php the_permalink(); ?>" class="bento-link" style="margin-top:12px; display:inline-flex;">Read more <?php echo bsb_icon('arrow-right'); ?></a>
                    </div>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_footer();
