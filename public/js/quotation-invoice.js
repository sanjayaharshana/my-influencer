(function () {
    var printBtn = document.querySelector('[data-up-quotation-print]');
    if (printBtn) {
        printBtn.addEventListener('click', function () {
            window.print();
        });
    }
})();
