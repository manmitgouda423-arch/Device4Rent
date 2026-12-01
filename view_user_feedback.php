<?php
session_start();
if (!isset($_SESSION['VID']) && !isset($_SESSION['vid'])) {
    echo '<script>alert("Unauthorized access. Please login as vendor."); window.location="vendor_login.php";</script>';
    exit();
}
include 'connects.php';
$conn = connectdb();
$sql = "SELECT * FROM user_feedback ORDER BY f_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Customer Reviews & Feedback - Device4Rent</title>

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
          <li><a href="show_perticular_vdevice.php">My Listings</a></li>
          <li><a href="showBooking.php">Bookings</a></li>
          <li><a href="device.php">+ Add Device</a></li>
          <li><a href="view_user_feedback.php" class="active">Feedbacks</a></li>
          <li><a href="vendor_logout.php" class="text-danger">Logout</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="page-title-box">
        <h2>Customer Feedback & Reviews</h2>
        <p>Ratings and reviews submitted by customers who rented tech equipment</p>
      </div>

      <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4">
          <?php while ($row = $result->fetch_assoc()): 
            $rating = intval($row['rating'] ?? 5);
          ?>
            <div class="col-lg-4 col-md-6">
              <div class="card h-100 p-4 border-0 shadow-sm rounded-4 d-flex flex-column justify-content-between" style="border: 1px solid #e2e8f0 !important; background: #ffffff;">
                <div>
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                      <h5 class="mb-0" style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($row['name']); ?></h5>
                      <small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small>
                    </div>
                    <div class="text-warning">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="bi bi-star<?php echo ($i <= $rating) ? '-fill' : ''; ?>"></i>
                      <?php endfor; ?>
                    </div>
                  </div>

                  <p class="mt-3 text-secondary" style="font-size: 14.5px; line-height: 1.6; font-style: italic;">
                    "<?php echo nl2br(htmlspecialchars($row['message'])); ?>"
                  </p>
                </div>

                <div class="text-end pt-3 border-top mt-3">
                  <a href="delete_user_feedback.php?f_id=<?php echo $row['f_id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to delete this feedback?');">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="card p-5 text-center border-0 shadow-sm rounded-4" style="border: 1px solid #e2e8f0 !important;">
          <i class="bi bi-chat-square-quote text-muted mb-3" style="font-size: 48px;"></i>
          <h4>No Feedback Yet</h4>
          <p class="text-muted mb-0">Customer reviews will appear here once submitted.</p>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background mt-5 border-top py-4">
    <div class="container text-center text-muted">
      <small>© <strong>Device4Rent</strong> Vendor Portal. All Rights Reserved.</small>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
