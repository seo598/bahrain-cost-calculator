<?php
/**
 * Template Name: Services Page
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Our Services</h1>
        <p>Comprehensive business setup and corporate services to establish and grow your business in the Kingdom of Bahrain.</p>
    </div>
</section>

<section class="services-section section-padding">
    <div class="container">
        <?php
        $services = [
            [
                'icon'    => 'building',
                'title'   => 'Company Formation & Structuring',
                'desc'    => 'We guide you through the entire company formation process, from selecting the optimal legal structure to drafting the Memorandum of Association and completing registration.',
                'details' => [
                    'WLL, SPC, BSC, and holding company formation',
                    'Memorandum & Articles of Association drafting',
                    'Shareholder agreements and corporate governance',
                    'Entity restructuring and amendments',
                    'Nominee director and shareholder services',
                    'Company name reservation and approval',
                ],
            ],
            [
                'icon'    => 'document',
                'title'   => 'Commercial Registration (CR)',
                'desc'    => 'Fast-track your commercial registration through Sijilat with our expert handling. We manage every detail from application submission to license collection.',
                'details' => [
                    'CR application and processing via Sijilat',
                    'Activity code selection and optimization',
                    'Commercial license issuance and renewal',
                    'CR amendments and activity additions',
                    'Trade name registration and protection',
                    'Annual compliance and renewal management',
                ],
            ],
            [
                'icon'    => 'globe',
                'title'   => 'Visa & Immigration Services',
                'desc'    => 'Navigate Bahrain\'s visa and immigration system with confidence. We handle all visa categories from work permits to the Golden Residency program.',
                'details' => [
                    'Work visa and permit processing (LMRA)',
                    'Investor and business owner visas',
                    'Golden Residency Visa applications',
                    'Family sponsorship and dependant visas',
                    'Flexi Permit arrangements for freelancers',
                    'Visa renewals, transfers, and cancellations',
                ],
            ],
            [
                'icon'    => 'scale',
                'title'   => 'PRO & Government Liaison',
                'desc'    => 'Our experienced PRO team handles all government interactions, document clearing, and ministry approvals to keep your business running smoothly.',
                'details' => [
                    'Ministry and authority document clearing',
                    'Document attestation and authentication',
                    'Municipality licensing and renewals',
                    'GOSI (social insurance) registration',
                    'Labour market applications and compliance',
                    'Trade license modifications and approvals',
                ],
            ],
            [
                'icon'    => 'banknote',
                'title'   => 'Corporate Banking',
                'desc'    => 'Open your business bank account with Bahrain\'s leading national and international banks. We facilitate introductions and handle all documentation.',
                'details' => [
                    'Business bank account opening assistance',
                    'Multi-currency account setup',
                    'Introduction to leading banks in Bahrain',
                    'KYC documentation preparation',
                    'Payment gateway and merchant services',
                    'Trade finance and letter of credit support',
                ],
            ],
            [
                'icon'    => 'briefcase',
                'title'   => 'Free Zone Company Setup',
                'desc'    => 'Establish your business in Bahrain\'s designated free zones with customs exemptions, streamlined regulations, and purpose-built infrastructure.',
                'details' => [
                    'BIIP (Bahrain International Investment Park)',
                    'BLZ (Bahrain Logistics Zone) setup',
                    'FinTech Bay and CBB sandbox registration',
                    'Free zone license application and processing',
                    'Customs exemption documentation',
                    'Warehousing and facility leasing assistance',
                ],
            ],
            [
                'icon'    => 'users',
                'title'   => 'HR & Recruitment Support',
                'desc'    => 'Build your team in Bahrain with our recruitment support services. From employment contracts to GOSI registration, we cover every HR requirement.',
                'details' => [
                    'Employment contract drafting (bilingual)',
                    'GOSI and pension registration',
                    'Bahrainisation compliance planning',
                    'Employee visa and work permit processing',
                    'HR policy development',
                    'Payroll setup and WPS compliance',
                ],
            ],
            [
                'icon'    => 'shield',
                'title'   => 'Compliance & Legal Advisory',
                'desc'    => 'Stay fully compliant with Bahraini regulations. Our compliance services cover ongoing requirements including annual filings, UBO registration, and regulatory updates.',
                'details' => [
                    'Annual compliance review and filings',
                    'Ultimate Beneficial Owner (UBO) registration',
                    'Anti-money laundering (AML) compliance',
                    'Data protection and privacy advisory',
                    'Corporate governance framework setup',
                    'Regulatory change monitoring and alerts',
                ],
            ],
            [
                'icon'    => 'rocket',
                'title'   => 'Business Advisory & Tamkeen',
                'desc'    => 'Leverage Bahrain\'s enterprise support programs. We help you access Tamkeen grants, EDB incentives, and strategic advisory services.',
                'details' => [
                    'Tamkeen grant application and support',
                    'EDB investment incentive facilitation',
                    'Business plan development for funding',
                    'Market entry strategy for Bahrain/GCC',
                    'Startup acceleration and mentorship',
                    'Strategic partnership introductions',
                ],
            ],
        ];

        foreach ($services as $i => $s) :
            $reverse = ($i % 2 !== 0) ? 'style="direction:rtl;"' : '';
        ?>
            <div class="why-grid fade-up" style="margin-bottom: 80px; <?php echo ($i % 2 !== 0) ? '' : ''; ?>">
                <div class="why-content" style="<?php echo ($i % 2 !== 0) ? 'order:2;' : ''; ?>">
                    <div class="service-icon" style="margin-bottom:16px;"><?php echo bsb_icon($s['icon']); ?></div>
                    <h2 style="font-size:1.6rem;"><?php echo esc_html($s['title']); ?></h2>
                    <p style="color:var(--text-light); font-size:16px; line-height:1.8; margin-bottom:24px;"><?php echo esc_html($s['desc']); ?></p>
                    <div class="entity-features">
                        <?php foreach ($s['details'] as $d) : ?>
                            <div class="entity-feature">
                                <?php echo bsb_icon('check'); ?>
                                <span><?php echo esc_html($d); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top:24px;">
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary">
                            Get a Quote
                            <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span>
                        </a>
                    </div>
                </div>
                <div style="<?php echo ($i % 2 !== 0) ? 'order:1;' : ''; ?>">
                    <div style="background: var(--bg-light); border-radius: var(--radius-lg); padding:48px; border: 1px solid var(--border);">
                        <div style="text-align:center; color:var(--text-light);">
                            <div style="width:80px; height:80px; background:rgba(200,160,74,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                                <div style="width:40px; height:40px; color:var(--secondary);"><?php echo bsb_icon($s['icon']); ?></div>
                            </div>
                            <h3 style="font-size:1.1rem; margin-bottom:8px;"><?php echo esc_html($s['title']); ?></h3>
                            <p style="font-size:13px;">Add a relevant image via WordPress Media Library</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php get_footer();
