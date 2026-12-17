<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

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

    if ($name == '' || $roll == '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo json_encode([
            "status" => "error",
            "message" => "Please enter valid information."
        ]);
        exit;
    }

    $sql = "INSERT INTO students
    (student_name, roll_number, email, phone, gender,
    department, semester, address, admission_date, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        echo json_encode([
            "status" => "error",
            "message" => mysqli_error($conn)
        ]);
        exit;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssisss",
        $name,
        $roll,
        $email,
        $phone,
        $gender,
        $department,
        $semester,
        $address,
        $date,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {

        echo json_encode([
            "status" => "success",
            "message" => "Student added successfully!"
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => mysqli_stmt_error($stmt)
        ]);
    }

    mysqli_stmt_close($stmt);
}
?>