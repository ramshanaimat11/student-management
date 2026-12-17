<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['student_name'] ?? '');
    $roll = trim($_POST['roll_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $department = $_POST['department'] ?? '';
    $semester = (int)($_POST['semester'] ?? 0);
    $address = trim($_POST['address'] ?? '');
    $date = $_POST['admission_date'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($id <= 0 || $name == '' || $roll == '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid student information."]);
        exit;
    }

    $stmt = mysqli_prepare($conn,
        "UPDATE students SET
        student_name=?, roll_number=?, email=?, phone=?,
        gender=?, department=?, semester=?, address=?,
        admission_date=?, status=?
        WHERE id=?");

    mysqli_stmt_bind_param($stmt, "ssssssisssi",
        $name, $roll, $email, $phone, $gender,
        $department, $semester, $address, $date, $status, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["status" => "success", "message" => "Student updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Unable to update student."]);
    }

    mysqli_stmt_close($stmt);
}
?>