<?php
/**
 * Reusable Service Detail layout.
 *
 * Expects a $service array in scope (set by the page-{slug}.php template
 * before this part is included). Renders: intro split, offerings grid,
 * process steps, benefits, and a service-specific FAQ with schema.
 *
 * @var array $service
 */
if (!isset($service) || !is_array($service)) {
    return;
}

$accents = ['violet', 'cyan', 'rose', 'amber', 'emerald'];
?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1><?php echo esc_html($service['title']); ?></h1>
        <?php if (!empty($service['subtitle'])) : ?>
            <p><?php echo esc_html($service['subtitle']); ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- Intro / Value proposition -->
<section class="section-padding">
    <div class="container">
        <div class="why-grid" data-reveal="up">
            <div class="why-content">
                <span class="section-label"><?php echo esc_html($service['intro_label'] ?? 'Overview'); ?></span>
                <h2><?php echo esc_html($service['intro_heading']); ?></h2>
                <?php foreach (($service['intro_paragraphs'] ?? []) as $p) : ?>
                    <p style="color:var(--text-secondary); font-size:16px; line-height:1.8; margin-bottom:18px;"><?php echo esc_html($p); ?></p>
                <?php endforeach; ?>

                <?php if (!empty($service['checklist'])) : ?>
                    <div class="entity-features" style="margin-top:24px;">
                        <?php foreach ($service['checklist'] as $item) : ?>
                            <div class="entity-feature"><?php echo bsb_icon('check'); ?><span><?php echo esc_html($item); ?></span></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div style="margin-top:28px;">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary">
                        Get a Free Consultation
                        <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span>
                    </a>
                </div>
            </div>

            <div>
                <div style="background:linear-gradient(135deg,var(--dark) 0%,var(--dark-surface) 100%); border-radius:var(--radius-xl); padding:40px; box-shadow:var(--shadow-xl); position:relative; overflow:hidden;">
                    <div style="width:56px; height:56px; border-radius:var(--radius-md); background:rgba(124,58,237,0.18); color:var(--violet-light); display:flex; align-items:center; justify-content:center; margin-bottom:20px;">
                        <span style="width:28px;height:28px;display:block;"><?php echo bsb_icon($service['icon'] ?? 'briefcase'); ?></span>
                    </div>
                    <h3 style="color:#fff; font-size:1.25rem; margin-bottom:8px;"><?php echo esc_html($service['panel']['heading'] ?? $service['title']); ?></h3>
                    <?php if (!empty($service['panel']['text'])) : ?>
                        <p style="color:rgba(255,255,255,0.65); font-size:14px; line-height:1.7; margin-bottom:24px;"><?php echo esc_html($service['panel']['text']); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($service['panel']['highlights'])) : ?>
                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <?php foreach ($service['panel']['highlights'] as $h) : ?>
                                <div style="display:flex; align-items:center; justify-content:space-between; padding:14px 16px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); border-radius:var(--radius-md);">
                                    <span style="color:rgba(255,255,255,0.7); font-size:14px;"><?php echo esc_html($h[0]); ?></span>
                                    <span style="color:#fff; font-weight:700; font-family:var(--font-mono); font-size:15px;"><?php echo esc_html($h[1]); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Offerings / What we handle -->
<?php if (!empty($service['offerings'])) : ?>
<section class="section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label"><?php echo esc_html($service['offerings_label'] ?? 'What We Handle'); ?></span>
            <h2><?php echo esc_html($service['offerings_heading'] ?? 'Everything Included in This Service'); ?></h2>
            <?php if (!empty($service['offerings_intro'])) : ?>
                <p><?php echo esc_html($service['offerings_intro']); ?></p>
            <?php endif; ?>
        </div>
        <div class="services-grid stagger-children">
            <?php foreach ($service['offerings'] as $o) : ?>
                <div class="service-card fade-up">
                    <div class="service-icon"><?php echo bsb_icon($o['icon'] ?? 'check'); ?></div>
                    <h3><?php echo esc_html($o['title']); ?></h3>
                    <p><?php echo esc_html($o['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Process -->
<?php if (!empty($service['process'])) : ?>
<section class="process-section section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">How It Works</span>
            <h2><?php echo esc_html($service['process_heading'] ?? 'A Simple, Transparent Process'); ?></h2>
            <p><?php echo esc_html($service['process_intro'] ?? 'We manage every step so you can focus on your business.'); ?></p>
        </div>
        <div class="process-timeline" id="processTimeline">
            <div class="process-line"><div class="process-line-fill" id="processLineFill"></div></div>
            <?php foreach ($service['process'] as $i => $step) : ?>
                <div class="process-step" data-reveal="up">
                    <div class="process-dot"><div class="process-dot-inner"></div></div>
                    <div class="process-step-number"><?php printf('STEP %02d', $i + 1); ?></div>
                    <h3><?php echo esc_html($step['title']); ?></h3>
                    <p><?php echo esc_html($step['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Benefits -->
<?php if (!empty($service['benefits'])) : ?>
<section class="section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label"><?php echo esc_html($service['benefits_label'] ?? 'Why Choose Us'); ?></span>
            <h2><?php echo esc_html($service['benefits_heading'] ?? 'Why Clients Trust Business Setup Bahrain'); ?></h2>
        </div>
        <div class="values-grid stagger-children">
            <?php foreach ($service['benefits'] as $b) : ?>
                <div class="value-card fade-up">
                    <div class="value-icon"><?php echo bsb_icon($b['icon'] ?? 'shield'); ?></div>
                    <h3><?php echo esc_html($b['title']); ?></h3>
                    <p><?php echo esc_html($b['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ -->
<?php if (!empty($service['faqs'])) : ?>
<section class="faq-section section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">FAQ</span>
            <h2>Frequently Asked Questions</h2>
            <p>Common questions about <?php echo esc_html(strtolower($service['breadcrumb'] ?? $service['title'])); ?> in Bahrain.</p>
        </div>
        <div class="faq-grid" data-stagger>
            <?php foreach ($service['faqs'] as $faq) : ?>
                <div class="faq-item" data-reveal="up">
                    <button class="faq-question" aria-expanded="false"><?php echo esc_html($faq[0]); ?><?php echo bsb_icon('chevron-down'); ?></button>
                    <div class="faq-answer"><div class="faq-answer-inner"><?php echo esc_html($faq[1]); ?></div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
$faq_schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($service['faqs'] as $faq) {
    $faq_schema['mainEntity'][] = [
        '@type' => 'Question',
        'name' => $faq[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
    ];
}
printf('<script type="application/ld+json">%s</script>', wp_json_encode($faq_schema, JSON_UNESCAPED_SLASHES));
endif;
