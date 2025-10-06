<?php
// index.php
include_once 'connection.php';
session_start();

// Redirect logged-in users to their dashboards
if (isset($_SESSION['user_id']) && $_SESSION['user_type']) {
    $user_id = $_SESSION['user_id'];

    $sql   = "SELECT * FROM users WHERE id = '$user_id'";
    $query = $con->query($sql) or die($con->error);
    $row   = $query->fetch_assoc();

    $account_type = $row['user_type'];

    if ($account_type === 'admin') {
        echo '<script>window.location.href="admin/dashboard.php";</script>';
    } elseif ($account_type === 'secretary') {
        echo '<script>window.location.href="secretary/dashboard.php";</script>';
    } else {
        echo '<script>window.location.href="resident/dashboard.php";</script>';
    }
}

// Get barangay information (expecting only one record)
$sql    = "SELECT * FROM `barangay_information`";
$query  = $con->prepare($sql) or die($con->error);
$query->execute();
$result = $query->get_result();

if ($row = $result->fetch_assoc()) {
    $barangay       = $row['barangay'];
    $zone           = $row['zone'];
    $district       = $row['district'];
    $image          = $row['image'];
    $image_path     = $row['image_path'];
    $id             = $row['id'];
    $postal_address = $row['postal_address'];
}

// Carousel functions
function make_query($con)
{
    $sql   = "SELECT * FROM carousel";
    $query = $con->query($sql) or die($con->error);
    return $query;
}

function make_slide_indicators($con)
{
    $output = '';
    $count  = 0;
    $result = make_query($con);

    while ($row = $result->fetch_assoc()) {
        $active  = ($count == 0) ? 'class="active"' : '';
        $output .= '<li data-target="#carouselExampleIndicators" data-slide-to="' . $count . '" ' . $active . '></li>';
        $count++;
    }
    return $output;
}

function make_slides($con)
{
    $output = '';
    $count  = 0;
    $result = make_query($con);

    while ($row = $result->fetch_assoc()) {
        $active  = ($count == 0) ? ' active' : '';
        $output .= '
            <div class="carousel-item' . $active . '">
                <img class="d-block w-100" src="' . $row["banner_image_path"] . '" alt="' . $row["banner_title"] . '" />
                <div class="carousel-caption">
                    <h3>' . $row["banner_title"] . '</h3>
                </div>
            </div>
        ';
        $count++;
    }
    return $output;
}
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

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: url("assets/logo/butingbg.jpg") no-repeat center center fixed;
            background-size: cover;
        }

        /* Overlay on top of the background image */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0, 54, 175, 0.3);
            z-index: -1;
        }

        /* Welcome section */
        .hero-box {
            background-color: transparent;
            border-radius: 6px;
            padding: 40px;
            text-align: center;
            color: #fff;
        }

        /* Navbar hover underline */
        .rightBar:hover {
            border-bottom: 3px solid white;
        }

        /* Logo sizes */
        #barangay_logo,
        .logo {
            height: 150px;
            width: auto;
            max-width: 500px;
        }

        /* Custom button */
        .btn-custom {
            background-color: blue;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #1438d6ff;
            color: #fff;
        }

        /* Card background */
        .card {
            background-color: #3F5D81;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Fade-in animation */
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        /* Footer */
        .footer-bar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            background-color: #CE8E15;
            color: white;
            padding: 8px 20px;
            font-weight: bold;
        }
    </style>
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
 <a href="index.php" class="nav-link text-white rightBar" ><i class="fas fa-home"></i> HOME </a>
                </li>
                <li class="nav-item">
                    <a href="register.php" class="nav-link text-white rightBar"><i class="fas fa-user-plus"></i> REGISTER</a>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="nav-link text-white rightBar"><i class="fas fa-user-alt"></i> LOGIN</a>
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
          <a href="register.php" class="btn btn-warning text-white">REGISTER</a>
                 <a href="login.php" class="btn btn-warning text-white">LOGIN</a>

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
