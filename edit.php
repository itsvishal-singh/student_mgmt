<?php
include 'db.php';
include 'admin_only.php';
include 'navbar.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM student_details WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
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
        input{
            width:100%;
            padding:10px;
            margin:8px 0 15px;
        }
        button{
            width:100%;
            padding:12px;
            background:#007bff;
            color:#fff;
            border:none;
            border-radius:6px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Student</h2>

    <form method="post" action="update.php">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
        <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required>
        <input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
        <input type="text" name="phone_number"
       value="<?php echo htmlspecialchars($data['phone_number']); ?>"
       placeholder="Phone Number">
       <input type="text" name="course"
       value="<?php echo htmlspecialchars($data['course']); ?>"
       placeholder="Course">
       <input type="text" name="address"
       value="<?php echo htmlspecialchars($data['Address']); ?>"
       placeholder="Address">

        <button>Update</button>
    </form>
</div>

</body>
</html>
