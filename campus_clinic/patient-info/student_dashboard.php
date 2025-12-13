<?php
session_start();
include('patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['firstname'], $_SESSION['schoolid'], $_SESSION['lastname'])) {
    header("Location: patient_login.php");
    exit();
}

include('patient-php/another-function/student_dashboard_func.php');

// Get the latest health status from medical records
$student_id = $_SESSION['schoolid'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="patient-style/student_dashboard.css" rel="stylesheet">
    <title>Campus Clinic</title>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-straight/css/uicons-solid-straight.css'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="patient-style/student_dashboard.css?v=1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        /* Health Status Styling */
        .health-status-text {
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 20px;
            text-align: center;
            font-size: 20px;
            margin-top: 5px;
            display: inline-block;
        }

        /* .status-normal,
        .status-good {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-fair {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-poor,
        .status-critical,
        .status-needs attention {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
         */
        .status-no record {
            background-color: #e2e3e5;
            color: #383d41;
            border: 1px solid #d6d8db;
        }

        /* Animation classes */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body style="background-color: #f4f4f4;">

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
    </header>

    <div class="main-content">

        <div class="display-page fade-in">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['firstname']); ?>!</h1>
            <p>Welcome to the Student Clinic Portal <br> Easily book appointments, access health resources, and stay updated.</p>

            <div class="container-page">
                <div class="row justify-content-center">

                    <div class="display-appointment card">
                        <i class='bx bx-task'></i>
                        <?php if ($latest_appointment): ?>
                            <p>
                                <span class="display-app">Upcoming Appointment</span><br>
                                <span class="display-date"><?php echo date("M d, Y", strtotime($latest_appointment['date'])); ?></span>
                            </p>
                        <?php else: ?>
                            <p>No Appointment</p>
                        <?php endif; ?>
                    </div>


                    <div class="health-status col-md-4">
                        <div class="health-record card">
                            <i class='bx bx-plus-medical'></i>
                            <p>Health Status</p>
                            <div class="health-status-text status-<?php echo strtolower(str_replace(' ', '-', $health_status)); ?>">
                                <?php echo $health_status; ?>
                            </div>
                        </div>
                    </div>

                    <div class="last-visit col-md-4">
                        <div class="medicine-req card">
                            <i class='bx bx-package'></i>
                            <p>
                                <?php
                                $approved_med = null;
                                foreach ($request_med as $req) {
                                    if ($req['status'] === 'Approved') {
                                        $approved_med = $req;
                                        break;
                                    }
                                }

                                if ($approved_med) {
                                    echo '<span class="title-medicine">Medicine Pickup</span><br>' .  htmlspecialchars($approved_med['medicine_name']);
                                } else {
                                    echo "No Medicine Approve";
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="service fade-in">
            <h1>Service</h1>
            <div class="container">
                <div class="row">

                    <!-- Book Appointment -->
                    <div class="book-appointment col-md-4">
                        <a href="appointment.php">
                            <div class="service-card">
                                <i style="color: #095CA8;" class='bx bx-task'></i>
                                <i class='bx bx-right-arrow-alt'></i>
                                <div class="text-group">
                                    <h5>Book Appointment</h5>
                                    <p>Schedule your health visit</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Medical Record -->
                    <div class="medical-record col-md-4">
                        <a href="view_record.php">
                            <div class="service-card">
                                <i style="color: #4BBA59;" class='bx bx-file'></i>
                                <i class='bx bx-right-arrow-alt'></i>
                                <div class="text-group">
                                    <h5>Medical Record</h5>
                                    <p>Check your health history</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="request-medicine col-md-4">
                        <a href="medicine_request.php">
                            <div class="service-card">
                                <i style="color: red;" class='bx bxs-capsule'></i>
                                <i class='bx bx-right-arrow-alt'></i>
                                <div class="text-group">
                                    <h5>Medicine</h5>
                                    <p>Caring through medicine</p>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        function observeFadeIn() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            });

            document.querySelectorAll('.fade-in').forEach(el => {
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