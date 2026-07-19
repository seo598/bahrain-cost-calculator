<?php
/**
 * Template Name: Service — Commercial Registration
 * Recommended page slug: commercial-registration (child of "Services")
 */
$service = [
    'title'         => 'Commercial Registration (CR) in Bahrain',
    'breadcrumb'    => 'Commercial Registration',
    'subtitle'      => 'Get a new CR, add activities, or handle your CR renewal in Bahrain through Sijilat with expert handling — from activity selection to licence collection.',
    'icon'          => 'document',
    'intro_label'   => 'Commercial Registration',
    'intro_heading' => 'Your Licence to Trade in Bahrain',
    'intro_paragraphs' => [
        'The Commercial Registration (CR) is the foundation of every Bahraini business — it is your official licence to operate, issued by the Ministry of Industry and Commerce through the Sijilat portal. Getting the right commercial activities on your CR from the outset saves you from costly amendments and approval delays later.',
        'We manage the full CR lifecycle: new applications, activity additions, amendments, address changes, ownership transfers, and annual renewals. Our team knows exactly which activities require external approvals and how to package your application so it clears the first time.',
        'Already trading? CR renewal in Bahrain is due every year, and a lapsed registration can trigger fines and block government transactions. We track your renewal date, settle any outstanding requirements, and renew your CR through Sijilat before it expires — so your licence stays valid without you lifting a finger.',
    ],
    'checklist' => [
        'New CR applications submitted via Sijilat',
        'Optimal commercial activity code selection',
        'Activity additions and CR amendments',
        'Trade name registration and protection',
        'Ownership transfers and capital changes',
        'Annual renewal and compliance management',
    ],
    'panel' => [
        'heading'    => 'CR Essentials',
        'text'       => 'Key facts about commercial registration in the Kingdom of Bahrain.',
        'highlights' => [
            ['Issuing portal', 'Sijilat'],
            ['Regulator', 'MOICT'],
            ['Standard approval', '1–3 days'],
            ['Renewal cycle', 'Annual'],
            ['Activities per CR', 'Multiple'],
        ],
    ],
    'offerings_label'   => 'What We Handle',
    'offerings_heading' => 'End-to-End CR Services',
    'offerings_intro'   => 'Everything related to your commercial registration, managed by specialists who deal with Sijilat every day.',
    'offerings' => [
        ['icon' => 'document', 'title' => 'New CR Applications', 'desc' => 'Complete preparation and submission of your commercial registration through Sijilat, including all supporting documents and clearances.'],
        ['icon' => 'check', 'title' => 'Activity Selection', 'desc' => 'Guidance on choosing the right ISIC-based commercial activities so your CR covers what you do today and where you plan to grow.'],
        ['icon' => 'scale', 'title' => 'CR Amendments', 'desc' => 'Adding or removing activities, changing your trade name, updating capital, or amending shareholders and managers.'],
        ['icon' => 'building', 'title' => 'External Approvals', 'desc' => 'Securing approvals from regulators such as the CBB, NHRA, or the Ministry of Information when your activity requires them.'],
        ['icon' => 'globe', 'title' => 'Ownership Transfers', 'desc' => 'Handling share transfers, partner additions, and changes of ownership with the correct legal documentation.'],
        ['icon' => 'clock', 'title' => 'Renewals & Reminders', 'desc' => 'Proactive management of your annual CR renewal so your licence never lapses and you avoid penalties.'],
    ],
    'process_heading' => 'How We Process Your CR',
    'process' => [
        ['title' => 'Activity & Eligibility Review', 'desc' => 'We confirm the commercial activities you need, check ownership eligibility, and identify any external approvals required.'],
        ['title' => 'Document Assembly', 'desc' => 'We prepare your MOA, lease/address proof, and shareholder documents and verify everything against Sijilat requirements.'],
        ['title' => 'Sijilat Submission', 'desc' => 'We submit and track your application, respond to any queries from MOICT, and obtain the necessary clearances.'],
        ['title' => 'Licence Issued', 'desc' => 'Your CR and commercial licence are issued — and we set you up with renewal reminders so you stay compliant.'],
    ],
    'benefits' => [
        ['icon' => 'check', 'title' => 'Right First Time', 'desc' => 'Correct activities and documentation mean approvals without rejections, rework, or wasted government fees.'],
        ['icon' => 'rocket', 'title' => 'Faster Approvals', 'desc' => 'We know which activities trigger external approvals and pre-empt them, so your CR clears quickly.'],
        ['icon' => 'shield', 'title' => 'Stay Compliant', 'desc' => 'Renewal tracking and amendment support keep your CR valid and matched to your real business activities.'],
    ],
    'faqs' => [
        ['What is a Commercial Registration (CR) in Bahrain?', 'A CR is the official business licence issued by the Ministry of Industry and Commerce through the Sijilat portal. It identifies your company, its legal form, owners, and the commercial activities it is permitted to carry out.'],
        ['How long does it take to get a CR?', 'A standard CR can be issued in 1–3 business days once documents are ready and any required external approvals are obtained. Activities that need regulator sign-off may take longer.'],
        ['Can I add more activities to my CR later?', 'Yes. Activities can be added at any time through a CR amendment, provided you meet any conditions or external approvals tied to the new activity. We handle the full amendment process.'],
        ['How often must a CR be renewed?', 'Commercial Registrations in Bahrain are renewed annually. We track your renewal date and manage the process so your licence does not lapse and you avoid late penalties.'],
        ['How do I renew my CR in Bahrain?', 'CR renewal in Bahrain is done through the Sijilat portal. You must clear any outstanding requirements (such as a valid address/lease and any activity-specific approvals), pay the renewal fee, and confirm your details. We handle the entire renewal on your behalf and remind you before each due date.'],
        ['How much does CR renewal cost in Bahrain?', 'CR renewal fees depend on your legal form and the commercial activities on your registration, and additional fees may apply where an activity requires an external approval. We give you an exact renewal cost up front with no hidden charges before we proceed.'],
        ['Do all activities allow 100% foreign ownership?', 'Most activities permit 100% foreign ownership following the 2022 reforms, but a small number of restricted activities still require Bahraini participation. We confirm this during your activity review.'],
    ],
];
get_header();
include locate_template('template-parts/service-detail.php');
get_footer();
