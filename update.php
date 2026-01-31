<?php
include 'db.php';
include 'admin_only.php';

$id      = $_POST['id'];
$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone_number'];
$course  = $_POST['course'];
$address = $_POST['address'];

$stmt = $conn->prepare(
    "UPDATE student_details
     SET name=?, email=?, phone_number=?, course=?, Address=?
     WHERE id=?"
);

$stmt->bind_param(
    "ssissi",
    $name,
    $email,
    $phone,
    $course,
    $address,
    $id
);

$stmt->execute();

header("Location: view.php");
exit;
