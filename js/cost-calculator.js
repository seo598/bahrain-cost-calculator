(function () {
    'use strict';

    var data = window.fahdanCalculatorData || {};
    var config = data.config;
    var engine = window.FahdanCalculatorEngine;
    var form = document.getElementById('ccForm');

    if (!form || !config || !engine) {
        return;
    }

    var steps = Array.prototype.slice.call(form.querySelectorAll('.cc-step'));
    var progressButtons = Array.prototype.slice.call(document.querySelectorAll('[data-progress-step]'));
    var currentStep = 0;
    var highestStep = 0;
    var started = false;
    var estimateCompleted = false;
    var quoteSent = false;
    var calculatorVisible = false;
    var visualController = null;
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var state = engine.normalize(config, config.defaults);
    var result = engine.calculate(config, state);
    var moneyAnimations = new WeakMap();

    var els = {
        announcer: document.getElementById('ccAnnouncer'),
        counter: document.getElementById('ccStepCounter'),
        percent: document.getElementById('ccProgressPercent'),
        progressFill: document.getElementById('ccProgressFill'),
        back: document.getElementById('ccBack'),
        next: document.getElementById('ccNext'),
        formNav: document.getElementById('ccFormNav'),
        total: document.getElementById('ccTotal'),
        alternateTotal: document.getElementById('ccAlternateTotal'),
        renewal: document.getElementById('ccRenewal'),
        timeline: document.getElementById('ccTimeline'),
        breakdownRows: document.getElementById('ccBreakdownRows'),
        breakdown: document.getElementById('ccBreakdown'),
        breakdownToggle: document.getElementById('ccBreakdownToggle'),
        mobile: document.getElementById('ccMobileSummary'),
        mobileTotal: document.getElementById('ccMobileTotal'),
        mobileNext: document.getElementById('ccMobileNext'),
        quoteStatus: document.getElementById('ccQuoteStatus'),
        requestQuote: document.getElementById('ccRequestQuote'),
        downloadPdf: document.getElementById('ccDownloadPdf'),
        emailEstimate: document.getElementById('ccEmailEstimate'),
        resultWhatsApp: document.getElementById('ccResultWhatsApp'),
        panelProgress: document.getElementById('ccPanelProgress'),
        panelProgressValue: document.getElementById('ccPanelProgressValue'),
        panelStep: document.getElementById('ccPanelStep'),
        panelStatus: document.getElementById('ccPanelStatus'),
        configCompany: document.getElementById('ccConfigCompany'),
        configOffice: document.getElementById('ccConfigOffice'),
        configPackage: document.getElementById('ccConfigPackage'),
        costMixLead: document.getElementById('ccCostMixLead'),
        costGovernment: document.getElementById('ccCostGovernment'),
        costOffice: document.getElementById('ccCostOffice'),
        costPeople: document.getElementById('ccCostPeople'),
        costSupport: document.getElementById('ccCostSupport'),
        readinessCount: document.getElementById('ccReadinessCount'),
        readinessLegal: document.getElementById('ccReadinessLegal'),
        readinessActivities: document.getElementById('ccReadinessActivities'),
        readinessOffice: document.getElementById('ccReadinessOffice'),
        readinessPeople: document.getElementById('ccReadinessPeople'),
        readinessServices: document.getElementById('ccReadinessServices'),
        readinessSupport: document.getElementById('ccReadinessSupport'),
        submissionNotice: document.getElementById('ccSubmissionNotice')
    };

    function all(selector, scope) {
        return Array.prototype.slice.call((scope || document).querySelectorAll(selector));
    }

    function track(eventName, parameters) {
        var safe = Object.assign({ calculator_version: config.version }, parameters || {});
        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, safe);
        } else {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push(Object.assign({ event: eventName }, safe));
        }
    }

    function markStarted(source) {
        if (started) {
            return;
        }
        started = true;
        track('calculator_started', { source: source || 'interaction' });
    }

    function selectedRadio(name) {
        var selected = form.querySelector('input[name="' + name + '"]:checked');
        return selected ? selected.value : '';
    }

    function selectedChecks(name) {
        return all('input[name="' + name + '"]:checked', form).map(function (input) {
            return input.value;
        });
    }

    function readState() {
        var serviceState = {};
        (config.services || []).forEach(function (service) {
            serviceState[service.id] = selectedChecks('services[]').indexOf(service.id) !== -1;
        });

        state = engine.normalize(config, {
            companyType: selectedRadio('companyType'),
            activityCount: document.getElementById('ccActivityCount').value,
            selectedActivities: selectedChecks('selectedActivities[]'),
            officeId: selectedRadio('officeId'),
            shareholders: document.getElementById('ccShareholders').value,
            visas: document.getElementById('ccVisas').value,
            services: serviceState,
            packageId: selectedRadio('packageId'),
            currency: state.currency
        });
        result = engine.calculate(config, state);
        return result;
    }

    function money(amount, currency) {
        return engine.format(amount, currency || state.currency, config);
    }

    function animateMoney(element, amount, currency) {
        if (!element) {
            return;
        }
        var previous = parseFloat(element.dataset.amount || amount);
        var existing = moneyAnimations.get(element);
        if (existing) {
            window.cancelAnimationFrame(existing);
        }
        if (reducedMotion || previous === amount) {
            element.textContent = money(amount, currency);
            element.dataset.amount = amount;
            return;
        }
        var start = window.performance.now();
        var duration = 230;
        function frame(now) {
            var progress = Math.min(1, (now - start) / duration);
            var eased = 1 - Math.pow(1 - progress, 3);
            var value = previous + ((amount - previous) * eased);
            element.textContent = money(value, currency);
            if (progress < 1) {
                moneyAnimations.set(element, window.requestAnimationFrame(frame));
            } else {
                element.dataset.amount = amount;
                moneyAnimations.delete(element);
            }
        }
        moneyAnimations.set(element, window.requestAnimationFrame(frame));
    }

    function statusLabel(item) {
        if (item.status === 'not_selected') {
            return 'Not selected';
        }
        if (item.frequency === 'annual') {
            return 'Annual · included';
        }
        if (item.frequency === 'mixed') {
            return 'One-time, annual and refundable components';
        }
        return 'One-time · included';
    }

    function makeBreakdownRow(label, value, note, className) {
        var row = document.createElement('div');
        var copy = document.createElement('span');
        var amount = document.createElement('strong');
        row.className = 'cc-breakdown-row' + (className ? ' ' + className : '');
        copy.textContent = label;
        if (note) {
            var small = document.createElement('small');
            small.textContent = note;
            copy.appendChild(small);
        }
        amount.textContent = value;
        row.appendChild(copy);
        row.appendChild(amount);
        return row;
    }

    function renderBreakdown() {
        if (!els.breakdownRows) {
            return;
        }
        els.breakdownRows.textContent = '';
        result.breakdown.forEach(function (item) {
            var value = item.status === 'not_selected' ? 'Not selected' : money(item.amount);
            els.breakdownRows.appendChild(makeBreakdownRow(
                item.label,
                value,
                statusLabel(item),
                item.status === 'not_selected' ? 'is-muted' : ''
            ));
        });

        result.timelineOnlyItems.forEach(function (service) {
            els.breakdownRows.appendChild(makeBreakdownRow(
                service.name,
                'Timeline only',
                'Selected · no fee added by this calculator',
                ''
            ));
        });

        result.quotedItems.forEach(function (service) {
            els.breakdownRows.appendChild(makeBreakdownRow(
                service.name,
                'Quoted separately',
                'Selected · excluded from total',
                'is-quoted'
            ));
        });

        (config.services || []).filter(function (service) {
            return !state.services[service.id] && service.pricingMode === 'quoted_separately';
        }).forEach(function (service) {
            els.breakdownRows.appendChild(makeBreakdownRow(
                service.name,
                'Not selected',
                'Optional',
                'is-muted'
            ));
        });

        var summary = document.createElement('div');
        summary.className = 'cc-breakdown-summary';
        [
            ['One-time & refundable', result.oneTimeFees],
            ['Year-one recurring', result.recurringYearOne]
        ].forEach(function (entry) {
            var block = document.createElement('div');
            var label = document.createElement('span');
            var value = document.createElement('strong');
            label.textContent = entry[0];
            value.textContent = money(entry[1]);
            block.appendChild(label);
            block.appendChild(value);
            summary.appendChild(block);
        });
        els.breakdownRows.appendChild(summary);
    }

    function renderImpacts() {
        var activityNote = document.getElementById('ccActivityFeeNote');
        var activityFee = config.government.components.find(function (item) {
            return item.id === 'activity_licensing';
        }).amount + (result.additionalActivities * config.government.additionalActivityFee);
        if (activityNote) {
            activityNote.textContent = 'Activity licensing in estimate: ' + money(activityFee, 'BHD');
        }

        var shareholderImpact = document.getElementById('ccShareholderImpact');
        var visaImpact = document.getElementById('ccVisaImpact');
        if (shareholderImpact) {
            shareholderImpact.textContent = '+' + money(result.shareholderCost, 'BHD') + ' setup cost';
        }
        if (visaImpact) {
            visaImpact.textContent = state.visas
                ? '+' + money(result.visaCost, 'BHD') + ' setup · +' + money(result.visaRenewal, 'BHD') + ' renewal'
                : 'No employee visa cost selected';
        }

        all('[data-office-impact]').forEach(function (node) {
            var office = engine.find(config.offices, node.dataset.officeImpact);
            var annual = office.annual !== null && typeof office.annual !== 'undefined' ? office.annual : office.monthly * 12;
            node.textContent = '+' + money(annual, 'BHD') + ' in year one';
        });
        all('[data-package-impact]').forEach(function (node) {
            var pkg = engine.find(config.packages, node.dataset.packageImpact);
            node.textContent = '+' + money(pkg.fee, 'BHD') + ' professional fee';
        });
    }

    function renderCostMix() {
        var costGroups = [
            { key: 'government', label: 'Government', amount: result.governmentFee, output: els.costGovernment },
            { key: 'office', label: 'Address', amount: result.officeCost, output: els.costOffice },
            { key: 'people', label: 'People', amount: result.shareholderCost + result.visaCost, output: els.costPeople },
            { key: 'support', label: 'FAHDAN & services', amount: result.professionalFee + result.vatCost, output: els.costSupport }
        ];
        var total = Math.max(1, result.total);
        var largest = costGroups[0];

        costGroups.forEach(function (group) {
            var segment = document.querySelector('[data-cost-segment="' + group.key + '"]');
            var percent = (group.amount / total) * 100;
            if (segment) {
                segment.style.width = percent.toFixed(2) + '%';
                segment.title = group.label + ': ' + money(group.amount) + ' (' + Math.round(percent) + '%)';
            }
            if (group.output) {
                group.output.textContent = money(group.amount);
            }
            if (group.amount > largest.amount) {
                largest = group;
            }
        });

        if (els.costMixLead) {
            els.costMixLead.textContent = largest.label + ' is ' + Math.round((largest.amount / total) * 100) + '% of setup';
        }
    }

    function renderVisualState() {
        var layerKeys = ['legal', 'activities', 'office', 'people', 'services', 'support'];
        var phaseNames = {
            legal: 'Structure',
            activities: 'Activities',
            office: 'Address',
            people: 'People',
            services: 'Services',
            support: 'Support'
        };
        var currentKey = currentStep <= 5 ? layerKeys[currentStep] : null;
        layerKeys.forEach(function (key, index) {
            var active = highestStep >= index || currentStep >= index;
            all('[data-visual-item="' + key + '"], [data-tower-layer="' + key + '"]').forEach(function (node) {
                node.classList.toggle('is-active', active);
                node.classList.toggle('is-current', key === currentKey);
                var status = node.querySelector('.cc-requirement-state');
                if (status) {
                    status.textContent = key === currentKey ? 'Now' : (active ? 'Mapped' : 'Next');
                }
            });
        });

        var selectedActivityRecords = state.selectedActivities.map(function (id) {
            return engine.find(config.activities, id);
        }).filter(Boolean);
        var hasOwnershipCondition = selectedActivityRecords.some(function (activity) {
            return activity.gcc;
        });
        var serviceNames = result.selectedServices.map(function (service) {
            return service.name.replace(' assistance', '').replace(' registration', '');
        });
        var mapped = Math.min(layerKeys.length, highestStep);

        if (els.readinessCount) {
            els.readinessCount.textContent = mapped + ' mapped' + (currentKey ? ' · ' + phaseNames[currentKey] + ' now' : ' · File ready');
        }
        if (els.readinessLegal) {
            els.readinessLegal.textContent = result.companyType.shortName || result.companyType.name;
        }
        if (els.readinessActivities) {
            els.readinessActivities.textContent = state.activityCount + (state.activityCount === 1 ? ' activity' : ' activities')
                + ' · ' + (selectedActivityRecords.length ? selectedActivityRecords.length + ' categorised' : 'Categories pending')
                + (hasOwnershipCondition ? ' · GCC condition' : '');
        }
        if (els.readinessOffice) {
            els.readinessOffice.textContent = result.office.name + ' · ' + money(result.officeCost) + '/year';
        }
        if (els.readinessPeople) {
            els.readinessPeople.textContent = state.shareholders + (state.shareholders === 1 ? ' shareholder' : ' shareholders')
                + ' · ' + state.visas + (state.visas === 1 ? ' visa' : ' visas');
        }
        if (els.readinessServices) {
            els.readinessServices.textContent = serviceNames.length ? serviceNames.join(' · ') : 'Core setup only';
        }
        if (els.readinessSupport) {
            els.readinessSupport.textContent = result.package.name + ' · ' + money(result.professionalFee);
        }
        if (visualController && typeof visualController.update === 'function') {
            visualController.update({
                currentStep: currentStep,
                highestStep: highestStep,
                result: result
            });
        }
    }

    function appendDefinition(list, term, description) {
        var item = document.createElement('div');
        var dt = document.createElement('dt');
        var dd = document.createElement('dd');
        dt.textContent = term;
        dd.textContent = description;
        item.appendChild(dt);
        item.appendChild(dd);
        list.appendChild(item);
    }

    function renderResult() {
        var activityNames = state.selectedActivities.map(function (id) {
            var activity = engine.find(config.activities, id);
            return activity ? activity.name : '';
        }).filter(Boolean);
        var serviceNames = result.selectedServices.map(function (service) {
            return service.name;
        });
        var quotedNames = result.quotedItems.map(function (service) {
            return service.name;
        });

        animateMoney(document.getElementById('ccResultTotal'), result.total, state.currency);
        document.getElementById('ccResultUsd').textContent = state.currency === 'BHD'
            ? 'Approximately ' + money(result.total, 'USD')
            : 'Base calculation ' + money(result.total, 'BHD');
        document.getElementById('ccResultRenewal').textContent = money(result.annualRenewal);
        document.getElementById('ccResultTimeline').textContent = result.timeline;

        var selection = document.getElementById('ccSelectionSummary');
        selection.textContent = '';
        appendDefinition(selection, 'Company structure', result.companyType.name);
        appendDefinition(selection, 'Activities', state.activityCount + ' licensed · ' + (activityNames.length ? activityNames.join(', ') : 'categories not specified'));
        appendDefinition(selection, 'Office', result.office.name);
        appendDefinition(selection, 'People', state.shareholders + ' shareholder(s) · ' + state.visas + ' employee visa(s)');
        appendDefinition(selection, 'Package', result.package.name);
        appendDefinition(selection, 'Additional services', serviceNames.length ? serviceNames.join(', ') : 'None selected');
        appendDefinition(selection, 'Quoted separately', quotedNames.length ? quotedNames.join(', ') : 'None');
        appendDefinition(selection, 'Configuration', config.version);

        var breakdown = document.getElementById('ccResultBreakdown');
        breakdown.textContent = '';
        result.breakdown.filter(function (item) {
            return item.status !== 'not_selected';
        }).forEach(function (item) {
            var row = document.createElement('div');
            var label = document.createElement('span');
            var value = document.createElement('strong');
            row.className = 'cc-result-row';
            label.textContent = item.label;
            value.textContent = money(item.amount);
            row.appendChild(label);
            row.appendChild(value);
            breakdown.appendChild(row);
        });
        result.quotedItems.forEach(function (service) {
            var row = document.createElement('div');
            var label = document.createElement('span');
            var value = document.createElement('strong');
            row.className = 'cc-result-row';
            label.textContent = service.name;
            value.textContent = 'Quoted separately';
            row.appendChild(label);
            row.appendChild(value);
            breakdown.appendChild(row);
        });
        var totalRow = document.createElement('div');
        var totalLabel = document.createElement('span');
        var totalValue = document.createElement('strong');
        totalRow.className = 'cc-result-row is-total';
        totalLabel.textContent = 'Estimated setup investment';
        totalValue.textContent = money(result.total);
        totalRow.appendChild(totalLabel);
        totalRow.appendChild(totalValue);
        breakdown.appendChild(totalRow);
    }

    function updateShareLinks() {
        var summary = engine.summaryText(config, result);
        if (els.resultWhatsApp) {
            els.resultWhatsApp.href = 'https://wa.me/' + data.whatsapp + '?text='
                + encodeURIComponent('Hello FAHDAN,\n\n' + summary + '\n\nI would like to discuss this estimate.');
        }
        if (els.emailEstimate) {
            els.emailEstimate.href = 'mailto:?subject='
                + encodeURIComponent('FAHDAN Bahrain company formation estimate')
                + '&body=' + encodeURIComponent(summary);
        }
    }

    var storageKey = 'fahdanCalculator:' + config.version;

    function saveSession() {
        // Selections only — contact details are deliberately never stored.
        try {
            window.sessionStorage.setItem(storageKey, JSON.stringify({
                state: state,
                step: currentStep,
                highest: highestStep,
                at: Date.now()
            }));
        } catch (error) {
            /* storage unavailable (private mode) — continue without persistence */
        }
    }

    function restoreSession() {
        try {
            var raw = window.sessionStorage.getItem(storageKey);
            if (!raw) {
                return null;
            }
            var saved = JSON.parse(raw);
            if (!saved || !saved.state || (Date.now() - (saved.at || 0)) > 3600000) {
                return null;
            }
            return saved;
        } catch (error) {
            return null;
        }
    }

    function applyStateToForm(savedState) {
        var normalized = engine.normalize(config, savedState);
        [['companyType', normalized.companyType], ['officeId', normalized.officeId], ['packageId', normalized.packageId]].forEach(function (entry) {
            var input = form.querySelector('input[name="' + entry[0] + '"][value="' + entry[1] + '"]');
            if (input) {
                input.checked = true;
            }
        });
        document.getElementById('ccActivityCount').value = normalized.activityCount;
        document.getElementById('ccShareholders').value = normalized.shareholders;
        document.getElementById('ccVisas').value = normalized.visas;
        all('input[name="selectedActivities[]"]', form).forEach(function (input) {
            input.checked = normalized.selectedActivities.indexOf(input.value) !== -1;
        });
        all('input[name="services[]"]', form).forEach(function (input) {
            input.checked = !!normalized.services[input.value];
        });
        all('#ccCurrencySwitch button').forEach(function (button) {
            var active = button.dataset.currency === normalized.currency;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        state = normalized;
    }

    function render() {
        readState();
        animateMoney(els.total, result.total, state.currency);
        els.alternateTotal.textContent = state.currency === 'BHD'
            ? 'Approximately ' + money(result.total, 'USD')
            : 'Base calculation ' + money(result.total, 'BHD');
        els.renewal.textContent = money(result.annualRenewal);
        els.timeline.textContent = result.timeline;
        els.mobileTotal.textContent = money(result.total);
        if (els.configCompany) {
            els.configCompany.textContent = result.companyType.shortName || result.companyType.name;
        }
        if (els.configOffice) {
            els.configOffice.textContent = result.office.name;
        }
        if (els.configPackage) {
            els.configPackage.textContent = result.package.name + ' support';
        }
        renderCostMix();
        renderBreakdown();
        renderImpacts();
        renderVisualState();
        renderResult();
        updateShareLinks();
        saveSession();
    }

    function setButtonLabel(button, text, includeArrow) {
        button.textContent = text;
        if (includeArrow) {
            var span = document.createElement('span');
            span.setAttribute('aria-hidden', 'true');
            span.textContent = ' →';
            button.appendChild(span);
        }
    }

    function updateMobileBar() {
        var visible = window.innerWidth <= 1180 && calculatorVisible && currentStep < steps.length - 1;
        els.mobile.classList.toggle('is-visible', visible);
        els.mobile.setAttribute('aria-hidden', visible ? 'false' : 'true');
        if (visible) {
            document.body.classList.add('cc-mobile-bar-active');
        } else {
            document.body.classList.remove('cc-mobile-bar-active');
        }
    }

    function showStep(index, options) {
        var settings = options || {};
        var nextIndex = Math.max(0, Math.min(steps.length - 1, index));
        currentStep = nextIndex;
        highestStep = Math.max(highestStep, currentStep);

        steps.forEach(function (step, stepIndex) {
            var active = stepIndex === currentStep;
            step.hidden = !active;
            step.classList.toggle('is-active', active);
        });

        progressButtons.forEach(function (button, buttonIndex) {
            var current = buttonIndex === currentStep;
            var complete = buttonIndex < currentStep || buttonIndex < highestStep;
            button.disabled = buttonIndex > highestStep;
            button.classList.toggle('is-current', current);
            button.classList.toggle('is-complete', complete && !current);
            if (current) {
                button.setAttribute('aria-current', 'step');
            } else {
                button.removeAttribute('aria-current');
            }
        });

        var progress = Math.round(((currentStep + 1) / steps.length) * 100);
        els.counter.textContent = 'Step ' + (currentStep + 1) + ' of ' + steps.length;
        els.percent.textContent = progress + '% complete';
        els.progressFill.style.width = progress + '%';
        if (els.panelProgress) {
            els.panelProgress.style.setProperty('--cc-progress', progress + '%');
        }
        if (els.panelProgressValue) {
            els.panelProgressValue.textContent = progress;
        }
        if (els.panelStep) {
            els.panelStep.textContent = currentStep === steps.length - 1
                ? 'Blueprint complete'
                : 'Decision ' + String(currentStep + 1).padStart(2, '0');
        }
        if (els.panelStatus) {
            els.panelStatus.textContent = progressButtons[currentStep].querySelector('.cc-progress-name').textContent;
        }
        els.back.hidden = currentStep === 0;
        els.formNav.hidden = false;
        els.next.hidden = currentStep === steps.length - 1;
        setButtonLabel(els.next, currentStep === 6 ? 'View full estimate' : 'Continue', true);
        setButtonLabel(els.mobileNext, currentStep === 6 ? 'View result' : 'Continue', false);

        render();
        els.announcer.textContent = 'Step ' + (currentStep + 1) + ' of ' + steps.length + ': '
            + progressButtons[currentStep].querySelector('.cc-progress-name').textContent;

        if (currentStep === steps.length - 1 && !estimateCompleted) {
            estimateCompleted = true;
            track('calculator_estimate_completed', {
                activity_count: state.activityCount,
                office_type: state.officeId,
                package: state.packageId
            });
        }

        if (!settings.initial) {
            var heading = steps[currentStep].querySelector('.cc-step-heading, .cc-result-hero h2');
            window.setTimeout(function () {
                if (heading) {
                    heading.focus({ preventScroll: true });
                }
            }, reducedMotion ? 0 : 180);
            var workspace = document.querySelector('.cc-workspace');
            var top = workspace.getBoundingClientRect().top;
            if (top < 80 || top > window.innerHeight * .72) {
                var header = document.querySelector('.site-header');
                var progressNav = document.querySelector('.cc-progress');
                var headerHeight = header ? header.getBoundingClientRect().height : 0;
                var stickyProgress = progressNav && window.getComputedStyle(progressNav).position === 'sticky';
                var progressHeight = stickyProgress ? progressNav.getBoundingClientRect().height : 0;
                var targetTop = window.scrollY + top - headerHeight - progressHeight - 18;
                window.scrollTo({
                    top: Math.max(0, targetTop),
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });
            }
        }
        updateMobileBar();
    }

    function completeCurrentStep() {
        markStarted('navigation');
        track('calculator_step_completed', {
            step_number: currentStep + 1,
            step_name: progressButtons[currentStep].querySelector('.cc-progress-name').textContent
        });
        showStep(currentStep + 1);
    }

    function clampQuantity(input) {
        var min = parseInt(input.min, 10);
        var max = parseInt(input.max, 10);
        var value = parseInt(input.value, 10);
        if (!Number.isFinite(value)) {
            value = min;
        }
        input.value = Math.max(min, Math.min(max, value));
    }

    all('[data-quantity]').forEach(function (control) {
        var input = control.querySelector('input');
        all('[data-quantity-action]', control).forEach(function (button) {
            button.addEventListener('click', function () {
                var direction = button.dataset.quantityAction === 'increase' ? 1 : -1;
                var value = parseInt(input.value, 10);
                if (!Number.isFinite(value)) {
                    value = parseInt(input.min, 10);
                }
                input.value = value + direction;
                clampQuantity(input);
                input.dispatchEvent(new Event('input', { bubbles: true }));
            });
        });
        input.addEventListener('blur', function () {
            clampQuantity(input);
            render();
        });
    });

    form.addEventListener('input', function (event) {
        markStarted('form_input');
        if (event.target.closest('.cc-contact-grid')) {
            return;
        }
        render();
    });

    form.addEventListener('change', function (event) {
        if (!event.target.closest('.cc-contact-grid')) {
            render();
            track('calculator_option_selected', {
                step_number: currentStep + 1,
                field: event.target.name ? event.target.name.replace('[]', '') : 'unknown'
            });
        }
        updateGccNotice();
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (currentStep < steps.length - 1) {
            completeCurrentStep();
        }
    });

    els.next.addEventListener('click', completeCurrentStep);
    els.mobileNext.addEventListener('click', completeCurrentStep);
    els.back.addEventListener('click', function () {
        showStep(currentStep - 1);
    });

    progressButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var index = parseInt(button.dataset.progressStep, 10);
            if (index <= highestStep) {
                showStep(index);
            }
        });
    });

    all('[data-cc-start]').forEach(function (link) {
        link.addEventListener('click', function () {
            markStarted('hero_cta');
            showStep(0);
        });
    });

    all('[data-cc-advisor]').forEach(function (link) {
        link.addEventListener('click', function () {
            track('calculator_advisor_contact_clicked', { step_number: currentStep + 1 });
        });
    });

    function updateGccNotice() {
        var selected = selectedChecks('selectedActivities[]');
        var hasGcc = selected.some(function (id) {
            var activity = engine.find(config.activities, id);
            return activity && activity.gcc;
        });
        document.getElementById('ccGccNotice').hidden = !hasGcc;
    }

    var activitySearch = document.getElementById('ccActivitySearch');
    var activityFilter = 'all';

    function applyActivityFilters() {
        var query = activitySearch.value.trim().toLowerCase();
        var visible = 0;
        all('.cc-activity-card', document.getElementById('ccActivityGrid')).forEach(function (card) {
            var matchesQuery = !query || card.dataset.activitySearch.indexOf(query) !== -1;
            var matchesRule = activityFilter === 'all' || card.dataset.activityRule === activityFilter;
            var matches = matchesQuery && matchesRule;
            card.hidden = !matches;
            if (matches) {
                visible += 1;
            }
        });
        document.getElementById('ccActivityEmpty').hidden = visible !== 0;
    }

    activitySearch.addEventListener('input', applyActivityFilters);

    all('[data-activity-filter]').forEach(function (button) {
        button.addEventListener('click', function () {
            activityFilter = button.dataset.activityFilter || 'all';
            all('[data-activity-filter]').forEach(function (candidate) {
                var active = candidate === button;
                candidate.classList.toggle('is-active', active);
                candidate.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            applyActivityFilters();
            track('calculator_activity_filter_changed', { filter: activityFilter });
        });
    });

    all('#ccCurrencySwitch button').forEach(function (button) {
        button.addEventListener('click', function () {
            state.currency = button.dataset.currency === 'USD' ? 'USD' : 'BHD';
            all('#ccCurrencySwitch button').forEach(function (candidate) {
                var active = candidate === button;
                candidate.classList.toggle('is-active', active);
                candidate.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            render();
            track('calculator_currency_changed', { currency: state.currency });
        });
    });

    els.breakdownToggle.addEventListener('click', function () {
        var expanded = els.breakdownToggle.getAttribute('aria-expanded') === 'true';
        els.breakdownToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        els.breakdown.hidden = expanded;
    });

    // Inline validation on blur: format problems surface immediately, while
    // required-ness is only enforced when a quotation is actually requested.
    [
        ['ccName', function (value) {
            return value.length > 120 ? 'Please keep your name under 120 characters.' : '';
        }],
        ['ccEmail', function (value, input) {
            return value && !input.validity.valid ? 'Enter a valid email address.' : '';
        }],
        ['ccPhone', function (value) {
            if (!value) {
                return '';
            }
            var digits = value.replace(/\D/g, '');
            return value.charAt(0) !== '+' || digits.length < 7 || digits.length > 15
                ? 'Enter an international number beginning with +.'
                : '';
        }],
        ['ccNotes', function (value) {
            return value.length > 2000 ? 'Please keep notes under 2,000 characters.' : '';
        }]
    ].forEach(function (entry) {
        var input = document.getElementById(entry[0]);
        if (!input) {
            return;
        }
        input.addEventListener('blur', function () {
            var message = entry[1](input.value.trim(), input);
            var error = document.getElementById(entry[0] + 'Error');
            if (message) {
                input.setAttribute('aria-invalid', 'true');
            } else {
                input.removeAttribute('aria-invalid');
            }
            if (error) {
                error.textContent = message;
            }
        });
        input.addEventListener('input', function () {
            if (input.getAttribute('aria-invalid') === 'true') {
                input.removeAttribute('aria-invalid');
                var error = document.getElementById(entry[0] + 'Error');
                if (error) {
                    error.textContent = '';
                }
            }
        });
    });

    function clearFieldErrors() {
        all('.cc-error', form).forEach(function (node) {
            node.textContent = '';
        });
        all('[aria-invalid="true"]', form).forEach(function (node) {
            node.removeAttribute('aria-invalid');
        });
    }

    function setFieldError(id, message) {
        var input = document.getElementById(id);
        var error = document.getElementById(id + 'Error');
        if (input) {
            input.setAttribute('aria-invalid', 'true');
        }
        if (error) {
            error.textContent = message;
        }
    }

    function validateQuoteDetails() {
        clearFieldErrors();
        var name = document.getElementById('ccName');
        var email = document.getElementById('ccEmail');
        var phone = document.getElementById('ccPhone');
        var notes = document.getElementById('ccNotes');
        var consent = document.getElementById('ccConsent');
        var phoneDigits = phone.value.replace(/\D/g, '');
        var firstInvalid = null;

        if (!name.value.trim()) {
            setFieldError('ccName', 'Enter your full name.');
            firstInvalid = firstInvalid || name;
        }
        if (!email.value.trim() || !email.validity.valid) {
            setFieldError('ccEmail', 'Enter a valid email address.');
            firstInvalid = firstInvalid || email;
        }
        if (phone.value.trim().charAt(0) !== '+' || phoneDigits.length < 7 || phoneDigits.length > 15) {
            setFieldError('ccPhone', 'Enter an international number beginning with +.');
            firstInvalid = firstInvalid || phone;
        }
        if (notes.value.length > 2000) {
            setFieldError('ccNotes', 'Please keep notes under 2,000 characters.');
            firstInvalid = firstInvalid || notes;
        }
        if (!consent.checked) {
            setFieldError('ccConsent', 'Consent is required before FAHDAN can contact you.');
            firstInvalid = firstInvalid || consent;
        }

        if (firstInvalid) {
            track('calculator_validation_error', { field: firstInvalid.name || firstInvalid.id, step_number: 7 });
            showStep(6);
            window.setTimeout(function () { firstInvalid.focus(); }, reducedMotion ? 0 : 200);
            return false;
        }
        return true;
    }

    function requestOfficialQuote() {
        if (quoteSent) {
            return;
        }
        if (!data.ajaxUrl) {
            track('calculator_form_submission_unavailable', { step_number: 8 });
            window.location.href = data.contactUrl || 'https://fahdan.com/contact/';
            return;
        }
        if (!validateQuoteDetails()) {
            els.quoteStatus.className = 'cc-quote-status is-error';
            els.quoteStatus.textContent = 'Add the required contact details in step 7, then request the quotation again.';
            return;
        }

        var payload = new FormData();
        payload.append('action', 'fahdan_calculator_quote');
        payload.append('nonce', data.nonce);
        payload.append('name', document.getElementById('ccName').value.trim());
        payload.append('email', document.getElementById('ccEmail').value.trim());
        payload.append('phone', document.getElementById('ccPhone').value.trim());
        payload.append('nationality', document.getElementById('ccNationality').value.trim());
        payload.append('start_timeline', document.getElementById('ccStartTimeline').value);
        payload.append('notes', document.getElementById('ccNotes').value.trim());
        payload.append('company_website', document.getElementById('ccWebsite').value);
        payload.append('consent', document.getElementById('ccConsent').checked ? '1' : '0');
        payload.append('selection', JSON.stringify(state));

        els.requestQuote.disabled = true;
        els.requestQuote.textContent = 'Sending…';
        els.quoteStatus.className = 'cc-quote-status';
        els.quoteStatus.textContent = 'Securely sending your selections to FAHDAN…';
        track('calculator_official_quote_requested', { step_number: 8 });

        window.fetch(data.ajaxUrl, {
            method: 'POST',
            body: payload,
            credentials: 'same-origin'
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        }).then(function (response) {
            if (!response.ok || !response.body.success) {
                var message = response.body && response.body.data && response.body.data.message
                    ? response.body.data.message
                    : 'The quotation request could not be sent.';
                throw new Error(message);
            }
            quoteSent = true;
            els.requestQuote.textContent = 'Quotation requested';
            els.quoteStatus.className = 'cc-quote-status is-success';
            els.quoteStatus.textContent = response.body.data.message;
            track('calculator_form_submission_success', { step_number: 8 });
        }).catch(function (error) {
            els.requestQuote.disabled = false;
            els.requestQuote.textContent = 'Request Official Quotation';
            els.quoteStatus.className = 'cc-quote-status is-error';
            els.quoteStatus.textContent = error.message || 'The quotation request could not be sent. Please try again.';
            track('calculator_form_submission_failure', { step_number: 8 });
        });
    }

    els.requestQuote.addEventListener('click', requestOfficialQuote);

    function loadPdfLibrary() {
        if (window.jspdf && window.jspdf.jsPDF) {
            return Promise.resolve(window.jspdf.jsPDF);
        }
        return new Promise(function (resolve, reject) {
            var existing = document.querySelector('script[data-cc-pdf]');
            if (existing) {
                existing.addEventListener('load', function () { resolve(window.jspdf.jsPDF); }, { once: true });
                existing.addEventListener('error', reject, { once: true });
                return;
            }
            var script = document.createElement('script');
            script.src = data.pdfLibraryUrl;
            script.async = true;
            script.dataset.ccPdf = 'true';
            script.addEventListener('load', function () {
                if (window.jspdf && window.jspdf.jsPDF) {
                    resolve(window.jspdf.jsPDF);
                } else {
                    reject(new Error('PDF library did not initialize.'));
                }
            }, { once: true });
            script.addEventListener('error', function () {
                reject(new Error('PDF library could not be loaded.'));
            }, { once: true });
            document.head.appendChild(script);
        });
    }

    function createPdf(JsPdf) {
        var doc = new JsPdf({ unit: 'pt', format: 'a4' });
        var pageWidth = 595;
        var margin = 48;
        var y = 52;
        var name = document.getElementById('ccName').value.trim();
        var summary = engine.summaryText(config, result).split('\n');

        doc.setFillColor(6, 47, 47);
        doc.rect(0, 0, pageWidth, 132, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(23);
        doc.text('FAHDAN', margin, y);
        doc.setFontSize(16);
        doc.text('Bahrain Company Formation Cost Estimate', margin, y + 34);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(9);
        doc.setTextColor(177, 222, 217);
        doc.text('Indicative planning estimate · Configuration ' + config.version, margin, y + 55);

        y = 166;
        if (name) {
            doc.setTextColor(100, 116, 139);
            doc.setFontSize(9);
            doc.text('Prepared for', margin, y);
            doc.setTextColor(6, 47, 47);
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(12);
            doc.text(name, margin, y + 16);
            y += 42;
        }

        doc.setFillColor(231, 248, 245);
        doc.roundedRect(margin, y, pageWidth - (margin * 2), 76, 10, 10, 'F');
        doc.setTextColor(100, 116, 139);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(9);
        doc.text('ESTIMATED SETUP INVESTMENT', margin + 16, y + 20);
        doc.setTextColor(0, 126, 120);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(25);
        doc.text(money(result.total), margin + 16, y + 50);
        doc.setTextColor(6, 47, 47);
        doc.setFontSize(10);
        doc.text('Renewal: ' + money(result.annualRenewal), pageWidth - margin - 16, y + 29, { align: 'right' });
        doc.text(result.timeline, pageWidth - margin - 16, y + 47, { align: 'right' });
        y += 106;

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(9);
        summary.slice(2).forEach(function (line) {
            if (y > 770) {
                doc.addPage();
                y = 54;
            }
            if (!line) {
                y += 7;
                return;
            }
            if (line.indexOf('Estimated setup investment:') === 0) {
                doc.setDrawColor(226, 232, 240);
                doc.line(margin, y - 7, pageWidth - margin, y - 7);
                doc.setFont('helvetica', 'bold');
                doc.setTextColor(0, 126, 120);
            } else {
                doc.setFont('helvetica', 'normal');
                doc.setTextColor(71, 85, 105);
            }
            var lines = doc.splitTextToSize(line, pageWidth - (margin * 2));
            doc.text(lines, margin, y);
            y += (lines.length * 12) + 4;
        });

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(8);
        doc.setTextColor(100, 116, 139);
        doc.text(data.phone + ' · ' + data.email, margin, 812);
        doc.save('FAHDAN-Bahrain-Company-Formation-Estimate.pdf');
    }

    els.downloadPdf.addEventListener('click', function () {
        els.downloadPdf.disabled = true;
        els.downloadPdf.textContent = 'Preparing PDF…';
        loadPdfLibrary().then(function (JsPdf) {
            createPdf(JsPdf);
            els.downloadPdf.disabled = false;
            els.downloadPdf.textContent = 'Download PDF Estimate';
            track('calculator_pdf_downloaded', { currency: state.currency });
        }).catch(function () {
            els.downloadPdf.disabled = false;
            els.downloadPdf.textContent = 'Download PDF Estimate';
            els.quoteStatus.className = 'cc-quote-status is-error';
            els.quoteStatus.textContent = 'The PDF download could not initialize. Opening the print-ready estimate instead.';
            window.print();
            track('calculator_pdf_fallback_used', { currency: state.currency });
        });
    });

    els.resultWhatsApp.addEventListener('click', function () {
        track('calculator_whatsapp_clicked', { step_number: 8 });
    });
    els.emailEstimate.addEventListener('click', function () {
        track('calculator_email_estimate_clicked', { step_number: 8 });
    });
    document.getElementById('ccEditSelections').addEventListener('click', function () {
        showStep(0);
    });

    var calculatorSection = document.getElementById('company-cost-calculator');
    if ('IntersectionObserver' in window) {
        var calculatorObserver = new IntersectionObserver(function (entries) {
            calculatorVisible = entries[0].isIntersecting;
            updateMobileBar();
        }, { threshold: 0.08 });
        calculatorObserver.observe(calculatorSection);
    } else {
        calculatorVisible = true;
    }

    function loadVisualEnhancement() {
        var visual = document.getElementById('ccFormationVisual');
        var connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
        // prefers-reduced-motion still receives the (static) visual — the
        // module disables its own motion; data-saver connections skip it.
        if (!visual || (connection && connection.saveData) || !data.visualUrl) {
            return;
        }
        var load = function () {
            import(data.visualUrl).then(function (module) {
                if (module && typeof module.mountBusinessFormationVisual === 'function') {
                    visualController = module.mountBusinessFormationVisual(visual);
                    visual.classList.add('is-enhanced');
                    renderVisualState();
                }
            }).catch(function () {
                visual.classList.add('is-fallback');
            });
        };
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) {
                    observer.disconnect();
                    load();
                }
            }, { rootMargin: '160px' });
            observer.observe(visual);
        } else {
            load();
        }
    }

    window.addEventListener('resize', updateMobileBar, { passive: true });
    window.addEventListener('pagehide', function () {
        if (started && !estimateCompleted) {
            track('calculator_step_abandoned', { step_number: currentStep + 1 });
        }
    });

    var savedSession = restoreSession();
    if (savedSession) {
        applyStateToForm(savedSession.state);
        highestStep = Math.max(0, Math.min(steps.length - 1, parseInt(savedSession.highest, 10) || 0));
    }
    updateGccNotice();
    if (!data.ajaxUrl) {
        if (els.submissionNotice) {
            els.submissionNotice.hidden = false;
        }
        if (els.requestQuote) {
            els.requestQuote.textContent = 'Request on fahdan.com';
        }
    }
    showStep(savedSession ? Math.max(0, Math.min(highestStep, parseInt(savedSession.step, 10) || 0)) : 0, { initial: true });
    loadVisualEnhancement();
}());
