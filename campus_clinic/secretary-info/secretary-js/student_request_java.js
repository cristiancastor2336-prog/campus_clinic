document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const requestRows = document.querySelectorAll('#requestsTbody .request-row');
    const requestsTbody = document.getElementById('requestsTbody');

    searchInput.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase().trim();

        // Remove any existing no-results row
        const existingNoResults = requestsTbody.querySelector('.no-results');
        if (existingNoResults) {
            existingNoResults.remove();
        }

        if (searchTerm === '') {
            // Show all rows if search is empty
            requestRows.forEach(row => {
                row.style.display = '';
            });
            return;
        }

        let hasVisibleRows = false;

        requestRows.forEach(row => {
            const studentName = row.getAttribute('data-student-name');
            const medicineName = row.getAttribute('data-medicine-name');
            const date = row.getAttribute('data-date');
            const quantity = row.getAttribute('data-quantity');
            const reason = row.getAttribute('data-reason');
            const status = row.getAttribute('data-status');

            if (studentName.includes(searchTerm) ||
                medicineName.includes(searchTerm) ||
                date.includes(searchTerm) ||
                quantity.includes(searchTerm) ||
                reason.includes(searchTerm) ||
                status.includes(searchTerm)) {
                row.style.display = '';
                hasVisibleRows = true;
            } else {
                row.style.display = 'none';
            }
        });

        // Show a message if no results are found
        if (!hasVisibleRows && requestRows.length > 0) {
            const newRow = document.createElement('tr');
            newRow.className = 'no-results';
            newRow.innerHTML = '<td colspan="8">No requests match your search.</td>';
            requestsTbody.appendChild(newRow);
        }
    });
});