<?php
require('database/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Variables 
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user into database
    $sql = "INSERT INTO yahoodb (firstname, lastname, email, password) VALUES 
    ('$firstname', '$lastname', '$email', '$hashedPassword')";
   
   // Check if email already exists
    $emailExists = "SELECT * FROM yahoodb WHERE email='$email'";
    $result = mysqli_query($conn, $emailExists);

    // Validate input and handle registration logic
    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists');</script>";
    } else {
        if ($password !== $confirmPassword) {
            echo "<script>alert('Passwords do not match');</script>";
        } elseif (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration successful! Please log in.'); 
            window.location.href='loginPage.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="landPage.css">
</head>

<body>

    <?php include('includes/navbar.php'); ?>
    <!-- Registration -->
    <div class="registration-container">
        <div class="form-card p-5">
            <div class="text-center mb-4">
                <h1 class="fw-bold" style="color: #5f01d1;">Yahoo!</h1>
                <h2 class="h4 text-muted">Create Your Account</h2>
                <p class="text-muted">Join millions of Yahoo users today</p>
            </div>

            <form class="row g-3 needs-validation" novalidate action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <!-- First Name -->
                <div class="col-md-6">
                    <label for="firstName" class="form-label">First name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="firstname" id="firstname" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Please provide your first name.
                    </div>
                </div>

                <!-- Last Name -->
                <div class="col-md-6">
                    <label for="lastName" class="form-label">Last name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="lastname" id="lastname" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Please provide your last name.
                    </div>
                </div>

                <!-- Email -->
                <div class="col-12">
                    <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" id="email" required>
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                    <div class="invalid-feedback">
                        Please provide a valid email address.
                    </div>
                </div>

                <!-- Password -->
                <div class="col-md-6">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password" id="password" minlength="8" required>
                    <div class="valid-feedback">
                        Strong password!
                    </div>
                    <div class="invalid-feedback">
                        Password must be at least 8 characters.
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="col-md-6">
                    <label for="confirmPassword" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="confirmPassword" id="confirmPassword" required>
                    <div class="valid-feedback">
                        Passwords match!
                    </div>
                    <div class="invalid-feedback">
                        Passwords do not match.
                    </div>
                </div>

                <!-- Gender -->
                <div class="col-12">
                    <label class="form-label">Gender (Optional)</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                            <label class="form-check-label" for="male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                            <label class="form-check-label" for="female">Female</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="other" value="other">
                            <label class="form-check-label" for="other">Other</label>
                        </div>
                    </div>
                </div>

                <!-- Profile Picture -->
                <div class="col-12">
                    <label for="profilePicture" class="form-label">Profile Picture (Optional)</label>
                    <input class="form-control" type="file" id="profilePicture" accept="image/*">
                    <small class="text-muted">Upload a profile picture (JPG, PNG, or GIF)</small>
                </div>

                <!-- Terms and Conditions -->
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" style="color: #5f01d1;">Terms and Conditions</a> <span class="text-danger">*</span>
                        </label>
                        <div class="valid-feedback">
                            Thank you for agreeing!
                        </div>
                        <div class="invalid-feedback">
                            You must agree before submitting.
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="col-12">
                    <button class="btn btn-lg w-100 text-white" type="submit" style="background: linear-gradient(135deg, #5f01d1, #4a00a3);">
                        <i class="bi bi-person-plus me-2"></i>Create Account
                    </button>
                </div>

                <!-- Sign in link -->
                <div class="col-12 text-center">
                    <p class="text-muted mb-0">Already have an account? <a href="#" style="color: #5f01d1;">Sign In</a></p>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // validation script
        (function() {
            'use strict'

            // fetch
            const form = document.querySelector('.needs-validation')
            const password = document.getElementById('password')
            const confirmPassword = document.getElementById('confirmPassword')

            // custom validation
            confirmPassword.addEventListener('input', function() {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity('Passwords do not match')
                } else {
                    confirmPassword.setCustomValidity('')
                }
            })

            password.addEventListener('input', function() {
                if (password.value !== confirmPassword.value && confirmPassword.value !== '') {
                    confirmPassword.setCustomValidity('Passwords do not match')
                } else {
                    confirmPassword.setCustomValidity('')
                }
            })

            // form submit
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })()
    </script>
    <?php include('includes/footer.php'); ?>
</body>

</html>