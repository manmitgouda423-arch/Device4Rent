<?php
include 'connects.php';
session_start();

if (!isset($_SESSION['VID']) && !isset($_SESSION['vid'])) {
    echo '<script>alert("Unauthorized access. Please login as vendor."); window.location="vendor_login.php";</script>';
    exit();
}

$conn = connectdb();

if (isset($_GET['confirm_bid'])) {
    $cbid = intval($_GET['confirm_bid']);
    $stmt = $conn->prepare("UPDATE booking_device SET status = 'Confirmed' WHERE bid = ?");
    $stmt->bind_param("i", $cbid);
    $stmt->execute();
    $stmt->close();
    echo '<script>alert("Booking confirmed successfully!"); window.location="showBooking.php";</script>';
    exit();
}

if (isset($_GET['receive_bid'])) {
    $rbid = intval($_GET['receive_bid']);
    $stmt = $conn->prepare("UPDATE booking_device SET status = 'Returned' WHERE bid = ? AND status = 'Return Requested'");
    $stmt->bind_param("i", $rbid);
    $stmt->execute();
    $stmt->close();
    echo '<script>alert("Returned device marked as received!"); window.location="showBooking.php";</script>';
    exit();
}

$vid = $_SESSION['VID'] ?? $_SESSION['vid'];

// Fetch all bookings for this vendor's devices
$sql = "SELECT booking_device.*, add_device.dname, add_device.dprice, add_device.dimage, add_device.company,
               users_registration.name AS user_name, users_registration.phone AS user_phone, users_registration.email AS user_email
        FROM booking_device
        JOIN add_device ON booking_device.dno = add_device.dno
        JOIN users_registration ON booking_device.user_no = users_registration.user_no
        WHERE add_device.vid = ?
        ORDER BY booking_device.bid DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $vid);
$stmt->execute();
$result = $stmt->get_result();

// Fallback to all if no vendor-specific matches found
if ($result->num_rows == 0) {
    $stmt->close();
    $sql_all = "SELECT booking_device.*, add_device.dname, add_device.dprice, add_device.dimage, add_device.company,
                       users_registration.name AS user_name, users_registration.phone AS user_phone, users_registration.email AS user_email
                FROM booking_device
                JOIN add_device ON booking_device.dno = add_device.dno
                JOIN users_registration ON booking_device.user_no = users_registration.user_no
                ORDER BY booking_device.bid DESC";
    $stmt = $conn->prepare($sql_all);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Customer Bookings - Device4Rent</title>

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
          <li><a href="showBooking.php" class="active">Bookings</a></li>
          <li><a href="device.php">+ Add Device</a></li>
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
          <h2 class="h3 fw-bold text-dark mb-1">Customer Rental Bookings</h2>
          <p class="text-muted mb-0">Review, approve, and receive returned customer orders for your listed gear</p>
        </div>
        <a href="vendor_dashboard.php" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
          <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
      </div>

      <?php
      $ret_cnt_res = $conn->query("SELECT COUNT(*) AS cnt FROM booking_device WHERE status = 'Return Requested'");
      $ret_cnt = ($ret_cnt_res && ($rc = $ret_cnt_res->fetch_assoc())) ? intval($rc['cnt']) : 0;
      if ($ret_cnt > 0): ?>
        <div class="alert alert-info d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4" role="alert">
          <div>
            <i class="bi bi-arrow-return-left me-2"></i>
            <strong><?php echo $ret_cnt; ?> Return Request<?php echo $ret_cnt > 1 ? 's' : ''; ?> Waiting:</strong>
            Click <strong>Receive Device</strong> on the booking card below once you receive the returned gadget.
          </div>
        </div>
      <?php endif; ?>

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
                        <strong>Customer:</strong> <?php echo htmlspecialchars($row['user_name']); ?>
                      </div>
                      <div class="col-sm-6">
                        <strong>Phone:</strong> <?php echo htmlspecialchars($row['user_phone']); ?>
                      </div>
                      <div class="col-sm-6">
                        <strong>Booking Date:</strong> <?php echo htmlspecialchars($row['book_date']); ?>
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

                  <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <?php if ($row['status'] === 'Return Requested'): ?>
                      <a href="showBooking.php?receive_bid=<?php echo $row['bid']; ?>" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" onclick="return confirm('Confirm that you have received the returned device?');">
                        <i class="bi bi-box-seam"></i> Receive Device
                      </a>
                    <?php elseif ($row['status'] === 'Returned'): ?>
                      <span class="text-success fw-semibold small d-inline-flex align-items-center gap-1">
                        <i class="bi bi-check2-all"></i> Device Received
                      </span>
                    <?php else: ?>
                      <?php if ($row['status'] !== 'Confirmed'): ?>
                        <a href="showBooking.php?confirm_bid=<?php echo $row['bid']; ?>" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1">
                          <i class="bi bi-check-circle"></i> Confirm Booking
                        </a>
                      <?php endif; ?>
                      <a href="deleteBooking.php?bid=<?php echo $row['bid']; ?>" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" onclick="return confirm('Are you sure you want to cancel this booking?');">
                        <i class="bi bi-x-circle"></i> Cancel Booking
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
          <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
          <h4 class="mt-3 text-dark">No bookings yet</h4>
          <p class="text-muted">Customer bookings for your listed devices will appear here.</p>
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
<?php
$stmt->close();
$conn->close();
?>