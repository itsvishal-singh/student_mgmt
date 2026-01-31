<?php
include 'db.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: student_dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        *{font-family:Segoe UI, sans-serif;box-sizing:border-box}
        body{
            margin:0;
            height:100vh;
            background:linear-gradient(to right,#4facfe,#00f2fe);
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .card{
            background:#fff;
            width:420px;
            padding:40px;
            border-radius:12px;
            text-align:center;
            box-shadow:0 15px 30px rgba(0,0,0,.2);
        }
        h1{margin-bottom:10px}
        p{color:#555}
        a{
            display:block;
            margin-top:15px;
            padding:12px;
            text-decoration:none;
            border-radius:6px;
            color:#fff;
            background:#007bff;
        }
        a.signup{background:#28a745}
    </style>
</head>
<body>

<div class="card">
    <h1>🎓 Student Management System</h1>
    <p>A secure PHP & MySQL based application for managing student records.</p>

    <a href="login.php">Login</a>
    <a href="student_register.php" class="signup">Student Signup</a>
</div>

</body>
</html>
