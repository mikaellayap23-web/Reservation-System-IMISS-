<?php

include '../config/db.php'; // Your database connection

// If already logged in → redirect based on role
if(isset($_SESSION['user'])){
    $role = $_SESSION['user']['role'];
    if($role=='admin') header("Location: ../admin/admin_home.php");
    elseif($role=='superadmin') header("Location: ../admin/admin_home.php");
    else header("Location: ../user/dashboard.php");
    exit;
}

// Handle login form submission
$message = '';
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, username, password, role FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password,$user['password'])){
            // Set session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            logAction($conn, $user['id'], "Logged in");

            // Redirect based on role
            if($user['role']=='admin' || $user['role']=='superadmin')
                header("Location: ../admin/admin_home.php");
            else
                header("Location: ../user/dashboard.php");
            exit;

        } else {
            $message = "❌ Incorrect password!";
        }
    } else {
        $message = "❌ Username not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Hospital Reservation</title>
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
}

.login-box {
    width: 100%;
    max-width: 400px;
    padding: 20px;
}

.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    overflow: hidden;
}

.shadow-sm {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15) !important;
}

.login-card-body {
    padding: 45px 40px;
    background: #ffffff;
}

.login-card-body h4 {
    font-weight: 600;
    color: #2d3748;
    letter-spacing: -0.5px;
    font-size: 1.4rem;
    margin-bottom: 0.5rem;
}

.login-card-body h4 i {
    color: #667eea;
    margin-right: 10px;
}

.login-box-msg {
    color: #718096;
    font-size: 0.9rem;
    margin-bottom: 2rem !important;
}

.form-group {
    margin-bottom: 1.25rem;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    padding: 14px 16px;
    font-size: 0.95rem;
    background: #f7fafc;
    transition: all 0.2s ease;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: #ffffff;
    outline: none;
}

.form-control::placeholder {
    color: #a0aec0;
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

.btn-primary {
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

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
}

.btn-primary:active {
    transform: translateY(0);
}

.alert {
    border-radius: 10px;
    font-size: 0.9rem;
    border: none;
    padding: 12px 16px;
    margin-bottom: 1.5rem;
}

.alert-danger {
    background: #fed7d7;
    color: #c53030;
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

/* Responsive */
@media(max-width: 480px) {
    .login-card-body {
        padding: 35px 25px;
    }
    .login-box {
        padding: 15px;
    }
}
</style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
  <div class="card shadow-sm">
    <div class="card-body login-card-body">
      <h4 class="text-center mb-3"><i class="fas fa-hospital"></i> Hospital Reservation</h4>
      <p class="login-box-msg">Sign in to start your session</p>

      <!-- Show error message -->
      <?php if($message): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-block"><i class="fas fa-sign-in-alt"></i> Login</button>
      </form>

      <p class="mt-3 mb-0 text-center">
        <a href="register.php">Don't have an account? Register here</a>
      </p>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
</body>
</html>