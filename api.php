<?php

header("Content-Type: application/json");

// Database Connection
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "kiran"
);

// Check Connection
if (!$conn) {
    echo json_encode([
        "status" => false,
        "message" => "Database Connection Failed"
    ]);
    exit;
}

// Get Roll Number
$roll_no = $_GET['roll_no'] ?? '';

// Check Empty Input
if (empty($roll_no)) {
    echo json_encode([
        "status" => false,
        "message" => "Please Enter Roll Number"
    ]);
    exit;
}

// Query
$sql = "SELECT * FROM students WHERE rollno = '$roll_no'";

$result = mysqli_query($conn, $sql);

// Check Record Found
if (mysqli_num_rows($result) > 0) {

    $student = mysqli_fetch_assoc($result);

    echo json_encode([
        "status" => true,
        "message" => "Student Found",
        "data" => [
            "roll_no" => $student['rollno'],
            "name" => $student['student_name'],
            "class" => $student['class'],
            "subject" => $student['subject']
        ]
    ]);

} else {

    echo json_encode([
        "status" => false,
        "message" => "Student Not Found"
    ]);
}

mysqli_close($conn);

?>