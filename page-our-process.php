<?php
/**
 * Template Name: Our Process
 * Recommended page slug: our-process (top-level page; grouped under the About menu)
 */
get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php bsb_breadcrumbs(); ?>
        <h1>Our Process</h1>
        <p>A clear, transparent path from first conversation to a fully operational business in Bahrain — with you informed at every step.</p>
    </div>
</section>

<section class="process-section section-padding">
    <div class="container">
        <div class="section-header" data-reveal="up">
            <span class="section-label">How We Work</span>
            <h2>From Enquiry to Launch in 6 Steps</h2>
            <p>We have refined our process over years of company formations so it is predictable, compliant, and fast.</p>
        </div>
        <div class="process-timeline" id="processTimeline">
            <div class="process-line"><div class="process-line-fill" id="processLineFill"></div></div>
            <?php
            $steps = [
                ['Free Consultation', 'We learn your business goals, recommend the right entity structure and activities, and give you a transparent, itemised cost breakdown — with no obligation.'],
                ['Proposal & Onboarding', 'You receive a written proposal covering scope, timeline, professional fees, and government charges. Once approved, a dedicated account manager is assigned to your file.'],
                ['Document Preparation', 'We draft your Memorandum of Association, resolutions, and powers of attorney, and arrange notarisation and attestation. You simply review and sign.'],
                ['Registration & Licensing', 'We submit your CR application through Sijilat, clear ministry approvals, and obtain your commercial licence — typically within 1–3 business days.'],
                ['Banking & Visas', 'We introduce you to suitable banks, prepare your KYC pack, and process investor and employee residence visas through LMRA and NPRA.'],
                ['Operational Launch & Support', 'With your office, GOSI, and Tamkeen registration in place, you are ready to trade. We continue to support renewals and ongoing compliance.'],
            ];
            foreach ($steps as $i => $step) : ?>
                <div class="process-step" data-reveal="up">
                    <div class="process-dot"><div class="process-dot-inner"></div></div>
                    <div class="process-step-number"><?php printf('STEP %02d', $i + 1); ?></div>
                    <h3><?php echo esc_html($step[0]); ?></h3>
                    <p><?php echo esc_html($step[1]); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- What you provide vs what we handle -->
<section class="section-padding" style="background:var(--bg-light);">
    <div class="container">
        <div class="about-grid">
            <div>
                <span class="section-label">Your Part</span>
                <h2>What We Need From You</h2>
                <p>We keep your involvement minimal and clear. To get started, you typically provide:</p>
                <div class="entity-features" style="margin-top:20px;">
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>Passport copies of all shareholders and directors</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>A short description of your intended business activities</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>Proposed company names (in order of preference)</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>Proof of address and any required attested documents</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>Signatures on the documents we prepare for you</span></div>
                </div>
            </div>
            <div>
                <span class="section-label">Our Part</span>
                <h2>What We Handle</h2>
                <p>Everything else. Once we have your documents, we manage the entire process end-to-end:</p>
                <div class="entity-features" style="margin-top:20px;">
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>Entity structuring and activity-code selection</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>Drafting, notarisation, and attestation of documents</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>CR application and ministry approvals via Sijilat</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>Bank introductions, KYC, and visa processing</span></div>
                    <div class="entity-feature"><?php echo bsb_icon('check'); ?><span>GOSI, Tamkeen, and ongoing compliance</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
