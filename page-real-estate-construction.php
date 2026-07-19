<?php
/**
 * Template Name: Industry — Real Estate & Construction
 * Recommended page slug: real-estate-construction (child of "Industries")
 */
$service = [
    'title'         => 'Business Setup for Real Estate & Construction',
    'breadcrumb'    => 'Real Estate & Construction',
    'subtitle'      => 'Contracting, real estate brokerage, and property development companies in Bahrain — set up with the correct classifications and regulator approvals.',
    'icon'          => 'building',
    'intro_label'   => 'Real Estate & Construction',
    'intro_heading' => 'Build on the Right Foundations',
    'intro_paragraphs' => [
        'Bahrain\'s ongoing infrastructure and property development creates strong demand for contractors, developers, and real estate professionals. These activities are regulated — contracting carries classification grades, and real estate brokerage requires RERA registration — so getting the structure right from the start is essential.',
        'We set up construction and real estate companies with the correct activities, support contractor classification, and coordinate RERA requirements so you can bid, broker, and build without compliance gaps.',
    ],
    'checklist' => [
        'Contracting and construction licences',
        'Real estate brokerage (RERA) setup',
        'Property development companies',
        'Contractor classification support',
        'MEP, fit-out, and specialised trades',
        'Project staff visas and labour permits',
    ],
    'panel' => [
        'heading'    => 'Sector Snapshot',
        'text'       => 'Key considerations for property and construction businesses.',
        'highlights' => [
            ['Brokerage regulator', 'RERA'],
            ['Contractor grading', 'By classification'],
            ['Foreign ownership', '100%*'],
            ['Income tax', '0%'],
            ['Labour permits', 'LMRA'],
        ],
    ],
    'offerings_label'   => 'How We Help',
    'offerings_heading' => 'Setup for Builders & Brokers',
    'offerings_intro'   => 'Whether you contract, develop, or broker, we set up the right entity and licences.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'Construction Licences', 'desc' => 'CR with the correct contracting and building activities, including specialised trades and MEP.'],
        ['icon' => 'scale', 'title' => 'Contractor Classification', 'desc' => 'Guidance on the classification and grading needed to bid for projects of different sizes.'],
        ['icon' => 'building', 'title' => 'Real Estate Brokerage', 'desc' => 'Setup and RERA registration for real estate brokerage and property management firms.'],
        ['icon' => 'briefcase', 'title' => 'Development Companies', 'desc' => 'Structuring property development and investment vehicles with appropriate activities.'],
        ['icon' => 'users', 'title' => 'Labour & Visas', 'desc' => 'Work permits and visas for engineers, project managers, and site labour through LMRA.'],
        ['icon' => 'shield', 'title' => 'Compliance', 'desc' => 'Renewals, classification maintenance, and regulatory compliance for your licences.'],
    ],
    'benefits' => [
        ['icon' => 'check', 'title' => 'Right Classification', 'desc' => 'We align your activities and grading so you can bid for the projects you target.'],
        ['icon' => 'scale', 'title' => 'Regulator Coordination', 'desc' => 'RERA and contracting requirements handled alongside your commercial registration.'],
        ['icon' => 'rocket', 'title' => 'Growing Market', 'desc' => 'Position your business to serve Bahrain\'s active infrastructure and real estate pipeline.'],
    ],
    'faqs' => [
        ['What licence do I need for a contracting company?', 'A Commercial Registration with the relevant construction and contracting activities, plus the appropriate contractor classification depending on the project sizes you intend to undertake. We handle both.'],
        ['Do real estate brokers need RERA registration?', 'Yes. Real estate brokerage and property management activities are regulated by RERA (the Real Estate Regulatory Authority) and require registration in addition to your CR. We coordinate the process.'],
        ['Can a foreigner own a construction or real estate company?', 'Many of these activities allow foreign ownership, though specific conditions can apply to certain real estate and contracting categories. We confirm the rules for your exact activity.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
