<?php
session_start();
require('database/db.php');
// Check if the form is submitted
if (isset($_POST['signin'])) {
    // Variables
    $email = $_POST['email'];
    $password = $_POST['password'];
    // Fetch user from database
    $sql = "SELECT * FROM yahoodb WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    // Verify user credentials
    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['firstname'] = $user['firstname'];
             $_SESSION['id']        = $user['id'];

            header("Location: dashBoard.php");
            exit();
        } else {
            echo "<script>alert('Invalid password');</script>";
        }

    } else {
        echo "<script>alert('Invalid email');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="landPage.css">
    <title>Login Page</title>
</head>

<body class="body">
    <?php include('includes/navbar.php'); ?>
    <div class="login-container">
        <form class="px-5 py-5" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
            <div class="card p-4">
                <h1 class="card-title text-center mb-4"><img src="img/yahoologo.png" alt="Logo"></h1>
                <p class="text1">Sign in to Yahoo Mail</p>
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="email" id="exampleDropdownFormEmail1" placeholder="email@example.com">
                    <label for="exampleDropdownFormEmail1">Email address</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="exampleDropdownFormPassword1" placeholder="Password">
                    <label for="exampleDropdownFormPassword1">Password</label>
                </div>
                <button type="submit" name="signin" class="btn btn-primary">Sign in</button>
        </form>
        <div class="dropdown-divider"></div>
        <a class="text-center mt-3 text-decoration-none" href="registrationPage.php">New around here? Sign up</a>
        <a class="text-center mt-3 text-decoration-none" href="#">Forgot password?</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <footer><?php include('includes/footer.php'); ?></footer>
</body>

</html>