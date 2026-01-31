<?php
include 'db.php';
include 'admin_only.php';

$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone_number'] ?? null;
$course  = $_POST['course'] ?? null;
$address = $_POST['address'] ?? null;

$stmt = $conn->prepare(
    "INSERT INTO student_details
     (name, email, phone_number, course, Address)
     VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param("ssiss", $name, $email, $phone, $course, $address);

if ($stmt->execute()) {
    header("Location: view.php");
    exit;
} else {
    echo "Failed to add student.";
}
