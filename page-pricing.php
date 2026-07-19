<?php
/**
 * Template Name: Pricing
 * Recommended page slug: pricing
 */
get_header();

// Bahrain company formation packages — comparison matrix (mirrors reference demo).
$packages = [
    ['name' => 'Essential',    'price' => 'BHD 350',   'popular' => false],
    ['name' => 'Professional', 'price' => 'BHD 500',   'popular' => false],
    ['name' => 'Enterprise',   'price' => 'BHD 600',   'popular' => false],
    ['name' => 'Executive',    'price' => 'BHD 750',   'popular' => true],
    ['name' => 'Premier',      'price' => 'BHD 1,200', 'popular' => false],
];

// Each feature: label + inclusion across [Essential, Professional, Enterprise, Executive, Premier].
$features = [
    ['Initial Consultation', [1,1,1,1,1]],
    ['Application Processing through Professional Body (Without POA)', [1,1,1,1,1]],
    ['Commercial Registration Application', [1,1,1,1,1]],
    ['Security Clearance & Name Approval', [1,1,1,1,1]],
    ['Preparation & Submission of Project Summary', [1,1,1,1,1]],
    ['Commercial Address Lease Registration', [1,1,1,1,1]],
    ['EWA Account Opening (If Applicable)', [1,1,1,1,1]],
    ['Drafting of Company Legal Documents (MOA)', [1,1,1,1,1]],
    ['Bank Account Opening Documentation', [1,1,1,1,1]],
    ['Notary Assistance', [1,1,1,1,1]],
    ['Commercial License Activation', [1,1,1,1,1]],
    ['LMRA Registration', [1,1,1,1,1]],
    ['Company Stamp Issuance', [0,1,1,1,1]],
    ['Dedicated Account Manager', [0,1,1,1,1]],
    ['Priority Bank Account Assistance', [0,0,1,1,1]],
    ['BCCI Registration', [0,0,1,1,1]],
    ['GOSI Registration', [0,0,1,1,1]],
    ['Bahrain Investor Visa Application', [0,0,1,1,1]],
    ['Bahrain ID Assistance for Investor', [0,0,1,1,1]],
    ['Medical Appointment Scheduling', [0,0,0,1,1]],
    ['Banking & Medical Visit Assistance', [0,0,0,1,1]],
    ['Personal Bank Account Assistance for Investors', [0,0,0,1,1]],
    ['Online Banking Activation Support', [0,0,0,1,1]],
    ['VAT Registration', [0,0,0,1,1]],
    ['Complimentary Document Expiry Reminder (1 Year)', [0,0,0,0,1]],
    ['Multi-Currency Banking Activation', [0,0,0,0,1]],
    ['One-Year Business License Compliance Management', [0,0,0,0,1]],
];

$popularIndex = 3; // Executive
$check = '<span style="display:inline-flex;color:var(--emerald);width:20px;height:20px;">' . bsb_icon('check') . '</span>';
$dash  = '<span style="color:var(--text-muted);">&mdash;</span>';
?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Choose the Right Business Setup Package</h1>
        <p>Company Formation &bull; Investor Visa &bull; Banking Assistance &bull; Compliance Support. All-inclusive professional fees — government charges are itemised separately at cost.</p>
    </div>
</section>

<section class="entity-section section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Bahrain Company Formation</span>
            <h2>Compare Our Packages</h2>
            <p>Every package includes a dedicated consultant and a transparent breakdown of professional and government fees. Scroll to compare what each tier includes.</p>
        </div>

        <div style="overflow-x:auto; -webkit-overflow-scrolling:touch; border-radius:var(--radius-lg); box-shadow:var(--shadow-md); border:1px solid var(--border-light);" data-reveal="up">
            <table style="width:100%; min-width:880px; border-collapse:collapse; background:var(--surface); font-size:14px;">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:18px 20px; background:var(--dark); color:#fff; font-family:var(--font-heading); font-size:14px; font-weight:600; vertical-align:bottom;">Scope of Services</th>
                        <?php foreach ($packages as $i => $pkg) :
                            $isPop = $pkg['popular'];
                            $thBg = $isPop ? 'background:linear-gradient(135deg,var(--violet),var(--cyan));color:#fff;' : 'background:var(--bg-light);color:var(--text);';
                        ?>
                            <th style="text-align:center; padding:16px 14px; <?php echo $thBg; ?> vertical-align:bottom; min-width:130px; border-left:1px solid var(--border-light);">
                                <?php if ($isPop) : ?>
                                    <div style="font-size:10px; font-weight:700; letter-spacing:1px; background:#fff; color:var(--violet); display:inline-block; padding:3px 10px; border-radius:var(--radius-full); margin-bottom:8px;">MOST POPULAR</div>
                                <?php endif; ?>
                                <div style="font-family:var(--font-heading); font-size:16px; font-weight:700;"><?php echo esc_html($pkg['name']); ?></div>
                                <div style="font-family:var(--font-mono); font-size:18px; font-weight:700; margin-top:4px;"><?php echo esc_html($pkg['price']); ?></div>
                                <div style="font-size:11px; opacity:.75; margin-top:2px;">one-time</div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($features as $r => $feature) :
                        $rowBg = ($r % 2 === 0) ? 'var(--surface)' : 'var(--bg-light)';
                    ?>
                        <tr>
                            <td style="text-align:left; padding:12px 20px; background:<?php echo $rowBg; ?>; color:var(--text); border-top:1px solid var(--border-light);"><?php echo esc_html($feature[0]); ?></td>
                            <?php foreach ($feature[1] as $c => $inc) :
                                $cellBg = ($c === $popularIndex) ? 'var(--violet-bg)' : $rowBg;
                            ?>
                                <td style="text-align:center; padding:12px 14px; background:<?php echo $cellBg; ?>; border-top:1px solid var(--border-light); border-left:1px solid var(--border-light);"><?php echo $inc ? $check : $dash; ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td style="padding:18px 20px; background:var(--surface); border-top:2px solid var(--border);"></td>
                        <?php foreach ($packages as $i => $pkg) :
                            $cellBg = ($i === $popularIndex) ? 'var(--violet-bg)' : 'var(--surface)';
                        ?>
                            <td style="text-align:center; padding:18px 12px; background:<?php echo $cellBg; ?>; border-top:2px solid var(--border); border-left:1px solid var(--border-light);">
                                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn <?php echo $pkg['popular'] ? 'btn-primary' : 'btn-outline'; ?>" style="font-size:13px; padding:9px 16px;">Get Started</a>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Government fees (at cost) -->
        <div style="max-width:760px; margin:48px auto 0; background:var(--bg-light); border:1px solid var(--border); border-radius:var(--radius-lg); padding:28px 32px;">
            <h3 style="font-size:1.05rem; margin-bottom:6px;">Government Fees <span style="font-weight:500; color:var(--text-muted); font-size:13px;">(charged at cost, in addition to package price)</span></h3>
            <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:8px 28px; margin-top:14px;">
                <?php
                $gov = [
                    ['Trade name reservation', 'BHD 50'],
                    ['Commercial registration', 'BHD 50'],
                    ['Activity licensing (annual)', 'BHD 100'],
                    ['License issuance', 'BHD 20'],
                    ['Deed notarization', 'BHD 125'],
                    ['Municipality pre-approval', 'BHD 10'],
                    ['Refundable municipality deposit', 'BHD 100'],
                    ['Annual BCCI membership', 'BHD 16'],
                ];
                foreach ($gov as $g) : ?>
                    <div style="display:flex; justify-content:space-between; gap:12px; font-size:14px; border-bottom:1px solid var(--border); padding:6px 0;">
                        <span style="color:var(--text-secondary);"><?php echo esc_html($g[0]); ?></span>
                        <span style="font-weight:600; color:var(--text); font-family:var(--font-mono);"><?php echo esc_html($g[1]); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <p style="text-align:center; font-size:13px; color:var(--text-muted); margin-top:24px; max-width:640px; margin-left:auto; margin-right:auto;">
            Government fees vary by activity and are subject to change by the relevant authorities. Contact us for a precise, itemised quote based on your structure and requirements.
        </p>
    </div>
</section>

<!-- Add-on services -->
<section class="section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">Add-On Services</span>
            <h2>Pay Only for What You Need</h2>
            <p>Extend any package with the services your business requires — priced individually and quoted up front.</p>
        </div>
        <div class="services-grid stagger-children">
            <?php
            $addons = [
                ['globe', 'Additional Visas', 'Extra investor, employee, or family residence visas processed through LMRA and NPRA.'],
                ['banknote', 'Corporate Banking', 'Bank matching, KYC preparation, and relationship-manager introductions for your account.'],
                ['scale', 'PRO Retainer', 'Ongoing government liaison, document clearing, and renewals on a monthly retainer.'],
                ['document', 'Accounting & VAT', 'Bookkeeping, VAT registration and filing, and annual financial statement preparation.'],
                ['briefcase', 'Office & Address', 'Virtual office, flexi-desk, or commercial premises arrangements compliant with your CR.'],
                ['shield', 'Compliance & UBO', 'Annual returns, Ultimate Beneficial Owner registration, and regulatory monitoring.'],
            ];
            foreach ($addons as $a) : ?>
                <div class="service-card fade-up">
                    <div class="service-icon"><?php echo bsb_icon($a[0]); ?></div>
                    <h3><?php echo esc_html($a[1]); ?></h3>
                    <p><?php echo esc_html($a[2]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Pricing FAQ -->
<section class="faq-section section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">FAQ</span>
            <h2>Pricing Questions</h2>
            <p>What you need to know about how our packages and fees work.</p>
        </div>
        <div class="faq-grid" data-stagger>
            <?php
            $faqs = [
                ['Are government fees included in the package price?', 'Professional service fees are included in the package. Government and authority fees (such as CR, licence, and visa charges) vary by activity and are itemised separately at cost, so you always see exactly what you are paying for.'],
                ['Which package should I choose?', 'Essential covers core company formation, Professional adds a company stamp and dedicated manager, Enterprise adds banking, BCCI, GOSI and investor visa, Executive (our most popular) adds personal banking, medical visit assistance and VAT, and Premier adds multi-currency banking and a year of compliance management. We help you pick the right fit during your consultation.'],
                ['Can I upgrade my package later?', 'Absolutely. You can add services — extra visas, PRO retainer, accounting, banking — to any package at any time. We only charge for what you actually need.'],
                ['Are there any hidden fees?', 'No. Our pricing is transparent: a fixed professional fee plus government charges at cost. We confirm the full breakdown in writing before any work begins.'],
                ['What payment methods do you accept?', 'We accept bank transfer and major payment methods in Bahraini Dinar. Payment terms are agreed in your proposal, typically with a deposit to begin and the balance on key milestones.'],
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
$faq_schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($faqs as $faq) {
    $faq_schema['mainEntity'][] = ['@type' => 'Question', 'name' => $faq[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]]];
}
printf('<script type="application/ld+json">%s</script>', wp_json_encode($faq_schema, JSON_UNESCAPED_SLASHES));

get_footer();
