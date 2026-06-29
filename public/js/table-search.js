function initTableSearch(inputId, rowSelector, dataAttributes) {
    const input = document.getElementById(inputId);
    if (!input) return;

    input.addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll(rowSelector);

        rows.forEach(row => {
            const matches = dataAttributes.some(attr => {
                const value = row.getAttribute(attr);
                return value && value.includes(searchValue);
            });
            row.style.display = matches ? '' : 'none';
        });
    });
}
