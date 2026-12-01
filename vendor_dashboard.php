<?php
include 'connects.php';
session_start();

if (!isset($_SESSION['VID']) && !isset($_SESSION['vid'])) {
    echo '<script>alert("Unauthorized access. Please login as vendor."); window.location="vendor_login.php";</script>';
    exit();
}

$vid = $_SESSION['VID'] ?? $_SESSION['vid'];
$vendor_name = $_SESSION['user']['name'] ?? 'Vendor';

$conn = connectdb();

// Counts
$stmt_dev = $conn->prepare("SELECT COUNT(*) AS total_devices FROM add_device WHERE vid = ?");
$stmt_dev->bind_param("s", $vid);
$stmt_dev->execute();
$total_devices = $stmt_dev->get_result()->fetch_assoc()['total_devices'] ?? 0;
$stmt_dev->close();

$stmt_bk = $conn->prepare("SELECT COUNT(*) AS total_bookings FROM booking_device JOIN add_device ON booking_device.dno = add_device.dno WHERE add_device.vid = ?");
$stmt_bk->bind_param("s", $vid);
$stmt_bk->execute();
$total_bookings = $stmt_bk->get_result()->fetch_assoc()['total_bookings'] ?? 0;
$stmt_bk->close();

$stmt_pending = $conn->prepare("SELECT COUNT(*) AS total_pending FROM booking_device JOIN add_device ON booking_device.dno = add_device.dno WHERE add_device.vid = ? AND (booking_device.status = 'Pending' OR booking_device.status IS NULL)");
$stmt_pending->bind_param("s", $vid);
$stmt_pending->execute();
$total_pending = $stmt_pending->get_result()->fetch_assoc()['total_pending'] ?? 0;
$stmt_pending->close();

// Fetch recent 4 devices
$stmt_recent_dev = $conn->prepare("SELECT * FROM add_device WHERE vid = ? ORDER BY dno DESC LIMIT 4");
$stmt_recent_dev->bind_param("s", $vid);
$stmt_recent_dev->execute();
$recent_devices = $stmt_recent_dev->get_result();

// Fetch recent 4 bookings
$stmt_recent_bk = $conn->prepare("SELECT booking_device.*, add_device.dname, add_device.dprice, users_registration.name AS user_name, users_registration.phone AS user_phone 
                                  FROM booking_device 
                                  JOIN add_device ON booking_device.dno = add_device.dno 
                                  JOIN users_registration ON booking_device.user_no = users_registration.user_no 
                                  WHERE add_device.vid = ? 
                                  ORDER BY booking_device.bid DESC LIMIT 4");
$stmt_recent_bk->bind_param("s", $vid);
$stmt_recent_bk->execute();
$recent_bookings = $stmt_recent_bk->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vendor Dashboard - Device4Rent</title>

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
          <li><a href="vendor_dashboard.php" class="active">Dashboard</a></li>
          <li><a href="show_perticular_vdevice.php">My Listings</a></li>
          <li><a href="showBooking.php">Bookings</a></li>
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
      <!-- Welcome Header -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 pb-3 border-bottom">
        <div>
          <h2 class="h3 fw-bold text-dark mb-1">Welcome back, <?php echo htmlspecialchars($vendor_name); ?>!</h2>
          <p class="text-muted mb-0">Overview of your rental inventory and booking activities</p>
        </div>
        <div class="d-flex gap-2">
          <a href="device.php" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-circle"></i> Add Device
          </a>
          <a href="showBooking.php" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-calendar-check"></i> View Bookings
          </a>
        </div>
      </div>

      <!-- Stat Widgets -->
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="stat-card">
            <div>
              <div class="stat-number"><?php echo $total_devices; ?></div>
              <div class="stat-label">Active Listed Devices</div>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
              <i class="bi bi-cpu"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card">
            <div>
              <div class="stat-number"><?php echo $total_bookings; ?></div>
              <div class="stat-label">Total Rental Bookings</div>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
              <i class="bi bi-bag-check"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card">
            <div>
              <div class="stat-number"><?php echo $total_pending; ?></div>
              <div class="stat-label">Pending Customer Bookings</div>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
              <i class="bi bi-clock-history"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Customer Bookings -->
      <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="h5 fw-bold text-dark mb-0">Recent Customer Bookings</h4>
          <a href="showBooking.php" class="text-primary text-decoration-none fw-semibold small">View All Bookings &rarr;</a>
        </div>

        <?php if ($recent_bookings && $recent_bookings->num_rows > 0): ?>
          <div class="table-responsive bg-white rounded-3 border shadow-sm p-3">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Device</th>
                  <th>Customer</th>
                  <th>Contact</th>
                  <th>Date & Duration</th>
                  <th>Rent Rate</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($bk = $recent_bookings->fetch_assoc()): ?>
                  <tr>
                    <td><strong><?php echo htmlspecialchars($bk['dname']); ?></strong></td>
                    <td><?php echo htmlspecialchars($bk['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($bk['user_phone']); ?></td>
                    <td><?php echo htmlspecialchars($bk['book_date']); ?> (<?php echo htmlspecialchars($bk['duration']); ?> days)</td>
                    <td>₹<?php echo number_format($bk['dprice'], 2); ?> / day</td>
                    <td>
                      <?php if ($bk['status'] === 'Confirmed'): ?>
                        <span class="badge-confirmed">Confirmed</span>
                      <?php elseif ($bk['status'] === 'Return Requested'): ?>
                        <span class="badge bg-info text-dark">Return Requested</span>
                      <?php elseif ($bk['status'] === 'Returned'): ?>
                        <span class="badge bg-secondary">Returned</span>
                      <?php else: ?>
                        <span class="badge-pending">Pending</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($bk['status'] === 'Return Requested'): ?>
                        <a href="showBooking.php?receive_bid=<?php echo $bk['bid']; ?>" class="btn btn-sm btn-primary py-1 px-2" onclick="return confirm('Confirm that you have received the returned device?');">Receive Device</a>
                      <?php elseif ($bk['status'] === 'Returned'): ?>
                        <span class="text-success small fw-semibold">Received</span>
                      <?php else: ?>
                        <?php if ($bk['status'] !== 'Confirmed'): ?>
                          <a href="showBooking.php?confirm_bid=<?php echo $bk['bid']; ?>" class="btn btn-sm btn-success py-1 px-2">Confirm</a>
                        <?php endif; ?>
                        <a href="deleteBooking.php?bid=<?php echo $bk['bid']; ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Cancel this booking?');">Cancel</a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="bg-white rounded-3 border p-4 text-center text-muted">
            <i class="bi bi-calendar-x mb-2 d-inline-block" style="font-size: 2rem;"></i>
            <p class="mb-0">No booking requests received yet.</p>
          </div>
        <?php endif; ?>
      </div>

      <!-- Recent Devices -->
      <div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="h5 fw-bold text-dark mb-0">Your Active Equipment Listings</h4>
          <a href="show_perticular_vdevice.php" class="text-primary text-decoration-none fw-semibold small">Manage All Listings &rarr;</a>
        </div>

        <?php if ($recent_devices && $recent_devices->num_rows > 0): ?>
          <div class="row g-4">
            <?php while ($d = $recent_devices->fetch_assoc()): ?>
              <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="device-card">
                  <div class="device-img-wrap">
                    <img src="<?php echo htmlspecialchars($d['dimage']); ?>" alt="<?php echo htmlspecialchars($d['dname']); ?>" class="device-img">
                    <span class="device-badge"><?php echo htmlspecialchars($d['category']); ?></span>
                    <span class="device-status-badge"><i class="bi bi-check2"></i> Active</span>
                  </div>
                  <div class="device-body">
                    <small class="text-muted fw-semibold mb-1"><i class="bi bi-building"></i> <?php echo htmlspecialchars($d['company']); ?></small>
                    <h5 class="device-title" title="<?php echo htmlspecialchars($d['dname']); ?>"><?php echo htmlspecialchars($d['dname']); ?></h5>
                    <div class="device-price-row mt-3">
                      <div class="device-price">
                        ₹<?php echo number_format($d['dprice'], 2); ?> <small>/ day</small>
                      </div>
                      <a href="vdevicedelete.php?dno=<?php echo $d['dno']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this device?');">Delete</a>
                    </div>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        <?php else: ?>
          <div class="bg-white rounded-3 border p-4 text-center text-muted">
            <p class="mb-2">You haven't uploaded any devices yet.</p>
            <a href="device.php" class="btn btn-sm btn-primary">+ Add Your First Device</a>
          </div>
        <?php endif; ?>
      </div>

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
$conn->close();
?>