<?php
/**
 * Template Name: About Page
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>About Business Setup Bahrain</h1>
        <p>Your trusted partner for company formation and corporate services in the Kingdom of Bahrain since 2015.</p>
    </div>
</section>

<!-- About Intro -->
<section class="section-padding">
    <div class="container">
        <div class="about-grid">
            <div>
                <span class="section-label">Who We Are</span>
                <h2>Helping Entrepreneurs Build Businesses in Bahrain</h2>
                <p>Business Setup Bahrain is a leading corporate services provider specializing in company formation, commercial registration, and regulatory compliance in the Kingdom of Bahrain.</p>
                <p>Founded with a mission to simplify the business setup process, we have helped over 2,500 entrepreneurs, startups, and multinational corporations successfully establish their presence in Bahrain. Our team of business consultants, legal experts, and PRO specialists brings decades of combined experience in Bahraini commercial law and government relations.</p>
                <p>We understand that every business is unique. That's why we don't offer one-size-fits-all packages — instead, we provide tailored solutions that match your specific business model, budget, and growth objectives.</p>

                <div style="display:flex; gap:32px; margin-top:32px;">
                    <div>
                        <div class="why-stat-number" style="font-size:2rem;">2,500+</div>
                        <div class="why-stat-label">Businesses Formed</div>
                    </div>
                    <div>
                        <div class="why-stat-number" style="font-size:2rem;">9+</div>
                        <div class="why-stat-label">Years Experience</div>
                    </div>
                    <div>
                        <div class="why-stat-number" style="font-size:2rem;">40+</div>
                        <div class="why-stat-label">Nationalities Served</div>
                    </div>
                </div>
            </div>
            <div class="about-image" style="background: linear-gradient(135deg, #0A1F3F 0%, #14366B 100%); display:flex; align-items:center; justify-content:center;">
                <div style="text-align:center; color:rgba(255,255,255,0.6); padding:40px;">
                    <div style="font-size:4rem; margin-bottom:16px;"><?php echo bsb_icon('building'); ?></div>
                    <p style="font-size:14px;">Upload your team or office photo here via the WordPress Media Library</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="section-padding" style="background: var(--bg-light);">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Our Values</span>
            <h2>What Sets Us Apart</h2>
            <p>We've built our reputation on delivering exceptional service that goes beyond simple paperwork.</p>
        </div>

        <div class="values-grid stagger-children">
            <div class="value-card fade-up">
                <div class="value-icon"><?php echo bsb_icon('shield'); ?></div>
                <h4>Transparency</h4>
                <p>Clear pricing, realistic timelines, and honest advice. No hidden fees, no surprises. You know exactly what to expect at every stage.</p>
            </div>
            <div class="value-card fade-up">
                <div class="value-icon"><?php echo bsb_icon('rocket'); ?></div>
                <h4>Speed & Efficiency</h4>
                <p>Leveraging our deep government relationships and digital-first approach, we deliver results faster than industry benchmarks.</p>
            </div>
            <div class="value-card fade-up">
                <div class="value-icon"><?php echo bsb_icon('users'); ?></div>
                <h4>Dedicated Support</h4>
                <p>Every client gets a dedicated account manager who is available via phone, email, and WhatsApp throughout the entire process.</p>
            </div>
            <div class="value-card fade-up">
                <div class="value-icon"><?php echo bsb_icon('scale'); ?></div>
                <h4>Compliance First</h4>
                <p>We stay current with every regulatory change so your business remains fully compliant with Bahraini law from day one.</p>
            </div>
            <div class="value-card fade-up">
                <div class="value-icon"><?php echo bsb_icon('globe'); ?></div>
                <h4>Global Perspective</h4>
                <p>Having served clients from 40+ nationalities, we understand the unique challenges international entrepreneurs face.</p>
            </div>
            <div class="value-card fade-up">
                <div class="value-icon"><?php echo bsb_icon('briefcase'); ?></div>
                <h4>End-to-End Service</h4>
                <p>From initial consultation to ongoing compliance, we're with you through every phase of your business journey in Bahrain.</p>
            </div>
        </div>
    </div>
</section>

<!-- Government Partners -->
<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Our Network</span>
            <h2>Working with Bahrain's Key Institutions</h2>
            <p>We maintain strong working relationships with all major government bodies and regulatory authorities.</p>
        </div>

        <div class="services-grid stagger-children">
            <div class="service-card fade-up" style="text-align:center;">
                <h3>MOICT</h3>
                <p>Ministry of Industry & Commerce — oversees commercial registration and licensing policy in Bahrain.</p>
            </div>
            <div class="service-card fade-up" style="text-align:center;">
                <h3>Sijilat</h3>
                <p>The national online portal for commercial registration — all CR applications processed here.</p>
            </div>
            <div class="service-card fade-up" style="text-align:center;">
                <h3>LMRA</h3>
                <p>Labour Market Regulatory Authority — manages work permits and the Flexi Permit system.</p>
            </div>
            <div class="service-card fade-up" style="text-align:center;">
                <h3>Tamkeen</h3>
                <p>Labour fund providing enterprise support, wage subsidies, training grants, and startup funding.</p>
            </div>
            <div class="service-card fade-up" style="text-align:center;">
                <h3>Bahrain EDB</h3>
                <p>Economic Development Board — investment promotion and foreign investor facilitation.</p>
            </div>
            <div class="service-card fade-up" style="text-align:center;">
                <h3>CBB</h3>
                <p>Central Bank of Bahrain — regulates financial services, fintech, and crypto-asset licensing.</p>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
