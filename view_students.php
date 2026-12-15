
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Search functionality
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT * FROM students
        WHERE name LIKE ?
        OR email LIKE ?
        OR course LIKE ?
        ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

$search_value = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $search_value,
    $search_value,
    $search_value
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
// Count total registered students
$count_sql = "SELECT COUNT(*) AS total FROM students";
$count_result = mysqli_query($conn, $count_sql);
$count_row = mysqli_fetch_assoc($count_result);

$total_students = $count_row['total'];

// Count search results
$matching_students = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="/student%20management/style.css?v=2">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="students-page">

<div class="students-container">

    <!-- Page Header -->
    <div class="students-header">
        <div>
            <h1>All Registered Students</h1>
            <p>Manage and view student records</p>
        </div>

        <a href="dashboard.php" class="back-dashboard">
            Back to Dashboard
        </a>
    </div>

    <!-- Search Section -->
    <div class="students-search">
        <form method="GET" action="view_students.php">
            <input
                type="text"
                name="search"
                placeholder="Search by name, email or course"
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">Search</button>

            <a href="view_students.php" class="reset-btn">Reset</a>
        </form>
    </div>
<!-- Student Count Section -->
<div class="student-count-section">

    <div class="count-card">
        <p>Total Registered Students</p>
        <h2><?php echo $total_students; ?></h2>
    </div>

    <div class="count-card">
        <p>Showing Search Results</p>
        <h2><?php echo $matching_students; ?></h2>
    </div>

</div>

<p class="result-message">
    Showing <?php echo $matching_students; ?>
    matching student records.
</p>
    <!-- Students Table -->
    <div class="students-table-wrapper">

        <table class="students-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>

                    <td><?php echo htmlspecialchars($row['name']); ?></td>

                    <td><?php echo htmlspecialchars($row['email']); ?></td>

                    <td><?php echo htmlspecialchars($row['phone']); ?></td>

                    <td><?php echo htmlspecialchars($row['course']); ?></td>

                    <td class="student-actions">

                        <a
                            href="edit_student.php?id=<?php echo (int)$row['id']; ?>"
                            class="edit-btn"
                        >
                            Edit
                        </a>

                        <form
                            action="delete_student.php"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this student?');"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo (int)$row['id']; ?>"
                            >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                            >

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6" class="no-records">
                        No students found!
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="students-footer">
        <a href="index.php">+ Add New Student</a>
    </div>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
