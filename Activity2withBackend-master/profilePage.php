<?php
session_start();

if (!isset($_SESSION['firstname'])) {
    header("Location: loginPage.php");
    exit();
}

require('database/db.php');

// Fetch user data from database
$id = $_SESSION['id'];
$sql = "SELECT * FROM yahoodb WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Upload Profile Picture
if (isset($_POST['upload_pic'])) {

    // b. Declare variables
    $name     = $_FILES['profile_pic']['name'];
    $tmp_name = $_FILES['profile_pic']['tmp_name'];
    $size     = $_FILES['profile_pic']['size'];

    // c. Extract the file extension
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    // d. Define allowed file types
    $allowed = ['jpg', 'jpeg', 'png'];

    // e. Check file types
    if (!in_array($ext, $allowed)) {
        $_SESSION['error'] = "Invalid file type. Only JPG, JPEG, PNG are allowed.";
        header("Location: profilePage.php");
        exit();
    }

    // f. Check file size (max 2MB)
    if ($size > 2000000) {
        $_SESSION['error'] = "File size too large. Max 2MB allowed.";
        header("Location: profilePage.php");
        exit();
    }

    // g. Create a new unique file name
    $new_filename = time() . "_" . $name;

    // h. Define the upload location
    $upload_location = "uploads/" . $new_filename;

    // i. Move file to the location
    if (move_uploaded_file($tmp_name, $upload_location)) {

        // j. SQL Query
        $sql = "UPDATE yahoodb SET profile_pic='$new_filename' WHERE id='$id'";

        // k. Execute query
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Profile picture updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update profile picture.";
        }
    } else {
        $_SESSION['error'] = "Failed to upload file.";
    }

    // l. Refresh page
    header("Location: profilePage.php");
    exit();
}

// Update/Edit User Information
if (isset($_POST['save_changes'])) {

    // b. Update user information
    $firstname       = $_POST['firstname'];
    $lastname        = $_POST['lastname'];
    $email           = $_POST['email'];

    // c. Allow user to change password
    $current_password  = $_POST['current_password'];
    $new_password      = $_POST['new_password'];
    $confirm_password  = $_POST['confirm_password'];

    // SQL query - base update
    $sql = "UPDATE yahoodb SET firstname='$firstname', lastname='$lastname', email='$email'";

    // Check if user wants to change password
    if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {

        // i. Check if any password field is empty
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $_SESSION['error'] = "Please fill in all password fields.";
            header("Location: profilePage.php");
            exit();
        }

        // ii. Check current password
        if (!password_verify($current_password, $user['password'])) {
            $_SESSION['error'] = "Current password is incorrect.";
            header("Location: profilePage.php");
            exit();
        }

        // iii. Check new password and confirm password
        if ($new_password !== $confirm_password) {
            $_SESSION['error'] = "New password and confirm password do not match.";
            header("Location: profilePage.php");
            exit();
        }

        // iv. Concatenate password if not empty
        $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
        $sql .= ", password='$hashedPassword'";
    }

    $sql .= " WHERE id='$id'";

    // e. Execute query
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Profile updated successfully!";
        // Update session name
        $_SESSION['firstname'] = $firstname;
    } else {
        $_SESSION['error'] = "Failed to update profile.";
    }

    // e. Refresh page
    header("Location: profilePage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .sidebar {
            background-color: #212529;
            min-height: 100vh;
            color: white;
            padding-top: 1.5rem;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            display: block;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #343a40;
            color: white;
            border-left: 3px solid #0d6efd;
        }

        .main-content {
            padding: 2rem;
        }

        .profile-img-wrapper {
            width: 160px;
            height: 160px;
            margin: 0 auto;
            position: relative;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            background-color: #fff;
        }

        .change-photo-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
            transition: transform 0.2s;
        }

        .change-photo-btn:hover {
            transform: scale(1.1);
        }

        .card {
            border: none;
            border-radius: 0.75rem;
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <h4 class="text-center mb-4 text-white">Admin Panel</h4>
                <a href="dashBoard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
                <a href="profilePage.php" class="active"><i class="fas fa-user me-2"></i> Profile</a>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2 class="fw-bold mb-0">User Profile</h2>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8 col-xl-7">
                        <div class="card shadow-sm">
                            <div class="card-body p-5">

                                <!-- 3. Profile Picture Upload Form — enctype required for file uploads -->
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="text-center mb-4">
                                        <div class="profile-img-wrapper mb-3">

                                            <!-- 7. Display profile picture -->
                                            <!-- 8. Set default if profile_pic is empty -->
                                            <?php if (!empty($user['profile_pic'])): ?>
                                                <img src="uploads/<?php echo $user['profile_pic']; ?>" alt="Profile Picture" class="profile-img" id="profileImagePreview">
                                            <?php else: ?>
                                                <img src="https://ui-avatars.com/api/?name=<?php echo $user['firstname'] . '+' . $user['lastname']; ?>&background=0D8ABC&color=fff&size=160" alt="Profile Picture" class="profile-img" id="profileImagePreview">
                                            <?php endif; ?>

                                            <!-- 4. File input named profile_pic -->
                                            <label for="profilePhotoInput" class="btn btn-primary change-photo-btn shadow" title="Change Photo">
                                                <i class="fas fa-camera"></i>
                                            </label>
                                            <input type="file" name="profile_pic" id="profilePhotoInput" class="d-none" accept="image/png, image/jpeg, image/jpg">
                                        </div>

                                        <h3 class="fw-bold mb-1"><?php echo $user['firstname'] . ' ' . $user['lastname']; ?></h3>
                                        <p class="text-muted mb-3"><i class="fas fa-shield-alt me-1 text-primary"></i> <?php echo $user['role']; ?></p>

                                        <!-- 5. Separate upload button named upload_pic -->
                                        <button type="submit" name="upload_pic" class="btn btn-outline-primary btn-sm px-4">
                                            <i class="fas fa-upload me-1"></i> Upload Photo
                                        </button>
                                    </div>
                                </form>

                                <hr class="mb-4 text-muted">

                                <!-- Update/Edit User Information Form -->
                                <form method="POST">
                                    <h5 class="fw-bold mb-4">Personal Information</h5>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">First Name</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                                <input type="text" name="firstname" class="form-control" value="<?php echo $user['firstname']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Last Name</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                                <input type="text" name="lastname" class="form-control" value="<?php echo $user['lastname']; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Email Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                                <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Phone Number</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
                                                <input type="tel" name="phone" class="form-control" value="<?php echo $user['phone'] ?? ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-12">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                                <input type="text" name="address" class="form-control" value="<?php echo $user['address'] ?? ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-medium text-muted small text-uppercase">Short Bio</label>
                                        <textarea name="bio" class="form-control" rows="3" placeholder="Tell us a little bit about yourself..."><?php echo $user['bio'] ?? ''; ?></textarea>
                                    </div>

                                    <hr class="mb-4 text-muted">

                                    <!-- Change Password Section -->
                                    <h5 class="fw-bold mb-4">Change Password <span class="text-muted fs-6 fw-normal">(leave blank to keep current password)</span></h5>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-4">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Current Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                                <input type="password" name="current_password" class="form-control" placeholder="Current password">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-medium text-muted small text-uppercase">New Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                                <input type="password" name="new_password" class="form-control" placeholder="New password">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Confirm Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-light px-4" onclick="window.location.href='profilePage.php'">Cancel</button>
                                        <button type="submit" name="save_changes" class="btn btn-primary px-4 shadow-sm">
                                            <i class="fas fa-save me-2"></i> Save Changes
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Success Toast -->
    <?php if (isset($_SESSION['success'])) { ?>
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><?php echo $_SESSION['success']; ?></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    <?php unset($_SESSION['success']); } ?>

    <!-- Error Toast -->
    <?php if (isset($_SESSION['error'])) { ?>
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><?php echo $_SESSION['error']; ?></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    <?php unset($_SESSION['error']); } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show toasts
        document.addEventListener("DOMContentLoaded", function() {
            if (document.getElementById('successToast')) {
                new bootstrap.Toast(document.getElementById('successToast')).show();
            }
            if (document.getElementById('errorToast')) {
                new bootstrap.Toast(document.getElementById('errorToast')).show();
            }
        });

        setTimeout(() => {
            document.querySelector('.toast')?.classList.remove('show');
        }, 2000);

        // Preview profile picture before uploading
        document.getElementById('profilePhotoInput').addEventListener('change', function(event) {
            if (event.target.files && event.target.files[0]) {
                const file = event.target.files[0];
                if (!file.type.match('image.*')) {
                    alert('Please select an image file (PNG, JPG, JPEG)');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImagePreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>