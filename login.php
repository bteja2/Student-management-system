
<?php
session_start();
include "db.php";

// Already logged in admin
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: dashboard.php");
            exit;

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Username Not Found!";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <link rel="stylesheet" href="/student%20management/style.css?v=4">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="login-page">

<div class="login-container">

    <div class="login-header">
        <h1>Student Portal</h1>
        <p>Admin Login</p>
    </div>

    <div class="login-card">

        <h2>Welcome Back!</h2>
        <p class="login-subtitle">Login to access your dashboard</p>

        <?php if ($message != "") { ?>
            <div class="login-error">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <div class="login-form-group">
                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    placeholder="Enter your username"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="login-form-group">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="login-submit">
                Login
            </button>

        </form>

    </div>

    <p class="login-footer">
        Student Management System
    </p>

</div>

</body>
</html>
