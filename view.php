<?php
include 'db.php';
include 'admin_only.php';
include 'navbar.php';

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $stmt = $conn->prepare(
        "SELECT * FROM student_details
         WHERE name LIKE ? OR email LIKE ? OR course LIKE ?"
    );
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM student_details");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <style>
        body{margin:0;background:#eef2ff;font-family:Segoe UI,sans-serif}
        .container{
            max-width:1000px;
            margin:50px auto;
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,.15);
        }
        table{width:100%;border-collapse:collapse;margin-top:15px}
        th,td{padding:10px;text-align:center;border-bottom:1px solid #ddd}
        th{background:#007bff;color:#fff}
        a.btn{
            padding:6px 10px;
            border-radius:4px;
            text-decoration:none;
            color:#fff;
        }
        .edit{background:#ffc107}
        .delete{background:#dc3545}
        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        input{padding:8px;width:220px}
        button{padding:8px 12px}
    </style>
</head>
<body>

<div class="container">
    <div class="top">
        <h2>📋 Student Records</h2>
        <form method="get">
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            <button>Search</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Address</th>
            <th>Action</th>

        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
            <td><?php echo htmlspecialchars($row['course']); ?></td>
            <td><?php echo htmlspecialchars($row['Address']); ?></td>

            <td>
                <a class="btn edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn delete"
                   onclick="return confirm('Delete this record?')"
                   href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
