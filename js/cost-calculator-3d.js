/**
 * Business Formation Tower — progressive 3D enhancement.
 *
 * The semantic fallback list is server-rendered and always remains visible;
 * this module only upgrades the CSS-3D tower: layer sizes and titles respond
 * to the live selection, the tower sways gently while idle, visitors can drag
 * to rotate it, and everything pauses outside the viewport. There is no
 * continuous render loop — updates happen only when the estimate changes.
 * Reduced-motion users get the same tower, statically posed.
 */
export function mountBusinessFormationVisual(root) {
    var layers = {};
    var scene = root.querySelector('.cc-tower-scene');
    var tower = root.querySelector('.cc-tower');
    var visible = true;
    var pending = null;
    var frame = 0;
    var observer = null;
    var reducedMotion = window.matchMedia
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    root.querySelectorAll('[data-tower-layer]').forEach(function (layer) {
        layers[layer.dataset.towerLayer] = layer;
    });

    /* ---- Idle motion (paused off-screen, skipped for reduced motion) ---- */
    if (tower && !reducedMotion) {
        tower.classList.add('is-idle');
    }

    if ('IntersectionObserver' in window) {
        observer = new IntersectionObserver(function (entries) {
            visible = entries[0].isIntersecting;
            if (tower) {
                tower.classList.toggle('is-paused', !visible);
            }
            if (visible && pending) {
                apply(pending);
            }
        }, { threshold: 0.05 });
        observer.observe(root);
    }

    /* ---- Drag to rotate (pointer users take manual control) ---- */
    var yaw = -36;
    var dragging = false;
    var dragStartX = 0;
    var dragStartYaw = yaw;

    function setYaw(nextYaw) {
        yaw = Math.max(-58, Math.min(-14, nextYaw));
        if (tower) {
            tower.classList.remove('is-idle');
            tower.style.transform = 'rotateX(57deg) rotateZ(' + yaw.toFixed(1) + 'deg)';
        }
    }

    function onPointerDown(event) {
        if (!tower || event.button > 0) {
            return;
        }
        dragging = true;
        dragStartX = event.clientX;
        dragStartYaw = yaw;
        scene.classList.add('is-grabbing');
        if (scene.setPointerCapture && event.pointerId !== undefined) {
            try {
                scene.setPointerCapture(event.pointerId);
            } catch (error) {
                /* capture unsupported — drag still works via move events */
            }
        }
    }

    function onPointerMove(event) {
        if (!dragging) {
            return;
        }
        setYaw(dragStartYaw + ((event.clientX - dragStartX) * 0.25));
    }

    function onPointerUp() {
        dragging = false;
        scene.classList.remove('is-grabbing');
    }

    if (scene && tower && window.PointerEvent) {
        scene.classList.add('is-grabbable');
        scene.addEventListener('pointerdown', onPointerDown);
        scene.addEventListener('pointermove', onPointerMove);
        scene.addEventListener('pointerup', onPointerUp);
        scene.addEventListener('pointercancel', onPointerUp);
    }

    /* ---- Selection-driven layer geometry ---- */
    function percent(value, min, max) {
        return Math.max(min, Math.min(max, value)) + '%';
    }

    function apply(payload) {
        pending = payload;
        if (!visible) {
            return;
        }
        window.cancelAnimationFrame(frame);
        frame = window.requestAnimationFrame(function () {
            var selection = payload.result.selection;
            var officeIndex = payload.result.office
                ? ['virtual', 'business_center', 'incubator', 'private_office', 'warehouse', 'shop'].indexOf(payload.result.office.id)
                : 0;
            var packageIndex = payload.result.package
                ? ['essential', 'professional', 'enterprise', 'executive', 'premier'].indexOf(payload.result.package.id)
                : 0;
            var people = selection.shareholders + selection.visas;
            var serviceCount = payload.result.selectedServices.length;

            layers.legal.style.width = '100%';
            layers.activities.style.width = percent(72 + (selection.activityCount * 2.4), 74, 97);
            layers.office.style.width = percent(70 + (Math.max(0, officeIndex) * 3), 70, 88);
            layers.people.style.width = percent(61 + (people * 1.4), 61, 84);
            layers.services.style.width = percent(49 + (serviceCount * 5), 49, 70);
            layers.support.style.width = percent(39 + (Math.max(0, packageIndex) * 4), 39, 58);

            layers.legal.querySelector('span').textContent = payload.result.companyType.shortName || 'Legal';
            layers.activities.querySelector('span').textContent = selection.activityCount + (selection.activityCount === 1 ? ' activity' : ' activities');
            layers.office.querySelector('span').textContent = payload.result.office.name;
            layers.people.querySelector('span').textContent = selection.shareholders + ' SH / ' + selection.visas + ' visa';
            layers.services.querySelector('span').textContent = serviceCount ? serviceCount + ' services' : 'Core setup';
            layers.support.querySelector('span').textContent = payload.result.package.name;

            layers.legal.title = payload.result.companyType.name;
            layers.activities.title = selection.activityCount + ' licensed activities';
            layers.office.title = payload.result.office.name;
            layers.people.title = selection.shareholders + ' shareholders and ' + selection.visas + ' employee visas';
            layers.services.title = serviceCount ? serviceCount + ' additional services selected' : 'No additional services selected';
            layers.support.title = payload.result.package.name + ' package';

            if (tower) {
                tower.classList.toggle('is-assembled', payload.currentStep >= 6 || payload.highestStep >= 6);
            }
        });
    }

    return {
        update: apply,
        destroy: function () {
            window.cancelAnimationFrame(frame);
            if (observer) {
                observer.disconnect();
            }
            if (scene) {
                scene.classList.remove('is-grabbable', 'is-grabbing');
                scene.removeEventListener('pointerdown', onPointerDown);
                scene.removeEventListener('pointermove', onPointerMove);
                scene.removeEventListener('pointerup', onPointerUp);
                scene.removeEventListener('pointercancel', onPointerUp);
            }
        }
    };
}
