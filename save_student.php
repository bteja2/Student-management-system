
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // CSRF Token Verification
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
    ) {
        die("Invalid CSRF Token!");
    }

    // Get form values
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    // Server-side validation
    if (strlen($name) < 3 || strlen($name) > 100) {
        die("Name must be between 3 and 100 characters!");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address!");
    }

    if ($phone != "" && !preg_match("/^[0-9]{10}$/", $phone)) {
        die("Phone number must contain exactly 10 digits!");
    }

    if (strlen($course) > 100) {
        die("Course name is too long!");
    }

    // Check duplicate email
    $check_sql = "SELECT id FROM students WHERE email = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);

    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {

        echo "This email is already registered!";

    } else {

        // Insert student
        $sql = "INSERT INTO students (name, email, phone, course)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            die("Unable to prepare registration!");
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $name,
            $email,
            $phone,
            $course
        );

        try {
            if (mysqli_stmt_execute($stmt)) {
                echo "Student Registered Successfully!";
                echo "<br><a href='view_students.php'>View Students</a>";
            } else {
                if (mysqli_stmt_errno($stmt) == 1062) {
                    echo "This email is already registered!";
                } else {
                    echo "Unable to register student. Please try again!";
                }
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                echo "This email is already registered!";
            } else {
                echo "Unable to register student. Please try again!";
            }
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($check_stmt);
}

mysqli_close($conn);
?>
