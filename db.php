<?php
session_start();

$conn = new mysqli("localhost","root","","student");
if ($conn->connect_error) {
    die("Database connection failed");
}
?>
