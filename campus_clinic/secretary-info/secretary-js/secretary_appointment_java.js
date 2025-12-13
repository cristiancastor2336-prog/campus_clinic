document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const appointmentRows = document.querySelectorAll('#appointmentsTbody .appointment-row');
    const appointmentsTbody = document.getElementById('appointmentsTbody');

    searchInput.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase().trim();

        // Remove any existing no-results row
        const existingNoResults = appointmentsTbody.querySelector('.no-results');
        if (existingNoResults) {
            existingNoResults.remove();
        }

        if (searchTerm === '') {
            // Show all rows if search is empty
            appointmentRows.forEach(row => {
                row.style.display = '';
            });
            return;
        }

        let hasVisibleRows = false;

        appointmentRows.forEach(row => {
            const studentName = row.getAttribute('data-student-name');
            const doctor = row.getAttribute('data-doctor');
            const specialization = row.getAttribute('data-specialization');
            const date = row.getAttribute('data-date');
            const who = row.getAttribute('data-who');
            const reason = row.getAttribute('data-reason');
            const status = row.getAttribute('data-status');

            if (studentName.includes(searchTerm) ||
                doctor.includes(searchTerm) ||
                specialization.includes(searchTerm) ||
                date.includes(searchTerm) ||
                who.includes(searchTerm) ||
                reason.includes(searchTerm) ||
                status.includes(searchTerm)) {
                row.style.display = '';
                hasVisibleRows = true;
            } else {
                row.style.display = 'none';
            }
        });

        // Show a message if no results are found
        if (!hasVisibleRows && appointmentRows.length > 0) {
            const newRow = document.createElement('tr');
            newRow.className = 'no-results';
            newRow.innerHTML = '<td colspan="8">No cancelled appointments match your search.</td>';
            appointmentsTbody.appendChild(newRow);
        }
    });
});