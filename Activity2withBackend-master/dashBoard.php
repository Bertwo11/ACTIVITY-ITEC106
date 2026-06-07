<?php
session_start();

if (!isset($_SESSION['firstname'])) {
  header("Location: loginPage.php");
  exit();
}

require('database/db.php');

// Handle Add Record
if (isset($_POST['submit'])) {
  $firstname        = $_POST['firstname'];
  $lastname         = $_POST['lastname'];
  $email            = $_POST['email'];
  $role             = $_POST['role'];
  $status           = $_POST['status'];
  $password         = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  if ($password !== $confirm_password) {
    $_SESSION['error'] = "Passwords do not match.";
    header("Location: dashBoard.php");
    exit();
  }

  $emailCheck = "SELECT * FROM yahoodb WHERE email='$email'";
  $result1    = mysqli_query($conn, $emailCheck);

  if ($result1->num_rows > 0) {
    $_SESSION['error'] = "Email already exists.";
  } else {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO yahoodb (firstname, lastname, email, role, status, password) VALUES ('$firstname', '$lastname', '$email', '$role', '$status', '$hashedPassword')";
    if (mysqli_query($conn, $sql)) {
      $_SESSION['success'] = "Record added successfully!";
    } else {
      $_SESSION['error'] = "Error: " . mysqli_error($conn);
    }
  }

  header("Location: dashBoard.php");
  exit();
}

// Edit Record
if (isset($_POST['update'])) {
  $id        = $_POST['id'];
  $firstname = $_POST['firstname'];
  $lastname  = $_POST['lastname'];
  $email     = $_POST['email'];
  $role      = $_POST['role'];
  $status    = $_POST['status'];

  $current_password = $_POST['current_password'];
  $new_password     = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];

  $sql = "UPDATE yahoodb SET firstname='$firstname', lastname='$lastname', email='$email', role='$role', status='$status'";

  // Only update password if fields are filled
  if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
      $_SESSION['error'] = "Please fill in all password fields.";
      header("Location: dashBoard.php");
      exit();
    }

    // Fetch current hashed password from DB
    $fetchUser = mysqli_query($conn, "SELECT password FROM yahoodb WHERE id='$id'");
    $userData  = mysqli_fetch_assoc($fetchUser);

    if (!password_verify($current_password, $userData['password'])) {
      $_SESSION['error'] = "Current password is incorrect.";
      header("Location: dashBoard.php");
      exit();
    }

    if ($new_password !== $confirm_password) {
      $_SESSION['error'] = "New passwords do not match.";
      header("Location: dashBoard.php");
      exit();
    }

    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
    $sql .= ", password='$hashedPassword'";
  }

  $sql .= " WHERE id='$id'";

  if ($conn->query($sql)) {
    $_SESSION['success'] = "Record updated successfully!";
  } else {
    $_SESSION['error'] = "Record update failed.";
  }

  header("Location: dashBoard.php");
  exit();
}

// Delete Record
if (isset($_POST['delete_user'])) {
  $id  = $_POST['del_record'];
  $sql = "DELETE FROM yahoodb WHERE id='$id'";

  if ($conn->query($sql)) {
    $_SESSION['success'] = "User deleted successfully.";
  } else {
    $_SESSION['error'] = "Failed to delete.";
  }
  header("Location: dashBoard.php");
  exit();
}

$sql    = "SELECT * FROM yahoodb";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background-color: #f8f9fa; font-family: system-ui, -apple-system, sans-serif; }
    .sidebar { background-color: #212529; min-height: 100vh; color: white; padding-top: 1.5rem; }
    .sidebar a { color: #adb5bd; text-decoration: none; padding: 0.75rem 1.5rem; display: block; font-weight: 500; transition: all 0.2s; }
    .sidebar a:hover, .sidebar a.active { background-color: #343a40; color: white; border-left: 3px solid #0d6efd; }
    .main-content { padding: 2rem; }
    .table-responsive { border-radius: 0.5rem; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
  </style>
</head>
<body>
  <div class="container-fluid p-0">
    <div class="row g-0">
      <nav class="col-md-2 d-none d-md-block sidebar">
        <h4 class="text-center mb-4 text-white">Admin Panel</h4>
        <a href="dashBoard.php" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="profilePage.php"><i class="fas fa-user me-2"></i> Profile</a>
      </nav>

      <main class="col-md-10 ms-sm-auto main-content">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
          <h2 class="fw-bold mb-0">Welcome, <?php echo $_SESSION['firstname']; ?>!</h2>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addRecordModal">
              <i class="fas fa-plus me-1"></i> Add New Record
            </button>
            <a href="logout.php" class="btn btn-danger shadow-sm">
              <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
          </div>
        </div>

        <div class="table-responsive bg-white p-3">
          <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>ID</th><th>First Name</th><th>Last Name</th>
                <th>Email</th><th>Role</th><th>Status</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo $row['firstname']; ?></td>
                  <td><?php echo $row['lastname']; ?></td>
                  <td><?php echo $row['email']; ?></td>
                  <td><?php echo $row['role']; ?></td>
                  <td><?php echo $row['status']; ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editRecordModal<?php echo $row['id']; ?>">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteRecordModal<?php echo $row['id']; ?>">
                      <i class="fas fa-trash-alt"></i> Delete
                    </button>
                  </td>

                  <!-- Edit Modal -->
                  <div class="modal fade" id="editRecordModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                      <div class="modal-content">
                        <form method="POST">
                          <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Record</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                            <!-- Basic Info -->
                            <div class="mb-3">
                              <label class="form-label fw-medium">First Name</label>
                              <input type="text" name="firstname" class="form-control" value="<?php echo $row['firstname']; ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-medium">Last Name</label>
                              <input type="text" name="lastname" class="form-control" value="<?php echo $row['lastname']; ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-medium">Email</label>
                              <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-medium">Role</label>
                              <select name="role" class="form-select">
                                <option value="User"   <?php echo $row['role']==='User'   ? 'selected':''; ?>>User</option>
                                <option value="Editor" <?php echo $row['role']==='Editor' ? 'selected':''; ?>>Editor</option>
                                <option value="Admin"  <?php echo $row['role']==='Admin'  ? 'selected':''; ?>>Admin</option>
                              </select>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-medium">Status</label>
                              <select name="status" class="form-select">
                                <option value="Active"   <?php echo $row['status']==='Active'   ? 'selected':''; ?>>Active</option>
                                <option value="Pending"  <?php echo $row['status']==='Pending'  ? 'selected':''; ?>>Pending</option>
                                <option value="Inactive" <?php echo $row['status']==='Inactive' ? 'selected':''; ?>>Inactive</option>
                              </select>
                            </div>

                            <!-- Change Password Section -->
                            <hr>
                            <p class="fw-medium mb-3">Change Password <span class="text-muted fw-normal small">(leave blank to keep current)</span></p>

                            <div class="mb-3">
                              <label class="form-label fw-medium">Current Password</label>
                              <div class="input-group">
                                <input type="password" name="current_password" id="editCurrentPass<?php echo $row['id']; ?>" class="form-control" placeholder="Enter current password">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePass('editCurrentPass<?php echo $row['id']; ?>', this)">
                                  <i class="fas fa-eye"></i>
                                </button>
                              </div>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-medium">New Password</label>
                              <div class="input-group">
                                <input type="password" name="new_password" id="editNewPass<?php echo $row['id']; ?>" class="form-control" placeholder="Enter new password" minlength="6">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePass('editNewPass<?php echo $row['id']; ?>', this)">
                                  <i class="fas fa-eye"></i>
                                </button>
                              </div>
                            </div>
                            <div class="mb-3">
                              <label class="form-label fw-medium">Confirm New Password</label>
                              <div class="input-group">
                                <input type="password" name="confirm_password" id="editConfirmPass<?php echo $row['id']; ?>" class="form-control" placeholder="Re-enter new password" minlength="6"
                                  oninput="checkEditMatch(<?php echo $row['id']; ?>)">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePass('editConfirmPass<?php echo $row['id']; ?>', this)">
                                  <i class="fas fa-eye"></i>
                                </button>
                              </div>
                              <div id="editMatchFeedback<?php echo $row['id']; ?>" class="form-text mt-1"></div>
                            </div>

                          </div>
                          <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="update" class="btn btn-primary">Save Changes</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

                  <!-- Delete Modal -->
                  <div class="modal fade" id="deleteRecordModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <form method="POST">
                        <div class="modal-content border-danger">
                          <div class="modal-header text-bg-danger">
                            <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> Confirm Delete</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body text-center p-4">
                            <input type="hidden" name="del_record" value="<?php echo $row['id']; ?>">
                            <i class="fas fa-trash-alt text-danger mb-3" style="font-size:3rem;"></i>
                            <h5 class="fw-bold">Are you sure?</h5>
                            <p class="text-muted mb-0">This action cannot be undone.</p>
                          </div>
                          <div class="modal-footer bg-light justify-content-center">
                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                            <button name="delete_user" class="btn btn-danger px-4">Confirm Delete</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>

                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>

  <!-- Add Record Modal -->
  <div class="modal fade" id="addRecordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="dashBoard.php">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Add New Record</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-medium">First Name</label>
              <input type="text" name="firstname" class="form-control" placeholder="Enter first name" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Last Name</label>
              <input type="text" name="lastname" class="form-control" placeholder="Enter last name" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Password</label>
              <div class="input-group">
                <input type="password" name="password" id="addPassword" class="form-control" placeholder="Enter password" required minlength="6">
                <button type="button" class="btn btn-outline-secondary" onclick="togglePass('addPassword', this)">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Confirm Password</label>
              <div class="input-group">
                <input type="password" name="confirm_password" id="addConfirmPassword" class="form-control" placeholder="Re-enter password" required minlength="6" oninput="checkAddMatch()">
                <button type="button" class="btn btn-outline-secondary" onclick="togglePass('addConfirmPassword', this)">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
              <div id="addMatchFeedback" class="form-text mt-1"></div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Role</label>
              <select name="role" class="form-select" required>
                <option value="">Select Role...</option>
                <option value="User">User</option>
                <option value="Editor">Editor</option>
                <option value="Admin">Admin</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Status</label>
              <select name="status" class="form-select" required>
                <option value="Active">Active</option>
                <option value="Pending">Pending</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>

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
    document.addEventListener("DOMContentLoaded", function() {
      if (document.getElementById('successToast')) new bootstrap.Toast(document.getElementById('successToast')).show();
      if (document.getElementById('errorToast'))   new bootstrap.Toast(document.getElementById('errorToast')).show();
    });

    setTimeout(() => { document.querySelector('.toast')?.classList.remove('show'); }, 2000);

    function togglePass(inputId, btn) {
      const input = document.getElementById(inputId);
      const icon  = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }

    // Live match check for Add modal
    function checkAddMatch() {
      const pw      = document.getElementById('addPassword').value;
      const confirm = document.getElementById('addConfirmPassword').value;
      const fb      = document.getElementById('addMatchFeedback');
      if (!confirm) { fb.innerHTML = ''; return; }
      fb.innerHTML = pw === confirm
        ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Passwords match!</span>'
        : '<span class="text-danger"><i class="fas fa-times-circle me-1"></i>Passwords do not match.</span>';
    }

    // Live match check for Edit modals
    function checkEditMatch(id) {
      const pw      = document.getElementById('editNewPass' + id).value;
      const confirm = document.getElementById('editConfirmPass' + id).value;
      const fb      = document.getElementById('editMatchFeedback' + id);
      if (!confirm) { fb.innerHTML = ''; return; }
      fb.innerHTML = pw === confirm
        ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Passwords match!</span>'
        : '<span class="text-danger"><i class="fas fa-times-circle me-1"></i>Passwords do not match.</span>';
    }
  </script>
</body>
</html>