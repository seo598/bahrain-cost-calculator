(function (root, factory) {
    var api = factory();
    if (typeof module === 'object' && module.exports) {
        module.exports = api;
    }
    if (root) {
        root.FahdanCalculatorEngine = api;
    }
}(typeof globalThis !== 'undefined' ? globalThis : this, function () {
    'use strict';

    function find(items, id) {
        return (items || []).find(function (item) {
            return item.id === id;
        }) || null;
    }

    function integer(value, min, max, fallback) {
        var parsed = parseInt(value, 10);
        if (!Number.isFinite(parsed)) {
            parsed = fallback;
        }
        return Math.max(min, Math.min(max, parsed));
    }

    function enabled(value) {
        return value === true || value === 1 || value === '1' || value === 'yes' || value === 'true';
    }

    function normalize(config, input) {
        var defaults = config.defaults || {};
        var source = input || {};
        var companyType = find(config.companyTypes, source.companyType) ? source.companyType : defaults.companyType;
        var officeId = find(config.offices, source.officeId) ? source.officeId : defaults.officeId;
        var packageId = find(config.packages, source.packageId) ? source.packageId : defaults.packageId;
        var activityIds = (config.activities || []).map(function (activity) { return activity.id; });
        var selectedActivities = Array.isArray(source.selectedActivities) ? source.selectedActivities : defaults.selectedActivities;
        var services = {};

        (config.services || []).forEach(function (service) {
            var raw = source.services && Object.prototype.hasOwnProperty.call(source.services, service.id)
                ? source.services[service.id]
                : defaults.services && defaults.services[service.id];
            services[service.id] = enabled(raw);
        });

        return {
            companyType: companyType,
            activityCount: integer(
                source.activityCount,
                config.limits.activities.min,
                config.limits.activities.max,
                defaults.activityCount
            ),
            selectedActivities: Array.from(new Set((selectedActivities || []).filter(function (id) {
                return activityIds.indexOf(id) !== -1;
            }))),
            officeId: officeId,
            shareholders: integer(
                source.shareholders,
                config.limits.shareholders.min,
                config.limits.shareholders.max,
                defaults.shareholders
            ),
            visas: integer(
                source.visas,
                config.limits.visas.min,
                config.limits.visas.max,
                defaults.visas
            ),
            services: services,
            packageId: packageId,
            currency: source.currency === 'USD' ? 'USD' : 'BHD'
        };
    }

    function calculate(config, input) {
        if (!config || !config.government || !config.people) {
            throw new Error('Calculator configuration is unavailable.');
        }

        var state = normalize(config, input);
        var office = find(config.offices, state.officeId);
        var pkg = find(config.packages, state.packageId);
        var type = find(config.companyTypes, state.companyType);
        var additionalActivities = Math.max(0, state.activityCount - config.government.includedActivities);
        var governmentFee = config.government.baseFee
            + (additionalActivities * config.government.additionalActivityFee);
        var officeCost = office.annual !== null && typeof office.annual !== 'undefined'
            ? office.annual
            : office.monthly * 12;
        var professionalFee = pkg ? pkg.fee : 0;
        var shareholderCost = state.shareholders * config.people.shareholderRate;
        var visaCost = state.visas * config.people.visaRate;
        var vatService = find(config.services, 'vat');
        var vatCost = state.services.vat && vatService ? vatService.fee : 0;
        var total = governmentFee + professionalFee + officeCost + shareholderCost + visaCost + vatCost;
        var visaRenewal = state.visas * config.people.visaRenewalRate;
        var annualRenewal = config.renewal.license + config.renewal.bcci + officeCost + visaRenewal;
        var selectedServices = (config.services || []).filter(function (service) {
            return state.services[service.id];
        });
        var quotedItems = selectedServices.filter(function (service) {
            return service.pricingMode === 'quoted_separately';
        });
        var timelineOnlyItems = selectedServices.filter(function (service) {
            return service.pricingMode === 'timeline_only';
        });
        var governmentComponents = config.government.components.map(function (item) {
            return {
                id: item.id,
                name: item.name,
                amount: item.amount,
                frequency: item.frequency,
                status: 'included'
            };
        });

        if (additionalActivities > 0) {
            governmentComponents.push({
                id: 'additional_activities',
                name: 'Additional Activity Licensing (' + additionalActivities + ' × BHD '
                    + config.government.additionalActivityFee + ')',
                amount: additionalActivities * config.government.additionalActivityFee,
                frequency: 'annual',
                status: 'included'
            });
        }

        var oneTimeGovernment = governmentComponents.reduce(function (sum, item) {
            return sum + (item.frequency === 'one_time' || item.frequency === 'refundable' ? item.amount : 0);
        }, 0);
        var recurringGovernment = governmentComponents.reduce(function (sum, item) {
            return sum + (item.frequency === 'annual' ? item.amount : 0);
        }, 0);
        var oneTimeFees = oneTimeGovernment + professionalFee + shareholderCost + visaCost + vatCost;
        var recurringYearOne = recurringGovernment + officeCost;

        return {
            selection: state,
            companyType: type,
            office: office,
            package: pkg,
            governmentFee: governmentFee,
            professionalFee: professionalFee,
            officeCost: officeCost,
            shareholderCost: shareholderCost,
            visaCost: visaCost,
            vatCost: vatCost,
            total: total,
            licenseRenewal: config.renewal.license,
            bcciRenewal: config.renewal.bcci,
            officeRenewal: officeCost,
            visaRenewal: visaRenewal,
            annualRenewal: annualRenewal,
            timeline: state.services.bank ? config.timeline.withBank : config.timeline.standard,
            additionalActivities: additionalActivities,
            selectedServices: selectedServices,
            quotedItems: quotedItems,
            timelineOnlyItems: timelineOnlyItems,
            governmentComponents: governmentComponents,
            oneTimeFees: oneTimeFees,
            recurringYearOne: recurringYearOne,
            breakdown: [
                { id: 'government', category: 'Government-related fees', label: 'Government fees', amount: governmentFee, frequency: 'mixed', status: 'included' },
                { id: 'professional', category: 'Professional service fees', label: 'Professional fees (' + pkg.name + ')', amount: professionalFee, frequency: 'one_time', status: 'included' },
                { id: 'office', category: 'Office-related costs', label: 'Office cost (' + office.name + ', 1 year)', amount: officeCost, frequency: 'annual', status: 'included' },
                { id: 'shareholders', category: 'Shareholder-related costs', label: 'Shareholder cost (' + state.shareholders + ' × BHD ' + config.people.shareholderRate + ')', amount: shareholderCost, frequency: 'one_time', status: 'included' },
                { id: 'visas', category: 'Visa-related costs', label: 'Visa cost (' + state.visas + ' × BHD ' + config.people.visaRate + ')', amount: visaCost, frequency: 'one_time', status: state.visas > 0 ? 'included' : 'not_selected' },
                { id: 'vat', category: 'Additional services', label: 'VAT registration', amount: vatCost, frequency: 'one_time', status: state.services.vat ? 'included' : 'not_selected' }
            ],
            renewalBreakdown: [
                { id: 'license_renewal', label: 'License renewal', amount: config.renewal.license },
                { id: 'bcci_renewal', label: 'BCCI membership renewal', amount: config.renewal.bcci },
                { id: 'office_renewal', label: 'Office renewal (' + office.name + ', 1 year)', amount: officeCost },
                { id: 'visa_renewal', label: 'Visa renewal (' + state.visas + ' × BHD ' + config.people.visaRenewalRate + ')', amount: visaRenewal, hidden: state.visas === 0 }
            ]
        };
    }

    function format(amount, currency, config) {
        var selected = currency === 'USD' ? 'USD' : 'BHD';
        var value = selected === 'USD' ? amount * config.currency.bhdToUsd : amount;
        return selected + ' ' + Math.round(value).toLocaleString('en-US');
    }

    function selectedNames(config, ids) {
        return (ids || []).map(function (id) {
            var item = find(config.activities, id);
            return item ? item.name : '';
        }).filter(Boolean);
    }

    function summaryText(config, result) {
        var currency = result.selection.currency;
        var activityNames = selectedNames(config, result.selection.selectedActivities);
        var serviceNames = result.selectedServices.map(function (service) { return service.name; });
        var quotedNames = result.quotedItems.map(function (service) { return service.name; });

        return [
            'FAHDAN BAHRAIN COMPANY FORMATION ESTIMATE',
            '',
            'Company structure: ' + result.companyType.name,
            'Activity count: ' + result.selection.activityCount,
            'Selected activity categories: ' + (activityNames.length ? activityNames.join(', ') : 'Not specified'),
            'Office: ' + result.office.name,
            'Shareholders: ' + result.selection.shareholders,
            'Employee visas: ' + result.selection.visas,
            'Package: ' + result.package.name,
            'Additional services: ' + (serviceNames.length ? serviceNames.join(', ') : 'None selected'),
            '',
            'Government fees: ' + format(result.governmentFee, currency, config),
            'Professional fees: ' + format(result.professionalFee, currency, config),
            'Office cost: ' + format(result.officeCost, currency, config),
            'Shareholder cost: ' + format(result.shareholderCost, currency, config),
            'Visa cost: ' + format(result.visaCost, currency, config),
            'VAT registration: ' + format(result.vatCost, currency, config),
            'Estimated setup investment: ' + format(result.total, currency, config),
            'Estimated annual renewal: ' + format(result.annualRenewal, currency, config),
            'Estimated timeline: ' + result.timeline,
            'Quoted separately: ' + (quotedNames.length ? quotedNames.join(', ') : 'None'),
            '',
            'Indicative estimate only. Final costs remain subject to confirmation.'
        ].join('\n');
    }

    return {
        calculate: calculate,
        find: find,
        format: format,
        normalize: normalize,
        summaryText: summaryText
    };
}));
