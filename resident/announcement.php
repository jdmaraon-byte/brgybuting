<?php
include_once '../connection.php';
session_start();

$search = '';
if (isset($_GET['search'])) {
  $search = trim($_GET['search']);
}

$sql  = "SELECT * FROM announcements WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC";
$stmt = $con->prepare($sql);
$like = "%{$search}%";
$stmt->bind_param('ss', $like, $like);
$stmt->execute();
$query = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Announcements • Barangay Portal</title>

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    /* =====================
           Global Styles
        ====================== */
    body {
      margin: 0;
      min-height: 100vh;
      font-family: Arial, Helvetica, sans-serif;
      background: url("../assets/logo/butingbg.jpg") no-repeat center center fixed;
      background-size: cover;
    }

    a {
      text-decoration: none;
    }

    /* =====================
           Navbar
        ====================== */
    header {
      width: 100%;
    }

    nav.main-header {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      background-color: #ce8e15;
      padding: 12px 24px;
    }

    nav.main-header a {
      color: #ffffff;
      font-size: 15px;
      font-weight: bold;
      margin-left: 22px;
      transition: opacity 0.2s ease, border-bottom 0.2s ease;
    }

    nav.main-header a:hover {
      opacity: 0.85;
      border-bottom: 3px solid #ffffff;
      padding-bottom: 3px;
    }

    /* =====================
           Page Container
        ====================== */
    .container {
      max-width: 850px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .title {
      text-align: center;
      font-size: 32px;
      margin-bottom: 25px;
      color: #f1eaea;
      letter-spacing: 1px;
    }

    /* =====================
           Search Box
        ====================== */
    .search-box {
      display: flex;
      justify-content: center;
      margin: 15px 0 30px;
    }

    .search-box input {
      width: 300px;
      padding: 12px 16px;
      border: 1px solid #aaa;
      border-radius: 8px 0 0 8px;
      outline: none;
    }

    .search-box button {
      padding: 12px 20px;
      border: none;
      background-color: #ce8e15;
      color: #ffffff;
      border-radius: 0 8px 8px 0;
      cursor: pointer;
      transition: opacity 0.2s ease;
    }

    .search-box button:hover {
      opacity: 0.9;
    }

    /* =====================
           Announcement Card
        ====================== */
    .announcement-card {
      background-color: #f5f5dc;
      padding: 22px;
      margin-bottom: 22px;
      border-radius: 12px;
      border: 1px solid #ddd;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .announcement-card h3 {
      margin: 0 0 10px;
      color: #333333;
    }

    .announcement-card .date {
      font-size: 14px;
      color: #444444;
      margin-bottom: 14px;
    }

    .announcement-card p {
      line-height: 1.6;
      color: #222222;
    }

    .announcement-card img {
      display: block;
      margin-top: 16px;
      max-width: 100%;
      border-radius: 10px;
      border: 1px solid #dcdcdc;
    }

    /* =====================
           Footer
        ====================== */
    footer.main-footer {
      background-color: #3f5d81;
      color: #ffffff;
      padding: 15px 25px;
      text-align: left;
      margin-top: 50px;
    }
  </style>
</head>

<body>

  <!-- =====================
         Navbar
    ====================== -->
  <header>
    <nav class="main-header">
      <a href="dashboard.php"><i class="fas fa-home"></i> DASHBOARD</a>
      <a href="announcement.php"><i class="fa-solid fa-bullhorn"></i> ANNOUNCEMENTS</a>
      <a href="myInfo.php"><i class="fa-solid fa-user"></i> MY PROFILE</a>
      <a href="certificate.php"><i class="fa-solid fa-certificate"></i> CERTIFICATE</a>
      <a href="myRecord.php" class="round yellow"><i class="fas fa-book-open"></i> REPORT </a>
    </nav>
  </header>

  <!-- =====================
         Content
    ====================== -->
  <div class="container">
    <h2 class="title"> ANNOUNCEMENTS</h2>

    <!-- Search -->
    <form method="GET" class="search-box" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
      <input type="text" name="search" placeholder="Search announcements..." value="<?= htmlspecialchars($search) ?>" />
      <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i> Search
      </button>
    </form>

    <!-- Announcements List -->
    <?php if ($query->num_rows > 0): ?>
      <?php while ($row = $query->fetch_assoc()): ?>
        <div class="announcement-card">
          <h3><?= htmlspecialchars($row['title']) ?></h3>
          <p class="date"><?= date('F d, Y • h:i A', strtotime($row['created_at'])) ?></p>
          <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
          <?php if (!empty($row['image'])): ?>
            <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" alt="Announcement Image" />
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="color:#ffffff; text-align:center;">No announcements available.</p>
    <?php endif; ?>
  </div>

  <!-- =====================
         Footer
    ====================== -->
 <footer class="main-footer" style="background-color: #3F5D81; color:white; text-align:left;">
     <strong> <center> © 2025 Barangay Buting</center></strong> 
   
     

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