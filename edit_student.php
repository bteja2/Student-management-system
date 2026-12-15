
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

// Generate CSRF token if needed
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validate student ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid Student ID!");
}

// Fetch student details
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <link rel="stylesheet" href="/student%20management/style.css?v=3">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="registration-page">

<div class="registration-container">

    <!-- Page Header -->
    <div class="registration-header">
        <h1>Edit Student Details</h1>
        <p>Update the registered student's information</p>
    </div>

    <!-- Edit Form Card -->
    <div class="registration-card">

        <form action="update_student.php" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <input
                type="hidden"
                name="id"
                value="<?php echo (int)$student['id']; ?>"
            >

            <div class="form-group">
                <label>Student Name</label>

                <input
                    type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($student['name']); ?>"
                    minlength="3"
                    maxlength="100"
                    pattern="[A-Za-z ]+"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($student['email']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Phone Number</label>

                <input
                    type="text"
                    name="phone"
                    value="<?php echo htmlspecialchars($student['phone']); ?>"
                    pattern="[0-9]{10}"
                    maxlength="10"
                    required
                >
            </div>

            <div class="form-group">
                <label>Course</label>

                <input
                    type="text"
                    name="course"
                    value="<?php echo htmlspecialchars($student['course']); ?>"
                    maxlength="100"
                >
            </div>

            <button type="submit" class="register-submit">
                Update Student
            </button>

        </form>

        <div class="registration-links">
            <a href="view_students.php">Back to Students</a>
            <a href="dashboard.php">Dashboard</a>
        </div>

    </div>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
