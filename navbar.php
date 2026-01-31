<?php
if (!isset($_SESSION['role'])) {
    header("Location: \login.php");
    exit;
}
?>

<style>
    .navbar {
        background: #1f2937;
        padding: 12px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #fff;
        font-family: "Segoe UI", Tahoma, sans-serif;
    }

    .navbar .logo {
        font-size: 18px;
        font-weight: bold;
    }

    .navbar a {
        color: #fff;
        text-decoration: none;
        margin-left: 15px;
        font-size: 14px;
        padding: 6px 10px;
        border-radius: 4px;
    }

    .navbar a:hover {
        background: #374151;
    }

    .logout {
        background: #dc2626;
    }

    .logout:hover {
        background: #b91c1c;
    }
</style>

<div class="navbar">
    <div class="logo">
        🎓 Student Management System
    </div>

    <div class="links">
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="view.php">View Students</a>
            <a href="add_student.php">Add Student</a>
        <?php } else { ?>
            <a href="student_dashboard.php">Dashboard</a>
            <a href="register.php">Register</a>
        <?php } ?>

        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>
