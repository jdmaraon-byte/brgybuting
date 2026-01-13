<?php
include_once 'connection.php';
session_start();

try {

  if (isset($_SESSION['user_id']) && $_SESSION['user_type']) {

    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id = '$user_id'";
    $query = $con->query($sql) or die($con->error);
    $row = $query->fetch_assoc();
    $account_type = $row['user_type'];

    if ($account_type == 'admin') {
      echo '<script>window.location.href="admin/dashboard.php";</script>';
    } elseif ($account_type == 'secretary') {
      echo '<script>window.location.href="secretary/dashboard.php";</script>';
    } else {
      echo '<script>window.location.href="resident/dashboard.php";</script>';
    }
  }

  $sql = "SELECT * FROM `barangay_information`";
  $query = $con->prepare($sql) or die($con->error);
  $query->execute();
  $result = $query->get_result();

  while ($row = $result->fetch_assoc()) {
    $barangay = $row['barangay'];
    $zone = $row['zone'];
    $district = $row['district'];
    $image = $row['image'];
    $image_path = $row['image_path'];
    $id = $row['id'];
    $postal_address = $row['postal_address'];
  }
} catch (Exception $e) {
  echo $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recover Account - Barangay Buting</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">

  <!-- Theme Style -->
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="assets/plugins/sweetalert2/css/sweetalert2.min.css">

  <style>
    .content-wrapper {
      background: transparent !important;
      min-height: 100vh;
      margin-left: 250px;
      transition: margin-left 0.3s ease;
      color: #ffffff;
      background-image: url("assets/logo/butinglogo.png");
      background-repeat: no-repeat;
      background-size: cover;
    }

    body {
      margin: 0;
      min-height: 100vh;
      background: url("assets/logo/butingbg.jpg") no-repeat center center fixed;
      background-size: cover;
      background-attachment: fixed;
      font-family: "Poppins", sans-serif;
    }

    .rightBar:hover {
      border-bottom: 3px solid white;
    }

    #barangay_logo,
    .logo {
      height: 150px;
      width: auto;
      max-width: 500px;
    }

    .bg-mustard {
      background-color: #CE8E15;
      color: white;
    }

    .forgot-title {
      font-weight: 1000;
      color: #3F5D81;
    }
  </style>
</head>

<body class="hold-transition layout-top-nav">

  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md" style="background-color: #CE8E15;">
      <div class="container">

        <a href="#" class="navbar-brand">
          <img src="assets/logo/butinglogo.png" alt="logo" class="brand-image img-circle">
          <span class="brand-text text-white" style="font-weight: 700">BARANGAY BUTING</span>
        </a>

        <button class="navbar-toggler order-1" type="button" data-toggle="collapse"
          data-target="#navbarCollapse" aria-expanded="false">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse order-3" id="navbarCollapse"></div>

        <!-- Right navbar -->
         <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link text-white rightBar"><i class="fas fa-home"></i> <b> HOME </b> </a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="nav-link text-white rightBar"><i class="fas fa-user-plus"></i> <b> REGISTER </b></a>
                    </li>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link text-white rightBar"><i class="fas fa-user-alt"></i> <b>  LOGIN </b></a>
                    </li>
                </ul>
            </div>
        </nav>

    <!-- Content Wrapper -->
    <div class="content-wrapper">

      <div class="content px-4">
        <div class="d-flex justify-content-center align-items-center vh-100">

          <div class="card shadow"
            style="border: 10px solid rgba(218,153,14,1); border-radius: 0; max-width: 600px; width: 200%;">
            <div class="card-body text-center text-white">

              <img src="ButingLOGO.png" alt="logo" class="img-circle logo mb-3"
                style="width:100px;height:auto;">

              <form id="recoverForm" method="post">
                <div class="form-group mb-4">
                  <div class="input-group">
                    <span class="input-group-text bg-transparent">
                      <i class="fas fa-user"></i>
                    </span>
                    <input type="text" id="username" name="username" class="form-control"
                      placeholder="USERNAME OR RESIDENT NUMBER">
                  </div>
                </div>

                <button type="submit" class="btn bg-mustard btn-lg w-100">Recover Account</button>
              </form>

            </div>
          </div>

        </div>
      </div>
    </div>

   <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left;">
     <strong> <center> © 2025 Barangay Buting</center></strong> 
   
     

      <div class="float-right d-none d-sm-inline-block">
      </div>
    </footer>
    </div>
  <!-- /Content Wrapper -->

  </div>
  <!-- /Wrapper -->

  <!-- JS Files -->
  <script src="assets/plugins/jquery/jquery.min.js"></script>
  <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/dist/js/adminlte.js"></script>
  <script src="assets/plugins/sweetalert2/js/sweetalert2.all.min.js"></script>
  <script src="assets/plugins/jquery-validation/jquery.validate.min.js"></script>
  <script src="assets/plugins/jquery-validation/additional-methods.min.js"></script>

  <div id="show_number"></div>

  <script>
    $(document).ready(function() {

      $("#recoverForm").submit(function(e) {
        e.preventDefault();

        var username = $("#username").val();
        $("#show_number").html('');

        if (username !== '') {

          $.ajax({
            url: 'recoverAccount.php',
            type: 'POST',
            data: {
              username: username
            },
            success: function(data) {
              $("#show_number").html(data);
              $("#recoverModal").modal('show');
            }
          });

        } else {
          Swal.fire({
            title: '<strong class="text-warning">TYPE YOUR USERNAME</strong>',
            icon: 'error',
            showConfirmButton: true
          });
        }
      });

    });
  </script>

</body>

</html>