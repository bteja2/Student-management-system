
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

$sql = "SELECT COUNT(*) AS total FROM students";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$total_students = $row['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="/student%20management/style.css?v=2">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="dashboard-page">

<div class="dashboard-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>Student Portal</h2>

        <p class="sidebar-label">MAIN MENU</p>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="index.php">Add Student</a>
        <a href="view_students.php">View Students</a>

        <div class="sidebar-bottom">
            <a href="logout.php" class="logout-link">Logout</a>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="dashboard-main">

        <div class="dashboard-topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome to Student Management System!</p>
            </div>

            <a href="logout.php" class="top-logout">Logout</a>
        </div>

        <!-- Statistics -->
        <section class="dashboard-stats">

            <div class="stat-card">
                <p>Total Registered Students</p>
                <h2><?php echo $total_students; ?></h2>
                <span>Students in database</span>
            </div>

        </section>

        <!-- Quick Actions -->
        <h2 class="section-heading">Quick Actions</h2>

        <section class="dashboard-actions">

            <div class="action-card">
                <div class="action-icon">+</div>
                <h3>Add New Student</h3>
                <p>Register a new student in the system.</p>
                <a href="index.php">Register Student</a>
            </div>

            <div class="action-card">
                <div class="action-icon">&#9776;</div>
                <h3>View Students</h3>
                <p>View, search, edit and delete student records.</p>
                <a href="view_students.php">View All Students</a>
            </div>

        </section>

    </main>

</div>

</body>
</html>

<?php mysqli_close($conn); ?>
