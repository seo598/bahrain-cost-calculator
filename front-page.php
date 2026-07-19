<?php
/**
 * Front Page Template — Business Setup Bahrain
 * Homepage sections: Hero, Trust Bar, Services (Bento), Why Bahrain,
 * Process Timeline, Entity Comparison, Testimonials, FAQ.
 * The CTA + Footer are output via footer.php.
 */
get_header();
?>

<!-- HERO -->
<section class="hero" id="hero" aria-labelledby="hero-heading">
    <div class="hero-mesh" aria-hidden="true">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        <div class="hero-grid-bg"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-left">
                <div class="hero-badge" data-reveal="up">
                    <span class="hero-badge-dot"><?php echo bsb_icon('check'); ?></span>
                    Trusted by 2,500+ businesses
                </div>
                <h1 id="hero-heading" data-reveal="up">Launch Your <span class="gradient-text">Business in Bahrain</span> with Confidence</h1>
                <p class="hero-desc" data-reveal="up">From company formation to visa processing, we handle every step. 0% income tax. 100% foreign ownership. Your gateway to the GCC's fastest-growing economy.</p>
                <div class="hero-buttons" data-reveal="up">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary btn-lg">Free Consultation <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span></a>
                    <a href="#services" class="btn btn-outline btn-lg">Explore Services</a>
                </div>
                <div class="hero-stats" data-reveal="up">
                    <div class="hero-stat">
                        <div class="hero-stat-value" data-counter="2500">2,500<span class="accent">+</span></div>
                        <div class="hero-stat-label">Companies Formed</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">98<span class="accent">%</span></div>
                        <div class="hero-stat-label">Success Rate</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">1-3 <span class="accent">Days</span></div>
                        <div class="hero-stat-label">Registration</div>
                    </div>
                </div>
            </div>
            <div class="hero-right" aria-hidden="true">
                <div class="float-card float-card-1" data-reveal="left">
                    <div class="float-card-header">
                        <div class="float-card-icon violet"><?php echo bsb_icon('building'); ?></div>
                        <div><div class="float-card-title">Company Formation</div><div class="float-card-subtitle">Active applications</div></div>
                    </div>
                    <div class="float-card-metric">247 <span class="up">&uarr; 12%</span></div>
                    <div class="float-card-bar"><div class="float-card-bar-fill w75"></div></div>
                </div>
                <div class="float-card float-card-2" data-reveal="left">
                    <div class="float-card-header">
                        <div class="float-card-icon cyan"><?php echo bsb_icon('shield'); ?></div>
                        <div><div class="float-card-title">Approval Rate</div><div class="float-card-subtitle">This quarter</div></div>
                    </div>
                    <div class="float-card-metric">98.2<span style="font-size:20px">%</span></div>
                    <div class="float-card-bar"><div class="float-card-bar-fill w90"></div></div>
                </div>
                <div class="float-card float-card-3" data-reveal="left">
                    <div class="float-card-header">
                        <div class="float-card-icon rose"><?php echo bsb_icon('clock'); ?></div>
                        <div><div class="float-card-title">Avg. Setup Time</div></div>
                    </div>
                    <div class="float-card-list">
                        <div class="float-card-list-item"><span>CR Approval</span><span>1-3 days</span></div>
                        <div class="float-card-list-item"><span>Bank Account</span><span>5-7 days</span></div>
                        <div class="float-card-list-item"><span>Full Setup</span><span class="float-card-check"><?php echo bsb_icon('check'); ?> 2-4 weeks</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST BAR -->
<section class="trust-bar" aria-label="Government Authorities">
    <div class="trust-bar-inner">
        <?php
        $trust_items = [
            '🏛️' => 'MOICT Bahrain', '📋' => 'Sijilat Portal', '👥' => 'LMRA', '🚀' => 'Tamkeen',
            '🌐' => 'EDB Bahrain', '🏦' => 'CBB', '⚖️' => 'Bahrain Chamber', '🏭' => 'BIIP Free Zone',
        ];
        // Duplicate the set for a seamless marquee loop.
        for ($i = 0; $i < 2; $i++) :
            foreach ($trust_items as $emoji => $label) : ?>
                <div class="trust-item"><div class="trust-item-icon"><?php echo $emoji; ?></div><?php echo esc_html($label); ?></div>
            <?php endforeach;
        endfor; ?>
    </div>
</section>

<!-- SERVICES (BENTO) -->
<section class="services-section section-padding" id="services" aria-labelledby="services-heading">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">What We Do</span>
            <h2 id="services-heading">End-to-End Business Setup Solutions</h2>
            <p>Everything you need to establish, operate, and grow your business in the Kingdom of Bahrain — handled by experts.</p>
        </div>
        <div class="bento-grid" data-stagger>
            <div class="bento-card featured">
                <div class="bento-icon violet"><?php echo bsb_icon('building'); ?></div>
                <div class="bento-title">Company Formation &amp; Structuring</div>
                <div class="bento-desc">Complete end-to-end company formation: WLL, SPC, BSC, holding companies, and branch offices. We handle entity selection, memorandum of association drafting, Sijilat registration, and commercial registration — typically approved in 1-3 business days.</div>
                <div class="bento-tags"><span class="bento-tag">WLL</span><span class="bento-tag">SPC</span><span class="bento-tag">BSC</span><span class="bento-tag">Branch</span><span class="bento-tag">Holding Co.</span></div>
            </div>
            <div class="bento-card">
                <div class="bento-icon cyan"><?php echo bsb_icon('document'); ?></div>
                <div class="bento-title">Commercial Registration</div>
                <div class="bento-desc">CR applications, amendments, renewals, and activity additions via Sijilat. Expert guidance on selecting the right commercial activities for your license.</div>
                <a href="<?php echo esc_url(home_url('/services/commercial-registration/')); ?>" class="bento-link">Learn more <?php echo bsb_icon('arrow-right'); ?></a>
            </div>
            <div class="bento-card">
                <div class="bento-icon rose"><?php echo bsb_icon('users'); ?></div>
                <div class="bento-title">Visa &amp; Immigration</div>
                <div class="bento-desc">Work permits, residence visas, dependant visas, visit visas, and Golden Residency applications through LMRA and NPRA.</div>
                <a href="<?php echo esc_url(home_url('/services/visa-processing/')); ?>" class="bento-link">Learn more <?php echo bsb_icon('arrow-right'); ?></a>
            </div>
            <div class="bento-card">
                <div class="bento-icon amber"><?php echo bsb_icon('briefcase'); ?></div>
                <div class="bento-title">PRO Services</div>
                <div class="bento-desc">Government liaison, document clearing, attestation, and ministry approvals handled entirely on your behalf.</div>
                <a href="<?php echo esc_url(home_url('/services/pro-services/')); ?>" class="bento-link">Learn more <?php echo bsb_icon('arrow-right'); ?></a>
            </div>
            <div class="bento-card">
                <div class="bento-icon emerald"><?php echo bsb_icon('banknote'); ?></div>
                <div class="bento-title">Corporate Banking</div>
                <div class="bento-desc">Bank account opening with leading Bahraini and international banks. Full documentation support and introductions.</div>
                <a href="<?php echo esc_url(home_url('/services/corporate-banking/')); ?>" class="bento-link">Learn more <?php echo bsb_icon('arrow-right'); ?></a>
            </div>
            <div class="bento-card">
                <div class="bento-icon violet"><?php echo bsb_icon('globe'); ?></div>
                <div class="bento-title">Free Zone Setup</div>
                <div class="bento-desc">Company registration in BIIP, Bahrain Logistics Zone, and FinTech Bay with 0% customs duty and streamlined licensing.</div>
                <a href="<?php echo esc_url(home_url('/free-zones/')); ?>" class="bento-link">Learn more <?php echo bsb_icon('arrow-right'); ?></a>
            </div>
        </div>
    </div>
</section>

<!-- WHY BAHRAIN -->
<section class="why-section section-padding" id="why-bahrain" aria-labelledby="why-heading">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Why Bahrain</span>
            <h2 id="why-heading">The GCC's Most Business-Friendly Destination</h2>
            <p>Strategic location, zero income tax, and a regulatory environment built for foreign investors.</p>
        </div>
        <div class="why-grid" data-stagger>
            <div class="why-card" data-reveal="up">
                <div class="why-card-icon violet">💰</div>
                <h3>0% Income Tax</h3>
                <p>No personal or corporate income tax. No capital gains tax. Only 10% VAT applies to goods and services.</p>
            </div>
            <div class="why-card" data-reveal="up">
                <div class="why-card-icon cyan">🌍</div>
                <h3>100% Foreign Ownership</h3>
                <p>Full company ownership without a local sponsor across most business sectors since 2022 reforms.</p>
            </div>
            <div class="why-card" data-reveal="up">
                <div class="why-card-icon rose">⚡</div>
                <h3>Fast Registration</h3>
                <p>Sijilat digital portal enables commercial registration in 1-3 business days. Among the fastest globally.</p>
            </div>
            <div class="why-card" data-reveal="up">
                <div class="why-card-icon amber">🌐</div>
                <h3>GCC Gateway</h3>
                <p>Strategic location connecting Gulf markets. Free trade agreements, 30+ bilateral investment treaties.</p>
            </div>
        </div>
        <div class="why-stats" data-stagger>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number violet" data-counter="2500">0+</div>
                <div class="why-stat-label">Companies Formed</div>
            </div>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number cyan">0%</div>
                <div class="why-stat-label">Income Tax Rate</div>
            </div>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number rose">1-3</div>
                <div class="why-stat-label">Days to Register</div>
            </div>
            <div class="why-stat" data-reveal="scale">
                <div class="why-stat-number amber" data-counter="320">0+</div>
                <div class="why-stat-label">Client Reviews</div>
            </div>
        </div>
    </div>
</section>

<!-- PROCESS -->
<section class="process-section section-padding" id="process" aria-labelledby="process-heading">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">How It Works</span>
            <h2 id="process-heading">Your Business Setup in 4 Simple Steps</h2>
            <p>We've streamlined the entire process so you can focus on what matters — building your business.</p>
        </div>
        <div class="process-timeline" id="processTimeline">
            <div class="process-line"><div class="process-line-fill" id="processLineFill"></div></div>
            <div class="process-step" data-reveal="up">
                <div class="process-dot"><div class="process-dot-inner"></div></div>
                <div class="process-step-number">STEP 01</div>
                <h3>Free Consultation</h3>
                <p>We analyze your business goals, recommend the right entity structure (WLL, SPC, or Branch), and provide a transparent cost breakdown with no hidden fees.</p>
            </div>
            <div class="process-step" data-reveal="up">
                <div class="process-dot"><div class="process-dot-inner"></div></div>
                <div class="process-step-number">STEP 02</div>
                <h3>Document Preparation</h3>
                <p>Our team prepares all required documents: Memorandum of Association, board resolutions, notarized POAs, and attestations. We handle the paperwork, you just sign.</p>
            </div>
            <div class="process-step" data-reveal="up">
                <div class="process-dot"><div class="process-dot-inner"></div></div>
                <div class="process-step-number">STEP 03</div>
                <h3>Registration &amp; Licensing</h3>
                <p>We submit your application through Sijilat for CR approval (1-3 days), obtain your commercial license, and register with LMRA for employment permits.</p>
            </div>
            <div class="process-step" data-reveal="up">
                <div class="process-dot"><div class="process-dot-inner"></div></div>
                <div class="process-step-number">STEP 04</div>
                <h3>Operational Launch</h3>
                <p>Bank account opening, visa processing, office setup, and Tamkeen registration. You're fully operational within 2-4 weeks, ready to do business in Bahrain.</p>
            </div>
        </div>
    </div>
</section>

<!-- ENTITY COMPARISON -->
<section class="entity-section section-padding" id="entities" aria-labelledby="entity-heading">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Entity Types</span>
            <h2 id="entity-heading">Choose the Right Structure for Your Business</h2>
            <p>Each entity type has distinct advantages. We'll help you pick the one that fits your goals, budget, and growth plans.</p>
        </div>
        <div class="entity-grid" data-stagger>
            <div class="entity-card" data-reveal="up">
                <div class="entity-card-name">SPC</div>
                <div class="entity-card-desc">Single Person Company — ideal for solo founders</div>
                <div class="entity-card-features">
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Single shareholder only</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> 100% foreign ownership</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> No minimum capital</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Limited liability protection</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Fastest setup process</div>
                </div>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="entity-btn">Get Started</a>
            </div>
            <div class="entity-card popular" data-reveal="up">
                <div class="entity-card-name">WLL</div>
                <div class="entity-card-desc">With Limited Liability — most popular for SMEs</div>
                <div class="entity-card-features">
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Minimum 2 shareholders</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> 100% foreign ownership</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> No minimum capital since 2018</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Can sponsor employee visas</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Tamkeen support eligible</div>
                </div>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="entity-btn">Get Started</a>
            </div>
            <div class="entity-card" data-reveal="up">
                <div class="entity-card-name">Branch Office</div>
                <div class="entity-card-desc">Extension of a foreign parent company</div>
                <div class="entity-card-features">
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> No separate legal entity</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> 100% parent company owned</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Profit repatriation allowed</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Ideal for market testing</div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?> Can bid on contracts</div>
                </div>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="entity-btn">Get Started</a>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section section-padding" aria-labelledby="testimonials-heading">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Client Stories</span>
            <h2 id="testimonials-heading">What Our Clients Say</h2>
            <p>Hear from business owners who successfully launched their companies in Bahrain with our help.</p>
        </div>
    </div>
    <div class="testimonials-track" data-reveal="up">
        <?php
        $testimonials = [
            ['v', 'SM', 'Sarah Mitchell', 'CEO, TechVentures MENA', 'Business Setup Bahrain made the entire process seamless. From company formation to bank account — everything handled professionally. Operational within two weeks.'],
            ['c', 'AR', 'Ahmad Al-Rashid', 'Founder, Gulf Logistics Co.', 'As a first-time entrepreneur in the GCC, I was overwhelmed. Their team guided me through every step and helped secure a Tamkeen grant for my startup. Exceptional support.'],
            ['r', 'JP', 'James Parker', 'Director, Parker Consulting UK', 'Branch office set up in record time — CR approved in 2 days, bank account in a week. The team\'s knowledge of Bahrain\'s regulatory framework is outstanding.'],
            ['v', 'LK', 'Lisa Kim', 'CTO, PayFlow Technologies', 'We moved our FinTech operations from Dubai to Bahrain FinTech Bay. The cost savings alone were worth it — and the regulatory sandbox gave us room to innovate.'],
        ];
        foreach ($testimonials as $t) : ?>
            <div class="testimonial-card">
                <div class="testimonial-stars"><?php echo str_repeat(bsb_icon('star'), 5); ?></div>
                <p class="testimonial-quote">"<?php echo esc_html($t[4]); ?>"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar <?php echo esc_attr($t[0]); ?>"><?php echo esc_html($t[1]); ?></div>
                    <div>
                        <div class="testimonial-name"><?php echo esc_html($t[2]); ?></div>
                        <div class="testimonial-role"><?php echo esc_html($t[3]); ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section section-padding" id="faq" aria-labelledby="faq-heading">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">FAQ</span>
            <h2 id="faq-heading">Frequently Asked Questions</h2>
            <p>Quick answers to common questions about starting a business in Bahrain.</p>
        </div>
        <div class="faq-grid" data-stagger>
            <?php
            $faqs = [
                ['Can foreigners own 100% of a company in Bahrain?', 'Yes. Since the 2022 Commercial Law reforms, foreign investors can own 100% of a Bahraini company across most sectors — no local partner or sponsor required. This applies to WLL, SPC, and branch office structures.'],
                ['How long does company registration take?', 'With all documents prepared, a Commercial Registration (CR) can be issued through Sijilat in 1–3 business days. The full process including bank account and visa setup typically takes 2–4 weeks.'],
                ['Is there corporate or income tax in Bahrain?', 'Bahrain has 0% personal income tax, 0% corporate tax for most businesses, and no capital gains tax. A 10% VAT applies to goods and services. Large multinationals may be subject to the 15% Domestic Minimum Top-up Tax (DMTT) under Pillar Two from January 2025.'],
                ['What is the difference between a WLL and an SPC?', 'A WLL (With Limited Liability) requires 2+ shareholders and is ideal for partnerships and SMEs. An SPC (Single Person Company) has one shareholder — perfect for solo entrepreneurs. Both offer limited liability, 100% foreign ownership, and no minimum capital requirement since 2018.'],
                ['Do I need a physical office to register?', 'A registered office address is required for your CR. However, you don\'t need a full office — virtual office or flexi-desk arrangements are accepted for many business activities. We help arrange compliant office solutions for every budget.'],
                ['Can I get a residency visa through my company?', 'Yes. As a company owner, you can sponsor your own residency visa as well as visas for employees and dependants. Bahrain also offers a Golden Residency Visa for investors and entrepreneurs meeting qualifying criteria.'],
            ];
            foreach ($faqs as $faq) : ?>
                <div class="faq-item" data-reveal="up">
                    <button class="faq-question" aria-expanded="false"><?php echo esc_html($faq[0]); ?><?php echo bsb_icon('chevron-down'); ?></button>
                    <div class="faq-answer"><div class="faq-answer-inner"><?php echo esc_html($faq[1]); ?></div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
// Output FAQ schema for rich results.
$faq_schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($faqs as $faq) {
    $faq_schema['mainEntity'][] = [
        '@type' => 'Question',
        'name' => $faq[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
    ];
}
printf('<script type="application/ld+json">%s</script>', wp_json_encode($faq_schema, JSON_UNESCAPED_SLASHES));

get_footer();
