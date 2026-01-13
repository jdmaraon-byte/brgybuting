<?php
include_once '../connection.php';
session_start();

try {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
        echo "<script>window.location.href='../login.php'</script>";
        exit;
    }

    // Fetch logged in user info
    $user_id = $_SESSION['user_id'];
    $stmt = $con->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    // Fetch barangay info (if needed)
    $info = $con->query("SELECT * FROM barangay_information")->fetch_assoc();

    // Fetch announcements (single query; use correct column name)
    $announcements = $con->query("SELECT * FROM announcements ORDER BY created_at DESC");
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Announcements</title>

    <link rel="stylesheet" href="../assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="../assets/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../assets/plugins/sweetalert2/css/sweetalert2.min.css">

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
        }

        .card {
            background-color: rgba(63, 93, 129, 1) !important;
            border-radius: 10px;
        }

        /* Table text contrast (AdminLTE table text-white was used earlier) */
        .table thead th {
            color: #fff;
        }

        .table tbody td {
            color: #fff;
        }

        /* Small responsive tweaks */
        @media (max-width: 575.98px) {
            .card-header .btn {
                margin-top: 10px;
                width: 100%;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- NAVBAR -->
        <nav class="main-header navbar navbar-expand-md" style="background-color: #CE8E15;">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-white" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown"><i class="far fa-user"></i></a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="myProfile.php" class="dropdown-item"><?= htmlspecialchars($user['first_name'] . " " . $user['last_name']) ?></a>
                        <div class="dropdown-divider"></div>
                        <a href="../logout.php" class="dropdown-item dropdown-footer">LOGOUT</a>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- SIDEBAR -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="#" class="brand-link text-center">
                <img src="../assets/logo/butinglogo.png" class="img-circle elevation-5" style="width:70%;">
            </a>

            <div class="sidebar">
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="../assets/logo/butinglogo.png" class="img-circle elevation-5" alt="avatar">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block text-bold"><?= htmlspecialchars(strtoupper($user['user_type'])) ?></a>
                    </div>
                </div>

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column">
                        <nav class="mt-2">
                            <ul class="nav nav-pills nav-sidebar flex-column">
                                <li class="nav-item">
                                    <a href="dashboard.php" class="nav-link">
                                        <i class="nav-icon fas fa-tachometer-alt"></i>
                                        <p>Dashboard</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="announcement.php" class="nav-link active bg-indigo">
                                        <i class="nav-icon fas fa-bullhorn"></i>
                                        <p>Announcement</p>
                                    </a>
                                </li>
                                <li class="nav-item menu-open ">
                                    <a href="#" class="nav-link ">
                                        <i class="nav-icon fas fa-users-cog"></i>
                                        <p> Barangay Official
                                            <i class="right fas fa-angle-left "></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item">
                                            <a href="newOfficial.php" class="nav-link ">
                                                <i class="fas fa-circle nav-icon text-yellow"></i>
                                                <p>New Official</p>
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
                                <li class="nav-item menu-open">
                                    <a href="#" class="nav-link bg-none ">
                                        <i class="nav-icon fas fa-users"></i>
                                        <p>
                                            Residence
                                            <i class="right fas fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item">
                                            <a href="newResidence.php" class="nav-link ">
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
                                            <a href="archiveResidence.php" class="nav-link">
                                                <i class="fas fa-circle nav-icon text-yellow"></i>
                                                <p>Archive Residence</p>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="nav-item ">
                                    <a href="requestCertificate.php" class="nav-link">
                                        <i class="nav-icon fas fa-certificate"></i>
                                        <p>
                                            Certificate
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item ">
                                    <a href="#" class="nav-link">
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
                                    <a href="settings.php" class="nav-link">
                                        <i class="nav-icon fas fa-cog"></i>
                                        <p>
                                            Settings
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
                                <li class="nav-item">
                                    <a href="backupRestore.php" class="nav-link">
                                        <i class="nav-icon fas fa-database"></i>
                                        <p>
                                            Backup/Restore
                                        </p>
                                    </a>
                                </li>
                            </ul>
                        </nav>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid py-3">

                    <div class="card card-outline card-indigo">
                        <div class="card-header d-flex align-items-center text-white">
                            <h3 class="card-title mb-0"> <b> ANNOUNCEMENTS </b></h3>
                            <div class="ml-auto">
                                <button class="btn btn-success bg-yellow" data-toggle="modal" data-target="#addModal">
                                    <i class="fas fa-plus"></i> Add Announcement
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="announcementTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Date Created</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Use the single, earlier query $announcements
                                        if ($announcements && $announcements->num_rows > 0) {
                                            while ($row = $announcements->fetch_assoc()) {
                                                // prepare safe values
                                                $id = htmlspecialchars($row['id']);
                                                $title = htmlspecialchars($row['title']);
                                                $content = htmlspecialchars($row['content']);
                                                // format date if created_at exists
                                                $date = isset($row['created_at']) ? date("M d, Y h:i A", strtotime($row['created_at'])) : '';
                                        ?>
                                                <tr>
                                                    <td><?= $title ?></td>
                                                    <td><?= htmlspecialchars($date) ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-warning editBtn"
                                                            data-id="<?= $id ?>"
                                                            data-title="<?= $title ?>"
                                                            data-content="<?= $content ?>"
                                                            data-image="<?= $row['image'] ?>">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>

                                                        <a href="announcement_delete.php?id=<?= $id ?>"
                                                            onclick="return confirm('Delete this announcement?');"
                                                            class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </a>

                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="3" class="text-center">No announcements found</td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- footer placed outside card-body -->
                    </div>

                </div>
            </section>
        </div>

        <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left;">
            <strong>
                <center> © 2025 Barangay Buting</center>
            </strong>



            <div class="float-right d-none d-sm-inline-block">
            </div>
        </footer>
    </div>


    <!-- SCRIPTS -->
    <script src="../assets/plugins/jquery/jquery.min.js"></script>
    <script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="../assets/plugins/sweetalert2/sweetalert2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $("#announcementTable").DataTable({
                "responsive": true,
                "autoWidth": false
            });

            // Edit button
            $(document).on('click', '.editBtn', function() {
                const id = $(this).data('id');
                const title = $(this).data('title');
                const content = $(this).data('content');

                let image = $(this).data('image');

                $('#edit_id').val(id);
                $('#edit_title').val(title);
                $('#edit_content').val(content);

                // Load current image
                if (image && image !== "") {
                    $('#edit_image_preview')
                        .attr('src', '../uploads/' + image)
                        .show();
                } else {
                    $('#edit_image_preview').attr('src', '../assets/no-image.png');
                }
                $('#editModal').modal('show');
            });

            // Delete button
            $(document).on('click', '.deleteBtn', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: "Are you sure?",
                    text: "This announcement will be deleted.",
                    icon: "warning",
                    showCancelButton: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post("announcement_delete.php", {
                            id: id
                        }, function(res) {
                            // Optionally inspect res for success
                            location.reload();
                        }).fail(function() {
                            Swal.fire("Error", "Could not delete. Please try again.", "error");
                        });
                    }
                });
            });
        });
    </script>

    <!-- ADD ANNOUNCEMENT MODAL -->
    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <!-- ADD enctype FOR IMAGE UPLOAD -->
                <form action="announcement_add.php" method="POST" enctype="multipart/form-data">

                    <div class="modal-header bg-warning">
                        <h5 class="modal-title text-white">Add Announcement</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span class="text-white">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <!-- Title -->
                        <div class="form-group">
                            <label><strong>Title</strong></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <!-- Content -->
                        <div class="form-group">
                            <label><strong>Content</strong></label>
                            <textarea name="content" class="form-control" rows="5" required></textarea>
                        </div>

                        <!-- Image Upload -->
                        <div class="form-group">
                            <label><strong>Upload Image</strong></label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <!-- Preview -->
                        <img id="add_image_preview"
                            src=""
                            alt="Image Preview"
                            class="img-fluid rounded mt-2"
                            style="max-height: 200px; display: none;">

                    </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-warning" type="submit">Save</button>
            </div>

            </form>
        </div>
    </div>
    </div>


    <!-- EDIT ANNOUNCEMENT MODAL -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="announcement_edit.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="modal-header bg-warning">
                        <h5 class="modal-title text-white">Edit Announcement</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="text-white">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Content</label>
                            <textarea name="content" id="edit_content" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Upload New Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <img id="edit_image_preview"
                            src=""
                            alt="Current Image"
                            class="img-fluid rounded mt-2"
                            style="max-height: 200px;"
                            onerror="this.src='../assets/no-image.png';">


                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-dismiss="modal" type="button">Cancel</button>
                            <button class="btn btn-warning" type="submit">Update</button>
                        </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".deleteBtn").forEach(function(btn) {
                btn.addEventListener("click", function() {
                    let id = this.getAttribute("data-id");

                    if (confirm("Are you sure you want to delete this announcement?")) {
                        window.location.href = "announcement_delete.php?id=" + id;
                    }
                });
            });
        });
    </script>





</body>

</html>