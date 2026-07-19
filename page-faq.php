<?php
/**
 * Template Name: FAQ Hub
 * Recommended page slug: faq
 */
get_header();

$faq_categories = [
    'Getting Started' => [
        ['Can foreigners own 100% of a company in Bahrain?', 'Yes. Since the 2022 Commercial Companies Law reforms, foreign investors can own 100% of a Bahraini company across most sectors — no local partner or sponsor is required for WLL, SPC, and branch structures.'],
        ['How long does it take to set up a company?', 'A Commercial Registration can be issued through Sijilat in 1–3 business days once documents are ready. The full setup, including bank account and visas, typically takes 2–4 weeks.'],
        ['What documents do I need to start?', 'Usually passport copies of shareholders and directors, a description of your activities, proposed company names, and proof of address. We tell you exactly what is required for your structure.'],
    ],
    'Entities & Licensing' => [
        ['What is the difference between a WLL and an SPC?', 'A WLL (With Limited Liability) requires 2 or more shareholders and suits SMEs and partnerships. An SPC (Single Person Company) has one shareholder and is ideal for solo founders. Both offer limited liability, 100% foreign ownership, and no minimum capital.'],
        ['Is there a minimum capital requirement?', 'There is no minimum capital for a WLL or SPC since the 2018 amendments. Capital is declared in your MOA based on your needs. Some regulated activities (e.g. banking, insurance) have specific thresholds.'],
        ['Can I add business activities later?', 'Yes. Activities can be added at any time through a CR amendment, subject to any conditions or external approvals for the new activity. We handle the amendment process.'],
    ],
    'Tax & Compliance' => [
        ['Is there corporate or income tax in Bahrain?', 'Bahrain has 0% personal income tax, 0% corporate tax for most businesses, and no capital gains tax. A 10% VAT applies to goods and services. Large multinational groups may be subject to the 15% Domestic Minimum Top-up Tax (DMTT) under Pillar Two.'],
        ['Do I need to register for VAT?', 'VAT registration is mandatory once your taxable turnover exceeds the registration threshold, and voluntary below it. We advise on your obligations and handle registration and filing.'],
        ['What ongoing compliance is required?', 'Typically annual CR renewal, UBO registration, GOSI contributions, and any sector-specific filings. We offer compliance retainers to manage these for you.'],
    ],
    'Visas & Banking' => [
        ['Can I get a residence visa through my company?', 'Yes. As a company owner you can self-sponsor an investor residence visa and sponsor visas for employees and dependants. Bahrain also offers a 10-year Golden Residency for qualifying investors.'],
        ['How long does opening a bank account take?', 'With a complete KYC pack and the right bank, accounts are typically opened within 5–10 business days. We match you to suitable banks and prepare your documentation.'],
        ['Do you guarantee bank account approval?', 'No advisor can guarantee a bank\'s decision, as it rests with the bank\'s compliance team. However, our bank-matching and complete documentation significantly improve your chances.'],
    ],
];
?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Frequently Asked Questions</h1>
        <p>Answers to the most common questions about setting up and running a business in the Kingdom of Bahrain.</p>
    </div>
</section>

<section class="faq-section section-padding">
    <div class="container">
        <?php foreach ($faq_categories as $category => $faqs) : ?>
            <div class="section-header" data-reveal="up" style="margin-bottom:32px;">
                <span class="section-label"><?php echo esc_html($category); ?></span>
            </div>
            <div class="faq-grid" data-stagger style="margin-bottom:56px;">
                <?php foreach ($faqs as $faq) : ?>
                    <div class="faq-item" data-reveal="up">
                        <button class="faq-question" aria-expanded="false"><?php echo esc_html($faq[0]); ?><?php echo bsb_icon('chevron-down'); ?></button>
                        <div class="faq-answer"><div class="faq-answer-inner"><?php echo esc_html($faq[1]); ?></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div style="text-align:center; margin-top:8px;">
            <p style="color:var(--text-secondary); font-size:16px; margin-bottom:20px;">Still have a question? Our team is happy to help.</p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary btn-lg">Ask an Expert <span class="btn-icon"><?php echo bsb_icon('arrow-right'); ?></span></a>
        </div>
    </div>
</section>
<?php
// Combined FAQ schema across all categories.
$faq_schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($faq_categories as $faqs) {
    foreach ($faqs as $faq) {
        $faq_schema['mainEntity'][] = ['@type' => 'Question', 'name' => $faq[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]]];
    }
}
printf('<script type="application/ld+json">%s</script>', wp_json_encode($faq_schema, JSON_UNESCAPED_SLASHES));

get_footer();
