<?php
/**
 * Template Name: Service — Free Zone Setup
 * Recommended page slug: free-zone-setup (child of "Services")
 */
$service = [
    'title'         => 'Free Zone Company Setup in Bahrain',
    'breadcrumb'    => 'Free Zone Setup',
    'subtitle'      => 'Establish your business in Bahrain\'s free zones — BIIP, Bahrain Logistics Zone, and FinTech Bay — with 0% customs duty and purpose-built infrastructure.',
    'icon'          => 'briefcase',
    'intro_label'   => 'Free Zone Setup',
    'intro_heading' => 'Customs-Free, Investor-Ready Locations',
    'intro_paragraphs' => [
        'Bahrain\'s free zones are designed for export-oriented, industrial, logistics, and technology businesses that want world-class infrastructure and customs advantages. Each zone has its own regulator, incentives, and ideal use case — choosing the right one is the difference between a smooth launch and a costly misfit.',
        'We help you select the right zone, secure your licence, and arrange facilities — whether that is a ready-built unit in BIIP, customs-bonded warehousing in the Bahrain Logistics Zone, or a desk inside the FinTech Bay ecosystem with CBB sandbox access.',
        'The free zones in Bahrain are a natural re-export and logistics base for Saudi Arabia and the wider Gulf: goods clear customs once and move into the GCC market, with Saudi Arabia a short drive over the King Fahd Causeway. We help GCC and Saudi manufacturers and distributors use Bahrain as a low-cost regional hub to serve the KSA market.',
    ],
    'checklist' => [
        'Bahrain International Investment Park (BIIP) setup',
        'Bahrain Logistics Zone (BLZ) registration',
        'FinTech Bay and CBB sandbox onboarding',
        'Free zone licence application and processing',
        'Customs exemption documentation',
        'Warehousing and facility leasing assistance',
    ],
    'panel' => [
        'heading'    => 'Free Zone Benefits',
        'text'       => 'Why companies choose Bahrain\'s free zones for regional operations.',
        'highlights' => [
            ['Foreign ownership', '100%'],
            ['Customs duty', '0%'],
            ['Income tax', '0%'],
            ['Setup time', '2–4 weeks'],
            ['GCC access', 'Via causeway'],
        ],
    ],
    'offerings_label'   => 'Zones We Cover',
    'offerings_heading' => 'Bahrain\'s Leading Free Zones',
    'offerings_intro'   => 'We set up companies across Bahrain\'s key designated zones and advise on the right fit for your industry.',
    'offerings' => [
        ['icon' => 'building', 'title' => 'BIIP', 'desc' => 'Bahrain International Investment Park — industrial and light-manufacturing zone with ready-built facilities and logistics links.'],
        ['icon' => 'globe', 'title' => 'Bahrain Logistics Zone', 'desc' => 'Adjacent to Khalifa Bin Salman Port — customs-bonded warehousing and distribution for regional supply chains.'],
        ['icon' => 'rocket', 'title' => 'Bahrain FinTech Bay', 'desc' => 'The MENA fintech hub with CBB regulatory sandbox access, mentorship, and a community of innovators.'],
        ['icon' => 'document', 'title' => 'Free Zone Licensing', 'desc' => 'Application and processing of your free zone licence, including activity approval and zone authority requirements.'],
        ['icon' => 'banknote', 'title' => 'Customs Exemptions', 'desc' => 'Documentation and setup to access 0% customs duty on qualifying imports and re-exports.'],
        ['icon' => 'briefcase', 'title' => 'Facilities & Leasing', 'desc' => 'Assistance securing warehousing, industrial units, offices, and co-working space within the zone.'],
    ],
    'process_heading' => 'How Your Free Zone Setup Works',
    'process' => [
        ['title' => 'Zone Selection', 'desc' => 'We assess your activity, customs needs, and growth plans to recommend the free zone that fits best.'],
        ['title' => 'Licence Application', 'desc' => 'We prepare and submit your free zone licence application and obtain activity and authority approvals.'],
        ['title' => 'Facility & Customs Setup', 'desc' => 'We arrange your unit or warehouse lease and complete customs registration and exemption documentation.'],
        ['title' => 'Operational Launch', 'desc' => 'With your licence, premises, visas, and banking in place, you are ready to operate and trade from the zone.'],
    ],
    'benefits' => [
        ['icon' => 'banknote', 'title' => 'Cost Advantages', 'desc' => '0% customs duty and tax incentives lower the cost of import, manufacturing, and re-export operations.'],
        ['icon' => 'globe', 'title' => 'Strategic Location', 'desc' => 'Direct access to Saudi Arabia via the King Fahd Causeway and fast links to GCC and global markets.'],
        ['icon' => 'shield', 'title' => 'Right Zone Fit', 'desc' => 'We match your business to the correct zone and regulator so your incentives and licence actually align with your activity.'],
    ],
    'faqs' => [
        ['What is the difference between a free zone and mainland company?', 'Free zone companies enjoy customs exemptions and zone-specific infrastructure but typically trade with the local market through an agent or distributor. Mainland companies can trade directly across Bahrain. We help you weigh the trade-offs for your activity.'],
        ['Can I own 100% of a free zone company?', 'Yes. Free zone companies in Bahrain allow 100% foreign ownership with no local sponsor, alongside customs and tax incentives.'],
        ['Which free zone is right for my business?', 'It depends on your activity: BIIP suits manufacturing and industry, the Bahrain Logistics Zone suits warehousing and distribution, and FinTech Bay suits fintech and digital finance. We advise based on your specific model.'],
        ['Do free zones offer customs benefits?', 'Yes. Qualifying goods imported into the free zone for manufacturing or re-export can benefit from 0% customs duty. We handle the customs registration and exemption documentation.'],
        ['How long does free zone setup take?', 'A typical free zone setup, including licensing and facilities, takes around 2–4 weeks depending on the zone, your activity, and any required approvals.'],
        ['Is a Bahrain free zone a good base for exporting to Saudi Arabia?', 'Yes. Bahrain free zones are widely used as a re-export and distribution hub for Saudi Arabia and the GCC. With the King Fahd Causeway providing direct road access to the Saudi market and 0% customs duty on qualifying goods, many businesses base logistics and light manufacturing in Bahrain to serve the KSA cost-effectively.'],
        ['Can Saudi or foreign investors own a Bahrain free zone company?', 'Yes. Free zone companies allow 100% foreign ownership with no local sponsor, so Saudi and other foreign investors can fully own their Bahrain free zone entity while accessing customs and tax incentives.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
