<?php
include_once 'connection.php';
session_start();

try {
    /* =====================
       Auto Redirect if Logged In
    ====================== */
    if (isset($_SESSION['user_id']) && isset($_SESSION['user_type'])) {
        $user_id = $_SESSION['user_id'];

        $stmt = $con->prepare("SELECT user_type FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row    = $result->fetch_assoc();

        switch ($row['user_type']) {
            case 'admin':
                header("Location: admin/dashboard.php");
                exit;
            case 'secretary':
                header("Location: secretary/dashboard.php");
                exit;
            default:
                header("Location: resident/dashboard.php");
                exit;
        }
    }

    /* =====================
       Barangay Information
    ====================== */
    $stmt = $con->prepare("SELECT * FROM barangay_information LIMIT 1");
    $stmt->execute();
    $barangayInfo = $stmt->get_result()->fetch_assoc();

} catch (Exception $e) {
    echo $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Barangay Portal • Login</title>

  <!-- Icons & Theme -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css" />
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css" />
  <link rel="stylesheet" href="assets/plugins/sweetalert2/css/sweetalert2.min.css" />

  <style>
    /* =====================
       Global
    ====================== */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      background: url('assets/logo/butingbg.jpg') no-repeat center center fixed;
      background-size: cover;
    }

    /* =====================
       Navbar
    ====================== */
    .navbar {
      background-color: #ce8e15;
      padding: 12px 40px;
    }

    .navbar-brand img {
      width: 36px;
      height: 36px;
      margin-right: 10px;
    }

    .navbar-brand span {
      color: #ffffff;
      font-weight: bold;
      letter-spacing: 1px;
      font-size: 18px;
    }

    .nav-link {
      color: #ffffff !important;
      font-weight: 600;
      margin-left: 15px;
    }

    .rightBar:hover {
      border-bottom: 3px solid #ffffff;
      padding-bottom: 4px;
    }

    /* =====================
       Login Section
    ====================== */
    .login-section {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 75px);
      padding: 20px;
    }

    .login-card {
      background: rgba(63, 93, 129, 0.85);
      border-radius: 16px;
      padding: 32px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      color: #ffffff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45);
    }

    .login-card img {
      width: 120px;
      margin-bottom: 20px;
    }

    .form-control {
      border-radius: 25px;
      border: none;
      padding: 12px 15px;
      text-align: center;
    }

    .btn-mustard {
      background-color: #daa520;
      color: #ffffff;
      font-weight: bold;
      border-radius: 25px;
      width: 100%;
      padding: 11px;
      transition: background-color 0.3s ease;
    }

    .btn-mustard:hover {
      background-color: #b8860b;
    }

    .text-right a {
      color: #ffffff;
      text-decoration: underline;
      font-size: 14px;
    }

    footer.main-footer {
      background-color: #3f5d81;
      color: #ffffff;
      padding: 14px 25px;
      text-align: left;
    }

    @media (max-width: 768px) {
      .navbar { padding: 10px 20px; }
      .login-card { width: 90%; }
    }
  </style>
</head>

<body class="hold-transition layout-top-nav">
<div class="wrapper">

  <!-- ===================== Navbar ===================== -->
  <nav class="main-header navbar navbar-expand-md">
    <div class="container">
      <a href="index.php" class="navbar-brand">
        <img src="assets/logo/butinglogo.png" alt="Logo" class="img-circle" />
        <span>BARANGAY BUTING</span>
      </a>

      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
        <span class="navbar-toggler-icon"><i class="fas fa-bars text-white"></i></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarCollapse">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a href="index.php" class="nav-link rightBar"><i class="fas fa-home"></i> HOME</a></li>
          <li class="nav-item"><a href="register.php" class="nav-link rightBar"><i class="fas fa-user-plus"></i> REGISTER</a></li>
          <li class="nav-item"><a href="login.php" class="nav-link rightBar" style="border-bottom:3px solid #fff;"><i class="fas fa-user-alt"></i> LOGIN</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===================== Login ===================== -->
  <section class="login-section">
    <div class="login-card">
      <img src="assets/logo/butinglogo.png" alt="Barangay Logo" />

      <form id="loginForm" method="POST">
        <div class="form-group">
          <input type="text" name="username" class="form-control" placeholder="Username or Resident Number" required />
        </div>

        <div class="form-group" id="show_hide_password">
          <div class="input-group">
            <input type="password" name="password" class="form-control" placeholder="Password" required />
            <div class="input-group-append">
              <span class="input-group-text bg-white">
                <a href="#" class="text-dark"><i class="fa fa-eye-slash"></i></a>
              </span>
            </div>
          </div>
        </div>

        <div class="text-right mb-3">
          <a href="forgot.php">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-mustard">Sign In</button>
      </form>
    </div>
  </section>

  <!-- ===================== Footer ===================== -->
   <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left;">
     <strong> <center> © 2025 Barangay Buting</center></strong> 
   
     

      <div class="float-right d-none d-sm-inline-block">
      </div>
    </footer>
    </div>

<!-- ===================== Scripts ===================== -->
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.js"></script>
<script src="assets/plugins/sweetalert2/js/sweetalert2.all.min.js"></script>

<script>
$(function () {
  $('#loginForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
      url: 'loginForm.php',
      type: 'POST',
      data: $(this).serialize(),
      success: function (data) {
        if (data === 'errorUsername' || data === 'errorPassword') {
          Swal.fire('Error', 'Incorrect username or password', 'error');
        } else {
          Swal.fire({
            title: 'Success',
            text: 'Login successful',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
          }).then(() => {
            window.location.href = data + '/dashboard.php';
          });
        }
      }
    });
  });

  $('#show_hide_password a').on('click', function (e) {
    e.preventDefault();
    const input = $('#show_hide_password input');
    const icon = $('#show_hide_password i');
    input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
    icon.toggleClass('fa-eye fa-eye-slash');
  });
});
</script>
</body>
</html>
