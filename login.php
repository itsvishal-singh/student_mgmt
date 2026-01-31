<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(to right,#667eea,#764ba2);
            font-family:Segoe UI,sans-serif;
        }
        .card{
            background:#fff;
            width:380px;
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
            background:#007bff;
            color:#fff;
            border:none;
            border-radius:5px;
            font-size:16px;
            cursor:pointer;
        }
        button:hover{background:#0056b3}
        .link{text-align:center;margin-top:15px}
        a{text-decoration:none;color:#007bff}
        a:hover{text-decoration:underline}
    </style>
</head>
<body>

<div class="card">
    <h2>🔐 Login</h2>

    <form method="post" action="login_check.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <div class="link">
        New Student? <a href="student_register.php"> Create Account</a>
    </div>
    <div class="link">
        Back to Home? <a href="index.php">Home</a>
    </div>
</div>

</body>
</html>
