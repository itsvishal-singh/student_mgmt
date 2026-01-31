<?php
include 'db.php';
include 'admin_only.php';
include 'navbar.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{margin:0;background:#f3f4f6;font-family:Segoe UI,sans-serif}
        .container{
            max-width:800px;
            margin:60px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,.1);
            text-align:center;
        }
        a.btn{
            display:inline-block;
            margin:15px;
            padding:12px 22px;
            background:#007bff;
            color:#fff;
            text-decoration:none;
            border-radius:6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>👨‍💼 Admin Dashboard</h2>
    <p>Manage all student records from here.</p>

    <a href="view.php" class="btn">📋 View Students</a>
</div>

</body>
</html>
