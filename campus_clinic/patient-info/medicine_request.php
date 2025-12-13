<?php
session_start();
include('patient-php/student-conn/appointment_conn.php');
include('../secretary-info/secretary-php/med_db.php');

if (!isset($_SESSION['firstname'], $_SESSION['schoolid'], $_SESSION['lastname'])) {
    header("Location: patient_login.php");
    exit();
}
include('patient-php/another-function/request_list.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Clinic - Appointments</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="patient-style/request.css?v=1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="sidebar-header">
            <div class="logo">
                <a href="student_dashboard.php"><img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" alt="Clinic Logo"></a>
                <h3>Campus Clinic</h3>
            </div>
        </div>
        <div class="header-right">
            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
                    <small>Student ID - <?php echo htmlspecialchars($_SESSION['schoolid']); ?></small>
                </div>
                <div class="logout">
                    <a href="patient-php/logout.php">
                        <i class='bx bx-log-out bx-rotate-180'></i>
                    </a>
                </div>
            </div>
        </div>
        </div>
    </header>

    <div class="main-content">

        <div class="dishes">
            <h3>Medicines</h3>

            <div class="button-tabs fade-in">
                <button id="btn-medicine" class="active-tab">Medicine</button>
                <button id="btn-my-request">My Request</button>
            </div>

            <div id="medicine-section">
                <div class="search-filter-section fade-in">
                    <div class="search-filter-row">
                        <div class="search-container ">
                            <input type="text" id="medicine-search" class="search-input" placeholder="Search...">
                            <div class="search-results" id="search-results"></div>
                        </div>

                        <div class="filter-button-container">
                            <button class="filter-button" id="open-filter-modal">
                                <i class='bx bx-filter-alt'></i>
                                Filters
                            </button>
                        </div>
                        <div class="filter-button-container">
                            <button class="reset-filters" id="reset-filters">Reset All Filters</button>
                        </div>
                    </div>
                </div>
                <div class="menu-list">
                    <div class="row fade-in">
                        <?php foreach ($medicines as $med): ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <div class="dish-card">
                                    <div class="dish-image">
                                        <img class="medicine-img"
                                            src="<?php echo (!empty($med['img']) ? '../secretary-info/uploads/' . htmlspecialchars($med['img']) : 'https://via.placeholder.com/120?text=No+Image'); ?>"
                                            alt="<?php echo htmlspecialchars($med['medicine_name']); ?>">
                                    </div>
                                    <div class="dish-info">
                                        <h5 class="dish-name"><?php echo htmlspecialchars($med['medicine_name']); ?></h5>
                                        <p class="dish-description">
                                            <?php
                                            if ($med['stock_quantity'] <= 0) {
                                                echo "Not Available";
                                            } else {
                                                echo htmlspecialchars($med['status']) . ": " . htmlspecialchars($med['stock_quantity']);
                                            }
                                            ?>
                                        </p>
                                        <div class="dish-price">
                                            Prescription:
                                            <span style="color:<?php echo $med['prescription'] == 'Yes' ? '#e74c3c' : '#27ae60'; ?>;font-weight:600;">
                                                <?php echo $med['prescription']; ?>
                                            </span>
                                        </div>
                                        <div class="container-button">
                                            <div class="row">
                                                <div class="view-details col-md-6">
                                                    <button class="btn btn-sm view-details-btn"
                                                        data-toggle="modal"
                                                        data-target="#detailsModal"
                                                        data-name="<?php echo htmlspecialchars($med['medicine_name']); ?>"
                                                        data-generic="<?php echo htmlspecialchars($med['generic_name']); ?>"
                                                        data-category="<?php echo htmlspecialchars($med['category']); ?>"
                                                        data-dosage="<?php echo htmlspecialchars($med['dosage']); ?>"
                                                        data-stock="<?php echo htmlspecialchars($med['stock_quantity']); ?>"
                                                        data-form="<?php echo htmlspecialchars($med['form']); ?>"
                                                        data-expiry="<?php echo htmlspecialchars($med['expiry']); ?>"
                                                        data-prescription="<?php echo htmlspecialchars($med['prescription']); ?>"
                                                        data-description="<?php echo htmlspecialchars($med['description'] ?? 'No description'); ?>"
                                                        data-effect="<?php echo htmlspecialchars($med['effect'] ?? 'No information'); ?>">
                                                        View Details
                                                    </button>
                                                </div>
                                                <div class="request col-md-6">
                                                    <button class="btn btn-primary btn-sm request-btn"
                                                        data-medicine-id="<?php echo htmlspecialchars($med['medicineid'] ?? ''); ?>"
                                                        data-medicine-name="<?php echo htmlspecialchars($med['medicine_name']); ?>"
                                                        data-generic-name="<?php echo htmlspecialchars($med['generic_name']); ?>"
                                                        data-prescription="<?php echo htmlspecialchars($med['prescription']); ?>"
                                                        data-stock="<?php echo htmlspecialchars($med['stock_quantity']); ?>">
                                                        Request
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- View Details Modal -->
                    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="detailsModalLabel">Medicine Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Medicine Name</label>
                                                    <p class="detail-value" id="detail-medicine-name"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Generic Name</label>
                                                    <p class="detail-value" id="detail-generic-name"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Category</label>
                                                    <p class="detail-value" id="detail-category"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Dosage</label>
                                                    <p class="detail-value" id="detail-dosage"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Stock Quantity</label>
                                                    <p class="detail-value" id="detail-stock"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Form</label>
                                                    <p class="detail-value" id="detail-form"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Expiry Date</label>
                                                    <p class="detail-value" id="detail-expiry"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="detail-group">
                                                    <label class="detail-label">Prescription Required</label>
                                                    <p class="detail-value" id="detail-prescription"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="detail-group">
                                                    <label class="detail-label">Description</label>
                                                    <textarea class="form-control" name="description" id="detail-description" rows="3" readonly></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="detail-group">
                                                    <label class="detail-label">Side Effects & Warnings</label>
                                                    <textarea class="form-control" name="description" id="detail-effect" rows="3" readonly></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Request Medicine Modal -->
                    <div class="modal fade" id="requestMedicineModal" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <form method="POST" action="patient-php/request_med.php" enctype="multipart/form-data" id="requestForm">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Request Medicine</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="detail-group">
                                                        <label class="detail-label">Medicine Name</label>
                                                        <input type="text" class="form-control detail-value" id="req-med-name" name="medicine_name" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="detail-group">
                                                        <label class="detail-label">Generic Name</label>
                                                        <input type="text" class="form-control detail-value" id="request-generic-name" name="generic_name" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="detail-group">
                                                        <label class="detail-label">Prescription Required</label>
                                                        <input type="text" class="form-control detail-value" id="request-prescription" name="prescription" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="detail-group">
                                                        <label class="detail-label">Available Stock</label>
                                                        <input type="text" class="form-control detail-value" id="request-stock" name="stock" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="detail-group">
                                                        <label class="detail-label">Time</label>
                                                        <input type="time" class="form-control" id="time" name="time" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="detail-group">
                                                        <label class="detail-label">Date</label>
                                                        <input type="date" class="form-control" id="date" name="date" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="detail-group">
                                                <label class="detail-label">Quantity (Max: 2)</label>
                                                <select class="form-control" id="quantity" name="quantity" required>
                                                    <option value="">Select quantity</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                </select>
                                            </div>
                                            <div class="detail-group">
                                                <label class="detail-label">Reason for Request</label>
                                                <textarea class="form-control" name="reason" id="request-reason" rows="3" placeholder="Explain why you need this medicine" required></textarea>
                                            </div>
                                            <div class="form-group" id="prescription-upload-section">
                                                <label for="img">Upload Prescription</label><br>
                                                <img id="imgPreview" class="image-preview" alt="Image Preview">
                                                <div class="file-upload-wrapper">
                                                    <label class="custom-file-upload">
                                                        <input type="file" name="img" id="img" accept="image/*" required>
                                                        <span id="file-name">Upload Image</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <input type="hidden" id="medicine-id" name="medicineid">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Submit Request</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Modal -->
                    <div class="modal fade filter-modal" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="filterModalLabel">Filter Medicines</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="filter-group">
                                        <label for="category-filter">Category</label>
                                        <select id="category-filter" class="filter-select">
                                            <option value="">All Categories</option>
                                            <option value="Pain Relief">Pain Relief</option>
                                            <option value="Antibiotic">Antibiotic</option>
                                            <option value="Vitamin">Vitamin</option>
                                        </select>
                                    </div>

                                    <div class="filter-group">
                                        <label for="form-filter">Form</label>
                                        <select id="form-filter" class="filter-select">
                                            <option value="">All Forms</option>
                                            <option value="Tablet">Tablet</option>
                                            <option value="Capsule">Capsule</option>
                                            <option value="Syrup">Syrup</option>
                                            <option value="Injection">Injection</option>
                                        </select>
                                    </div>

                                    <div class="filter-group">
                                        <label for="prescription-filter">Prescription</label>
                                        <select id="prescription-filter" class="filter-select">
                                            <option value="">All</option>
                                            <option value="Yes">Prescription Required</option>
                                            <option value="No">No Prescription</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-primary" id="apply-filters">Apply Filters</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="my-request-section" style="display:none;">
                <div class="search-filter-section fade-in">
                    <div class="search-filter-row">
                        <div class="search-container">
                            <input type="text" id="request-search" class="search-input" placeholder="Search...">
                            <div class="request-search-results" id="request-search-results"></div>
                        </div>

                        <div class="filter-button-container">
                            <button class="filter-button" id="open-request-filter-modal">
                                <i class='bx bx-filter-alt'></i>
                                Filters
                            </button>
                        </div>
                        <div class="filter-button-container">
                            <button class="reset-filters" id="reset-request-filters">Reset All Filters</button>
                        </div>
                    </div>
                </div>

                <div class="request-table-container">
                    <div class="table-responsive">
                        <table class="request-table fade-in">
                            <thead>
                                <tr>
                                    <th>Medicine Name</th>
                                    <th>Time & Date</th>
                                    <th>Quantity</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="request-table-body">
                                <?php if (empty($request_med)): ?>
                                    <tr>
                                        <td colspan="6" class="no-requests-message">
                                            <i class='bx bx-package' style="font-size: 48px; margin-bottom: 15px; display: block; color: #ccc;"></i>
                                            You haven't made any active medicine requests yet.<br>
                                            <small style="color: #999;">Completed, cancelled, and rejected requests are not shown here.</small>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($request_med as $request): ?>
                                        <tr class="request-row"
                                            data-medicine="<?php echo htmlspecialchars(strtolower($request['medicine_name'])); ?>"
                                            data-status="<?php echo htmlspecialchars(strtolower($request['status'] ?? 'pending')); ?>">
                                            <td>
                                                <div class="medicine-name">
                                                    <div><?php echo htmlspecialchars($request['medicine_name']); ?></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="time"><?php echo htmlspecialchars(date("g:i A", strtotime($request['time']))); ?></div>
                                                <div class="date">
                                                    <?php
                                                    $date = new DateTime($request['date']);
                                                    echo $date->format('M j, Y');
                                                    ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($request['quantity']); ?></td>
                                            <td>
                                                <button class="btn btn-reason"
                                                    data-toggle="modal"
                                                    data-target="#reasonModal"
                                                    data-reason="<?php echo htmlspecialchars($request['reason']); ?>"
                                                    data-medicine="<?php echo htmlspecialchars($request['medicine_name']); ?>">
                                                    <i class='bx bx-notepad'></i>
                                                </button>
                                            </td>
                                            <td>
                                                <?php
                                                $status = $request['status'] ?? 'Pending';
                                                $statusClass = 'status-pending';

                                                if ($status === 'Approved') {
                                                    $statusClass = 'status-approved';
                                                } elseif ($status === 'Pending') {
                                                    $statusClass = 'status-pending';
                                                } elseif ($status === 'Rejected') {
                                                    $statusClass = 'status-rejected';
                                                }
                                                ?>
                                                <span class="status-badge <?php echo $statusClass; ?>">
                                                    <?php echo $status; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-cancel delete-request-btn"
                                                        data-request-id="<?php echo htmlspecialchars($request['request_id'] ?? $request['id'] ?? ''); ?>"
                                                        data-toggle="modal"
                                                        data-target="#deleteModal">
                                                        Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Request Filter Modal -->
                <div class="modal fade filter-modal" id="requestFilterModal" tabindex="-1" role="dialog" aria-labelledby="requestFilterModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="requestFilterModalLabel">Filter Requests</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="filter-group">
                                    <label for="status-filter">Status</label>
                                    <select id="status-filter" class="filter-select">
                                        <option value="">All Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <!-- Note: Completed and Rejected are hidden by default -->
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="apply-request-filters">Apply Filters</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reason Modal -->
                <div class="modal fade" id="reasonModal" tabindex="-1" role="dialog" aria-labelledby="reasonModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="reasonModalLabel">Reason for Request</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="detail-group">
                                    <label class="detail-label">Reason</label>
                                    <div class="reason-content" id="modal-reason-content" style="
                                        background-color: #f8f9fa;
                                        padding: 15px;
                                        border-radius: 8px;
                                        border: 1px solid #e9ecef;
                                        max-height: 300px;
                                        overflow-y: auto;
                                        white-space: pre-wrap;
                                        line-height: 1.5;
                                    "></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="POST" action="patient-php/cancel_request.php" id="deleteForm">
                                <div class="modal-body">
                                    <p>Are you sure you want to delete this medicine request?</p>
                                    <input type="hidden" name="request_id" id="delete-request-id">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger">Delete Request</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script src="patient-js/medicine_request_func.js"></script>
    <script>
        function observeFadeIn() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            document.querySelectorAll('.fade-in').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(el);
            });
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            observeFadeIn();
        });
    </script>
</body>

</html>