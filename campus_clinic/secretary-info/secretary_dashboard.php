<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['adminid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: ../secretary_login.php");
    exit();
}

include('../patient-info/patient-php/student-conn/signup_conn.php');
include('../doctor_info/doctor-php/doctor-conn/doctor_conn.php');
include('../patient-info/patient-php/student-conn/appointment_conn.php');
include('secretary-php/secretary_dashboard_func.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Campus Clinic Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="secretary-style/secretary_dashboard.css?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <li class="active"><a href="">Dashboard</a></li>
                <li><a href="secretary_appointments.php">Appointments</a></li>
                <!-- <li><a href="sec_msg.php">Messages</a></li> -->
                <li><a href="med.php">Medicine</a></li>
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
            <h2>Dashboard</h2>
            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
                </div>
            </div>
        </header>

        <div class="container-fluid fade-in">
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total Patients</h3>
                    <div class="number"><?php echo $total_patients; ?></div>
                </div>

                <div class="stat-card">
                    <h3>Total Doctors</h3>
                    <div class="number"><?php echo $total_doctors; ?></div>
                </div>

                <div class="stat-card">
                    <h3>Total Appointments</h3>
                    <div class="number"><?php echo $total_appointments; ?></div>
                </div>
            </div>

            <div class="charts-container">
                <div class="chart-card">
                    <h3 style="text-align: center;">Appointments by Status</h3>
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <h3 style="text-align: center;">Most Requested Medicines</h3>
                    <div class="chart-container">
                        <canvas id="medicineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        const appointmentsByStatus = <?php echo json_encode($appointmentsByStatus); ?>;
        const medicineRequests = <?php echo json_encode($medicineRequests); ?>;

        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(appointmentsByStatus),
                datasets: [{
                    data: Object.values(appointmentsByStatus),
                    backgroundColor: [
                        '#dc3545',
                        '#6f42c1'

                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                        }
                    }
                },
                cutout: '55%'
            }
        });

        const medicineCtx = document.getElementById('medicineChart').getContext('2d');
        const medicineChart = new Chart(medicineCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(medicineRequests),
                datasets: [{
                    label: 'Total Requests',
                    data: Object.values(medicineRequests),
                    backgroundColor: 'rgba(40, 167, 69, 0.8)',
                    borderColor: '#28a745',
                    borderWidth: 1,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>

</html>