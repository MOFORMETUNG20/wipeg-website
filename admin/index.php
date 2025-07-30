<!-- index.php placeholder -->
<!doctype HTML>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>School Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 CSS -->
    <link href="../assets/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="../assets/bootstrap-icons-1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!--custom css-->
    <link href="../assets/css/admin.style.css" rel="stylesheet">
</head>

<body>

    <div class="d-flex">
        <?php
        include "./includes/sidebar.html";
        ?>
        <!-- Main Content -->
        <main id="mainContent" class="main-content expanded p-4 w-100">
            <!-- Navbar -->
            <nav class="navbar navbar-light bg-white shadow-sm mb-4 mt-3 rounded">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h5">Online Registration Dashboard</span>
                </div>
            </nav>

            <!-- Cards Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-people card-icon text-primary"></i>
                            <div>
                                <h6 class="card-title">Total Students</h6>
                                <h5 class="card-text">1,204</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-journal-text card-icon text-success"></i>
                            <div>
                                <h6 class="card-title">Registrations</h6>
                                <h5 class="card-text">980</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-book card-icon text-warning"></i>
                            <div>
                                <h6 class="card-title">Courses</h6>
                                <h5 class="card-text">35</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-envelope card-icon text-danger"></i>
                            <div>
                                <h6 class="card-title">Messages</h6>
                                <h5 class="card-text">47</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    Recent Registrations
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="../assets/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.script.js"></script>

</body>

</html>