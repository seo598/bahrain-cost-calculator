'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const config = require('../config/cost-calculator.json');
const engine = require('../js/cost-calculator-engine.js');

function calculate(overrides) {
    return engine.calculate(config, Object.assign({}, config.defaults, overrides || {}));
}

test('default estimate matches the audited live calculator', () => {
    const result = calculate();
    assert.equal(result.governmentFee, 471);
    assert.equal(result.professionalFee, 750);
    assert.equal(result.officeCost, 960);
    assert.equal(result.shareholderCost, 250);
    assert.equal(result.visaCost, 0);
    assert.equal(result.vatCost, 0);
    assert.equal(result.total, 2431);
    assert.equal(result.annualRenewal, 1185);
    assert.equal(result.timeline, '18 to 20 working days');
});

test('activity fee remains flat through three activities and adds BHD 100 thereafter', () => {
    assert.equal(calculate({ activityCount: 1 }).governmentFee, 471);
    assert.equal(calculate({ activityCount: 3 }).governmentFee, 471);
    assert.equal(calculate({ activityCount: 4 }).governmentFee, 571);
    assert.equal(calculate({ activityCount: 10 }).governmentFee, 1171);
});

test('every configured office is annualised exactly as the live calculator', () => {
    const expected = {
        warehouse: 4200,
        business_center: 960,
        incubator: 960,
        private_office: 3000,
        shop: 4800,
        virtual: 400
    };
    Object.entries(expected).forEach(([officeId, annual]) => {
        const result = calculate({ officeId });
        assert.equal(result.officeCost, annual, officeId);
        assert.equal(result.officeRenewal, annual, officeId);
    });
});

test('every company structure preserves the same current pricing output', () => {
    config.companyTypes.forEach((companyType) => {
        assert.equal(calculate({ companyType: companyType.id }).total, 2431, companyType.id);
    });
});

test('every package fee is read from central configuration', () => {
    config.packages.forEach((pkg) => {
        assert.equal(calculate({ packageId: pkg.id }).professionalFee, pkg.fee, pkg.id);
    });
});

test('shareholder and visa boundaries preserve setup and renewal rules', () => {
    const result = calculate({ shareholders: 10, visas: 10 });
    assert.equal(result.shareholderCost, 2500);
    assert.equal(result.visaCost, 2500);
    assert.equal(result.visaRenewal, 2250);
    assert.equal(result.annualRenewal, 3435);
});

test('VAT adds BHD 40 while bank assistance changes only the timeline', () => {
    const baseline = calculate();
    const vat = calculate({ services: { vat: true } });
    const bank = calculate({ services: { bank: true } });
    assert.equal(vat.total, baseline.total + 40);
    assert.equal(bank.total, baseline.total);
    assert.equal(bank.timeline, '25 to 30 working days including bank account assistance');
});

test('accounting and trademark remain quoted separately and excluded from total', () => {
    const baseline = calculate();
    const result = calculate({ services: { accounting: true, trademark: true } });
    assert.equal(result.total, baseline.total);
    assert.deepEqual(result.quotedItems.map((item) => item.id), ['accounting', 'trademark']);
});

test('one-time and recurring year-one subtotals reconcile to the setup total', () => {
    const result = calculate({ activityCount: 7, officeId: 'shop', visas: 3, services: { vat: true } });
    assert.equal(result.oneTimeFees + result.recurringYearOne, result.total);
});

test('maximum supported selection produces the expected audited total', () => {
    const result = calculate({
        activityCount: 10,
        officeId: 'warehouse',
        shareholders: 10,
        visas: 10,
        packageId: 'premier',
        services: { bank: true, vat: true, accounting: true, trademark: true }
    });
    assert.equal(result.total, 11611);
    assert.equal(result.annualRenewal, 6675);
    assert.equal(result.quotedItems.length, 2);
});

test('numeric inputs are clamped to configured limits', () => {
    const result = calculate({ activityCount: 999, shareholders: -4, visas: 99 });
    assert.equal(result.selection.activityCount, 10);
    assert.equal(result.selection.shareholders, 1);
    assert.equal(result.selection.visas, 10);
});

test('BHD and USD display use the configured conversion without changing source totals', () => {
    const result = calculate();
    assert.equal(engine.format(result.total, 'BHD', config), 'BHD 2,431');
    assert.equal(engine.format(result.total, 'USD', config), 'USD ' + Math.round(2431 * 2.6596).toLocaleString('en-US'));
    assert.equal(result.total, 2431);
});
