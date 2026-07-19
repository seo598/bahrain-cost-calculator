'use strict';

/**
 * Exhaustive parity sweep: proves js/cost-calculator-engine.js reproduces the
 * production fahdan.com/cost-calculator calc() (transcribed verbatim below
 * from the live page source, audited 2026-07-19) across the entire supported
 * input space, plus invariants and normalization edge cases.
 */

const test = require('node:test');
const assert = require('node:assert/strict');
const config = require('../config/cost-calculator.json');
const engine = require('../js/cost-calculator-engine.js');

/* ------------------------------------------------------------------ *
 * Live production reference (transcribed from fahdan.com inline JS).
 * ------------------------------------------------------------------ */
const LIVE_DATA = {
    officeTypes: [
        { id: 'warehouse', monthly: 350 },
        { id: 'business_center', monthly: 80 },
        { id: 'incubator', monthly: 80 },
        { id: 'private_office', monthly: 250 },
        { id: 'shop', monthly: 400 },
        { id: 'virtual', monthly: null, annual: 400 }
    ],
    packages: [
        { id: 'essential', fee: 350 },
        { id: 'professional', fee: 500 },
        { id: 'enterprise', fee: 600 },
        { id: 'executive', fee: 750 },
        { id: 'premier', fee: 1200 }
    ],
    baseGovernmentFee: 471,
    shareholderRate: 250,
    visaRate: 250,
    vatCostIfYes: 40,
    licenseRenewal: 200,
    bcciRenewal: 25,
    visaRenewalRate: 225,
    fxBhdToUsd: 2.6596
};

function liveCalc(state) {
    const n = state.activityCount;
    const govFee = LIVE_DATA.baseGovernmentFee + (n > 3 ? (n - 3) * 100 : 0);
    const pkg = LIVE_DATA.packages.find((p) => p.id === state.packageId);
    const professionalFee = pkg ? pkg.fee : 0;
    const office = LIVE_DATA.officeTypes.find((o) => o.id === state.officeId);
    const officeCost = office.id === 'virtual' ? office.annual : office.monthly * 12;
    const shareholderCost = state.shareholders * LIVE_DATA.shareholderRate;
    const visaCost = state.visas * LIVE_DATA.visaRate;
    const vatCost = state.services.vat === 'yes' ? LIVE_DATA.vatCostIfYes : 0;
    const total = govFee + professionalFee + officeCost + shareholderCost + visaCost + vatCost;
    const visaRenewal = state.visas > 0 ? state.visas * LIVE_DATA.visaRenewalRate : 0;
    const annualRenewal = LIVE_DATA.licenseRenewal + LIVE_DATA.bcciRenewal + officeCost + visaRenewal;
    const timeline = state.services.bank === 'yes'
        ? '25 to 30 working days including bank account assistance'
        : '18 to 20 working days';
    return { govFee, professionalFee, officeCost, shareholderCost, visaCost, vatCost, total, annualRenewal, timeline };
}

/* ------------------------------------------------------------------ */

test('full input space matches the live production calculator', () => {
    const companyTypes = config.companyTypes.map((t) => t.id);
    const offices = config.offices.map((o) => o.id);
    const packages = config.packages.map((p) => p.id);
    const serviceCombos = [];
    for (let mask = 0; mask < 16; mask++) {
        serviceCombos.push({
            bank: !!(mask & 1),
            vat: !!(mask & 2),
            accounting: !!(mask & 4),
            trademark: !!(mask & 8)
        });
    }

    let combos = 0;
    for (const companyType of companyTypes)
    for (const officeId of offices)
    for (const packageId of packages)
    for (let activityCount = 1; activityCount <= 10; activityCount++)
    for (const shareholders of [1, 2, 5, 10])
    for (const visas of [0, 1, 5, 10])
    for (const services of serviceCombos) {
        const state = { companyType, officeId, packageId, activityCount, shareholders, visas, services, selectedActivities: [] };
        const a = engine.calculate(config, state);
        const b = liveCalc({
            activityCount,
            packageId,
            officeId,
            shareholders,
            visas,
            services: { vat: services.vat ? 'yes' : 'no', bank: services.bank ? 'yes' : 'no' }
        });
        combos++;

        assert.equal(a.governmentFee, b.govFee, 'governmentFee ' + JSON.stringify(state));
        assert.equal(a.professionalFee, b.professionalFee, 'professionalFee ' + JSON.stringify(state));
        assert.equal(a.officeCost, b.officeCost, 'officeCost ' + JSON.stringify(state));
        assert.equal(a.shareholderCost, b.shareholderCost, 'shareholderCost ' + JSON.stringify(state));
        assert.equal(a.visaCost, b.visaCost, 'visaCost ' + JSON.stringify(state));
        assert.equal(a.vatCost, b.vatCost, 'vatCost ' + JSON.stringify(state));
        assert.equal(a.total, b.total, 'total ' + JSON.stringify(state));
        assert.equal(a.annualRenewal, b.annualRenewal, 'annualRenewal ' + JSON.stringify(state));
        assert.equal(a.timeline, b.timeline, 'timeline ' + JSON.stringify(state));

        // Invariants
        assert.equal(a.oneTimeFees + a.recurringYearOne, a.total, 'one-time + recurring reconciles ' + JSON.stringify(state));
        assert.ok(a.total > 0, 'total is never zero');
    }

    assert.equal(combos, 5 * 6 * 5 * 10 * 4 * 4 * 16);
});

test('government components reconcile with the configured base fee', () => {
    const sum = config.government.components.reduce((s, c) => s + c.amount, 0);
    assert.equal(sum, config.government.baseFee);
});

test('config integrity: unique ids, valid pricing modes, one popular package', () => {
    const uniq = (items) => new Set(items.map((i) => i.id)).size === items.length;
    assert.ok(uniq(config.companyTypes) && uniq(config.offices) && uniq(config.packages) && uniq(config.services) && uniq(config.activities));
    const modes = ['one_time', 'timeline_only', 'quoted_separately'];
    config.services.forEach((s) => assert.ok(modes.includes(s.pricingMode), s.id));
    assert.equal(config.packages.filter((p) => p.popular).length, 1);
    config.offices.forEach((o) => assert.ok(o.annual !== null || o.monthly !== null, o.id));
});

test('quoted-separately services never change any monetary output', () => {
    const base = engine.calculate(config, config.defaults);
    const withQuoted = engine.calculate(config, Object.assign({}, config.defaults, {
        services: { bank: false, vat: false, accounting: true, trademark: true }
    }));
    ['governmentFee', 'professionalFee', 'officeCost', 'shareholderCost', 'visaCost', 'vatCost', 'total', 'annualRenewal'].forEach((k) => {
        assert.equal(withQuoted[k], base[k], k);
    });
    assert.equal(withQuoted.quotedItems.length, 2);
});

test('normalization falls back to defaults for unknown ids and non-numeric counts', () => {
    const state = engine.normalize(config, {
        companyType: 'unknown',
        officeId: 'nope',
        packageId: '',
        activityCount: 'abc',
        shareholders: null,
        visas: 'x',
        services: { vat: 'yes', bank: 1, accounting: 'true', trademark: 0 },
        selectedActivities: ['trading', 'bogus', 'trading']
    });
    assert.equal(state.companyType, config.defaults.companyType);
    assert.equal(state.officeId, config.defaults.officeId);
    assert.equal(state.packageId, config.defaults.packageId);
    assert.equal(state.activityCount, config.defaults.activityCount);
    assert.equal(state.shareholders, config.defaults.shareholders);
    assert.equal(state.visas, config.defaults.visas);
    assert.deepEqual(state.services, { bank: true, vat: true, accounting: true, trademark: false });
    assert.deepEqual(state.selectedActivities, ['trading']);
    assert.equal(state.currency, 'BHD');
});

test('summary text carries totals, timeline and quoted items without personal data', () => {
    const result = engine.calculate(config, Object.assign({}, config.defaults, {
        selectedActivities: ['trading', 'healthcare'],
        services: { bank: true, vat: true, accounting: true, trademark: false }
    }));
    const text = engine.summaryText(config, result);
    assert.match(text, /Estimated setup investment: BHD 2,471/);
    assert.match(text, /25 to 30 working days/);
    assert.match(text, /Trading, Healthcare/);
    assert.match(text, /Quoted separately: Accounting/);
    assert.match(text, /subject to confirmation/i);
});
