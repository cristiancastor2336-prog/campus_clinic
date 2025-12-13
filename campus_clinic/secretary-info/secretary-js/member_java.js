document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.tab-button');

    tabButtons.forEach(button => {
        button.addEventListener('click', function () {
            tabButtons.forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));

            this.classList.add('active');

            const tabId = this.getAttribute('data-tab') + '-tab';
            document.getElementById(tabId).classList.add('active');

            document.getElementById('searchInput').value = '';

            showAllRows();
        });
    });

    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase().trim();

        const activeTab = document.querySelector('.tab-button.active').getAttribute('data-tab');

        if (activeTab === 'doctors') {
            searchDoctors(searchTerm);
        } else {
            searchPatients(searchTerm);
        }
    });

    function searchDoctors(searchTerm) {
        const doctorRows = document.querySelectorAll('#doctorsTbody .doctor-row');
        const doctorsTbody = document.getElementById('doctorsTbody');
        let hasVisibleRows = false;

        const existingNoResults = doctorsTbody.querySelector('.no-results');
        if (existingNoResults) {
            existingNoResults.remove();
        }

        if (searchTerm === '') {
            doctorRows.forEach(row => {
                row.style.display = '';
            });
            return;
        }

        doctorRows.forEach(row => {
            const name = row.getAttribute('data-name');
            const specialization = row.getAttribute('data-specialization');
            const age = row.getAttribute('data-age');
            const gender = row.getAttribute('data-gender');
            const status = row.getAttribute('data-status');

            if (name.includes(searchTerm) ||
                specialization.includes(searchTerm) ||
                age.includes(searchTerm) ||
                gender.includes(searchTerm) ||
                status.includes(searchTerm)) {
                row.style.display = '';
                hasVisibleRows = true;
            } else {
                row.style.display = 'none';
            }
        });

        if (!hasVisibleRows && doctorRows.length > 0) {
            const newRow = document.createElement('tr');
            newRow.className = 'no-results';
            newRow.innerHTML = '<td colspan="6">No doctors match your search.</td>';
            doctorsTbody.appendChild(newRow);
        }
    }

    function searchPatients(searchTerm) {
        const patientRows = document.querySelectorAll('#patientsTbody .patient-row');
        const patientsTbody = document.getElementById('patientsTbody');
        let hasVisibleRows = false;

        const existingNoResults = patientsTbody.querySelector('.no-results');
        if (existingNoResults) {
            existingNoResults.remove();
        }

        if (searchTerm === '') {
            patientRows.forEach(row => {
                row.style.display = '';
            });
            return;
        }

        patientRows.forEach(row => {
            const name = row.getAttribute('data-name');
            const schoolid = row.getAttribute('data-schoolid');
            const course = row.getAttribute('data-course');
            const yearlevel = row.getAttribute('data-yearlevel');
            const status = row.getAttribute('data-status');

            if (name.includes(searchTerm) ||
                schoolid.includes(searchTerm) ||
                course.includes(searchTerm) ||
                yearlevel.includes(searchTerm) ||
                status.includes(searchTerm)) {
                row.style.display = '';
                hasVisibleRows = true;
            } else {
                row.style.display = 'none';
            }
        });

        if (!hasVisibleRows && patientRows.length > 0) {
            const newRow = document.createElement('tr');
            newRow.className = 'no-results';
            newRow.innerHTML = '<td colspan="6">No patients match your search.</td>';
            patientsTbody.appendChild(newRow);
        }
    }

    function showAllRows() {
        const doctorRows = document.querySelectorAll('#doctorsTbody .doctor-row');
        const patientRows = document.querySelectorAll('#patientsTbody .patient-row');

        doctorRows.forEach(row => row.style.display = '');
        patientRows.forEach(row => row.style.display = '');

        const noResultsRows = document.querySelectorAll('.no-results');
        noResultsRows.forEach(row => row.remove());
    }

    tabButtons.forEach(button => {
        button.addEventListener('click', function () {
            searchInput.value = '';
            showAllRows();
        });
    });
});