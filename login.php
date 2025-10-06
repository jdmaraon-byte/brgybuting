<?php 
include_once 'connection.php';
session_start();

try {
    if (isset($_SESSION['user_id']) && $_SESSION['user_type']) {
        $user_id = $_SESSION['user_id'];
        $sql     = "SELECT * FROM users WHERE id = '$user_id'";
        $query   = $con->query($sql) or die($con->error);
        $row     = $query->fetch_assoc();

        $account_type = $row['user_type'];
        if ($account_type == 'admin') {
            echo '<script>window.location.href="admin/dashboard.php";</script>';
        } elseif ($account_type == 'secretary') {
            echo '<script>window.location.href="secretary/dashboard.php";</script>';
        } else {
            echo '<script>window.location.href="resident/dashboard.php";</script>';
        }
    }

    $sql    = "SELECT * FROM `barangay_information`";
    $query  = $con->prepare($sql) or die($con->error);
    $query->execute();
    $result = $query->get_result();

    while ($row = $result->fetch_assoc()) {
        $barangay       = $row['barangay'];
        $zone           = $row['zone'];
        $district       = $row['district'];
        $image          = $row['image'];
        $image_path     = $row['image_path'];
        $id             = $row['id'];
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
<title>Barangay Portal - Login</title>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
<!-- Theme style -->
<link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="assets/plugins/sweetalert2/css/sweetalert2.min.css">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        background: url("assets/logo/butingbg.jpg") no-repeat center center fixed;
        background-size: cover;
        font-family: 'Poppins', sans-serif;
    }

    /* Navbar */
    .navbar {
        background-color: #CE8E15;
        padding: 12px 40px;
    }

    .navbar-brand img {
        width: 35px;
        height: 35px;
        margin-right: 10px;
    }

    .navbar-brand span {
        color: white;
        font-weight: bold;
        font-size: 18px;
        letter-spacing: 1px;
    }

    .nav-link {
        color: white !important;
        font-weight: 600;
    }

    .rightBar:hover {
        border-bottom: 3px solid white;
    }

    /* Login Section */
    .login-section {
        display: flex;
        justify-content: center;
        align-items: center;
        height: calc(100vh - 70px);
        padding: 20px;
    }

    .login-card {
        background-color: rgba(63, 93, 129, 0.8);
        border-radius: 15px;
        padding: 30px;
        color: white;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        text-align: center;
    }

    .login-card img {
        width: 120px;
        margin-bottom: 15px;
    }

    .form-control {
        border-radius: 25px;
        border: none;
        padding: 12px 15px;
        text-align: center;
    }

    .btn-mustard {
        background-color: #DAA520;
        color: white;
        font-weight: bold;
        border-radius: 25px;
        width: 100%;
        padding: 10px;
        transition: all 0.3s ease;
    }

    .btn-mustard:hover {
        background-color: #b8860b;
    }

    .text-right a {
        color: #fff;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .navbar {
            padding: 10px 20px;
        }

        .login-card {
            width: 90%;
        }
    }
</style>
</head>

<body class="hold-transition layout-top-nav">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md">
        <div class="container">
            <a href="index.php" class="navbar-brand d-flex align-items-center">
                <img src="assets/logo/butinglogo.png" alt="Barangay Logo">
                <span>BARANGAY BUTING</span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"><i class="fas fa-bars text-white"></i></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a href="index.php" class="nav-link rightBar"><i class="fas fa-home"></i> HOME</a></li>
                    <li class="nav-item"><a href="register.php" class="nav-link rightBar"><i class="fas fa-user-plus"></i> REGISTER</a></li>
                    <li class="nav-item"><a href="login.php" class="nav-link rightBar" style="border-bottom:3px solid white;"><i class="fas fa-user-alt"></i> LOGIN</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="login-section">
        <div class="login-card">
            <img src="assets/logo/butinglogo.png" alt="Logo">
           

            <form id="loginForm" action="loginProcess.php" method="POST">
                <div class="form-group">
                    <input type="text" id="username" name="username" class="form-control" placeholder="Username or Resident Number" required>
                </div>

                <div class="form-group" id="show_hide_password">
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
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

</div>

<!-- Scripts -->
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.js"></script>
<script src="assets/plugins/sweetalert2/js/sweetalert2.all.min.js"></script>

<script>
$(document).ready(function() {
    $("#loginForm").submit(function(e) {
        e.preventDefault();
        var username = $("#username").val();
        var password = $("#password").val();

        if (username === '' || password === '') {
            Swal.fire({
                title: '<strong class="text-danger">WARNING</strong>',
                icon: 'warning',
                html: '<b>Username and Password are required</b>',
                width: '400px'
            });
        } else {
            $.ajax({
                url: 'loginForm.php',
                type: 'POST',
                data: $(this).serialize(),
                success: function(data) {
                    if (data === 'errorUsername' || data === 'errorPassword') {
                        Swal.fire({
                            title: '<strong class="text-danger">ERROR</strong>',
                            icon: 'error',
                            html: '<b>Incorrect Username or Password</b>',
                            width: '400px'
                        });
                    } else {
                        Swal.fire({
                            title: '<strong class="text-success">SUCCESS</strong>',
                            icon: 'success',
                            html: '<b>Login Successful</b>',
                            width: '400px',
                            showConfirmButton: false,
                            timer: 2000
                        }).then(() => {
                            if (data === 'admin') window.location.href = 'admin/dashboard.php';
                            else if (data === 'secretary') window.location.href = 'secretary/dashboard.php';
                            else if (data === 'resident') window.location.href = 'resident/dashboard.php';
                        });
                    }
                }
            });
        }
    });

    // Toggle password visibility
    $("#show_hide_password a").on('click', function(event) {
        event.preventDefault();
        const input = $('#show_hide_password input');
        const icon = $('#show_hide_password i');
        if (input.attr("type") === "text") {
            input.attr('type', 'password');
            icon.addClass("fa-eye-slash").removeClass("fa-eye");
        } else {
            input.attr('type', 'text');
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });
});
</script>
</body>
</html>
