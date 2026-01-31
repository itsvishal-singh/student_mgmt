<?php
include 'db.php';
include 'admin_only.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student (Admin)</title>
    <style>
        body{margin:0;background:#f3f4f6;font-family:Segoe UI,sans-serif}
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
            background:#007bff;
            color:#fff;
            border:none;
            border-radius:6px;
            font-size:16px;
            cursor:pointer;
        }
        button:hover{background:#0056b3}
    </style>
</head>
<body>

<div class="card">
    <h2>➕ Add Student</h2>

    <form method="post" action="add_student_save.php">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone_number" placeholder="Phone Number">
        <input type="text" name="course" placeholder="Course">
        <input type="text" name="address" placeholder="Address">
        <button>Add Student</button>
    </form>
</div>

</body>
</html>
