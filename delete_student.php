<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid student ID."]);
        exit;
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode(["status" => "success", "message" => "Student deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Student not found or could not be deleted."]);
    }

    mysqli_stmt_close($stmt);
}
?>