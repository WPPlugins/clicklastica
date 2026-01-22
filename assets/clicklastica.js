(function () {
    'use strict';

    // Never interfere with form fields or editable areas
    function isFormElement(el) {
        return el && (
            el.tagName === 'INPUT' ||
            el.tagName === 'TEXTAREA' ||
            el.tagName === 'SELECT' ||
            el.isContentEditable
        );
    }

    /* =========================
     * Disable Right Click (Chrome-safe)
     * ========================= */

    // Primary global handler (Chrome reliable)
    document.oncontextmenu = function (e) {
        if (isFormElement(e.target)) return true;
        return false;
    };

    // Capture-phase block (extra safety)
    document.addEventListener(
        'contextmenu',
        function (e) {
            if (isFormElement(e.target)) return;
            e.preventDefault();
        },
        true
    );

    // Prevent image drag ("Save image" workaround)
    document.addEventListener('dragstart', function (e) {
        if (isFormElement(e.target)) return;
        if (e.target && e.target.tagName === 'IMG') {
            e.preventDefault();
        }
    });

    /* =========================
     * Disable F12 / DevTools
     * ========================= */
    document.addEventListener('keydown', function (e) {
        if (isFormElement(e.target)) return;

        if (
            e.key === 'F12' ||
            (e.ctrlKey && e.shiftKey && ['i', 'j', 'c'].includes(e.key.toLowerCase()))
        ) {
            e.preventDefault();
        }
    });

    /* =========================
     * Block common keyboard shortcuts
     * ========================= */
    document.addEventListener('keydown', function (e) {
        if (isFormElement(e.target)) return;

        if (
            (e.ctrlKey || e.metaKey) &&
            ['c', 'u', 's', 'x'].includes(e.key.toLowerCase())
        ) {
            e.preventDefault();
        }
    });

    /* =========================
     * Disable drag & drop
     * ========================= */
    document.addEventListener('dragstart', function (e) {
        if (isFormElement(e.target)) return;
        e.preventDefault();
    });

    /* =========================
     * Disable text selection
     * ========================= */
    document.addEventListener('selectstart', function (e) {
        if (isFormElement(e.target)) return;
        e.preventDefault();
    });

    // Silent mode: intentionally no alerts or messages

})();
