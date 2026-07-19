<?php
/**
 * Template Name: Industry — Healthcare & Medical
 * Recommended page slug: healthcare-medical (child of "Industries")
 */
$service = [
    'title'         => 'Business Setup for Healthcare & Medical',
    'breadcrumb'    => 'Healthcare & Medical',
    'subtitle'      => 'Open a clinic, pharmacy, or medical services company in Bahrain — with NHRA licensing and professional approvals managed end-to-end.',
    'icon'          => 'shield',
    'intro_label'   => 'Healthcare & Medical',
    'intro_heading' => 'Licensed Healthcare Setup, Done Properly',
    'intro_paragraphs' => [
        'Healthcare is one of Bahrain\'s most tightly regulated sectors. Clinics, pharmacies, medical centres, and allied-health businesses require approvals from the National Health Regulatory Authority (NHRA) alongside the standard commercial registration — and the sequence matters.',
        'We guide medical entrepreneurs and operators through both the commercial and regulatory tracks, coordinating facility requirements, professional licensing, and CR so your healthcare business opens on time and fully compliant.',
    ],
    'checklist' => [
        'Clinic, polyclinic, and medical centre setup',
        'Pharmacy and medical store licensing',
        'NHRA facility and professional approvals',
        'Healthcare activity codes on your CR',
        'Practitioner visa and credential support',
        'Facility and equipment compliance guidance',
    ],
    'panel' => [
        'heading'    => 'Sector Snapshot',
        'text'       => 'Key facts for healthcare businesses in Bahrain.',
        'highlights' => [
            ['Regulator', 'NHRA'],
            ['Foreign ownership', '100%*'],
            ['Facility approval', 'Required'],
            ['Pro. licensing', 'Per practitioner'],
            ['Income tax', '0%'],
        ],
    ],
    'offerings_label'   => 'How We Help',
    'offerings_heading' => 'From CR to NHRA Approval',
    'offerings_intro'   => 'We manage both the commercial and regulatory requirements unique to healthcare.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'Healthcare Licensing', 'desc' => 'CR with the correct medical activities and full coordination of NHRA facility licensing.'],
        ['icon' => 'shield', 'title' => 'NHRA Approvals', 'desc' => 'Managing facility, equipment, and professional approval requirements with the regulator.'],
        ['icon' => 'users', 'title' => 'Practitioner Visas', 'desc' => 'Residence visas and work permits for doctors, nurses, pharmacists, and allied health staff.'],
        ['icon' => 'building', 'title' => 'Facility Compliance', 'desc' => 'Guidance on premises, layout, and equipment standards required for your category of facility.'],
        ['icon' => 'check', 'title' => 'Credential Support', 'desc' => 'Assistance with attestation and verification of medical qualifications and credentials.'],
        ['icon' => 'scale', 'title' => 'Ongoing Compliance', 'desc' => 'Renewals and compliance management to keep your facility and professional licences valid.'],
    ],
    'benefits' => [
        ['icon' => 'shield', 'title' => 'Regulatory Expertise', 'desc' => 'We know the NHRA process and sequence it correctly so approvals are not delayed.'],
        ['icon' => 'check', 'title' => 'One Coordinated Track', 'desc' => 'Commercial and regulatory steps managed together, not as disconnected processes.'],
        ['icon' => 'clock', 'title' => 'On-Time Opening', 'desc' => 'Careful planning of facility and licensing requirements keeps your launch date realistic.'],
    ],
    'faqs' => [
        ['Do I need NHRA approval to open a clinic in Bahrain?', 'Yes. Healthcare facilities such as clinics, pharmacies, and medical centres require licensing from the National Health Regulatory Authority (NHRA) in addition to a commercial registration. We coordinate both.'],
        ['Can foreigners own a medical business in Bahrain?', 'Many healthcare activities allow foreign ownership, though some categories carry specific conditions or professional requirements. We confirm ownership rules for your exact activity during the review.'],
        ['Do practitioners need individual licences?', 'Yes. Doctors, nurses, pharmacists, and allied health professionals require individual NHRA licensing. We support credential attestation and the professional licensing process alongside visas.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
