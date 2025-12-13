$(document).ready(function () {
    console.log('jQuery version:', $.fn.jquery);
    console.log('AJAX support:', !!$.ajax);
    console.log('Delete buttons found:', $('.delete-request-btn').length);
    console.log('Delete form found:', $('#deleteForm').length);
    console.log('Delete modal found:', $('#deleteModal').length);

    $('.view-details-btn').click(function () {
        const medicineName = $(this).data('name');
        const genericName = $(this).data('generic');
        const category = $(this).data('category');
        const dosage = $(this).data('dosage');
        const stock = $(this).data('stock');
        const form = $(this).data('form');
        const expiry = $(this).data('expiry');
        const prescription = $(this).data('prescription');
        const description = $(this).data('description');
        const effect = $(this).data('effect');

        const formattedExpiry = new Date(expiry).toLocaleDateString();

        $('#detail-medicine-name').text(medicineName);
        $('#detail-generic-name').text(genericName);
        $('#detail-category').text(category);
        $('#detail-dosage').text(dosage);
        $('#detail-stock').text(stock);
        $('#detail-form').text(form);
        $('#detail-expiry').text(formattedExpiry);
        $('#detail-prescription').text(prescription);
        $('#detail-description').text(description);
        $('#detail-effect').text(effect);
    });


    $(document).on('click', '.delete-request-btn', function (e) {
        e.preventDefault();
        const requestId = $(this).data('request-id');
        console.log('Delete button clicked, request ID:', requestId);
        $('#delete-request-id').val(requestId);
    });

    $('#deleteForm').on('submit', function (e) {
        e.preventDefault();

        const requestId = $('#delete-request-id').val();
        console.log('Form submitted for request ID:', requestId);

        if (!requestId) {
            alert('Error: No request ID specified');
            return;
        }

        $.ajax({
            type: 'POST',
            url: 'patient-php/cancel_request.php',
            data: { request_id: requestId },
            dataType: 'json',
            success: function (response) {
                console.log('Server response:', response);
                if (response.status === 'success') {
                    $('#deleteModal').modal('hide');
                    alert('Request deleted successfully');
                    location.reload();
                } else {
                    alert('Error: ' + (response.message || 'Unknown error'));
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('Error: Could not delete request. Please try again.');
            }
        });
    });

    $('#deleteModal').on('hidden.bs.modal', function () {
        $('#delete-request-id').val('');
    });


    $('.request-btn').click(function () {
        const stock = parseInt($(this).data('stock'));

        if (stock <= 0) {
            alert("Waay dun sulod");
            return;
        }

        const medicineId = $(this).data('medicine-id');
        const medicineName = $(this).data('medicine-name');
        const genericName = $(this).data('generic-name');
        const prescription = $(this).data('prescription');

        $('#req-med-name').val(medicineName);
        $('#request-generic-name').val(genericName);
        $('#request-prescription').val(prescription);
        $('#request-stock').val(stock);

        $('#medicine-id').val(medicineId);

        if (prescription === "Yes") {
            $('#prescription-upload-section').show();
            $('#img').prop('required', true);
        } else {
            $('#prescription-upload-section').hide();
            $('#img').prop('required', false);
            $('#img').val('');
            $('#imgPreview').hide();
        }

        $('#requestMedicineModal').modal('show');
    });


    $('#img').on('change', function (event) {
        let file = event.target.files[0];
        if (!file) {
            $('#imgPreview').hide();
            return;
        }

        let allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];

        if (!allowedTypes.includes(file.type)) {
            alert("Invalid file type. Only JPG and PNG images are allowed.");
            $(this).val('');
            $('#imgPreview').hide();
            return;
        }

        let reader = new FileReader();
        reader.onload = function (e) {
            $('#imgPreview').attr('src', e.target.result).show();
        };
        reader.readAsDataURL(file);
    });


    $('#requestForm').on('submit', function (e) {
        const prescriptionRequired = $('#request-prescription').val();
        const quantity = $('#quantity').val();
        const reason = $('#request-reason').val().trim();

        if (!quantity) {
            e.preventDefault();
            alert("Please select the quantity.");
            return false;
        }

        if (prescriptionRequired === "Yes" && !imgInput) {
            e.preventDefault();
            alert("Prescription is required. Please upload an image.");
            return false;
        }

        return true;
    });


    let medicines = [];
    $('.dish-card').each(function () {
        const $card = $(this);
        const medicineName = $card.find('.dish-name').text();
        const genericName = $card.find('.request-btn').data('generic-name');
        const category = $card.find('.view-details-btn').data('category');
        const form = $card.find('.view-details-btn').data('form');
        const prescription = $card.find('.request-btn').data('prescription');

        medicines.push({
            name: medicineName,
            generic: genericName,
            category: category,
            form: form,
            prescription: prescription,
            element: $card.closest('.col-lg-3')
        });
    });

    function filterMedicines() {
        const category = $('#category-filter').val();
        const form = $('#form-filter').val();
        const prescription = $('#prescription-filter').val();
        const searchTerm = $('#medicine-search').val().toLowerCase();

        let visibleCount = 0;

        updateActiveFilters(category, form, prescription);

        medicines.forEach(medicine => {
            let show = true;

            if (category && medicine.category !== category) show = false;
            if (form && medicine.form !== form) show = false;
            if (prescription && medicine.prescription !== prescription) show = false;
            if (searchTerm &&
                !medicine.name.toLowerCase().includes(searchTerm) &&
                !medicine.generic.toLowerCase().includes(searchTerm)) {
                show = false;
            }

            if (show) {
                medicine.element.show();
                visibleCount++;
            } else {
                medicine.element.hide();
            }
        });

        if (visibleCount === 0) {
            if ($('.no-medicines-message').length === 0) {
                $('.menu-list .row').append(
                    '<div class="col-12 no-medicines-message">No medicines match your selected filters.</div>'
                );
            }
        } else {
            $('.no-medicines-message').remove();
        }
    }

    function updateActiveFilters(category, form, prescription) {
        const $activeFilters = $('#active-filters');
        $activeFilters.empty();

        if (category) {
            $activeFilters.append(`<span class="active-filter-item">Category: ${category}</span>`);
        }

        if (form) {
            $activeFilters.append(`<span class="active-filter-item">Form: ${form}</span>`);
        }

        if (prescription) {
            const prescriptionText = prescription === "Yes" ? "Prescription Required" : "No Prescription";
            $activeFilters.append(`<span class="active-filter-item">${prescriptionText}</span>`);
        }
    }

    function updateSearchResults() {
        const searchTerm = $('#medicine-search').val().toLowerCase();
        const $resultsContainer = $('#search-results');

        if (searchTerm.length < 1) {
            $resultsContainer.hide();
            return;
        }

        const matches = medicines.filter(medicine =>
            medicine.name.toLowerCase().includes(searchTerm) ||
            medicine.generic.toLowerCase().includes(searchTerm)
        );

        $resultsContainer.empty();

        if (matches.length > 0) {
            matches.forEach(medicine => {
                $resultsContainer.append(
                    `<div class="search-result-item" data-medicine="${medicine.name}">${medicine.name}</div>`
                );
            });
        } else {
            $resultsContainer.append('<div class="no-results">No matching medicines found</div>');
        }

        $resultsContainer.show();
    }

    $('#category-filter, #form-filter, #prescription-filter').on('change', function () { });
    $('#medicine-search').on('input', function () {
        updateSearchResults();
        filterMedicines();
    });

    $(document).on('click', '.search-result-item', function () {
        const medicineName = $(this).data('medicine');
        $('#medicine-search').val(medicineName);
        $('#search-results').hide();
        filterMedicines();
    });

    $('#reset-filters').on('click', function () {
        $('#category-filter, #form-filter, #prescription-filter').val('');
        $('#medicine-search').val('');
        $('#search-results').hide();
        filterMedicines();
        $('#filterModal').modal('hide');
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.search-container').length) {
            $('#search-results').hide();
        }
    });

    $('#open-filter-modal').on('click', function () {
        $('#filterModal').modal('show');
    });

    $('#apply-filters').on('click', function () {
        filterMedicines();
        $('#filterModal').modal('hide');
    });

    filterMedicines();


    $('#btn-medicine').click(function () {
        $('#medicine-section').show();
        $('#my-request-section').hide();
        $(this).addClass('active-tab');
        $('#btn-my-request').removeClass('active-tab');
    });

    $('#btn-my-request').click(function () {
        $('#medicine-section').hide();
        $('#my-request-section').show();
        $(this).addClass('active-tab');
        $('#btn-medicine').removeClass('active-tab');
    });


    $('.btn-reason').click(function () {
        const reason = $(this).data('reason');
        $('#modal-reason-content').text(reason);
    });

    $('#reasonModal').on('hidden.bs.modal', function () {
        $('#modal-reason-content').text('');
    });


    let requests = [];
    $('.request-row').each(function () {
        const $row = $(this);
        const medicineName = $row.find('.medicine-name div').text();
        const status = $row.data('status');

        requests.push({
            name: medicineName,
            status: status,
            element: $row
        });
    });

    function filterRequests() {
        const status = $('#status-filter').val();
        const searchTerm = $('#request-search').val().toLowerCase();

        let visibleCount = 0;

        updateRequestActiveFilters(status);

        requests.forEach(request => {
            let show = true;

            if (status && request.status !== status) show = false;
            if (searchTerm && !request.name.toLowerCase().includes(searchTerm)) show = false;

            if (show) {
                request.element.show();
                visibleCount++;
            } else {
                request.element.hide();
            }
        });
    }

    function updateRequestActiveFilters(status) {
        const $activeFilters = $('#request-active-filters');
        $activeFilters.empty();

        let hasActiveFilters = false;

        if (status) {
            const statusText = status.charAt(0).toUpperCase() + status.slice(1);
            $activeFilters.append(`<span class="request-active-filter-item">Status: ${statusText}</span>`);
            hasActiveFilters = true;
        }

        const searchTerm = $('#request-search').val();
        if (searchTerm) {
            $activeFilters.append(`<span class="request-active-filter-item">Search: "${searchTerm}"</span>`);
            hasActiveFilters = true;
        }

        if (!hasActiveFilters) {
            $activeFilters.hide();
        } else {
            $activeFilters.show();
        }
    }

    function updateRequestSearchResults() {
        const searchTerm = $('#request-search').val().toLowerCase();
        const $resultsContainer = $('#request-search-results');

        if (searchTerm.length < 1) {
            $resultsContainer.hide();
            filterRequests();
            return;
        }

        const matches = [...new Set(
            requests.filter(request => request.name.toLowerCase().includes(searchTerm))
                .map(request => request.name)
        )];

        $resultsContainer.empty();

        if (matches.length > 0) {
            matches.forEach(medicineName => {
                $resultsContainer.append(
                    `<div class="request-search-result-item" data-medicine="${medicineName}">${medicineName}</div>`
                );
            });
        }

        $resultsContainer.show();
        filterRequests();
    }

    $('#status-filter').on('change', function () { });
    $('#request-search').on('input', function () {
        updateRequestSearchResults();
    });

    $(document).on('click', '.request-search-result-item', function () {
        const medicineName = $(this).data('medicine');
        $('#request-search').val(medicineName);
        $('#request-search-results').hide();
        filterRequests();
    });

    $('#reset-request-filters').on('click', function () {
        $('#status-filter').val('');
        $('#request-search').val('');
        $('#request-search-results').hide();
        filterRequests();
        $('#requestFilterModal').modal('hide');
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.search-container').length) {
            $('#request-search-results').hide();
        }
    });

    $('#open-request-filter-modal').on('click', function () {
        $('#requestFilterModal').modal('show');
    });

    $('#apply-request-filters').on('click', function () {
        filterRequests();
        $('#requestFilterModal').modal('hide');
    });

    filterRequests();
});


document.addEventListener("DOMContentLoaded", function () {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').setAttribute('min', today);
});