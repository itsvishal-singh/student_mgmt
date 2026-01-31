<?php
include 'db.php';
include 'student_only.php';
include 'navbar.php';

$userId = $_SESSION['user_id'];

// block if already registered
$check = $conn->prepare(
    "SELECT id FROM student_details WHERE user_id = ?"
);
$check->bind_param("i", $userId);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    die("<h3 style='text-align:center'>You have already registered.</h3>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body{
            margin:0;
            background:#eef2ff;
            font-family:Segoe UI,sans-serif;
        }
        .card{
            max-width:450px;
            margin:60px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 12px 30px rgba(0,0,0,.15);
        }
        h2{text-align:center;margin-bottom:20px}
        input{
            width:100%;
            padding:10px;
            margin:8px 0 15px;
            border:1px solid #ccc;
            border-radius:5px;
        }
        button{
            width:100%;
            padding:12px;
            background:#28a745;
            color:#fff;
            border:none;
            border-radius:6px;
            font-size:16px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>📝 Student Registration</h2>

    <form method="post" action="insert.php">
    <input type="text" name="name" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="text" name="phone_number"
           placeholder="Phone Number"
           pattern="[0-9]{10}"
           title="Enter 10 digit number">

    <input type="text" name="course" placeholder="Course">

    <input type="text" name="address" placeholder="Address">

    <button>Submit</button>
</form>

</div>

</body>
</html>
