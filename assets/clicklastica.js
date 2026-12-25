(function () {
    'use strict';

    // Never interfere with form fields or editable areas.
    function isFormElement(el) {
        return el && (
            el.tagName === 'INPUT' ||
            el.tagName === 'TEXTAREA' ||
            el.tagName === 'SELECT' ||
            el.isContentEditable
        );
    }

    function preventOutsideForm(e) {
        if (!isFormElement(e.target)) {
            e.preventDefault();
        }
    }

    // Use listeners instead of overwriting document.oncontextmenu.
    document.addEventListener('contextmenu', preventOutsideForm, true);

    // One listener per event keeps the existing protection without duplication.
    document.addEventListener('dragstart', preventOutsideForm);
    document.addEventListener('selectstart', preventOutsideForm);

    document.addEventListener('keydown', function (e) {
        if (isFormElement(e.target)) return;

        var key = e.key.toLowerCase();
        if (
            e.key === 'F12' ||
            (e.ctrlKey && e.shiftKey && ['i', 'j', 'c'].includes(key)) ||
            ((e.ctrlKey || e.metaKey) && ['c', 'u', 's', 'x'].includes(key))
        ) {
            e.preventDefault();
        }
    });

    // Silent mode: intentionally no alerts or messages.

})();
