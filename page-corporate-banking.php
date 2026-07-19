<?php
/**
 * Template Name: Service — Corporate Banking
 * Recommended page slug: corporate-banking (child of "Services")
 */
$service = [
    'title'         => 'Corporate Bank Account Opening in Bahrain',
    'breadcrumb'    => 'Corporate Banking',
    'subtitle'      => 'Open a business bank account with Bahrain\'s leading national and international banks — with documentation, introductions, and KYC handled for you.',
    'icon'          => 'banknote',
    'intro_label'   => 'Corporate Banking',
    'intro_heading' => 'A Business Bank Account, Without the Back-and-Forth',
    'intro_paragraphs' => [
        'Opening a corporate bank account is the step that turns your new company into a trading business — but bank compliance and KYC requirements have made it the part founders find most frustrating. Incomplete files and the wrong bank for your profile are the usual causes of rejection and delay.',
        'We match you to the right bank for your activity, nationality, and transaction profile, prepare a complete KYC pack, and introduce you directly to relationship managers. From multi-currency accounts to payment gateways, we get you banking-ready quickly.',
        'We regularly help non-resident and GCC-based shareholders — including Saudi investors — satisfy bank KYC on a Bahrain corporate account. Because banks scrutinise cross-border ownership and source of funds closely, we prepare your file to pre-empt the questions a Saudi or overseas profile typically raises, improving your odds of a smooth approval.',
    ],
    'checklist' => [
        'Business bank account opening assistance',
        'Multi-currency account setup',
        'Introductions to leading Bahraini banks',
        'KYC and compliance documentation',
        'Payment gateway and merchant services',
        'Trade finance and letter-of-credit support',
    ],
    'panel' => [
        'heading'    => 'Banking Snapshot',
        'text'       => 'What to expect when opening a corporate account in Bahrain.',
        'highlights' => [
            ['Account types', 'Current / multi-ccy'],
            ['Typical timeline', '5–10 days'],
            ['Currencies', 'BHD, USD, EUR +'],
            ['Online banking', 'Standard'],
            ['Trade finance', 'Available'],
        ],
    ],
    'offerings_label'   => 'What We Handle',
    'offerings_heading' => 'Corporate Banking Support',
    'offerings_intro'   => 'From the first introduction to your first transaction, we smooth the entire account-opening journey.',
    'offerings' => [
        ['icon' => 'banknote', 'title' => 'Bank Matching', 'desc' => 'We recommend the banks most likely to onboard your company based on activity, ownership, and expected transactions.'],
        ['icon' => 'document', 'title' => 'KYC Preparation', 'desc' => 'A complete, bank-ready documentation pack — corporate documents, business plan, source of funds, and UBO details.'],
        ['icon' => 'users', 'title' => 'RM Introductions', 'desc' => 'Direct introductions to relationship managers at national and international banks operating in Bahrain.'],
        ['icon' => 'globe', 'title' => 'Multi-Currency Accounts', 'desc' => 'Setting up BHD and foreign-currency accounts so you can trade and hold funds across markets.'],
        ['icon' => 'check', 'title' => 'Payment Gateways', 'desc' => 'Guidance on merchant accounts and online payment gateway setup for e-commerce and service businesses.'],
        ['icon' => 'briefcase', 'title' => 'Trade Finance', 'desc' => 'Support with letters of credit, guarantees, and trade finance facilities for import/export businesses.'],
    ],
    'process_heading' => 'How We Get You Banking-Ready',
    'process' => [
        ['title' => 'Profile Assessment', 'desc' => 'We review your company, ownership, and expected activity to shortlist the banks best suited to your profile.'],
        ['title' => 'Document Pack', 'desc' => 'We assemble and review your full KYC pack so your application meets each bank\'s compliance requirements.'],
        ['title' => 'Bank Introduction', 'desc' => 'We arrange and accompany your meeting with the relationship manager and submit your application.'],
        ['title' => 'Account Activated', 'desc' => 'Once approved, your account, online banking, and cards are activated and ready for transactions.'],
    ],
    'benefits' => [
        ['icon' => 'check', 'title' => 'Higher Approval Odds', 'desc' => 'The right bank plus a complete, compliant file dramatically reduces the risk of rejection.'],
        ['icon' => 'rocket', 'title' => 'Faster Onboarding', 'desc' => 'Direct RM introductions and pre-checked documents shorten what is often the slowest step in setup.'],
        ['icon' => 'globe', 'title' => 'Banking Relationships', 'desc' => 'We work with national and international banks across Bahrain to find the best fit for your needs.'],
    ],
    'faqs' => [
        ['How long does it take to open a corporate account in Bahrain?', 'With a complete KYC pack and the right bank, accounts are typically opened within 5–10 business days. Complex ownership structures or high-risk activities can take longer.'],
        ['What documents do banks require?', 'Banks usually require your CR and commercial licence, MOA, board resolution, shareholder and UBO identification, proof of address, a business plan, and information on the source of funds. We prepare the complete pack.'],
        ['Can a 100% foreign-owned company open an account?', 'Yes. Foreign-owned Bahraini companies can open corporate accounts. The bank will conduct enhanced due diligence on the shareholders and the business activity, which we help you satisfy.'],
        ['Can I open a multi-currency account?', 'Yes. Most Bahraini banks offer current accounts in BHD and major foreign currencies such as USD and EUR, allowing you to transact and hold funds internationally.'],
        ['Do you guarantee the account will be approved?', 'No advisor can guarantee a bank\'s decision, as approval rests with the bank\'s compliance team. However, our bank-matching and complete documentation significantly improve your chances of a smooth approval.'],
        ['Can a Saudi or non-resident shareholder open a Bahrain corporate account?', 'Yes. Saudi and other non-resident shareholders can open a corporate account for a Bahraini company. Banks apply enhanced due diligence to cross-border ownership and source of funds, so a complete, well-documented KYC pack — which we prepare — is key to approval.'],
        ['Do I need to visit Bahrain in person to open the account?', 'Most banks require at least one in-person meeting or signing, though some steps can be handled remotely. For Saudi clients, a single visit over the King Fahd Causeway is usually enough — we schedule and accompany the meeting to make it efficient.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
