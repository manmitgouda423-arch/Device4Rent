<?php
session_start();
include 'connects.php';

if (!isset($_SESSION['USER_NO'])) {
    echo '<script>alert("Please login first to view your bookings."); window.location="user_login.php";</script>';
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
    echo '<script>alert("Return request sent to the vendor! The vendor will confirm once the device is received."); window.location="viewUserBooking.php";</script>';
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
  <title>My Bookings - Device4Rent</title>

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
      <a href="userdashboard.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
      </a>
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="userdashboard.php">Dashboard</a></li>
          <li><a href="showDevices.php">Devices</a></li>
          <li><a href="viewUserBooking.php" class="active">Bookings</a></li>
          <li><a href="return_device.php">Return</a></li>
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
          <h2 class="h3 fw-bold text-dark mb-1">My Device Bookings</h2>
          <p class="text-muted mb-0">Track the status of your rented electronics and delivery info</p>
        </div>
        <a href="showDevices.php" class="btn btn-primary d-inline-flex align-items-center gap-1">
          <i class="bi bi-search"></i> Rent Another Device
        </a>
      </div>

      <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4">
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-lg-6">
              <div class="card border rounded-3 shadow-sm h-100 overflow-hidden">
                <div class="card-body p-4">
                  <div class="d-flex gap-3 mb-3">
                    <img src="<?php echo htmlspecialchars($row['dimage']); ?>" alt="<?php echo htmlspecialchars($row['dname']); ?>" style="width: 90px; height: 90px; object-fit: contain; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; padding: 6px;">
                    <div class="flex-grow-1">
                      <div class="d-flex justify-content-between align-items-start">
                        <h4 class="h5 fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['dname']); ?></h4>
                        <?php if ($row['status'] === 'Confirmed'): ?>
                          <span class="badge-confirmed">Confirmed</span>
                        <?php elseif ($row['status'] === 'Return Requested'): ?>
                          <span class="badge bg-info text-dark">Return Requested</span>
                        <?php elseif ($row['status'] === 'Returned'): ?>
                          <span class="badge bg-secondary">Returned</span>
                        <?php else: ?>
                          <span class="badge-pending">Pending Approval</span>
                        <?php endif; ?>
                      </div>
                      <p class="text-muted small mb-1"><i class="bi bi-building"></i> <?php echo htmlspecialchars($row['company']); ?></p>
                      <p class="text-primary fw-bold mb-0">₹<?php echo number_format($row['dprice'], 2); ?> <small class="text-muted">/ day</small></p>
                    </div>
                  </div>

                  <div class="p-3 bg-light rounded-3 mb-3 small">
                    <div class="row g-2">
                      <div class="col-sm-6">
                        <strong>Rental Date:</strong> <?php echo htmlspecialchars($row['book_date']); ?>
                      </div>
                      <div class="col-sm-6">
                        <strong>Duration:</strong> <?php echo htmlspecialchars($row['duration']); ?> days
                      </div>
                      <div class="col-12">
                        <strong>Delivery Address:</strong> <?php echo htmlspecialchars($row['address']); ?>
                      </div>
                      <div class="col-12">
                        <strong>Payment Type:</strong> <span class="badge bg-secondary"><?php echo htmlspecialchars($row['paytype']); ?></span>
                      </div>
                    </div>
                  </div>

                  <div class="d-flex justify-content-between align-items-center pt-2 border-top flex-wrap gap-2">
                    <span class="text-muted small">Estimated Total: <strong>₹<?php echo number_format($row['dprice'] * intval($row['duration']), 2); ?></strong></span>
                    <?php if ($row['status'] === 'Return Requested'): ?>
                      <span class="text-info fw-semibold small"><i class="bi bi-clock-history"></i> Waiting for vendor to receive</span>
                    <?php elseif ($row['status'] === 'Returned'): ?>
                      <span class="text-success fw-semibold small"><i class="bi bi-check2-all"></i> Device Returned &amp; Received</span>
                    <?php else: ?>
                      <div class="d-flex gap-2">
                        <a href="viewUserBooking.php?return_bid=<?php echo $row['bid']; ?>" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" onclick="return confirm('Request to return this rented device to the vendor?');">
                          <i class="bi bi-arrow-return-left"></i> Return Device
                        </a>
                        <?php if ($row['status'] !== 'Confirmed'): ?>
                          <a href="userd_device_delete.php?bid=<?php echo $row['bid']; ?>" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" onclick="return confirm('Are you sure you want to cancel this booking?');">
                            <i class="bi bi-x-circle"></i> Cancel Booking
                          </a>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="text-center py-5 bg-white rounded-3 border">
          <i class="bi bi-bag-x text-muted" style="font-size: 3rem;"></i>
          <h4 class="mt-3 text-dark">No bookings found</h4>
          <p class="text-muted">You have not booked any rental devices yet.</p>
          <a href="showDevices.php" class="btn btn-primary mt-2">Browse Available Devices</a>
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