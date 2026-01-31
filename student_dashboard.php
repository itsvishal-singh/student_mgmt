<?php
include 'db.php';
include 'student_only.php';
include 'navbar.php';

// check if student already registered
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT id FROM student_details WHERE user_id = ?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$alreadyRegistered = $result->num_rows > 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body{
            margin:0;
            background:#f3f4f6;
            font-family:Segoe UI,sans-serif;
        }
        .container{
            max-width:700px;
            margin:60px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,.1);
            text-align:center;
        }
        h2{margin-bottom:10px}
        p{color:#555}
        a.btn{
            display:inline-block;
            margin-top:20px;
            padding:12px 20px;
            background:#007bff;
            color:#fff;
            text-decoration:none;
            border-radius:6px;
        }
        .done{
            color:green;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h2>

    <?php if ($alreadyRegistered) { ?>
        <p class="done">✅ You have already registered your details.</p>
    <?php } else { ?>
        <p>You have not registered your academic details yet.</p>
        <a href="register.php" class="btn">Register Now</a>
    <?php } ?>
</div>

</body>
</html>
