<?php
include 'db.php';

$name  = $_POST['name'];
$email = $_POST['email'];
$pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')"
);
$stmt->bind_param("sss", $name, $email, $pass);

if ($stmt->execute()) {
    header("Location: login.php");
    exit;
} else {
    echo "Email already registered.";
}
