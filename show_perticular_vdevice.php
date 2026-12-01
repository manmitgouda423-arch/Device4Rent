<?php
include 'connects.php';
session_start();
if (!isset($_SESSION['VID']) && !isset($_SESSION['vid'])) {
    echo '<script>alert("Access denied. Please login as vendor."); window.location="vendor_login.php";</script>';
    exit();
}
$vid = $_SESSION['VID'] ?? $_SESSION['vid'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>My Uploaded Devices - Device4Rent</title>

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between px-lg-5">
      <a href="vendor_dashboard.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
      </a>
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="vendor_dashboard.php">Dashboard</a></li>
          <li><a href="show_perticular_vdevice.php" class="active">My Listings</a></li>
          <li><a href="showBooking.php">Bookings</a></li>
          <li><a href="device.php">Add Device</a></li>
          <li><a href="view_user_feedback.php">Feedbacks</a></li>
          <li><a href="vendor_logout.php" class="text-danger">Logout</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 border-bottom pb-3">
        <div>
          <h2 class="h3 fw-bold text-dark mb-1">My Device Listings</h2>
          <p class="text-muted mb-0">Manage, view, and control your equipment inventory</p>
        </div>
        <a href="device.php" class="btn btn-primary d-inline-flex align-items-center gap-2">
          <i class="bi bi-plus-circle"></i> Add New Device
        </a>
      </div>

      <?php
      $conn = connectdb();
      $sql = "SELECT * FROM add_device WHERE vid = ? ORDER BY dno DESC";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("s", $vid);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result && $result->num_rows > 0) {
          echo '<div class="row g-4">';
          while ($row = $result->fetch_assoc()) {
              $img = !empty($row['dimage']) ? htmlspecialchars($row['dimage']) : 'assets/img/blog/blog-1.jpg';
              echo '
              <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="device-card">
                  <div class="device-img-wrap">
                    <img src="' . $img . '" alt="' . htmlspecialchars($row["dname"]) . '" class="device-img">
                    <span class="device-badge">' . htmlspecialchars($row["category"]) . '</span>
                    <span class="device-status-badge"><i class="bi bi-check2"></i> Active</span>
                  </div>
                  <div class="device-body">
                    <small class="text-muted fw-semibold mb-1"><i class="bi bi-building"></i> ' . htmlspecialchars($row["company"]) . '</small>
                    <h3 class="device-title" title="' . htmlspecialchars($row["dname"]) . '">' . htmlspecialchars($row["dname"]) . '</h3>
                    
                    <div class="device-price-row mt-3">
                      <div class="device-price">
                        ₹' . number_format($row["dprice"], 2) . ' <small>/ day</small>
                      </div>
                      <a href="vdevicedelete.php?dno=' . $row["dno"] . '" class="btn btn-sm btn-outline-danger" onclick="return confirm(\'Are you sure you want to delete this listing?\');">
                        <i class="bi bi-trash"></i> Delete
                      </a>
                    </div>
                  </div>
                </div>
              </div>';
          }
          echo '</div>';
      } else {
          echo '
          <div class="text-center py-5 bg-white rounded-3 border">
            <i class="bi bi-laptop text-muted" style="font-size: 3rem;"></i>
            <h4 class="mt-3 text-dark">No devices uploaded yet</h4>
            <p class="text-muted">Start listing your electronic devices to make them available for rent.</p>
            <a href="device.php" class="btn btn-primary mt-2"><i class="bi bi-plus-lg"></i> Add Your First Device</a>
          </div>';
      }

      $stmt->close();
      $conn->close();
      ?>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background mt-5">
    <div class="container copyright text-center py-4 border-top">
      <p class="mb-0">© <strong class="sitename">Device4Rent</strong> Vendor Portal. All Rights Reserved.</p>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
