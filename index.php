
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <link rel="stylesheet" href="/student%20management/style.css?v=3">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="registration-page">

<div class="registration-container">

    <!-- Page Header -->
    <div class="registration-header">
        <h1>Student Registration</h1>
        <p>Enter student details to register a new student</p>
    </div>

    <!-- Registration Form -->
    <div class="registration-card">

        <form action="/student%20management/save_student.php" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <div class="form-group">
                <label>Student Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter student name"
                    minlength="3"
                    maxlength="100"
                    pattern="[A-Za-z ]+"
                    title="Name should contain at least 3 letters"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter email address"
                    required
                >
            </div>

            <div class="form-group">
                <label>Phone Number</label>

                <input
                    type="text"
                    name="phone"
                    placeholder="Enter 10 digit phone number"
                    pattern="[0-9]{10}"
                    maxlength="10"
                    title="Please enter exactly 10 digits"
                    required
                >
            </div>

            <div class="form-group">
                <label>Course</label>

                <input
                    type="text"
                    name="course"
                    placeholder="Enter course name"
                    maxlength="100"
                >
            </div>

            <button type="submit" class="register-submit">
                Register Student
            </button>

        </form>

        <div class="registration-links">
            <a href="view_students.php">View All Students</a>
            <a href="dashboard.php">Back to Dashboard</a>
        </div>

    </div>

</div>

</body>
</html>
