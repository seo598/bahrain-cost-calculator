<?php
/**
 * Template Name: Why Choose Us
 * Recommended page slug: why-choose-us (top-level page; grouped under the About menu)
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Why Choose Business Setup Bahrain</h1>
        <p>Hundreds of businesses trust us to establish their presence in the Kingdom. Here is what sets us apart from the rest.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Our Advantages</span>
            <h2>More Than Paperwork — A True Partner</h2>
            <p>We combine deep local knowledge with a client-first approach to make your setup fast, compliant, and stress-free.</p>
        </div>
        <div class="values-grid stagger-children">
            <?php
            $reasons = [
                ['shield', 'Transparent Pricing', 'Clear, itemised quotes with professional fees and government charges separated. No hidden costs, ever.'],
                ['rocket', 'Speed & Efficiency', 'Deep government relationships and a digital-first approach mean your CR is approved faster than benchmarks.'],
                ['users', 'Dedicated Account Manager', 'One named point of contact who knows your file and is reachable by phone, email, and WhatsApp.'],
                ['scale', 'Compliance First', 'We track every regulatory change so your business is compliant from day one and stays that way.'],
                ['globe', 'Global Experience', 'We have served clients from 40+ nationalities and understand the challenges international founders face.'],
                ['briefcase', 'End-to-End Service', 'From the first consultation to ongoing renewals, every step of your journey is handled under one roof.'],
            ];
            foreach ($reasons as $r) : ?>
                <div class="value-card fade-up">
                    <div class="value-icon"><?php echo bsb_icon($r[0]); ?></div>
                    <h3><?php echo esc_html($r[1]); ?></h3>
                    <p><?php echo esc_html($r[2]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats band -->
<section class="why-section section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="why-stats" data-stagger>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number violet">2,500+</div>
                <div class="why-stat-label">Companies Formed</div>
            </div>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number cyan">98%</div>
                <div class="why-stat-label">Success Rate</div>
            </div>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number rose">9+</div>
                <div class="why-stat-label">Years Experience</div>
            </div>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number amber">40+</div>
                <div class="why-stat-label">Nationalities Served</div>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
