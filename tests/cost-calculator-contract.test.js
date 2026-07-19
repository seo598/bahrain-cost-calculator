'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '..');
const template = fs.readFileSync(path.join(root, 'page-cost-calculator.php'), 'utf8');
const app = fs.readFileSync(path.join(root, 'js', 'cost-calculator.js'), 'utf8');
const visual = fs.readFileSync(path.join(root, 'js', 'cost-calculator-3d.js'), 'utf8');
const styles = fs.readFileSync(path.join(root, 'css', 'cost-calculator.css'), 'utf8');
const premiumStyles = fs.readFileSync(path.join(root, 'css', 'cost-calculator-premium.css'), 'utf8');
const server = fs.readFileSync(path.join(root, 'inc', 'cost-calculator.php'), 'utf8');
const functionsPhp = fs.readFileSync(path.join(root, 'wordpress', 'functions-calculator.php'), 'utf8');
const staticDemo = fs.readFileSync(path.join(root, 'index.html'), 'utf8');
const config = require('../config/cost-calculator.json');

test('template exposes all eight named steps without forward skipping', () => {
    const steps = template.match(/data-step="[0-7]"/g) || [];
    assert.equal(steps.length, 8);
    assert.match(template, /\$step_names\s*=\s*\['Company', 'Activities', 'Office', 'People', 'Services', 'Package', 'Details', 'Result'\]/);
    assert.match(app, /button\.disabled = buttonIndex > highestStep/);
});

test('generated GitHub Pages demo mirrors the eight-step source', () => {
    const steps = staticDemo.match(/data-step="[0-7]"/g) || [];
    assert.equal(steps.length, 8);
    assert.match(staticDemo, /window\.fahdanCalculatorData/);
    assert.match(staticDemo, /\.\/js\/cost-calculator-engine\.js/);
    assert.match(staticDemo, /GitHub Pages demo does not transmit personal details/);
});

test('accessible progress, live estimate, errors, and business readiness file are present', () => {
    assert.match(template, /aria-label="Calculator progress"/);
    assert.match(template, /aria-live="polite"/);
    assert.match(template, /aria-describedby="ccPhoneHint ccPhoneError"/);
    assert.match(template, /class="cc-business-file"/);
    assert.match(template, /id="ccBusinessFileTitle"/);
    assert.match(styles, /prefers-reduced-motion/);
});

test('result exposes every requested conversion action', () => {
    ['ccDownloadPdf', 'ccRequestQuote', 'ccResultWhatsApp', 'ccEmailEstimate', 'ccEditSelections'].forEach((id) => {
        assert.match(template, new RegExp('id="' + id + '"'));
    });
    assert.match(template, /Speak to an Advisor/);
});

test('pricing is loaded from one JSON configuration shared by client and server', () => {
    assert.match(server, /config\/cost-calculator\.json/);
    assert.match(functionsPhp, /'config'\s*=>\s*fahdan_calculator_config\(\)/);
    assert.equal(config.government.components.reduce((sum, item) => sum + item.amount, 0), config.government.baseFee);
});

test('quote endpoint recalculates server-side, sanitizes fields, uses nonce and includes spam controls', () => {
    assert.match(server, /check_ajax_referer\('fahdan_calculator_nonce'/);
    assert.match(server, /fahdan_calculator_validate_selection/);
    assert.match(server, /fahdan_calculator_calculate\(\$raw_selection/);
    assert.match(server, /sanitize_textarea_field/);
    assert.match(server, /company_website/);
    assert.match(server, /set_transient/);
});

test('analytics event payloads do not include contact values', () => {
    const trackedBlocks = app.match(/track\([^;]+;/g) || [];
    trackedBlocks.forEach((block) => {
        assert.doesNotMatch(block, /ccName|ccEmail|ccPhone|nationality|notes/i);
    });
});

test('3D enhancement is lazy, motion-aware, and has no continuous render loop', () => {
    assert.match(app, /import\(data\.visualUrl\)/);
    assert.match(app, /prefers-reduced-motion/);
    assert.match(app, /connection && connection\.saveData/);
    assert.doesNotMatch(visual, /WebGL|three|setInterval/);
    assert.match(visual, /IntersectionObserver/);
});

test('mobile summary reserves safe-area space and does not replace the form controls', () => {
    assert.match(styles, /@media \(max-width: 767px\)/);
    assert.match(styles, /env\(safe-area-inset-bottom\)/);
    assert.match(template, /id="ccMobileSummary" aria-hidden="true"/);
    assert.match(template, /id="ccMobileNext"/);
    assert.match(premiumStyles, /env\(safe-area-inset-bottom\)/);
});

test('premium formation workspace synchronizes progress, selections, costs, and business readiness', () => {
    ['ccPanelProgress', 'ccPanelStatus', 'ccConfigCompany', 'ccConfigOffice', 'ccConfigPackage'].forEach((id) => {
        assert.match(template, new RegExp('id="' + id + '"'));
    });
    assert.match(app, /panelProgress\.style\.setProperty\('--cc-progress'/);
    assert.match(template, /id="ccCostMixBar"/);
    assert.match(template, /id="ccReadinessActivities"/);
    assert.match(app, /renderCostMix/);
    assert.match(app, /readinessActivities\.textContent/);
    assert.match(premiumStyles, /\.cc-formation-route/);
    assert.match(premiumStyles, /\.cc-business-file/);
    assert.match(premiumStyles, /\.cc-estimate-card/);
    assert.match(premiumStyles, /@media \(max-width: 767px\)/);
    assert.match(template, /data-activity-filter="foreign"/);
    assert.match(template, /class="cc-activity-card-inner"/);
    assert.match(app, /applyActivityFilters/);
    assert.match(app, /window\.innerWidth <= 1180/);
    assert.match(premiumStyles, /min-width: 768px\) and \(max-width: 1180px/);
});

test('keyboard and focus contracts cover selectable cards and step changes', () => {
    assert.equal((template.match(/<fieldset class="cc-step/g) || []).length, 8);
    assert.match(styles, /input:focus-visible \+ \.cc-option-card-inner/);
    assert.match(styles, /input:focus-visible \+ span/);
    assert.match(app, /heading\.focus\(\{ preventScroll: true \}\)/);
});

test('PDF and major integration failures have explicit fallbacks', () => {
    assert.match(app, /window\.print\(\)/);
    assert.match(app, /calculator_pdf_fallback_used/);
    assert.match(app, /calculator_form_submission_failure/);
    assert.match(app, /window\.location\.href = data\.contactUrl/);
    assert.match(app, /credentials: 'same-origin'/);
});

test('public preview mode redirects unavailable quote requests and explains data handling', () => {
    assert.match(template, /id="ccSubmissionNotice"/);
    assert.match(template, /Your details are not transmitted from GitHub Pages/);
    assert.match(app, /requestQuote\.textContent = 'Request on fahdan\.com'/);
    assert.match(app, /showStep\(0\)/);
});
