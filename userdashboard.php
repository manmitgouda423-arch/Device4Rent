<?php
session_start();
include 'connects.php';

if (!isset($_SESSION['USER_NO'])) {
    echo '<script>alert("Please login to access your dashboard."); window.location="user_login.php";</script>';
    exit();
}

$user_no = $_SESSION['USER_NO'];
$conn = connectdb();

// User info
$u_stmt = $conn->prepare("SELECT name, email, phone, address, state, city FROM users_registration WHERE user_no = ?");
$u_stmt->bind_param("i", $user_no);
$u_stmt->execute();
$user_info = $u_stmt->get_result()->fetch_assoc();
$user_name = $user_info['name'] ?? 'User';
$u_stmt->close();

// Booking counts
$b_stmt = $conn->prepare("SELECT COUNT(*) AS total_bookings FROM booking_device WHERE user_no = ?");
$b_stmt->bind_param("i", $user_no);
$b_stmt->execute();
$total_bookings = $b_stmt->get_result()->fetch_assoc()['total_bookings'] ?? 0;
$b_stmt->close();

$c_stmt = $conn->prepare("SELECT COUNT(*) AS confirmed_bookings FROM booking_device WHERE user_no = ? AND status = 'Confirmed'");
$c_stmt->bind_param("i", $user_no);
$c_stmt->execute();
$confirmed_bookings = $c_stmt->get_result()->fetch_assoc()['confirmed_bookings'] ?? 0;
$c_stmt->close();

// Recent bookings
$recent_b_stmt = $conn->prepare("SELECT booking_device.*, add_device.dname, add_device.dprice, add_device.dimage, add_device.company 
                                FROM booking_device 
                                JOIN add_device ON booking_device.dno = add_device.dno 
                                WHERE booking_device.user_no = ? 
                                ORDER BY booking_device.bid DESC LIMIT 3");
$recent_b_stmt->bind_param("i", $user_no);
$recent_b_stmt->execute();
$recent_bookings = $recent_b_stmt->get_result();

// Featured devices to rent
$feat_devices = $conn->query("SELECT * FROM add_device ORDER BY dno DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Customer Dashboard - Device4Rent</title>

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
          <li><a href="userdashboard.php" class="active">Dashboard</a></li>
          <li><a href="showDevices.php">Devices</a></li>
          <li><a href="viewUserBooking.php">Bookings</a></li>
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
      <!-- Welcome Header -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 pb-3 border-bottom">
        <div>
          <h2 class="h3 fw-bold text-dark mb-1">Hello, <?php echo htmlspecialchars($user_name); ?>!</h2>
          <p class="text-muted mb-0">Manage your active rentals and explore available electronic devices</p>
        </div>
        <div class="d-flex gap-2">
          <a href="showDevices.php" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-search"></i> Browse
          </a>
          <a href="viewUserBooking.php" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-card-checklist"></i> Bookings
          </a>
          <a href="return_device.php" class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-return-left"></i> Return
          </a>
          <a href="user_profile.php" class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-person-circle"></i> Profile
          </a>
        </div>
      </div>

      <!-- Profile Summary Card -->
      <div class="bg-white rounded-3 border shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div class="d-flex align-items-center gap-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width: 56px; height: 56px;">
              <i class="bi bi-person-fill" style="font-size: 28px;"></i>
            </div>
            <div>
              <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($user_name); ?></h5>
              <div class="text-muted small d-flex flex-wrap gap-3">
                <span><i class="bi bi-envelope me-1"></i> <?php echo htmlspecialchars($user_info['email'] ?? ''); ?></span>
                <span><i class="bi bi-telephone me-1"></i> <?php echo htmlspecialchars($user_info['phone'] ?? ''); ?></span>
                <span><i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars(($user_info['city'] ?? '') . ', ' . ($user_info['state'] ?? '')); ?></span>
              </div>
            </div>
          </div>
          <a href="user_profile.php" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
            <i class="bi bi-pencil-square"></i> Edit Profile
          </a>
        </div>
      </div>

      <!-- Stat Cards -->
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="stat-card">
            <div>
              <div class="stat-number"><?php echo $total_bookings; ?></div>
              <div class="stat-label">Total Booked</div>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
              <i class="bi bi-calendar-event"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card">
            <div>
              <div class="stat-number"><?php echo $confirmed_bookings; ?></div>
              <div class="stat-label">Confirmed</div>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
              <i class="bi bi-check2-circle"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card">
            <div>
              <div class="stat-number"><?php echo ($total_bookings - $confirmed_bookings); ?></div>
              <div class="stat-label">Pending</div>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
              <i class="bi bi-hourglass-split"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Rentals -->
      <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="h5 fw-bold text-dark mb-0">My Recent Bookings</h4>
          <a href="viewUserBooking.php" class="text-primary text-decoration-none fw-semibold small">View All Bookings &rarr;</a>
        </div>

        <?php if ($recent_bookings && $recent_bookings->num_rows > 0): ?>
          <div class="table-responsive bg-white rounded-3 border shadow-sm p-3">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Device</th>
                  <th>Booking Date</th>
                  <th>Duration</th>
                  <th>Delivery Location</th>
                  <th>Payment Type</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($bk = $recent_bookings->fetch_assoc()): ?>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <img src="<?php echo htmlspecialchars($bk['dimage']); ?>" alt="<?php echo htmlspecialchars($bk['dname']); ?>" style="width: 45px; height: 45px; object-fit: contain; border-radius: 6px; border: 1px solid #e2e8f0; background: #fff;">
                        <div>
                          <strong><?php echo htmlspecialchars($bk['dname']); ?></strong>
                          <div class="text-muted small">₹<?php echo number_format($bk['dprice'], 2); ?> / day</div>
                        </div>
                      </div>
                    </td>
                    <td><?php echo htmlspecialchars($bk['book_date']); ?></td>
                    <td><?php echo htmlspecialchars($bk['duration']); ?> days</td>
                    <td class="text-truncate" style="max-width: 180px;" title="<?php echo htmlspecialchars($bk['address']); ?>"><?php echo htmlspecialchars($bk['address']); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($bk['paytype']); ?></span></td>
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
                        <span class="text-info small fw-semibold">Awaiting Vendor</span>
                      <?php elseif ($bk['status'] === 'Returned'): ?>
                        <span class="text-success small fw-semibold">Received</span>
                      <?php else: ?>
                        <div class="d-flex gap-1 flex-wrap">
                          <a href="return_device.php?return_bid=<?php echo $bk['bid']; ?>" class="btn btn-sm btn-outline-primary py-1 px-2" onclick="return confirm('Request to return this rented device to the vendor?');">Return Device</a>
                          <?php if ($bk['status'] !== 'Confirmed'): ?>
                            <a href="userd_device_delete.php?bid=<?php echo $bk['bid']; ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Cancel this booking?');">Cancel</a>
                          <?php endif; ?>
                        </div>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="bg-white rounded-3 border p-4 text-center text-muted">
            <i class="bi bi-bag mb-2 d-inline-block" style="font-size: 2rem;"></i>
            <p class="mb-2">You haven't rented any devices yet.</p>
            <a href="showDevices.php" class="btn btn-sm btn-primary">Find Devices to Rent</a>
          </div>
        <?php endif; ?>
      </div>

      <!-- Featured Devices -->
      <div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="h5 fw-bold text-dark mb-0">Available to Rent Today</h4>
          <a href="showDevices.php" class="text-primary text-decoration-none fw-semibold small">Explore Catalog &rarr;</a>
        </div>

        <div class="row g-4">
          <?php while ($d = $feat_devices->fetch_assoc()): ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
              <div class="device-card">
                <div class="device-img-wrap">
                  <img src="<?php echo htmlspecialchars($d['dimage']); ?>" alt="<?php echo htmlspecialchars($d['dname']); ?>" class="device-img">
                  <span class="device-badge"><?php echo htmlspecialchars($d['category']); ?></span>
                  <span class="device-status-badge"><i class="bi bi-check2"></i> Available</span>
                </div>
                <div class="device-body">
                  <small class="text-muted fw-semibold mb-1"><i class="bi bi-building"></i> <?php echo htmlspecialchars($d['company']); ?></small>
                  <h5 class="device-title" title="<?php echo htmlspecialchars($d['dname']); ?>"><?php echo htmlspecialchars($d['dname']); ?></h5>
                  <div class="device-price-row mt-3">
                    <div class="device-price">
                      ₹<?php echo number_format($d['dprice'], 2); ?> <small>/ day</small>
                    </div>
                    <a href="rentDevice.php?dno=<?php echo $d['dno']; ?>" class="btn btn-sm btn-primary">Rent Now</a>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>

    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background mt-5 border-top py-4">
    <div class="container text-center text-muted">
      <p class="mb-1">© <strong class="sitename">Device4Rent</strong>. All Rights Reserved.</p>
      <small>Need help? Contact support at <a href="mailto:support@device4rent.com">support@device4rent.com</a></small>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
