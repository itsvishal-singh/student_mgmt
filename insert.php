<?php
include 'db.php';
include 'student_only.php';

$userId = $_SESSION['user_id'];

$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone_number'] ?? null;
$course  = $_POST['course'] ?? null;
$address = $_POST['address'] ?? null;

// Block multiple registrations
$check = $conn->prepare(
    "SELECT id FROM student_details WHERE user_id = ?"
);
$check->bind_param("i", $userId);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    die("You have already registered.");
}

// INSERT with new columns
$stmt = $conn->prepare(
    "INSERT INTO student_details
     (user_id, name, email, phone_number, course, Address)
     VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ississ",
    $userId,
    $name,
    $email,
    $phone,
    $course,
    $address
);

if ($stmt->execute()) {
    header("Location: student_dashboard.php");
    exit;
} else {
    echo "Registration failed.";
}
?>