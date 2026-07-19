<?php
/**
 * Template Name: Service — Visa & Immigration
 * Recommended page slug: visa-processing (child of "Services")
 */
$service = [
    'title'         => 'Visa & Immigration Services in Bahrain',
    'breadcrumb'    => 'Visa & Immigration',
    'subtitle'      => 'Work permits, investor visas, family sponsorship, and Golden Residency — processed through LMRA and NPRA with zero guesswork.',
    'icon'          => 'globe',
    'intro_label'   => 'Visa & Immigration',
    'intro_heading' => 'Residency and Work Permits, Handled End-to-End',
    'intro_paragraphs' => [
        'Navigating Bahrain\'s visa system means dealing with the Labour Market Regulatory Authority (LMRA), the Nationality, Passports and Residence Affairs (NPRA), and GOSI — often in the right sequence and within strict timelines. We manage the entire journey for business owners, employees, and their families.',
        'From sponsoring your own investor visa to onboarding staff, renewing residence permits, or applying for Bahrain\'s 10-year Golden Residency, our team prepares the paperwork, books the medicals and biometrics, and tracks every approval so nothing falls through the cracks.',
        'We support GCC-based clients too — including Saudi business owners who live across the King Fahd Causeway — structuring residency so you can hold a Bahrain investor visa while keeping ties in your home market. We advise on the right mix of investor, work, and dependant visas for you and your team, and manage minimum-stay and renewal requirements.',
    ],
    'checklist' => [
        'Work visas and permits via LMRA',
        'Investor and business-owner residence visas',
        'Golden Residency (10-year) applications',
        'Family and dependant sponsorship',
        'Flexi Permit arrangements for freelancers',
        'Visa renewals, transfers, and cancellations',
    ],
    'panel' => [
        'heading'    => 'Visa Snapshot',
        'text'       => 'Common visa categories we process in the Kingdom of Bahrain.',
        'highlights' => [
            ['Work permit', 'LMRA'],
            ['Residence', 'NPRA'],
            ['Golden Residency', '10 years'],
            ['Investor visa', 'Self-sponsor'],
            ['Dependants', 'Spouse + children'],
        ],
    ],
    'offerings_label'   => 'What We Handle',
    'offerings_heading' => 'Full-Service Visa Processing',
    'offerings_intro'   => 'Every visa category, from a single work permit to your whole family\'s residency.',
    'offerings' => [
        ['icon' => 'briefcase', 'title' => 'Work Permits', 'desc' => 'LMRA work visa applications, employee onboarding, quota management, and renewals for your team.'],
        ['icon' => 'star', 'title' => 'Investor Visas', 'desc' => 'Self-sponsored residence visas for company owners and partners, linked to your commercial registration.'],
        ['icon' => 'shield', 'title' => 'Golden Residency', 'desc' => 'Eligibility assessment and application for Bahrain\'s 10-year Golden Residency for investors, talent, and retirees.'],
        ['icon' => 'users', 'title' => 'Family Sponsorship', 'desc' => 'Dependant visas for spouses, children, and parents, including medicals, biometrics, and CPR registration.'],
        ['icon' => 'globe', 'title' => 'Flexi Permits', 'desc' => 'Guidance and processing for the LMRA Flexi Permit, allowing eligible workers to be self-sponsored.'],
        ['icon' => 'document', 'title' => 'Renewals & Transfers', 'desc' => 'Timely renewals, visa transfers between sponsors, status changes, and cancellations done correctly.'],
    ],
    'process_heading' => 'How Your Visa Gets Approved',
    'process' => [
        ['title' => 'Eligibility & Documents', 'desc' => 'We confirm the right visa category, check eligibility, and prepare your application with all supporting documents.'],
        ['title' => 'LMRA / NPRA Submission', 'desc' => 'We submit through the correct authority, pay fees, and obtain the work permit or residence approval.'],
        ['title' => 'Medical & Biometrics', 'desc' => 'We schedule your medical examination, biometrics, and CPR (national ID) registration appointments.'],
        ['title' => 'Visa Issued', 'desc' => 'Your residence visa is stamped and your CPR issued — and we diarise renewals so you never overstay.'],
    ],
    'benefits' => [
        ['icon' => 'clock', 'title' => 'No Missed Deadlines', 'desc' => 'We track every expiry and renewal so your permits stay valid and you avoid fines or travel disruption.'],
        ['icon' => 'users', 'title' => 'Whole-Family Service', 'desc' => 'Owners, employees, and dependants handled together — one team coordinating every application.'],
        ['icon' => 'shield', 'title' => 'Right Category', 'desc' => 'We match you to the correct visa route the first time, avoiding rejections and re-submissions.'],
    ],
    'faqs' => [
        ['Can I sponsor my own visa as a business owner?', 'Yes. As the owner or partner of a Bahraini company, you can self-sponsor an investor residence visa linked to your commercial registration, and then sponsor visas for your employees and family members.'],
        ['What is Bahrain\'s Golden Residency Visa?', 'The Golden Residency is a 10-year renewable residence visa for qualifying investors, highly skilled talent, and retirees. Eligibility is based on property ownership, salary, business ownership, or pension thresholds — we assess your case and apply on your behalf.'],
        ['How long does a work visa take?', 'Once the LMRA work permit is approved and documents are in order, the residence visa, medical, and CPR steps typically complete within 1–2 weeks. We manage the sequence to minimise delays.'],
        ['Can I bring my family to Bahrain?', 'Yes. As a resident, you can sponsor dependant visas for your spouse and children (and parents in some cases), subject to salary and accommodation requirements. We handle the full dependant application.'],
        ['What is a Flexi Permit?', 'The Flexi Permit is an LMRA scheme that allows eligible expatriate workers to legally work and sponsor themselves without a specific employer. We advise on eligibility and process the application.'],
        ['Do GCC or Saudi nationals need a visa to work in Bahrain?', 'GCC nationals, including Saudis, do not need a residence visa to live or work in Bahrain and enjoy freedom of movement across the GCC. If you own a Bahraini company, we still handle your commercial registration, GOSI, and any permits your business or non-GCC staff require.'],
        ['Can I keep my Bahrain residence visa while living in Saudi Arabia?', 'Many investors split time between Bahrain and Saudi Arabia via the King Fahd Causeway. A Bahrain investor residence visa has minimum-stay and renewal conditions, which we explain up front and manage so your status stays valid.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
