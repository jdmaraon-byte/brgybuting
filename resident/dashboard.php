<?php
include_once "../connection.php";
session_start();

try {
  if (
    isset($_SESSION["user_id"]) &&
    isset($_SESSION["user_type"]) &&
    $_SESSION["user_type"] == "resident"
  ) {
    $user_id = $_SESSION["user_id"];

    // Get user info safely
    $sql_user = "SELECT * FROM users WHERE id = ?";
    $stmt_user = $con->prepare($sql_user);
    $stmt_user->bind_param("s", $user_id);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $row_user = $result_user->fetch_assoc();

    $first_name_user = $row_user["first_name"];
    $last_name_user = $row_user["last_name"];
    $user_type = $row_user["user_type"];
    $user_image = $row_user["image"];

    // Get resident info
    $sql_resident = "SELECT * FROM residence_information WHERE residence_id = ?";
    $stmt_resident = $con->prepare($sql_resident);
    $stmt_resident->bind_param("s", $user_id);
    $stmt_resident->execute();
    $row_resident = $stmt_resident->get_result()->fetch_assoc();

    // Get barangay info
    $sql_barangay = "SELECT * FROM barangay_information LIMIT 1";
    $query_barangay = $con->query($sql_barangay);
    $row_barangay = $query_barangay->fetch_assoc();

    $barangay = $row_barangay["barangay"];
    $zone = $row_barangay["zone"];
    $district = $row_barangay["district"];
    $image = $row_barangay["image"];
    $image_path = $row_barangay["image_path"];
    $postal_address = $row_barangay["postal_address"];
  } else {
    header("Location: ../login.php");
    exit;
  }
} catch (Exception $e) {
  echo $e->getMessage();
}
$result = $con->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Resident Dashboard</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../assets/plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="../assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="../assets/plugins/sweetalert2/css/sweetalert2.min.css">
  <link rel="stylesheet" href="../assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <link rel="stylesheet" href="../assets/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="../assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <style>
    body {
      margin: 0;
      min-height: 100vh;
      position: relative;
      z-index: 1;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("../assets/logo/butingbg.jpg") no-repeat center center fixed;
      background-size: cover;
      background-position: center;
      opacity: 0.7;
      /* adjust opacity here (0.1–0.9) */
      z-index: -1;
    }

    .rightBar:hover {
      border-bottom: 3px solid white;
    }

    .content-wrapper {
      background: url("../assets/logo/butingbg.jpg") no-repeat center center;
      background-size: cover;
      min-height: 100vh;
      animation: fadeIn 2s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    /* Round button design */
    ul {
      padding: 0;
      list-style: none;
    }

    .card li {
      display: inline-block;
      margin: 20px;
    }

    .round {
      display: block;
      position: relative;
      width: 100px;
      height: 100px;
      border: 3px solid white;
      border-radius: 50%;
      text-align: center;
      line-height: 100px;
      color: white;
      font-size: 30px;
      transition: 0.3s;
      text-decoration: none;
    }

    .round span {
      display: block;
      margin-top: 10px;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: bold;
    }

    .round.purple {
      background-color: #af15ce91;
      border: 2px solid purple;
    }

    .round.yellow {
      background-color: #ce8d15b6;
      border: 2px solid yellow;
    }

    .round.red {
      background-color: #ce1515b6;
      border: 2px solid red;
    }

    .round.green {
      background-color: #35c215b6;
      border: 2px solid green;
    }

    .round:hover {
      transform: scale(1.2) rotate(-10deg);
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
    }

    .round {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }



    .alert-info {
      background-color: #f9fafb;
      border-left: 5px solid #CE8E15;
      color: #333;
    }

    .card-header h4 i {
      margin-right: 8px;
    }
  </style>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md" style="background-color: #CE8E15;">
      <div class="container">
        <a href="#" class="navbar-brand">
          <img src="../assets/logo/butinglogo.png" alt="logo" class="brand-image img-circle">
          <span class="brand-text text-white font-weight-bold">BARANGAY BUTING</span>
        </a>

        <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse"
          aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse order-3" id="navbarCollapse"></div>

        <!-- Right navbar links -->
        <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
          <li class="nav-item">
            <a href="#" class="nav-link text-white rightBar" style="border-bottom: 3px solid white;">
              <i class="fas fa-home"></i> <b> DASHBOARD </b>
            </a>
          </li>
          <li class="nav-item">
            <a href="profile.php" class="nav-link text-white rightBar text-uppercase">
              <i class="fas fa-user-alt"></i> <b> <?= htmlspecialchars($last_name_user) ?> - <?= htmlspecialchars($user_id) ?> </b>
            </a>
          </li>
          <li class="nav-item">
            <a href="../logout.php" class="nav-link text-white rightBar text-uppercase">
              <i class="fas fa-sign-out-alt"></i> <b> LOGOUT </b>
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Content -->
    <div class="content-wrapper">
      <div class="content">
        <div class="container-fluid pt-5">
          <div class="card" style="background-color: #3f5d8180 ">
            <div class="card-body text-center text-white">
              <img src="../assets/logo/butinglogo.png" alt="Barangay Logo" style="width: 250px;">
              <br> <br>
              <h1>WELCOME, <strong class="text-uppercase"><?= htmlspecialchars($first_name_user) ?></strong></h1>
              <br><br>
              <ul>
                <li><a href="myInfo.php" class="round purple"><i class="fas fa-user"></i><span>My Profile</span></a></li>
                <li><a href="certificate.php" class="round red"><i class="fas fa-certificate"></i><span>Certificate</span></a></li>
                <li><a href="myRecord.php" class="round yellow"><i class="fas fa-book-open"></i><span>Report</span></a></li>
                <li><a href="announcement.php" class="round green"><i class="fas fa-bullhorn"></i><span>Announcements</span></a></li>

              </ul>
            </div>
          </div>


        </div>
      </div>
    </div>
  </div>

  <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left;">
    <strong>
      <center> © 2025 Barangay Buting</center>
    </strong>



    <div class="float-right d-none d-sm-inline-block">
    </div>
  </footer>
  </div>


  <!-- Scripts -->
  <script src="../assets/plugins/jquery/jquery.min.js"></script>
  <script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
  <script src="../assets/dist/js/adminlte.js"></script>
  <script src="../assets/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="../assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="../assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="../assets/plugins/jszip/jszip.min.js"></script>
  <script src="../assets/plugins/pdfmake/pdfmake.min.js"></script>
  <script src="../assets/plugins/pdfmake/vfs_fonts.js"></script>
  <script src="../assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
  <script src="../assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
  <script src="../assets/plugins/sweetalert2/js/sweetalert2.all.min.js"></script>
  <script src="../assets/plugins/select2/js/select2.full.min.js"></script>
  <script src="../assets/plugins/moment/moment.min.js"></script>
  <script src="../assets/plugins/chart.js/Chart.min.js"></script>
</body>

</html>