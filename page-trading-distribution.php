<?php
/**
 * Template Name: Industry — Trading & Distribution
 * Recommended page slug: trading-distribution (child of "Industries")
 */
$service = [
    'title'         => 'Business Setup for Trading & Distribution',
    'breadcrumb'    => 'Trading & Distribution',
    'subtitle'      => 'Import, export, wholesale, and distribution companies in Bahrain — set up with the right activity codes, customs registration, and logistics support.',
    'icon'          => 'globe',
    'intro_label'   => 'Trading & Distribution',
    'intro_heading' => 'A Trading Hub at the Heart of the GCC',
    'intro_paragraphs' => [
        'Bahrain\'s location, the King Fahd Causeway to Saudi Arabia, and its free zones make it a natural base for import, export, and distribution businesses serving the Gulf. The key to a smooth launch is selecting the correct trading activities on your CR and registering properly with Customs.',
        'We set up trading companies of every size — from single-product importers to regional distributors — and make sure your licence, customs profile, and warehousing are aligned with how you actually move goods.',
    ],
    'checklist' => [
        'Import, export, and re-export activities',
        'Wholesale and general trading licences',
        'Customs registration and clearance setup',
        'Bahrain Logistics Zone & BIIP options',
        'Distribution and commercial agency advice',
        'Warehousing and logistics introductions',
    ],
    'panel' => [
        'heading'    => 'Why Bahrain for Trade',
        'text'       => 'Key advantages for trading and distribution businesses.',
        'highlights' => [
            ['Customs duty (free zone)', '0%'],
            ['Foreign ownership', '100%'],
            ['GCC access', 'Causeway + ports'],
            ['Income tax', '0%'],
            ['Setup time', '2–4 weeks'],
        ],
    ],
    'offerings_label'   => 'How We Help',
    'offerings_heading' => 'End-to-End Support for Traders',
    'offerings_intro'   => 'Everything a trading or distribution business needs to launch and operate in Bahrain.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'Trading Licences', 'desc' => 'CR and commercial licences with the correct import/export and wholesale activity codes for your products.'],
        ['icon' => 'globe', 'title' => 'Customs Setup', 'desc' => 'Registration with Bahrain Customs and guidance on duties, exemptions, and clearance procedures.'],
        ['icon' => 'briefcase', 'title' => 'Free Zone Options', 'desc' => 'Setup in the Bahrain Logistics Zone or BIIP for customs-bonded warehousing and re-export advantages.'],
        ['icon' => 'scale', 'title' => 'Agency Agreements', 'desc' => 'Advice on commercial agency and distribution agreements and their registration requirements.'],
        ['icon' => 'banknote', 'title' => 'Trade Finance', 'desc' => 'Corporate banking and trade finance introductions, including letters of credit for importers.'],
        ['icon' => 'users', 'title' => 'Staff & Visas', 'desc' => 'Work permits and visas for warehouse, logistics, and sales staff through LMRA.'],
    ],
    'benefits' => [
        ['icon' => 'globe', 'title' => 'Regional Reach', 'desc' => 'Direct land access to Saudi Arabia and sea/air links across the GCC and beyond.'],
        ['icon' => 'banknote', 'title' => 'Cost Efficiency', 'desc' => 'Free zone customs exemptions and 0% income tax improve trading margins.'],
        ['icon' => 'check', 'title' => 'Correct Licensing', 'desc' => 'The right activity codes from day one prevent customs and licensing headaches later.'],
    ],
    'faqs' => [
        ['What licence do I need to import and export in Bahrain?', 'You need a Commercial Registration with the relevant import/export and trading activities, plus registration with Bahrain Customs. We select the correct activity codes and complete your customs setup.'],
        ['Should I set up in a free zone or on the mainland?', 'Free zones such as the Bahrain Logistics Zone offer customs-bonded warehousing and re-export benefits, while a mainland company trades directly in the local market. We advise based on your supply chain and customers.'],
        ['Can a foreigner own a trading company in Bahrain?', 'Yes. Most trading and distribution activities allow 100% foreign ownership. A small number of activities may have conditions, which we confirm during your activity review.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
