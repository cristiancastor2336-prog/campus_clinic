document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.patients-list, .selected-patient-info, .mt-4, .appointment-title');
    rows.forEach((row, index) => {
        row.style.animationDelay = (index * 0.1) + 's';
    });

    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        const appointmentRows = document.querySelectorAll('.appointment-row');

        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase().trim();
            let hasVisibleRows = false;

            appointmentRows.forEach(row => {
                const studentName = row.getAttribute('data-student-name') || '';
                const date = row.getAttribute('data-date') || '';
                const type = row.getAttribute('data-type') || '';
                const status = row.getAttribute('data-status') || '';

                if (studentName.toLowerCase().includes(searchTerm) ||
                    date.toLowerCase().includes(searchTerm) ||
                    type.toLowerCase().includes(searchTerm) ||
                    status.toLowerCase().includes(searchTerm)) {
                    row.style.display = '';
                    hasVisibleRows = true;
                } else {
                    row.style.display = 'none';
                }
            });

            const noResultsRow = document.querySelector('.no-results');
            if (!hasVisibleRows) {
                if (!noResultsRow) {
                    const tbody = document.getElementById('appointmentsTable');
                    const newRow = document.createElement('tr');
                    newRow.className = 'no-results';
                    newRow.innerHTML = '<td colspan="6">No appointments match your search.</td>';
                    tbody.appendChild(newRow);
                }
            } else if (noResultsRow) {
                noResultsRow.remove();
            }
        });
    }
});
