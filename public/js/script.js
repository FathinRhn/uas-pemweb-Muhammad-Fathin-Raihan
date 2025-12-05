document.addEventListener('DOMContentLoaded', function() {

    const radioIast = document.getElementById('iast');
    const radioHk = document.getElementById('hk');

    function updateTransliteration() {
        const isIast = radioIast.checked;

        document.querySelectorAll('td[data-iast]').forEach(td => {
            const iastVal = td.dataset.iast;
            const hkVal = td.dataset.hk;

            td.innerHTML = isIast ? iastVal : hkVal;
        });
    }

    // Event listener
    radioIast.addEventListener('change', updateTransliteration);
    radioHk.addEventListener('change', updateTransliteration);

    // set default ke IAST
    updateTransliteration();

    // Untuk menghighlight kata yang dicari
    const searchInput = document.querySelector('input[name="search"]');
    const resultsTable = document.getElementById('resultsTable');
    if (searchInput && searchInput.value && resultsTable) {
        const searchTerm = searchInput.value.toLowerCase();
        const cells = resultsTable.querySelectorAll("td");

        cells.forEach((cell) => {
            const text = cell.textContent;
            if (text.toLowerCase().includes(searchTerm)) {
                const regex = new RegExp(`(${searchTerm})`, "gi");
                cell.innerHTML = cell.innerHTML.replace(regex, "<mark>$1</mark>");
            }
        });
    }
});