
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
        $sql_user = "SELECT * FROM `users` WHERE `id` = ? ";
        ($stmt_user = $con->prepare($sql_user)) or die($con->error);
        $stmt_user->bind_param("s", $user_id);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();
        $row_user = $result_user->fetch_assoc();
        $first_name_user = $row_user["first_name"];
        $last_name_user = $row_user["last_name"];
        $user_type = $row_user["user_type"];
        $user_image = $row_user["image"];

        $sql_resident = "SELECT * FROM residence_information WHERE residence_id = '$user_id'";
        ($query_resident = $con->query($sql_resident)) or die($con->error);
        $row_resident = $query_resident->fetch_assoc();

        $sql = "SELECT * FROM `barangay_information`";
        ($query = $con->prepare($sql)) or die($con->error);
        $query->execute();
        $result = $query->get_result();
        while ($row = $result->fetch_assoc()) {
            $barangay = $row["barangay"];
            $zone = $row["zone"];
            $district = $row["district"];
            $image = $row["image"];
            $image_path = $row["image_path"];
            $id = $row["id"];
            $postal_address = $row["postal_address"];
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
            background: url("assets\logo\butingbg.jpg") no-repeat center center fixed;
            background-size: cover;
        }

    .rightBar:hover{
      border-bottom: 3px solid white;
    }
    


    
    #barangay_logo{
      height: 150px;
      width:auto;
      max-width:500px;
    }

    .logo{
      height: 150px;
      width:auto;
      max-width:500px;
    }
    
    .content-wrapper {
    background-image: url("../assets/logo/butingbg.jpg"); /* ✅ use forward slashes */
    background-repeat: no-repeat;
    background-size: cover; /* ✅ only one background-size */
    background-position: center;
    width: 100%;
    min-height: 100vh; /* ✅ ensures full-screen height */
    animation-name: example;
    animation-duration: 5s;
    }

@keyframes example {
  from {opacity: 0;}
  to {opacity: 1.5;}
}





  .card	li {
		list-style: none;
		position: relative;
		display: inline-block;
		width: 100px;
		height: 100px;
   
	}

	@-moz-keyframes rotate {
		0% {transform: rotate(0deg);}
		100% {transform: rotate(-360deg);}
	}

	@-webkit-keyframes rotate {
		0% {transform: rotate(0deg);}
		100% {transform: rotate(-360deg);}
	}

	@-o-keyframes rotate {
		0% {transform: rotate(0deg);}
		100% {transform: rotate(-360deg);}
	}

	@keyframes rotate {
		0% {transform: rotate(0deg);}
		100% {transform: rotate(-360deg);}
	}

	.round {
		display: block;
		position: absolute;
		left: 0;
		top: 0;
  
		width: 100%;
		height: 100%;
		padding-top: 30px;		
		text-decoration: none;		
		text-align: center;
		font-size: 25px;		
		text-shadow: 0 1px 0 rgba(255, 255, 255, 0.94);
		letter-spacing: -.065em;
		font-family: "Hammersmith One", sans-serif;		
		-webkit-transition: all .25s ease-in-out;
		-o-transition: all .25s ease-in-out;
		-moz-transition: all .25s ease-in-out;
		transition: all .25s ease-in-out;
		box-shadow: 2px 2px 7px rgba(0,0,0,.2);

		z-index: 1;
		border-width: 4px;
		border-style: solid;
	}

	.round:hover {
		width: 130%;
		height: 130%;
		left: -15%;
		top: -15%;
		font-size: 33px;
		padding-top: 38px;
		-webkit-box-shadow: 5px 5px 10px rgba(0,0,0,.3);
		-o-box-shadow: 5px 5px 10px rgba(0,0,0,.3);
		-moz-box-shadow: 5px 5px 10px rgba(0,0,0,.3);
		box-shadow: 5px 5px 10px rgba(0,0,0,.3);
		z-index: 2;

		-webkit-transform: rotate(-360deg);
		-moz-transform: rotate(-360deg);
		-o-transform: rotate(-360deg);
		transform: rotate(-360deg);
	}

	a.red {
		background-color: transparent;
		color: white;
		border: 2px solid red;
    
	}

	a.red:hover {
		color: rgba(239,57,50,1);
    
	}

	a.green {
    background-color: #4576b3de;
		color: white;
		border: 2px solid blue;
	}

	a.red {
    background-color: #b81212be;
		color: white;
		border: 2px solid red;
	}

	a.yellow {
    background-color: #ce8d15b6  ;
		color: white;
		border: 2px solid yellow;
	}

	a.yellow:hover {
    color: rgba(105, 61, 60, 0.42);
	}

	.round span.round {
		display: block;
		opacity: 0;
		-webkit-transition: all .5s ease-in-out;
		-moz-transition: all .5s ease-in-out;
		-o-transition: all .5s ease-in-out;
		transition: all .5s ease-in-out;
		font-size: 1px;
		border: none;
		padding: 40% 20% 0 20%;
		color: #CE8E15 ;
    
	}

	.round span:hover {
		opacity: .85;
		font-size: 16px;
		-webkit-text-shadow: 0 1px 1px rgba(0,0,0,.5);
		-moz-text-shadow: 0 1px 1px rgba(0,0,0,.5);
		-o-text-shadow: 0 1px 1px rgba(0,0,0,.5);
		text-shadow: 0 1px 1px rgba(0,0,0,.5);	
	}

	.green span {
		background: #CE8E15	
    font-weight: 900;
	}

	.red span {
    background: #CE8E15	
    font-weight: 900;
	}

	.yellow span {
		background: #CE8E15			
    font-weight: 900;

	}
  </style>
</head>
<body class="hold-transition layout-top-nav">

<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand-md " style="background-color: #CE8E15">
    <div class="container">
      <a href="#" class="navbar-brand">
        <img src="assets\logo\butingbg.jpg" alt="logo" class="brand-image img-circle " >
        <span class="brand-text text-white font-weight-bold">BARANGAY BUTING</span>

      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <!-- Left navbar links -->


       
      </div>

      

      <!-- Right navbar links -->
      <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto " >
          <li class="nav-item">
            <a href="#" class="nav-link text-white rightBar" style="  border-bottom: 3px solid white;"><i class="fas fa-home"></i> DASHBOARD</a>
          </li>
          <li class="nav-item">
            <a href="profile.php" class="nav-link text-white rightBar" style="text-transform:uppercase;"><i class="fas fa-user-alt"></i> <?= $last_name_user ?>-<?= $user_id ?></a>
          </li>
          <li class="nav-item">
            <a href="../logout.php" class="nav-link text-white rightBar" style="text-transform:uppercase;"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </li>
      </ul>
    </div>
  </nav>
  <!-- /.navbar -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" >
    <!-- Content Header (Page header) -->
 
    
  
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content  " >
      <div class="container-fluid pt-5">
      <div class="card "  style=" background-color: #3f5d81a2;">
      
      <div class="card-body text-center text-white">
     <img src="assets\logo\butinglogo.png" alt="logo" class="brand-image img-circle">
                        <h1 class="card-text" >WELCOME, <span style="font-weight: 1000; text-transform: uppercase;"><?= $first_name_user ?></span></h1>
       
        
      
          <br>
          <br>
        
          <ul>
              <li class="mx-5"><a href="myInfo.php" class="round green"><i class="fas fa-user" style="font-size: 50px;"></i><span class="round"><br> MY INFO</span></a></li>
              <li class="mx-5"><a href="certificate.php" class="round red"><i class="fas fa-certificate" style="font-size: 50px;"></i><span class="round"><br> CERTIFICATE </span></a></li>
              <li class="mx-5"><a href="myRecord.php" class="round yellow"><i class="fas fa-book-open" style="font-size: 50px;"></i> <span class="round"><br> BLOTTER</span></a></li>
            </ul> 

      </div>
    </div>

      </div>
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

 


</div>
<!-- ./wrapper -->


<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="../assets/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="../assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="../assets/dist/js/adminlte.js"></script>
<script src="../assets/plugins/popper/umd/popper.min.js"></script>
<script src="../assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../assets/plugins/jszip/jszip.min.js"></script>
<script src="../assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="../assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="../assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="../assets/plugins/sweetalert2/js/sweetalert2.all.min.js"></script>
<script src="../assets/plugins/select2/js/select2.full.min.js"></script>
<script src="../assets/plugins/moment/moment.min.js"></script>
<script src="../assets/plugins/chart.js/Chart.min.js"></script>


</body>
</html>
