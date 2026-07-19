<?php
/**
 * Template Name: Industries Overview
 * Recommended page slug: industries
 */
get_header();

$industries = [
    ['icon' => 'globe', 'title' => 'Trading & Distribution', 'slug' => 'trading-distribution', 'desc' => 'Import, export, wholesale, and distribution licences with customs and logistics support for GCC trade.'],
    ['icon' => 'rocket', 'title' => 'Technology & IT', 'slug' => 'technology-it', 'desc' => 'Software, SaaS, IT services, and digital startups — fast setup with the right activity codes and visas.'],
    ['icon' => 'shield', 'title' => 'Healthcare & Medical', 'slug' => 'healthcare-medical', 'desc' => 'Clinics, pharmacies, and medical services licensed with NHRA approvals handled end-to-end.'],
    ['icon' => 'building', 'title' => 'Real Estate & Construction', 'slug' => 'real-estate-construction', 'desc' => 'Contracting, real estate brokerage, and property development companies with the correct classifications.'],
    ['icon' => 'star', 'title' => 'Hospitality & Tourism', 'slug' => 'hospitality-tourism', 'desc' => 'Restaurants, cafés, hotels, and travel businesses licensed with tourism and municipality approvals.'],
    ['icon' => 'banknote', 'title' => 'Retail & E-commerce', 'slug' => 'retail-ecommerce', 'desc' => 'Physical retail and online stores set up with payment gateways and e-commerce activity codes.'],
];
?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Industries We Serve</h1>
        <p>Tailored company formation and licensing for your sector. We know the activity codes, regulators, and approvals that matter for your industry in Bahrain.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">By Industry</span>
            <h2>Sector-Specific Business Setup</h2>
            <p>Every industry has its own licensing path. Select your sector to see how we help you launch and stay compliant.</p>
        </div>

        <div class="services-grid stagger-children">
            <?php foreach ($industries as $ind) : ?>
                <a href="<?php echo esc_url(home_url('/industries/' . $ind['slug'] . '/')); ?>" class="service-card fade-up" style="display:block;">
                    <div class="service-icon"><?php echo bsb_icon($ind['icon']); ?></div>
                    <h3><?php echo esc_html($ind['title']); ?></h3>
                    <p><?php echo esc_html($ind['desc']); ?></p>
                    <span class="bento-link" style="margin-top:14px; display:inline-flex;">Learn more <?php echo bsb_icon('arrow-right'); ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:48px;">
            <p style="color:var(--text-secondary); font-size:16px; margin-bottom:20px;">Don't see your industry? We set up companies across every permitted sector in Bahrain.</p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary btn-lg">Talk to an Expert <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span></a>
        </div>
    </div>
</section>

<?php get_footer();
