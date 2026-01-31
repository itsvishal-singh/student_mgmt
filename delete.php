<?php
include 'db.php';
include 'admin_only.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM student_details WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: view.php");
exit;
