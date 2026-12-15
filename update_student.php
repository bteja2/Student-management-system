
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
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid Student ID!");
}
// Check duplicate email
$check_sql = "SELECT id FROM students WHERE email = ? AND id != ?";

$check_stmt = mysqli_prepare($conn, $check_sql);

mysqli_stmt_bind_param($check_stmt, "si", $email, $id);

mysqli_stmt_execute($check_stmt);

$check_result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($check_result) > 0) {
    die("This email is already used by another student!");
}

mysqli_stmt_close($check_stmt);
    $sql = "UPDATE students
            SET name = ?, email = ?, phone = ?, course = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",
        $name,
        $email,
        $phone,
        $course,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Student Updated Successfully!";
        echo "<br><a href='view_students.php'>View Students</a>";
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
