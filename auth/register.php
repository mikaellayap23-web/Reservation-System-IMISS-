<?php
include '../config/db.php';

// If already logged in → redirect
if(isset($_SESSION['user'])){
    $role = $_SESSION['user']['role'];
    if($role=='admin') header("Location: ../admin/approval.php");
    elseif($role=='superadmin') header("Location: ../superadmin/audit.php");
    else header("Location: ../user/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Hospital Reservation</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.register-box {
    width: 100%;
    max-width: 420px;
}

.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    overflow: hidden;
}

.register-card-body {
    padding: 45px 40px;
    background: #ffffff;
}

.register-card-body h4 {
    font-weight: 600;
    color: #2d3748;
    letter-spacing: -0.5px;
    font-size: 1.4rem;
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1.25rem;
}

.form-control,
select.form-control {
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    padding: 14px 16px;
    font-size: 0.95rem;
    background: #f7fafc;
    transition: all 0.2s ease;
}

.form-control:focus,
select.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: #ffffff;
    outline: none;
}

.form-control::placeholder {
    color: #a0aec0;
}

select.form-control {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23718096' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 40px;
}

.input-group-text {
    background-color: #f7fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    border-left: none;
    color: #718096;
    padding: 14px 16px;
    transition: all 0.2s ease;
}

.input-group .form-control {
    border-right: none;
}

.input-group .form-control:focus + .input-group-append .input-group-text {
    border-color: #667eea;
    color: #667eea;
}

.input-group select.form-control {
    border-right: 1px solid #e2e8f0;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
}

.input-group .input-group-text {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
    border-left: none;
}

.btn-success {
    border-radius: 10px;
    padding: 14px;
    font-weight: 600;
    letter-spacing: 0.3px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    margin-top: 0.5rem;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
}

.btn-success:active {
    transform: translateY(0);
}

a {
    color: #667eea;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: color 0.2s ease;
}

a:hover {
    color: #764ba2;
}

.text-success {
    color: #48bb78 !important;
    font-size: 0.9rem;
    font-weight: 500;
}

.text-danger {
    color: #f56565 !important;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Responsive */
@media(max-width: 480px) {
    .register-card-body {
        padding: 35px 25px;
    }
    body {
        padding: 15px;
    }
}
</style>
</head>
<body class="hold-transition register-page">

<div class="register-box">
  <div class="card">
    <div class="card-body register-card-body">
      <h4 class="text-center mb-3">Create New Account</h4>
      <form method="POST">
        <div class="input-group mb-3">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user-circle"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <select name="role" id="roleSelect" class="form-control" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
            <option value="superadmin">Super Admin</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user-shield"></span></div>
          </div>
        </div>
        <div id="userRoleInfo" class="mb-3" style="display: none;">
          <div class="alert" style="background: #e8f4f8; color: #17a2b8; border-radius: 10px; padding: 12px 16px; font-size: 0.85rem;">
            <i class="fas fa-info-circle"></i> User accounts can create and manage their own reservations.
          </div>
        </div>
        <button type="submit" name="register" class="btn btn-success btn-block">Register</button>
      </form>
      <p class="mt-3 mb-0 text-center">
        <a href="login.php">Already have an account? Login</a>
      </p>

      <?php
      if(isset($_POST['register'])){
          $name = $_POST['name'];
          $username = $_POST['username'];
          $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
          $role = $_POST['role'];

          $check = $conn->prepare("SELECT id FROM users WHERE username=?");
          $check->bind_param("s", $username);
          $check->execute();
          $check->store_result();
          if($check->num_rows > 0){
              echo "<p class='text-danger mt-2 text-center'>Username already exists!</p>";
          } else {
              $stmt = $conn->prepare("INSERT INTO users(name,username,password,role) VALUES(?,?,?,?)");
              $stmt->bind_param("ssss",$name,$username,$password,$role);
              $stmt->execute();
              echo "<p class='text-success mt-2 text-center'>Registration successful! <a href='login.php'>Login here</a></p>";
          }
      }
      ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
<script>
$(document).ready(function(){
    $('#roleSelect').on('change', function(){
        if($(this).val() === 'user') {
            $('#userRoleInfo').slideDown(200);
        } else {
            $('#userRoleInfo').slideUp(200);
        }
    });
    
    // Show on page load if user is already selected
    if($('#roleSelect').val() === 'user') {
        $('#userRoleInfo').show();
    }
});
</script>
</body>
</html>