<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');
include('secretary-php/med_db.php');

if (!isset($_SESSION['adminid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: ../secretary_login.php");
    exit();
}

$medicines = [];
try {
    $stmt = $conn->query("SELECT * FROM medicine ORDER BY medicine_name ASC");
    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $medicines = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Campus Clinic Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="secretary-style/sec_med.css?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-solid/css/uicons-thin-solid.css'>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" alt="Clinic Logo">
                <h3>Campus Clinic</h3>
            </div>
        </div>

        <nav class="sidebar-menu">
            <ul>
                <li><a href="secretary_dashboard.php">Dashboard</a></li>
                <li><a href="secretary_appointments.php">Appointments</a></li>
                <!-- <li><a href="sec_msg.php">Messages</a></li> -->
                <li class="active"><a href="med.php">Medicine</a></li>
                <li><a href="student_request.php">Request</a></li>
                <li><a href="member.php">Members</a></li>
            </ul>
            <div class="logout">
                <a href="secretary-php/logout.php">Logout</a>
            </div>
        </nav>
    </aside>

    <main class="content">
        <header>
            <h2>Medicines</h2>
            <div class="search-box">
                <i class="fi fi-rs-search"></i>
                <input type="search" id="searchInput" placeholder="Search...">
            </div>
            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
                </div>
            </div>
        </header>

        <!-- Session Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="action-row fade-in">
            <button class="btn btn-primary" data-toggle="modal" data-target="#addMedicineModal">
                + Add New Medicine
            </button>
        </div>

        <div class="medicine-list fade-in" id="medicineList">
            <?php foreach ($medicines as $med): ?>
                <div class="medicine-card">
                    <img class="medicine-img"
                        src="<?php echo (!empty($med['img']) ? 'uploads/' . htmlspecialchars($med['img']) : 'https://via.placeholder.com/120?text=No+Image'); ?>"
                        alt="<?php echo htmlspecialchars($med['medicine_name']); ?>">
                    <div class="medicine-name"><?php echo htmlspecialchars($med['medicine_name']); ?></div>
                    <div class="medicine-qty">Quantity: <?php echo htmlspecialchars($med['stock_quantity']); ?></div>
                    <div class="medicine-presc">
                        Prescription:
                        <span style="color:<?php echo $med['prescription'] == 'Yes' ? '#e74c3c' : '#27ae60'; ?>;font-weight:600;">
                            <?php echo $med['prescription']; ?>
                        </span>
                    </div>
                    <div class="medicine-card-btns">
                        <button class="btn btn-view"
                            data-toggle="modal"
                            data-target="#viewMedicineModal"
                            data-medicine='<?php echo json_encode($med); ?>'>
                            View Details
                        </button>
                        <button class="btn btn-edit"
                            data-toggle="modal"
                            data-target="#editMedicineModal"
                            data-medicine='<?php echo json_encode($med); ?>'>
                            <i class="fi fi-rs-file-edit"></i>
                        </button>
                        <button class="btn btn-delete"
                            data-toggle="modal"
                            data-target="#deleteMedicineModal"
                            data-medicine='<?php echo json_encode($med); ?>'>
                            <i class="fi fi-rs-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="modal fade" id="addMedicineModal" tabindex="-1" role="dialog" aria-labelledby="addMedicineModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form method="POST" action="secretary-php/med_conn.php" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addMedicineModalLabel">Add New Medicine</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Medicine Name</label>
                                    <input type="text" class="form-control" name="medicine_name" placeholder="e.g., Aspirin" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Generic Name</label>
                                    <input type="text" class="form-control" name="generic_name" placeholder="e.g., Acetylsalicylic Acid">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Category</label>
                                    <select name="category" class="form-control" required>
                                        <option value="">Select category</option>
                                        <option value="Pain Relief">Pain Relief</option>
                                        <option value="Antibiotic">Antibiotic</option>
                                        <option value="Vitamin">Vitamin</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Dosage</label>
                                    <input type="text" class="form-control" name="dosage" placeholder="e.g., 500mg" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Stock Quantity</label>
                                    <input type="number" class="form-control" name="stock_quantity" placeholder="0" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Form</label>
                                    <select name="form" class="form-control" required>
                                        <option value="">Select form</option>
                                        <option value="Tablet">Tablet</option>
                                        <option value="Capsule">Capsule</option>
                                        <option value="Syrup">Syrup</option>
                                        <option value="Injection">Injection</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Expiry Date</label>
                                    <input type="date" id="date" class="form-control" name="expiry" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Prescription Required</label>
                                    <select name="prescription" class="form-control" required>
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" name="description" rows="3" placeholder="Provide detailed description..." required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Side Effects & Warnings</label>
                                <textarea class="form-control" name="effect" rows="3" placeholder="List common side effects..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="featured">Featured Image</label><br>
                                <img id="imgPreview" class="image-preview" alt="Featured Preview">
                                <label class="custom-file-upload">
                                    <input type="file" name="img" id="img" accept="image/*" required>
                                    Upload Image
                                </label>
                            </div>
                            <div class="modal-footer full-width-footer">
                                <button type="submit" name="submit" class="btn btn-secondary">Add Medicine</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- View  -->
        <div class="modal fade modal-details" id="viewMedicineModal" tabindex="-1" role="dialog" aria-labelledby="viewMedicineModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <form method="POST" action="secretary-php/med_edit_conn.php" enctype="multipart/form-data" id="viewMedicineForm">

                        <div class="modal-header">
                            <h5 class="modal-title" id="viewMedicineModalLabel">Medicine Details</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <img class="medicine-img-modal" id="viewModalImg" src="" alt="Medicine Image">
                            <input type="hidden" name="medicine_id" id="viewModalMedicineId">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Medicine Name</label>
                                    <input type="text" class="form-control" name="medicine_name" id="viewModalMedicineName" required readonly>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Generic Name</label>
                                    <input type="text" class="form-control" name="generic_name" id="viewModalGenericName" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Category</label>
                                    <select name="category" class="form-control" id="viewModalCategory" disabled>
                                        <option value="">Select category</option>
                                        <option value="Pain Relief">Pain Relief</option>
                                        <option value="Antibiotic">Antibiotic</option>
                                        <option value="Vitamin">Vitamin</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Dosage</label>
                                    <input type="text" class="form-control" name="dosage" id="viewModalDosage" required readonly>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Stock Quantity</label>
                                    <input type="number" class="form-control" name="stock_quantity" id="viewModalQuantity" required readonly>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Form</label>
                                    <select name="form" class="form-control" id="viewModalForm" disabled>
                                        <option value="">Select form</option>
                                        <option value="Tablet">Tablet</option>
                                        <option value="Capsule">Capsule</option>
                                        <option value="Syrup">Syrup</option>
                                        <option value="Injection">Injection</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Expiry Date</label>
                                    <input type="date" class="form-control" name="expiry" id="viewModalExpiry" required readonly>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Prescription Required</label>
                                    <select name="prescription" class="form-control" id="viewModalPrescription" disabled>
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" name="description" id="viewModalDescription" rows="3" readonly></textarea>
                            </div>

                            <div class="form-group">
                                <label>Side Effects & Warnings</label>
                                <textarea class="form-control" name="effect" id="viewModalEffect" rows="3" readonly></textarea>
                            </div>

                            <div class="modal-footer full-width-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

        </div>

        <!-- Edit  -->
        <div class="modal fade modal-details" id="editMedicineModal" tabindex="-1" role="dialog" aria-labelledby="editMedicineModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <form method="POST" action="secretary-php/med_edit.php" enctype="multipart/form-data" id="editMedicineForm">

                        <div class="modal-header">
                            <h5 class="modal-title" id="editMedicineModalLabel">Edit Medicine</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">

                            <img class="medicine-img-modal" id="editModalImg" src="" alt="Medicine Image">
                            <input type="hidden" name="medicine_id" id="editModalMedicineId">

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Medicine Name</label>
                                    <input type="text" class="form-control" name="medicine_name" id="editModalMedicineName" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Generic Name</label>
                                    <input type="text" class="form-control" name="generic_name" id="editModalGenericName">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Category</label>
                                    <select name="category" class="form-control" id="editModalCategory" required>
                                        <option value="">Select category</option>
                                        <option value="Pain Relief">Pain Relief</option>
                                        <option value="Antibiotic">Antibiotic</option>
                                        <option value="Vitamin">Vitamin</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Dosage</label>
                                    <input type="text" class="form-control" name="dosage" id="editModalDosage" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Stock Quantity</label>
                                    <input type="number" class="form-control" name="stock_quantity" id="editModalQuantity" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Form</label>
                                    <select name="form" class="form-control" id="editModalForm" required>
                                        <option value="">Select form</option>
                                        <option value="Tablet">Tablet</option>
                                        <option value="Capsule">Capsule</option>
                                        <option value="Syrup">Syrup</option>
                                        <option value="Injection">Injection</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Expiry Date</label>
                                    <input type="date" class="form-control" name="expiry" id="editModalExpiry" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Prescription Required</label>
                                    <select name="prescription" class="form-control" id="editModalPrescription" required>
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" name="description" id="editModalDescription" rows="3" required></textarea>
                            </div>

                            <div class="form-group">
                                <label>Side Effects & Warnings</label>
                                <textarea class="form-control" name="effect" id="editModalEffect" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label>Change Image</label><br>
                                <img id="editModalImgPreview" class="image-preview" alt="Image Preview">
                                <label class="custom-file-upload">
                                    <input type="file" name="img" id="editModalImgUpload" accept="image/*">
                                    Upload New Image
                                </label>
                                <small class="form-text text-muted">Leave empty to keep current image</small>
                            </div>

                        </div>

                        <div class="modal-footer full-width-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" name="submit" class="btn btn-primary">Save Changes</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>

        <div class="modal fade" id="deleteMedicineModal" tabindex="-1" role="dialog" aria-labelledby="deleteMedicineModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <form method="POST" action="patient-php/cancel_request.php">

                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteMedicineModalLabel">Confirm Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="medicine_id" id="deleteModalMedicineId">
                            <p>Are you sure you want to delete <strong id="deleteModalMedicineName"></strong>?</p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" name="delete" class="btn btn-danger"><i class="fi fi-rs-trash"></i></button>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </main>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('date').setAttribute('min', today);
        document.getElementById("editModalExpiry").setAttribute("min", today);

        $('#viewMedicineModal').on('show.bs.modal', function(event) {
            var btn = $(event.relatedTarget);
            var med = btn.data('medicine');

            $('#viewModalMedicineId').val(med.medicineid || med.id || '');
            $('#viewModalMedicineName').val(med.medicine_name);
            $('#viewModalGenericName').val(med.generic_name);
            $('#viewModalCategory').val(med.category);
            $('#viewModalDosage').val(med.dosage);
            $('#viewModalQuantity').val(med.stock_quantity);
            $('#viewModalForm').val(med.form);
            $('#viewModalExpiry').val(med.expiry);
            $('#viewModalPrescription').val(med.prescription);
            $('#viewModalDescription').val(med.description);
            $('#viewModalEffect').val(med.effect);

            var imgSrc = med.img ? 'uploads/' + med.img : 'https://via.placeholder.com/180?text=No+Image';
            $('#viewModalImg').attr('src', imgSrc);
        });

        $('#editMedicineModal').on('show.bs.modal', function(event) {
            var btn = $(event.relatedTarget);
            var med = btn.data('medicine');

            $('#editModalMedicineId').val(med.medicineid || med.id || '');
            $('#editModalMedicineName').val(med.medicine_name);
            $('#editModalGenericName').val(med.generic_name);
            $('#editModalCategory').val(med.category);
            $('#editModalDosage').val(med.dosage);
            $('#editModalQuantity').val(med.stock_quantity);
            $('#editModalForm').val(med.form);
            $('#editModalExpiry').val(med.expiry);
            $('#editModalPrescription').val(med.prescription);
            $('#editModalDescription').val(med.description);
            $('#editModalEffect').val(med.effect);

            var imgSrc = med.img ? 'uploads/' + med.img : 'https://via.placeholder.com/180?text=No+Image';
            $('#editModalImg').attr('src', imgSrc);
            $('#editModalImgPreview').attr('src', imgSrc).hide();
        });

        $('#deleteMedicineModal').on('show.bs.modal', function(event) {
            var btn = $(event.relatedTarget);
            var med = btn.data('medicine');

            $('#deleteModalMedicineId').val(med.medicineid || med.id || '');
            $('#deleteModalMedicineName').text(med.medicine_name);
        });

        function previewImage(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);

            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = "block";
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.style.display = "none";
                    preview.removeAttribute("src");
                }
            });
        }

        function previewEditImage(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);

            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = "block";
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.style.display = "none";
                    preview.removeAttribute("src");
                }
            });
        }

        previewImage("img", "imgPreview");
        previewEditImage("editModalImgUpload", "editModalImgPreview");

        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date').setAttribute('min', today);
        });
    </script>

    <!-- Search Functionality Only -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const medicineCards = document.querySelectorAll('.medicine-card');
            const medicineList = document.getElementById('medicineList');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();

                let hasVisibleCards = false;

                medicineCards.forEach(card => {
                    const medicineName = card.querySelector('.medicine-name').textContent.toLowerCase();
                    const medicineCategory = card.querySelector('.medicine-presc').textContent.toLowerCase();

                    if (medicineName.includes(searchTerm) || medicineCategory.includes(searchTerm)) {
                        card.style.display = 'flex';
                        hasVisibleCards = true;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Show message if no results found
                let noResultsMessage = medicineList.querySelector('.no-results-message');

                if (!hasVisibleCards) {
                    if (!noResultsMessage) {
                        const message = document.createElement('div');
                        message.className = 'no-results-message';
                        message.textContent = 'No medicines found matching your search.';
                        message.style.textAlign = 'center';
                        message.style.padding = '40px 20px';
                        message.style.color = '#6c757d';
                        message.style.fontStyle = 'italic';
                        message.style.width = '100%';
                        medicineList.appendChild(message);
                    }
                } else {
                    if (noResultsMessage) {
                        noResultsMessage.remove();
                    }
                }
            });
        });
    </script>

</body>

</html>