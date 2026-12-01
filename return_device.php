<?php
session_start();
include 'connects.php';

if (!isset($_SESSION['USER_NO'])) {
    echo '<script>alert("Please login first to return a rented device."); window.location="user_login.php";</script>';
    exit();
}

$conn = connectdb();
$user_no = $_SESSION['USER_NO'];

if (isset($_GET['return_bid'])) {
    $rbid = intval($_GET['return_bid']);
    $ret_stmt = $conn->prepare("UPDATE booking_device SET status = 'Return Requested' WHERE bid = ? AND user_no = ? AND status IN ('Confirmed', 'Pending')");
    $ret_stmt->bind_param("ii", $rbid, $user_no);
    $ret_stmt->execute();
    $ret_stmt->close();
    echo '<script>alert("Return request sent to the vendor! The vendor can now confirm receipt of the device."); window.location="return_device.php";</script>';
    exit();
}

$sql = "SELECT booking_device.*, add_device.dname, add_device.dprice, add_device.dimage, add_device.company
        FROM booking_device
        JOIN add_device ON booking_device.dno = add_device.dno
        WHERE booking_device.user_no = ?
        ORDER BY booking_device.bid DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_no);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Return Rented Device - Device4Rent</title>

  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between px-lg-5">
      <a href="userdashboard.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
      </a>
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="userdashboard.php">Dashboard</a></li>
          <li><a href="showDevices.php">Devices</a></li>
          <li><a href="viewUserBooking.php">Bookings</a></li>
          <li><a href="return_device.php" class="active">Return</a></li>
          <li><a href="user_profile.php">Profile</a></li>
          <li><a href="user_feedback_form.php">Feedback</a></li>
          <li><a href="user_logout.php" class="text-danger">Logout</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 border-bottom pb-3">
        <div>
          <h2 class="h3 fw-bold text-dark mb-1">Return Rented Device</h2>
          <p class="text-muted mb-0">Submit a return request to the vendor when you are ready to hand back your rented gear</p>
        </div>
        <a href="viewUserBooking.php" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
          <i class="bi bi-card-checklist"></i> All Bookings
        </a>
      </div>

      <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4">
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-lg-6">
              <div class="card border rounded-3 shadow-sm h-100">
                <div class="card-body p-4">
                  <div class="d-flex gap-3 mb-3">
                    <img src="<?php echo htmlspecialchars($row['dimage']); ?>" alt="<?php echo htmlspecialchars($row['dname']); ?>" style="width: 84px; height: 84px; object-fit: contain; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; padding: 6px;">
                    <div class="flex-grow-1">
                      <div class="d-flex justify-content-between align-items-start gap-2">
                        <h4 class="h5 fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['dname']); ?></h4>
                        <?php if ($row['status'] === 'Confirmed'): ?>
                          <span class="badge-confirmed">Confirmed</span>
                        <?php elseif ($row['status'] === 'Return Requested'): ?>
                          <span class="badge bg-info text-dark">Return Requested</span>
                        <?php elseif ($row['status'] === 'Returned'): ?>
                          <span class="badge bg-secondary">Returned</span>
                        <?php else: ?>
                          <span class="badge-pending">Pending</span>
                        <?php endif; ?>
                      </div>
                      <p class="text-muted small mb-1"><i class="bi bi-building"></i> <?php echo htmlspecialchars($row['company']); ?></p>
                      <p class="text-muted small mb-0">Rented on: <strong><?php echo htmlspecialchars($row['book_date']); ?></strong> (<?php echo htmlspecialchars($row['duration']); ?> days)</p>
                    </div>
                  </div>

                  <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="text-muted small">Total: <strong>₹<?php echo number_format($row['dprice'] * intval($row['duration']), 2); ?></strong></span>
                    <?php if ($row['status'] === 'Return Requested'): ?>
                      <span class="text-info fw-semibold small"><i class="bi bi-clock-history"></i> Return requested — waiting for vendor</span>
                    <?php elseif ($row['status'] === 'Returned'): ?>
                      <span class="text-success fw-semibold small"><i class="bi bi-check2-all"></i> Returned &amp; Received by Vendor</span>
                    <?php else: ?>
                      <a href="return_device.php?return_bid=<?php echo $row['bid']; ?>" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" onclick="return confirm('Send return request to the vendor for this device?');">
                        <i class="bi bi-arrow-return-left"></i> Request Return to Vendor
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="text-center py-5 bg-white rounded-3 border">
          <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
          <h4 class="mt-3 text-dark">No rented devices found</h4>
          <p class="text-muted">Once you rent a device, you can request a return here.</p>
          <a href="showDevices.php" class="btn btn-primary mt-2">Browse Devices</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background mt-5 border-top py-4">
    <div class="container text-center text-muted">
      <small>© <strong>Device4Rent</strong>. All Rights Reserved.</small>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
