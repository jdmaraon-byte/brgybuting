<?php
// index.php
include_once 'connection.php';
include_once 'includes/index_logic.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barangay Portal</title>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">

    <link rel="stylesheet" href="assets/dist/css/custom-index.css">
</head>

<body class="hold-transition layout-top-nav body-background">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand-md" style="background-color: #CE8E15;">
            <div class="container">
                <a href="" class="navbar-brand">
                    <img src="assets/logo/butinglogo.png" alt="logo" class="brand-image img-circle">
                    <span class="brand-text text-white font-weight-bold">BARANGAY BUTING</span>
                </a>

                <button class="navbar-toggler order-1" type="button" data-toggle="collapse"
                    data-target="#navbarCollapse" aria-controls="navbarCollapse"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse order-3" id="navbarCollapse"></div>

                <!-- Right navbar links -->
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
        <!-- /.navbar -->

        <!-- Hero Section -->
        <section class="container mt-4">
            <div class="hero-box">
                <img src="assets/logo/butinglogo.png" alt="Barangay Logo" style="width: 370px;">
                <br>
                <a href="register.php" class="btn btn-warning text-black"> <b> REGISTER </b></a>
                <a href="login.php" class="btn btn-warning text-black"> <b> LOGIN </b></a>
                </ul>
            </div>
        </section>
   


    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="assets/dist/js/adminlte.js"></script>

</body>

</html>