(function () {
    'use strict';

    window.EvoUI = window.EvoUI || {};

    const embedded = window.EvoUI.embeddedResource = window.EvoUI.embeddedResource || {};

    embedded.rootFor = function (target) {
        return target && target.closest ? target.closest('[data-evo-resource-embedded]') : null;
    };

    embedded.markDirty = function (target) {
        const root = embedded.rootFor(target) || target;

        if (root && root.setAttribute) {
            root.setAttribute('data-evo-resource-dirty', 'true');
        }

        window.documentDirty = true;
    };

    embedded.clearDirty = function (target) {
        const root = embedded.rootFor(target) || target;

        if (root && root.removeAttribute) {
            root.removeAttribute('data-evo-resource-dirty');
        }
    };

    document.addEventListener('change', function (event) {
        const target = event.target && event.target.closest
            ? event.target.closest('[data-evo-resource-dirty-input]')
            : null;

        if (!target || !embedded.rootFor(target)) {
            return;
        }

        embedded.markDirty(target);
    });

    document.addEventListener('click', function (event) {
        const target = event.target && event.target.closest
            ? event.target.closest('[data-evo-resource-dirty-action]')
            : null;

        if (!target || !embedded.rootFor(target)) {
            return;
        }

        embedded.markDirty(target);
    });
})();
