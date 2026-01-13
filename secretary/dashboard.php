<?php

include_once '../connection.php';
session_start();

try {
  if (isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'secretary') {

    $user_id = $_SESSION['user_id'];
    $sql_user = "SELECT * FROM `users` WHERE `id` = ? ";
    $stmt_user = $con->prepare($sql_user) or die($con->error);
    $stmt_user->bind_param('s', $user_id);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $row_user = $result_user->fetch_assoc();
    $first_name_user = $row_user['first_name'];
    $last_name_user = $row_user['last_name'];
    $user_type = $row_user['user_type'];
    $user_image = $row_user['image'];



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
    }

    $yes = 'YES';
    $no = 'NO';

    $sql_voters_yes = "SELECT voters, archive FROM residence_status WHERE voters = ? AND archive = ?";
    $query_voters_yes = $con->prepare($sql_voters_yes) or die($con->error);
    $query_voters_yes->bind_param('ss', $yes, $no);
    $query_voters_yes->execute();
    $query_voters_yes->store_result();
    $count_voters_yes = $query_voters_yes->num_rows;


    $sql_voters_no = "SELECT voters, archive FROM residence_status WHERE voters = ? AND archive = ?";
    $query_voters_no = $con->prepare($sql_voters_no) or die($con->error);
    $query_voters_no->bind_param('ss', $no, $no);
    $query_voters_no->execute();
    $query_voters_no->store_result();
    $count_voters_no = $query_voters_no->num_rows;

    $sql_single_parent_yes = "SELECT single_parent, archive FROM residence_status WHERE single_parent = ? AND archive = ?";
    $query_single_parent_yes = $con->prepare($sql_single_parent_yes) or die($con->error);
    $query_single_parent_yes->bind_param('ss', $yes, $no);
    $query_single_parent_yes->execute();
    $query_single_parent_yes->store_result();
    $count_single_parent_yes = $query_single_parent_yes->num_rows;


    $sql_pwd_yes = "SELECT pwd, archive FROM residence_status WHERE pwd = ? AND archive = ?";
    $query_pwd_yes = $con->prepare($sql_pwd_yes) or die($con->error);
    $query_pwd_yes->bind_param('ss', $yes, $no);
    $query_pwd_yes->execute();
    $query_pwd_yes->store_result();
    $count_pwd_yes = $query_pwd_yes->num_rows;


    $sql_total_residence = "SELECT residence_id FROM residence_status WHERE archive = ?";
    $query_total_residence = $con->prepare($sql_total_residence) or die($con->error);
    $query_total_residence->bind_param('s', $no);
    $query_total_residence->execute();
    $query_total_residence->store_result();
    $count_total_residence = $query_total_residence->num_rows;




    $sql_senior = "SELECT age FROM residence_information  INNER JOIN residence_status ON residence_information.residence_id = residence_status.residence_id WHERE age  >= 60  AND archive = 'NO'";
    $query_senior = $con->query($sql_senior) or die($con->error);
    $count_senior = $query_senior->num_rows;

    $sql_blotter = "SELECT date_added as yyyy, count(blotter_id) as gago from blotter_record group by date_added order by yyyy";
    $result_blotter = $con->query($sql_blotter) or die($con->error);
    $count_blotter_result = $result_blotter->num_rows;
    if ($count_blotter_result > 0) {
      while ($row_blotter = $result_blotter->fetch_array()) {
        $year[]  = $row_blotter['yyyy'];
        $totalBlotter[] = number_format($row_blotter['gago']);
      }
    } else {
      $year[]  = ['0000', '1000'];
      $totalBlotter[] = ['100', '200'];
    }


    $sql_gender = "SELECT COUNT(CASE WHEN gender = 'Male' THEN residence_information.residence_id END) as male,
    COUNT(CASE WHEN gender = 'Female' THEN residence_information.residence_id END) as female
    FROM residence_information
    INNER JOIN residence_status ON residence_information.residence_id = residence_status.residence_id
    WHERE  archive = 'NO' ";

    $result_gender = $con->query($sql_gender) or die($con->error);


    while ($row_gender = $result_gender->fetch_assoc()) {
      $genderMale  = $row_gender['male'];
      $genderFemale  = $row_gender['female'];
    }

    $sql_total_blotter = "SELECT blotter_id FROM blotter_record";
    $stmt_total_blotter = $con->prepare($sql_total_blotter) or die($con->error);
    $stmt_total_blotter->execute();
    $result_total_blotter = $stmt_total_blotter->get_result();
    $count_blotter = $result_total_blotter->num_rows;
    $total_blotter_record = $count_blotter;

    $sql_count_official =  "SELECT COUNT(official_id) AS total_official FROM official_status";
    $stmt_total_official = $con->prepare($sql_count_official) or die($con->error);
    $stmt_total_official->execute();
    $result_total_official = $stmt_total_official->get_result();
    $row_total_official = $result_total_official->fetch_assoc();

    $sql_official_position = "SELECT COUNT(*) AS dis,  position.color, position.position AS official_position, position.color, official_status.position FROM position
  INNER JOIN official_status ON position.position_id = official_status.position GROUP BY official_status.position,position.position";
    $stmt_official_position = $con->prepare($sql_official_position) or die($con->error);
    $stmt_official_position->execute();
    $result_official_position = $stmt_official_position->get_result();
    $count_result_official = $result_official_position->num_rows;
    if ($count_result_official > 0) {
      while ($row_official_position = $result_official_position->fetch_assoc()) {
        $official_postition[] = strtoupper($row_official_position['official_position']);
        $position_color[] = $row_official_position['color'];
        $total_per_official[] = $row_official_position['dis'];
      }
    } else {

      $official_postition[] = ['BLANK'];
      $position_color[] = ['red'];
      $total_per_official[] = ['1'];
    }
  } else {
    echo '<script>
          window.location.href = "../login.php";
        </script>';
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
  <title></title>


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
  <!-- Tempusdominus Bbootstrap 4 -->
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
      opacity: 0.8;
      /* adjust opacity here (0.1–0.9) */
      z-index: -1;
    }


    .content-wrapper {
      background: transparent !important;
    }

    .main-sidebar {
      background: rgba(0, 0, 0, 0.7) !important;
      /* optional: semi-transparent sidebar */
    }

    .card {
      background-color: rgba(255, 255, 255, 0.27) !important;
      /* light transparent cards */
      border-radius: 10px;
    }



    .blotter-title {
      font-weight: bold;
      font-size: 18px;
      color: #ffffffb0;
      letter-spacing: 1px;
      margin-bottom: 15px;
    }

    .blotter-chart {
      width: 100% !important;
      height: 300px !important;
    }
  </style>
</head>


<body>

  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">


      <!-- Preloader -->
      <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__wobble " src="..\assets\logo\butinglogo.png" alt="AdminLTELogo" height="80" width="70">
      </div>

      <!-- Navbar -->
      <nav class="main-header navbar navbar-expand-md" style="background-color: #CE8E15;">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <h5><a class="nav-link text-white" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></h5>
          </li>

        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">

          <!-- Messages Dropdown Menu -->
          <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
              <i class="far fa-user"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
              <a href="myProfile.php" class="dropdown-item">
                <!-- Message Start -->
                <div class="media">
                  <?php
                  if ($user_image != '' || $user_image != null || !empty($user_image)) {
                    echo '<img src="../assets/logo/butinglogo.png" class="img-size-50 mr-3 img-circle alt="User Image">';
                  } else {
                    echo '<img src="..\assets\logo\butinglogo.png" class="img-size-50 mr-3 img-circle alt="User Image">';
                  }
                  ?>

                  <div class="media-body">
                    <h3 class="dropdown-item-title py-3">
                      <?= ucfirst($first_name_user) . ' ' . ucfirst($last_name_user) ?>
                    </h3>
                  </div>
                </div>
                <!-- Message End -->
              </a>
              <div class="dropdown-divider"></div>
              <a href="../logout.php" class="dropdown-item dropdown-footer">LOGOUT</a>
            </div>
          </li>
        </ul>
      </nav>
      <!-- /.navbar -->

      <!-- Main Sidebar Container -->
      <aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand">
        <!-- Brand Logo -->

        <a href="#" class="brand-link text-center">
          <?php
          if ($image != '' || $image != null || !empty($image)) {
            echo '<img src="..\assets\logo\butinglogo.png" id="logo_image" class="img-circle elevation-5 img-bordered-sm" alt="logo" style="width: 70%;">';
          } else {
            echo ' <img src="..\assets\logo\butinglogo.png" id="logo_image" class="img-circle elevation-5 img-bordered-sm" alt="logo" style="width: 70%;">';
          }

          ?>
          <span class="brand-text font-weight-light"></span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">


          <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
              <img src="..\assets\logo\butinglogo.png" class="img-circle elevation-5 img-bordered-sm" alt="User Image">
            </div>
            <div class="info text-center">
              <a href="#" class="d-block text-bold"><?= strtoupper($user_type) ?></a>
            </div>
          </div>
          <!-- Sidebar Menu -->
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
              <li class="nav-item bg-indigo">
                <a href="dashboard.php" class="nav-link">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>
                    Dashboard
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-users-cog"></i>
                  <p>
                    Barangay Official
                    <i class="right fas fa-angle-left "></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  </a>
              </li>
              <li class="nav-item">
                <a href="allOfficial.php" class="nav-link">
                  <i class="fas fa-circle nav-icon text-yellow"></i>
                  <p>List of Official</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="officialEndTerm.php" class="nav-link">
                  <i class="fas fa-circle nav-icon text-yellow"></i>
                  <p>Official End Term</p>
                </a>
              </li>
            </ul>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link ">
                <i class="nav-icon fas fa-users"></i>
                <p>
                  Residence
                  <i class="right fas fa-angle-left "></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="newResidence.php" class="nav-link  ">
                    <i class="fas fa-circle nav-icon text-yellow"></i>
                    <p>New Residence</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="allResidence.php" class="nav-link ">
                    <i class="fas fa-circle nav-icon text-yellow"></i>
                    <p>All Residence</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="archiveResidence.php" class="nav-link  ">
                    <i class="fas fa-circle nav-icon text-yellow"></i>
                    <p>Archive Residence</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-item ">
              <a href="requestCertificate.php" class="nav-link ">
                <i class="nav-icon fas fa-certificate"></i>
                <p>
                  Certificate
                </p>
              </a>
            </li>
            <li class="nav-item ">
              <a href="#" class="nav-link ">
                <i class="nav-icon fas fa-user-shield"></i>
                <p>
                  Users
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="usersResident.php" class="nav-link ">
                    <i class="fas fa-circle nav-icon text-yellow"></i>
                    <p>Resident</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="userAdministrator.php" class="nav-link">
                    <i class="fas fa-circle nav-icon text-yellow"></i>
                    <p>Administrator</p>
                  </a>
                </li>

              </ul>
            </li>
            <li class="nav-item">
              <a href="position.php" class="nav-link">
                <i class="nav-icon fas fa-user-tie"></i>
                <p>
                  Position
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="blotterRecord.php" class="nav-link">
                <i class="nav-icon fas fa-clipboard"></i>
                <p>
                  Blotter Record
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="report.php" class="nav-link">
                <i class="nav-icon fas fa-bookmark"></i>
                <p>
                  Reports
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="systemLog.php" class="nav-link">
                <i class="nav-icon fas fa-history"></i>
                <p>
                  System Logs
                </p>
              </a>
            </li>


        </div>
        </p>
        </a>
        </li>
        </ul>
        </nav>
      </aside>

      <!-- Content Wrapper. Contains page content -->
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">

              </div><!-- /.col -->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">

                </ol>
              </div><!-- /.col -->
            </div><!-- /.row -->
          </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
          <div class="container-fluid">


            <div class="row">

              <div class="col-sm-4">
                <div class="row">
                  <div class="col-sm-12">
                    <!-- small box -->
                    <div class="small-box" style="background-color: #3F5D81;">
                      <div class="inner">
                        <h3 class="text-white"><?= number_format($count_total_residence ?? 0); ?></h3>

                        <p class="text-white"> POPULATION</p>
                      </div>
                      <div class="icon">
                        <i class="fas fa-users"></i>
                      </div>

                    </div>
                  </div>
                  <!-- ./col -->

                  <div class="col-sm-12">
                    <!-- small box -->
                    <div class="small-box" style="background-color: #CE8E15;">
                      <div class="inner">
                        <h3 class="text-white"><?= number_format($count_voters_yes ?? 0) ?><style style="font-size: 20px"></style>
                        </h3>

                        <p class="text-white"> VOTERS</p>
                      </div>
                      <div class="icon ">
                        <i class="fas fa-user-check"></i>
                      </div>
                    </div>
                  </div>
                  <!-- ./col -->

                  <div class="col-sm-12 ">
                    <!-- small box -->
                    <div class="small-box" style="background-color: #800000;">
                      <div class="inner">
                        <h3 class="text-white"><?= number_format($count_voters_no ?? 0); ?></h3>

                        <p class="text-white">NON VOTERS</p>
                      </div>
                      <div class="icon ">
                        <i class="fas fa-user-times"></i>
                      </div>

                    </div>
                  </div>
                  <!-- ./col -->

                  <div class="col-sm-12">
                    <!-- small box -->
                    <div class="small-box" style="background-color: #3F5D81;">
                      <div class="inner">
                        <h3 class="text-white"><?= number_format($count_senior ?? 0) ?></h3>

                        <p class="text-white"> CITIZEN</p>
                      </div>
                      <div class="icon">
                        <i class="fas fa-blind"></i>
                      </div>

                    </div>
                  </div>
                  <!-- ./col -->

                  <div class="col-sm-12">
                    <!-- small box -->
                    <div class="small-box" style="background-color: #CE8E15;">
                      <div class="inner">
                        <h3 class="text-white"><?= number_format($count_pwd_yes ?? 0) ?><sup style="font-size: 20px"></sup></h3>

                        <p class="text-white"> PERSONS WITH DISABILITIES</p>
                      </div>
                      <div class="icon">
                        <i class="fas fa-wheelchair"></i>
                      </div>

                    </div>
                  </div>
                  <!-- ./col -->
                  <div class="col-sm-12">
                    <!-- small box -->
                    <div class="small-box" style="background-color: #800000;">
                      <div class="inner">
                        <h3 class="text-white"><?= number_format($total_blotter_record ?? 0) ?><sup style="font-size: 20px"></sup></h3>

                        <p class="text-white"> BLOTTER</p>
                      </div>
                      <div class="icon">
                        <i class="fas fa-book"></i>
                      </div>


                    </div>
                  </div>
                  <!-- ./col -->
                  <div class="col-sm-12">
                    <!-- small box -->
                    <div class="small-box " style="background-color: #3F5D81;">
                      <div class="inner">
                        <h3 class="text-white"><?= number_format($count_single_parent_yes ?? 0) ?><sup style="font-size: 20px"></sup></h3>

                        <p class="text-white">SINGLE PARENT</p>
                      </div>
                      <div class="icon">
                        <i class="fas fa-baby"></i>
                      </div>

                    </div>
                  </div>
                  <!-- ./col -->

                </div>
              </div>
              <div class="col-sm-8">

                <div class="row">
                  <div class="col-sm-12">

                    <!-- USERS LIST -->
                    <div class="card card-outline card-indigo" id="official_body">
                      <div class="card-header">
                        <h1 class="card-title" style="font-weight:  700;"> <i class="fas fa-users-cog"></i> OFFICIAL MEMBERS <span class="badge badge-secondary text-lg"><?= $row_total_official['total_official'] ?? 0 ?></span></h1>

                        <div class="card-tools">

                          <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                          </button>
                          <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                      <!-- /.card-header -->
                      <div class="card-body p-0 text-white">
                        <div class="row">
                          <div class="col-sm-6 scrollOfficial" style="background-color: rgba(0, 0, 0, 0.7) ; border-radius: 8px; padding: 10px;">

                            <ul class="users-list clearfix ">


                              <?php

                              $sql_official = "SELECT position.color, position.position AS position_official, official_information.first_name, official_information.last_name, official_information.image_path, official_status.status,official_status.official_id FROM  official_status 
                          INNER JOIN official_information ON  official_status.official_id = official_information.official_id
                          INNER JOIN position ON  official_status.position = position.position_id ORDER BY position.position";
                              $stmt_official = $con->prepare($sql_official) or die($con->error);
                              $stmt_official->execute();
                              $result_official = $stmt_official->get_result();
                              while ($row_official = $result_official->fetch_assoc()) {

                                if ($row_official['image_path'] != '') {

                                  if ($row_official['status'] == 'ACTIVE') {
                                    $official_image = '  <img src="' . $row_official['image_path'] . '" class="w-50" style="border: 3px solid lime" alt="Official Image">';
                                  } else {
                                    $official_image = '  <img src="' . $row_official['image_path'] . '" class="w-50" style="border: 3px solid red" alt="Official Image">';
                                  }
                                } else {
                                  if ($row_official['status'] == 'ACTIVE') {
                                    $official_image = '  <img src="../assets/dist/img/image.png" class="w-50" style="border: 3px solid lime" alt="Official Image">';
                                  } else {
                                    $official_image = '  <img src="../assets/dist/img/image.png" class="w-50" style="border: 3px solid red" alt="Official Image">';
                                  }
                                }


                              ?>

                                <li id="<?= $row_official['official_id'] ?>" class="viewOfficial" style="cursor: pointer">
                                  <?= $official_image; ?>
                                  <p class="users-list-name m-0 text-white"><?= $row_official['first_name'] . ' ' . $row_official['last_name'] ?> </p>
                                  <span class="users-list-date text-white" style="font-weight: 900"><?= strtoupper($row_official['position_official']) ?></span>
                                </li>

                              <?php
                              }



                              ?>


                            </ul>
                            <!-- /.users-list -->

                          </div>



                          <div class="col-sm-6 scrollOfficial" style="background-color: rgba(0, 0, 0, 0.7) ; border-radius: 8px; padding: 10px;">

                          </div>
                        </div>

                      </div>
                      <!-- /.card-body -->

                    </div>
                    <!--/.card -->

                    <div class="row justify-content-center blotter-wrapper" style="background-color: #3F5D81;">
                      <div class="col-sm-10 blotter-card">
                        <div class="card-body text-center">
                          <p class="blotter-title text-white">BLOTTER YEARLY</p>

                          <canvas id="myChart" class="blotter-chart"></canvas>
                        </div>
                      </div>
                    </div>


                  </div>

                </div>
              </div>



            </div>

          </div>




      </div><!--/. container-fluid -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->



    <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left;">
      <strong>
        <center> © 2025 Barangay Buting</center>
      </strong>





    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="../assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="../assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../assets/dist/js/adminlte.js"></script>

    <script src="../assets/plugins/chart.js/Chart.min.js"></script>

    <div id="showOfficial"></div>



    <script>
      let myChart = document.getElementById('myChart').getContext('2d');

      let massPopChart = new Chart(myChart, {
        type: 'line',
        data: {
          labels: <?php echo json_encode($year) ?>,
          datasets: [{
            label: 'Record',
            fill: true,
            data: <?php echo json_encode($totalBlotter) ?>,
            pointBorderColor: "aqua",
            borderWidth: 4,

            borderColor: 'red',
            hoverBorderWith: 4,
            hoverBorderColor: '#fff',
            borderDash: [2, 2],
            backgroundColor: "rgba(255, 0, 0, 0.4)",


          }]
        },
        options: {
          responsive: true,

          title: {
            display: false,
            text: "Blotter",
            fontSize: 35,
            fontColor: '#fff',
          },

          legend: {
            display: false,
          },
          scales: {
            yAxes: [{
              ticks: {
                fontSize: 15,
                fontColor: '#fff',
                userCallback: function(label, index, labels) {
                  // when the floored value is the same as the value we have a whole number
                  if (Math.floor(label) === label) {
                    return label;
                  }
                },
              },
              gridLines: {
                color: "#000",
              },

            }],
            xAxes: [{
              ticks: {
                fontSize: 15,
                fontColor: '#fff',
              },
              gridLines: {
                color: "#000",
              }
            }]

          }

        }
      })
    </script>

    <script>
      new Chart("genderChart", {
        type: "doughnut",
        data: {
          labels: [
            'Male',
            'Female'
          ],
          datasets: [{
            backgroundColor: [
              "blue",
              "#00aba9",
            ],
            data: [<?= $genderMale ?>, <?= $genderFemale ?>]
          }]
        },
        options: {
          responsive: true,
          title: {
            display: false,
            text: "Gender",
            fontSize: 35,
            fontColor: '#fff',


          },
          legend: {
            display: true,
            fontColor: '#fff',
            labels: {
              fontSize: 15,
              fontColor: '#fff',
            }
          },

        }
      });
    </script>

    <script>
      new Chart("donutChart", {
        type: "pie",
        data: {
          labels: <?php echo json_encode($official_postition) ?>,
          datasets: [{
            data: <?php echo json_encode($total_per_official) ?>,
            backgroundColor: <?php echo json_encode($position_color) ?>,
          }]
        },
        options: {
          responsive: true,
          title: {
            display: false,

            fontSize: 35,
            fontColor: '#fff',


          },
          legend: {
            display: true,
            fontColor: '#fff',
            labels: {
              fontSize: 15,
              fontColor: '#fff',
            },

          },

        }
      });
    </script>
    <script>
      $(document).ready(function() {

        $(document).on('click', '.viewOfficial', function() {


          var official_id = $(this).attr('id');

          $("#showOfficial").html('');

          $.ajax({
            url: 'viewOfficialModal.php',
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
              official_id: official_id
            },
            success: function(data) {
              $("#showOfficial").html(data);
              $("#viewOfficialModal").modal('show');
            }
          }).fail(function() {
            Swal.fire({
              title: '<strong class="text-danger">Ooppss..</strong>',
              type: 'error',
              html: '<b>Something went wrong with ajax !<b>',
              width: '400px',
              confirmButtonColor: '#6610f2',
            })
          })


        })


      })
    </script>



  </body>

</html>