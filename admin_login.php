<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === "admin" && $password === "admin123") {

        $_SESSION['admin'] = $username;

        header("Location: index.php");
        exit;

    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex
justify-content-center align-items-center">

    <div class="card shadow border-0 p-4"
    style="max-width:420px; width:100%;">

        <div class="card-body">

            <h2 class="text-center text-primary mb-2">
                Admin Login
            </h2>

            <p class="text-center text-muted mb-4">
                Login to manage student records
            </p>

            <?php if ($error != "") { ?>

                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Username
                    </label>

                    <input type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter username"
                    required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Password
                    </label>

                    <input type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    required>
                </div>

                <button type="submit"
                class="btn btn-primary w-100">
                    Login
                </button>

                <a href="home.html"
                class="btn btn-secondary w-100 mt-2">
                    Back to Home
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>