<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Signup</title>
    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(to right,#11998e,#38ef7d);
            font-family:Segoe UI,sans-serif;
        }
        .card{
            background:#fff;
            width:400px;
            padding:35px;
            border-radius:10px;
            box-shadow:0 15px 30px rgba(0,0,0,.2);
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
            border-radius:5px;
            font-size:16px;
        }
        .link{text-align:center;margin-top:15px}
        a{text-decoration:none;color:#007bff}
    </style>
</head>
<body>

<div class="card">
    <h2>👨‍🎓 Student Signup</h2>

    <form method="post" action="student_register_save.php">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Create Account</button>
    </form>
    <div class="link">
        Already Registered? <a href="login.php">Login</a> 
    </div>
    <div class="link">
        Back to Home? <a href="index.php">Home</a>
    </div>
</div>

</body>
</html>
