<?php
/**
 * Template Name: Service — Company Formation
 * Recommended page slug: company-formation (child of "Services")
 */
$service = [
    'title'         => 'Company Formation in Bahrain',
    'breadcrumb'    => 'Company Formation',
    'subtitle'      => 'Set up your company in the Kingdom of Bahrain with 100% foreign ownership and zero income tax. We handle entity selection, drafting, and Sijilat registration end-to-end.',
    'icon'          => 'building',
    'intro_label'   => 'Company Formation',
    'intro_heading' => 'The Fastest Route to a Bahraini Company',
    'intro_paragraphs' => [
        'Whether you are a solo founder, a growing SME, or a multinational expanding into the GCC, we structure and register your company the right way the first time. From choosing between a WLL, SPC, BSC, or branch office to drafting your Memorandum of Association, our consultants manage the entire formation process.',
        'Bahrain allows 100% foreign ownership across most sectors, has no minimum capital requirement for most structures, and issues commercial registrations through the Sijilat portal in as little as 1–3 business days. We make sure your activity codes, shareholding, and documentation are correct so there are no costly delays.',
        'We work with founders across the GCC — including many Saudi investors who set up in Bahrain to reach the wider Gulf market over the King Fahd Causeway. Whether you are relocating from Saudi Arabia, expanding from the UAE, or incorporating from overseas, we tailor the entity structure and documentation to your nationality and goals, and can complete most of the process remotely.',
    ],
    'checklist' => [
        'WLL, SPC, BSC, holding company, and branch formation',
        'Memorandum & Articles of Association drafting',
        'Company name reservation and activity selection',
        'Commercial Registration (CR) issued via Sijilat',
        '100% foreign ownership with no local sponsor',
        'Dedicated consultant from enquiry to launch',
    ],
    'panel' => [
        'heading'    => 'Formation at a Glance',
        'text'       => 'Typical timelines and figures for a standard Bahrain company setup.',
        'highlights' => [
            ['Foreign ownership', '100%'],
            ['Income / corporate tax', '0%'],
            ['CR approval time', '1–3 days'],
            ['Min. capital (WLL/SPC)', 'None'],
            ['Full setup', '2–4 weeks'],
        ],
    ],
    'offerings_label'   => 'What We Handle',
    'offerings_heading' => 'Complete Company Formation Services',
    'offerings_intro'   => 'A single point of contact for every part of incorporating your business in Bahrain.',
    'offerings' => [
        ['icon' => 'scale', 'title' => 'Entity Structuring', 'desc' => 'Expert advice on the right legal structure — WLL, SPC, BSC, branch, or holding company — based on your goals, liability, and growth plans.'],
        ['icon' => 'document', 'title' => 'Documentation & MOA', 'desc' => 'Drafting and notarisation of your Memorandum of Association, board resolutions, powers of attorney, and shareholder agreements.'],
        ['icon' => 'check', 'title' => 'Name & Activity Approval', 'desc' => 'Trade name reservation and selection of the correct commercial activity codes to keep your licence compliant and flexible.'],
        ['icon' => 'building', 'title' => 'Commercial Registration', 'desc' => 'End-to-end CR application and processing through Sijilat, including security clearances and ministry approvals.'],
        ['icon' => 'users', 'title' => 'Nominee & Local Services', 'desc' => 'Optional nominee director and shareholder arrangements and registered office solutions where required.'],
        ['icon' => 'rocket', 'title' => 'Post-Setup Support', 'desc' => 'Bank account introductions, visa quotas, GOSI registration, and Tamkeen support to get you operational quickly.'],
    ],
    'process_heading' => 'Your Company Formed in 4 Steps',
    'process' => [
        ['title' => 'Consultation & Structure', 'desc' => 'We review your business model and recommend the optimal entity type, shareholding, and activity codes with a transparent cost breakdown.'],
        ['title' => 'Document Preparation', 'desc' => 'We draft and arrange notarisation of your MOA, resolutions, and POAs. You simply review and sign — we handle the rest.'],
        ['title' => 'Sijilat Registration', 'desc' => 'We submit your CR application through Sijilat, clear ministry approvals, and obtain your commercial registration in 1–3 days.'],
        ['title' => 'Operational Launch', 'desc' => 'We assist with bank account opening, residence visas, office setup, and Tamkeen registration so you can trade immediately.'],
    ],
    'benefits' => [
        ['icon' => 'rocket', 'title' => 'Speed', 'desc' => 'Deep familiarity with Sijilat and government channels means your CR is approved faster than industry benchmarks.'],
        ['icon' => 'shield', 'title' => 'Compliance First', 'desc' => 'Correct activity codes, shareholding, and UBO registration from day one — no rejections, no rework.'],
        ['icon' => 'briefcase', 'title' => 'End-to-End', 'desc' => 'From name reservation to your first bank transfer, one team manages every dependency in the right order.'],
    ],
    'faqs' => [
        ['Can a foreigner own 100% of a company in Bahrain?', 'Yes. Since the 2022 Commercial Companies Law reforms, foreign investors can own 100% of a Bahraini company across most business sectors — no local partner or sponsor is required for WLL, SPC, and branch structures.'],
        ['What is the minimum capital to form a company?', 'There is no minimum capital requirement for a WLL or SPC since the 2018 amendments. Capital is declared in your MOA based on your business needs; certain regulated activities (e.g. banking, insurance) have their own capital thresholds.'],
        ['How long does company formation take?', 'With documents prepared, a Commercial Registration can be issued through Sijilat in 1–3 business days. The full setup — including bank account and visas — typically takes 2–4 weeks.'],
        ['Which is better, a WLL or an SPC?', 'A WLL requires 2 or more shareholders and suits partnerships and SMEs, while an SPC has a single shareholder and is ideal for solo founders. Both offer limited liability, 100% foreign ownership, and no minimum capital.'],
        ['Do I need a physical office to register?', 'A registered office address is required for your CR, but for many activities a virtual office or flexi-desk is accepted. We arrange compliant office solutions to match your activity and budget.'],
        ['Can a Saudi national or company set up a business in Bahrain?', 'Yes. Saudi and other GCC nationals and companies can own 100% of a Bahraini company and often benefit from streamlined GCC treatment. Bahrain is a popular base for Saudi investors thanks to its low costs, fast setup, and direct access to Saudi Arabia over the King Fahd Causeway. We can handle the entire formation remotely if you are based in the KSA.'],
        ['Can I register a Bahrain company without living in Bahrain?', 'Yes. You do not need to be resident in Bahrain to own or register a company. Much of the process can be completed remotely with notarised and attested documents, and we can act on your behalf — ideal for founders based in Saudi Arabia or elsewhere in the GCC.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
