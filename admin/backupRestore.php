<?php
include_once '../connection.php';
session_start();

try {
    if (
        isset($_SESSION['user_id']) &&
        isset($_SESSION['user_type']) &&
        $_SESSION['user_type'] === 'admin'
    ) {
        $user_id = $_SESSION['user_id'];

        // Get the current user
        $sql_user = "SELECT * FROM `users` WHERE `id` = ? ";
        $stmt_user = $con->prepare($sql_user) or die($con->error);
        $stmt_user->bind_param('s', $user_id);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();
        $row_user = $result_user->fetch_assoc();

        $first_name_user = $row_user['first_name'];
        $last_name_user  = $row_user['last_name'];
        $user_type       = $row_user['user_type'];
        $user_image      = $row_user['image'];

        // Get barangay information
        $sql = "SELECT * FROM `barangay_information`";
        $query = $con->prepare($sql) or die($con->error);
        $query->execute();
        $result = $query->get_result();

        while ($row = $result->fetch_assoc()) {
            $barangay   = $row['barangay'];
            $zone       = $row['zone'];
            $district   = $row['district'];
            $image      = $row['image'];
            $image_path = $row['image_path'];
            $id         = $row['id'];
        }

        $yes = 'YES';
        $no  = 'NO';
    } else {
        echo '<script>window.location.href = "../login.php";</script>';
        exit;
    }
} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Backup & Restore | Barangay Buting</title>

    <!-- Stylesheets (libraries) -->
    <link rel="stylesheet" href="../assets/plugins/fontawesome-free/css/all.min.css" />
    <link rel="stylesheet" href="../assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css" />
    <link rel="stylesheet" href="../assets/dist/css/adminlte.min.css" />
    <link rel="stylesheet" href="../assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="../assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="../assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />
    <link rel="stylesheet" href="../assets/plugins/sweetalert2/css/sweetalert2.min.css" />
    <link rel="stylesheet" href="../assets/plugins/jquery-ui/jquery-ui.min.css" />
    <link rel="stylesheet" href="../assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2/css/select2.min.css" />
    <link rel="stylesheet" href="../assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css" />

    <style>
        /* -------------------------
           Layout & Theme (kept design/colors)
           ------------------------- */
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
            color: #ffffff;
            min-height: 100vh;
            margin-left: 250px;
            /* keeps content aligned next to sidebar */
            transition: margin-left 0.3s ease;
        }

        .main-sidebar {
            background: rgba(0, 0, 0, 0.7) !important;
        }

        .bg-custom {
            background-color: #CE8E15;
            color: white;
        }

        .dataTables_processing {
            position: absolute;
            top: 0;
            left: 50%;
            width: 250px;
            margin-left: -125px;
            border: 1px solid #ddd;
            text-align: center;
            color: #999;
            font-size: 11px;
            padding: 2px 0;
            display: none;
        }

        /* Footer */
        .main-footer-custom {
            background-color: #3F5D81;
            color: white;
            text-align: right;
            padding: 15px;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 1000;
        }

        /* Small responsive tweaks */
        @media (max-width: 767px) {
            .content-wrapper {
                margin-left: 0;
            }

            .main-footer-custom {
                text-align: center;
                font-size: 13px;
            }
        }
    </style>
</head>

<body class="hold-transition dark-mode sidebar-mini layout-footer-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__wobble" src="../assets/dist/img/loader.gif" alt="AdminLTELogo" height="70" width="70" />
        </div>

        <!-- If restore form was submitted, handle restore -->
        <div class="container" id="showResult">
            <?php
            if (isset($_POST['restore'])) {
                // Uploaded restore filename (sent from input name="fileRestore")
                $test = $_POST['fileRestore'];


                define("BACKUP_DIR", '../backup'); // folder with backups
                define("BACKUP_FILE", $test); // selected file to restore
                define("CHARSET", 'utf8');
                define("DISABLE_FOREIGN_KEY_CHECKS", true);

                /**
                 * Restore_Database class
                 */
                class Restore_Database
                {
                    var $host;
                    var $username;
                    var $passwd;
                    var $dbName;
                    var $charset;
                    var $conn;
                    var $disableForeignKeyChecks;
                    var $backupDir;
                    var $backupFile;

                    public function __construct($host, $username, $passwd, $dbName, $charset = 'utf8')
                    {
                        $this->host = $host;
                        $this->username = $username;
                        $this->passwd = $passwd;
                        $this->dbName = $dbName;
                        $this->charset = $charset;
                        $this->disableForeignKeyChecks = defined('DISABLE_FOREIGN_KEY_CHECKS') ? DISABLE_FOREIGN_KEY_CHECKS : true;
                        $this->conn = $this->initializeDatabase();
                        $this->backupDir = defined('BACKUP_DIR') ? BACKUP_DIR : '.';
                        $this->backupFile = defined('BACKUP_FILE') ? BACKUP_FILE : null;
                    }

                    /**
                     * Ensure foreign key checks are re-enabled on destruction
                     */
                    public function __destruct()
                    {
                        if ($this->disableForeignKeyChecks === true && $this->conn) {
                            mysqli_query($this->conn, 'SET foreign_key_checks = 1');
                        }
                    }

                    protected function initializeDatabase()
                    {
                        try {
                            $conn = mysqli_connect($this->host, $this->username, $this->passwd, $this->dbName);
                            if (mysqli_connect_errno()) {
                                throw new Exception('ERROR connecting database: ' . mysqli_connect_error());
                            }

                            if (!mysqli_set_charset($conn, $this->charset)) {
                                mysqli_query($conn, 'SET NAMES ' . $this->charset);
                            }

                            if ($this->disableForeignKeyChecks === true) {
                                mysqli_query($conn, 'SET foreign_key_checks = 0');
                            }
                        } catch (Exception $e) {
                            print_r($e->getMessage());
                            die();
                        }

                        return $conn;
                    }

                    /**
                     * Restore DB from file line-by-line
                     */
                    public function restoreDb()
                    {
                        try {
                            $sql = '';
                            $multiLineComment = false;
                            $backupDir = $this->backupDir;
                            $backupFile = $this->backupFile;

                            // Gunzip if necessary
                            $backupFileIsGzipped = substr($backupFile, -3) === '.gz';
                            if ($backupFileIsGzipped) {
                                if (!$backupFile = $this->gunzipBackupFile()) {
                                    throw new Exception("ERROR: couldn't gunzip backup file " . $backupDir . '/' . $backupFile);
                                }
                            }


                            $handle = fopen($backupDir . '/' . $backupFile, "r");
                            if ($handle) {
                                while (($line = fgets($handle)) !== false) {
                                    $line = ltrim(rtrim($line));
                                    if (strlen($line) > 1) {
                                        $lineIsComment = false;
                                        if (preg_match('/^\/\*/', $line)) {
                                            $multiLineComment = true;
                                            $lineIsComment = true;
                                        }
                                        if ($multiLineComment || preg_match('/^\/\//', $line)) {
                                            $lineIsComment = true;
                                        }
                                        if (!$lineIsComment) {
                                            $sql .= $line;
                                            if (preg_match('/;$/', $line)) {
                                                // execute query
                                                if (mysqli_query($this->conn, $sql)) {
                                                    if (preg_match('/^CREATE TABLE `([^`]+)`/i', $sql, $tableName)) {
                                                        $this->obfPrint("Table successfully created: `" . $tableName[1] . "`");
                                                    }
                                                    $sql = '';
                                                } else {
                                                    throw new Exception("ERROR: SQL execution error: " . mysqli_error($this->conn));
                                                }
                                            }
                                        } elseif (preg_match('/\*\/$/', $line)) {
                                            $multiLineComment = false;
                                        }
                                    }
                                }
                                fclose($handle);
                            } else {
                                throw new Exception("ERROR: couldn't open backup file " . $backupDir . '/' . $backupFile);
                            }
                        } catch (Exception $e) {
                            print_r($e->getMessage());
                            return false;
                        }

                        if ($backupFileIsGzipped) {
                            unlink($backupDir . '/' . $backupFile);
                        }

                        return true;
                    }

                    /**
                     * Gunzip backup file to a new filename
                     */
                    protected function gunzipBackupFile()
                    {
                        $bufferSize = 4096;
                        $source = $this->backupDir . '/' . $this->backupFile;
                        $dest = $this->backupDir . '/' . date("Ymd_His") . '_' . substr($this->backupFile, 0, -3);

                        $this->obfPrint('Gunzipping backup file ' . $source . '... ', 1, 1);

                        if (file_exists($dest) && !unlink($dest)) {
                            return false;
                        }

                        if (!$srcFile = gzopen($source, 'rb')) {
                            return false;
                        }
                        if (!$dstFile = fopen($dest, 'wb')) {
                            gzclose($srcFile);
                            return false;
                        }

                        while (!gzeof($srcFile)) {
                            if (!fwrite($dstFile, gzread($srcFile, $bufferSize))) {
                                fclose($dstFile);
                                gzclose($srcFile);
                                return false;
                            }
                        }

                        fclose($dstFile);
                        gzclose($srcFile);

                        return str_replace($this->backupDir . '/', '', $dest);
                    }

                    /**
                     * Print messages and flush output buffer
                     */
                    public function obfPrint($msg = '', $lineBreaksBefore = 0, $lineBreaksAfter = 1)
                    {
                        if (!$msg) {
                            return false;
                        }

                        $msg = date("Y-m-d H:i:s") . ' - ' . $msg;
                        $output = '';

                        $lineBreak = (php_sapi_name() != "cli") ? "<br />" : "\n";

                        for ($i = 0; $i < $lineBreaksBefore; $i++) {
                            $output .= $lineBreak;
                        }

                        $output .= $msg;

                        for ($i = 0; $i < $lineBreaksAfter; $i++) {
                            $output .= $lineBreak;
                        }

                        if (php_sapi_name() == "cli") {
                            $output .= "\n";
                        }

                        echo $output;

                        if (php_sapi_name() != "cli") {
                            ob_flush();
                        }
                        flush();
                    }
                } // end class Restore_Database

                // Instantiate and run restore
                error_reporting(E_ALL);

                if (php_sapi_name() != "cli") {
                    echo '<div style="font-family: monospace;">';
                }

                $restoreDatabase = new Restore_Database(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
                $result = $restoreDatabase->restoreDb() ? 'OK' : 'KO';
                $restoreDatabase->obfPrint("Restoration result: " . $result, 1);

                if (php_sapi_name() != "cli") {
                    echo '</div>';
                }
            } // end if restore
            ?>
        </div>

        <!-- NAVBAR -->
        <nav class="main-header navbar navbar-expand-md" style="background-color: #CE8E15;">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <h5>
                        <a class="nav-link text-white" data-widget="pushmenu" href="#" role="button">
                            <i class="fas fa-bars"></i>
                        </a>
                    </h5>
                </li>
            </ul>

            <!-- Right navbar -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <a href="myProfile.php" class="dropdown-item">
                            <div class="media">
                                <?php
                                // User image (fallback to butinglogo)
                                $user_img_src = (!empty($user_image)) ? "../assets/logo/butinglogo.png" : "../assets/logo/butinglogo.png";
                                echo '<img src="' . $user_img_src . '" class="img-size-50 mr-3 img-circle" alt="User Image">';
                                ?>
                                <div class="media-body">
                                    <h3 class="dropdown-item-title py-3">
                                        <?= ucfirst($first_name_user) . ' ' . ucfirst($last_name_user) ?>
                                    </h3>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="../logout.php" class="dropdown-item dropdown-footer">LOGOUT</a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- MAIN SIDEBAR -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand">
            <a href="#" class="brand-link text-center">
                <?php
                // Barangay logo (if exists)
                $logo_src = (!empty($image)) ? "../assets/logo/butinglogo.png" : "../assets/logo/butinglogo.png";
                echo '<img src="' . $logo_src . '" id="logo_image" class="img-circle elevation-5 img-bordered-sm" alt="logo" style="width: 70%;">';
                ?>
                <span class="brand-text font-weight-light"></span>
            </a>

            <div class="sidebar">
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="../assets/logo/butinglogo.png" class="img-circle elevation-5 img-bordered-sm" alt="User Image">
                    </div>
                    <div class="info text-center">
                        <a href="#" class="d-block text-bold"><?= strtoupper($user_type) ?></a>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="announcement.php" class="nav-link">
                                <i class="nav-icon fas fa-bullhorn"></i>
                                <p>Announcement</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>
                                    Barangay Official
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="newOfficial.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>New Official</p>
                                    </a></li>
                                <li class="nav-item"><a href="allOfficial.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>List of Official</p>
                                    </a></li>
                                <li class="nav-item"><a href="officialEndTerm.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>Official End Term</p>
                                    </a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Residence
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="newResidence.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>New Residence</p>
                                    </a></li>
                                <li class="nav-item"><a href="allResidence.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>All Residence</p>
                                    </a></li>
                                <li class="nav-item"><a href="archiveResidence.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>Archive Residence</p>
                                    </a></li>
                            </ul>
                        </li>

                        <li class="nav-item"><a href="requestCertificate.php" class="nav-link"><i class="nav-icon fas fa-certificate"></i>
                                <p>Certificate</p>
                            </a></li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>
                                    Users
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="usersResident.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>Resident</p>
                                    </a></li>
                                <li class="nav-item"><a href="userAdministrator.php" class="nav-link"><i class="fas fa-circle nav-icon text-yellow"></i>
                                        <p>Administrator</p>
                                    </a></li>
                            </ul>
                        </li>

                        <li class="nav-item"><a href="position.php" class="nav-link"><i class="nav-icon fas fa-user-tie"></i>
                                <p>Position</p>
                            </a></li>
                        <li class="nav-item"><a href="blotterRecord.php" class="nav-link"><i class="nav-icon fas fa-clipboard"></i>
                                <p>Blotter Record</p>
                            </a></li>
                        <li class="nav-item"><a href="report.php" class="nav-link"><i class="nav-icon fas fa-bookmark"></i>
                                <p>Reports</p>
                            </a></li>
                        <li class="nav-item"><a href="settings.php" class="nav-link"><i class="nav-icon fas fa-cog"></i>
                                <p>Settings</p>
                            </a></li>
                        <li class="nav-item"><a href="systemLog.php" class="nav-link"><i class="nav-icon fas fa-history"></i>
                                <p>System Logs</p>
                            </a></li>
                        <li class="nav-item">
                            <a href="backupRestore.php" class="nav-link bg-indigo">
                                <i class="nav-icon fas fa-database"></i>
                                <p>Backup/Restore</p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- CONTENT WRAPPER -->
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <!-- breadcrumbs or page header can go here -->
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row mt-5">
                        <!-- Upload Backup -->
                        <div class="col-sm-6">
                            <div class="card bg-indigo">
                                <div class="card-header">
                                    <h5 class="card-title"> <b> Upload Backup </b> </h5>
                                </div>
                                <div class="card-body" style="background-color: rgba(63,93,129,1);">
                                    <button type="button" class="btn btn-blue text-white elevation-5 px-3 mb-3" id="generateBackup">
                                        <i class="fas fa-file-export"></i> Generate Backup
                                    </button>

                                    <form action="backupRestore.php" method="post">
                                        <div id="uploadFile" class="p-5 text-center container elevation-5"
                                            style="border: 2px dashed gray; border-style: dashed; cursor: pointer;">
                                            Click Here to Upload <i class="fas fa-upload"></i><br />
                                            No <strong>File Size</strong> Limit
                                            <br />
                                            <span id="showValue"></span>
                                        </div>

                                        <input type="file" class="d-none" id="backup_file" name="fileRestore" />
                                        <button type="submit" name="restore" id="restore"
                                            class="btn bg-custom btn-flat elevation-5 px-3 mt-3">
                                            <i class="fas fa-recycle"></i> Restore
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Backup Files -->
                        <div class="col-sm-6">
                            <div class="card bg-indigo">
                                <div class="card-header">
                                    <h5 class="card-title"> <b> Backup File </b></h5>
                                </div>
                                <div class="card-body" style="background-color: rgba(63,93,129,1);">
                                    <table class="table" id="backupTable">
                                        <thead>
                                            <tr>
                                                <th>File Name</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- /.container-fluid -->
            </section>
        </div> <!-- /.content-wrapper -->

        <!-- FOOTER -->
        <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left;">
            <strong>
                <center> © 2025 Barangay Buting</center>
            </strong>



            <div class="float-right d-none d-sm-inline-block">
            </div>
        </footer>
    </div>
    <!-- SCRIPTS (libraries) -->
    <script src="../assets/plugins/jquery/jquery.min.js"></script>
    <script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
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
    <script src="../assets/plugins/jquery-validation/jquery.validate.min.js"></script>
    <script src="../assets/plugins/jquery-validation/additional-methods.min.js"></script>

    <script>
        $(document).ready(function() {
            // Show selected filename
            $("#backup_file").change(function() {
                var backupExt = $(this).val().split('.').pop().toLowerCase();
                var filename = $(this).val().split('\\').pop().split('/').pop();
                $("#showValue").text(filename);

                if (backupExt !== '' && jQuery.inArray(backupExt, ['sql']) === -1) {
                    Swal.fire({
                        title: '<strong class="text-danger">ERROR</strong>',
                        icon: 'error',
                        html: '<b>Invalid File</b>',
                        width: 400,
                        showConfirmButton: true,
                        allowOutsideClick: false,
                    });
                    $("#backup_file").val('');
                    $("#showValue").text('');
                    return false;
                }
            });

            // Click container to open file dialog
            $("#uploadFile").on('click', function() {
                $("#backup_file").click();
            });

            // Generate backup via AJAX
            $(document).on('click', '#generateBackup', function() {
                $.ajax({
                    url: 'backup.php',
                    type: 'POST',
                    success: function() {
                        Swal.fire({
                            title: '<strong class="text-success">SUCCESS</strong>',
                            icon: 'success',
                            html: '<b>Generate Backup Successfully</b>',
                            width: 400,
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            timer: 2000,
                        }).then(() => {
                            $("#backupTable").DataTable().ajax.reload();
                        });
                    },
                    error: function() {
                        Swal.fire({
                            title: '<strong class="text-danger">ERROR</strong>',
                            icon: 'error',
                            html: '<b>Could not generate backup</b>',
                        });
                    }
                });
            });

            // Initialize backup table
            var backupTable = $("#backupTable").DataTable({
                processing: false,
                serverSide: true,
                searching: false,
                info: false,
                paginate: false,
                ordering: false,
                autoWidth: false,
                scrollY: '200',
                ajax: {
                    url: 'backupTable.php',
                    type: 'POST',
                },
                drawCallback: function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();
                }
            });

            // Delete file
            $(document).on('click', '.deleteFile', function() {
                var file_id = $(this).attr('id');
                Swal.fire({
                    title: '<strong class="text-danger">ARE YOU SURE?</strong>',
                    html: "You want delete this File?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    allowOutsideClick: false,
                    confirmButtonText: 'Yes, Delete it!',
                    width: 400,
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: 'deleteFile.php',
                            type: 'POST',
                            data: {
                                file_id: file_id
                            },
                            cache: false,
                            success: function() {
                                Swal.fire({
                                    title: '<strong class="text-success">Success</strong>',
                                    icon: 'success',
                                    html: '<b>Delete File has Successfully</b>',
                                    width: 400,
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    timer: 2000
                                }).then(() => {
                                    $("#backupTable").DataTable().ajax.reload();
                                });
                            },
                            error: function() {
                                Swal.fire({
                                    title: '<strong class="text-danger">Ooppss..</strong>',
                                    icon: 'error',
                                    html: '<b>Something went wrong with ajax !</b>',
                                    width: 400,
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>