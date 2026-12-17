<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet"
    href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">

</head>

<body class="bg-light">

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="text-primary mb-0">
            Student Management System
        </h2>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">Student Records</h5>

            <button class="btn btn-light" id="addBtn">
                + Add Student
            </button>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table id="studentTable"
                class="table table-bordered table-striped table-hover w-100">

                    <thead class="table-primary">

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Roll Number</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Address</th>
                            <th>Admission Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody></tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- Add / Edit Student Modal -->

<div class="modal fade" id="studentModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title" id="modalTitle">
                    Add Student
                </h5>

                <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <form id="studentForm">

                    <input type="hidden" name="id" id="studentId">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Student Name</label>

                            <input type="text"
                            name="student_name"
                            id="student_name"
                            class="form-control" required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Roll Number</label>

                            <input type="text"
                            name="roll_number"
                            id="roll_number"
                            class="form-control" required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Email</label>

                            <input type="email"
                            name="email"
                            id="email"
                            class="form-control" required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Phone</label>

                            <input type="text"
                            name="phone"
                            id="phone"
                            class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Gender</label>

                            <select name="gender"
                            id="gender" class="form-select">

                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Department</label>

                            <select name="department"
                            id="department" class="form-select">

                                <option value="">Select Department</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="IT">IT</option>
                                <option value="Software Engineering">Software Engineering</option>
                                <option value="AI">Artificial Intelligence</option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Semester</label>

                            <select name="semester"
                            id="semester" class="form-select">

                                <option value="">Select Semester</option>

                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Admission Date</label>

                            <input type="date"
                            name="admission_date"
                            id="admission_date"
                            class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Address</label>

                            <input type="text"
                            name="address"
                            id="address"
                            class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Status</label>

                            <select name="status"
                            id="status" class="form-select">

                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>

                            </select>

                        </div>

                    </div>

                    <div class="text-end">

                        <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit"
                        class="btn btn-primary">
                            Save Student
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

</body>
</html>