<?php
session_start();
include 'connects.php';

if (!isset($_SESSION['USER_NO'])) {
    if (isset($_GET['dno'])) {
        $_SESSION['DNO'] = intval($_GET['dno']);
    }
    echo '<script>alert("Please login first as a user to rent a device."); window.location="user_login.php";</script>';
    exit();
}

if (isset($_GET['dno'])) {
    $_SESSION['DNO'] = intval($_GET['dno']);
}

if (!isset($_SESSION['DNO'])) {
    echo '<script>alert("Please select a device to rent."); window.location="showDevices.php";</script>';
    exit();
}

$conn = connectdb();
$device_stmt = $conn->prepare("SELECT * FROM add_device WHERE dno = ?");
$device_stmt->bind_param("i", $_SESSION['DNO']);
$device_stmt->execute();
$device_result = $device_stmt->get_result();
$device = $device_result->fetch_assoc();
$device_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Book Device - Device4Rent</title>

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
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">
      <a href="userdashboard.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
      </a>
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="userdashboard.php">Dashboard</a></li>
          <li><a href="showDevices.php">Browse Devices</a></li>
          <li><a href="viewUserBooking.php">My Bookings</a></li>
          <li><a href="user_feedback_form.php">Feedback</a></li>
          <li><a href="user_logout.php">Logout</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="page-title-box">
        <h2>Confirm Your Rental</h2>
        <p>Review the gadget details and provide booking & delivery information</p>
      </div>

      <div class="form-card" style="max-width: 650px;">
        <?php if ($device): ?>
        <div class="d-flex align-items-center p-3 mb-4 rounded-3" style="background: #f1f5f9; border: 1px solid #e2e8f0;">
          <?php if (!empty($device['dimage'])): ?>
            <img src="<?php echo htmlspecialchars($device['dimage']); ?>" alt="<?php echo htmlspecialchars($device['dname']); ?>" style="width: 85px; height: 85px; object-fit: cover; border-radius: 10px; margin-right: 18px; border: 1px solid #cbd5e1;">
          <?php endif; ?>
          <div class="flex-grow-1">
            <span class="badge bg-primary mb-1"><?php echo htmlspecialchars($device['category']); ?></span>
            <h5 class="mb-1" style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($device['dname']); ?></h5>
            <p class="mb-0 text-muted" style="font-size: 13px;">Brand: <strong><?php echo htmlspecialchars($device['company']); ?></strong></p>
            <div class="text-primary mt-1" style="font-weight: 700; font-size: 16px;">
              ₹<?php echo number_format($device['dprice'], 2); ?> <span class="text-muted" style="font-size: 12px; font-weight: normal;">/ day</span>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <form name="registerForm" action="rentDevice_save.php" method="POST">
          <div class="mb-3">
            <label for="book_date" class="form-label">Rental Start Date</label>
            <input type="date" class="form-control" name="book_date" id="book_date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
          </div>

          <div class="mb-3">
            <label for="duration" class="form-label">Duration (in Days)</label>
            <input type="number" class="form-control" name="duration" id="duration" placeholder="e.g. 3" min="1" max="90" required value="1" oninput="updateEstimate()">
            <small class="text-muted" id="estimate_text">Estimated Total: ₹<?php echo number_format($device['dprice'], 2); ?></small>
          </div>

          <div class="mb-3">
            <label for="address" class="form-label">Delivery Address / Destination</label>
            <textarea class="form-control" name="address" id="address" rows="3" placeholder="Enter your full street address, city, and pin code" required></textarea>
          </div>

          <div class="mb-4">
            <label for="paytype" class="form-label">Payment Method</label>
            <select class="form-control" id="paytype" name="paytype" required>
              <option value="">-- Choose Payment Method --</option>
              <option value="Cash on Delivery" selected>Cash on Delivery (Pay upon arrival)</option>
              <option value="Online / UPI">Online / UPI</option>
              <option value="Net Banking">Net Banking</option>
            </select>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" name="submit" class="btn btn-primary btn-lg">Confirm & Place Booking</button>
            <a href="showDevices.php" class="btn btn-outline-secondary">Choose Different Device</a>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background">
    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="userdashboard.php" class="logo d-flex align-items-center">
            <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
          </a>
          <p>Online tech and gadget rental portal providing accessible and affordable equipment for creators, professionals, and tech enthusiasts.</p>
          <div class="social-links d-flex mt-4">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6 footer-links">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="userdashboard.php">Dashboard</a></li>
            <li><a href="showDevices.php">Browse Devices</a></li>
            <li><a href="viewUserBooking.php">My Bookings</a></li>
            <li><a href="user_feedback_form.php">Leave Feedback</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-contact text-center text-md-start">
          <h4>Need Assistance?</h4>
          <p>Karwar - 581301, Karnataka, India</p>
          <p class="mt-3"><strong>Email:</strong> <span>support@device4rent.com</span></p>
          <p><strong>Phone:</strong> <span>+91 9481112143</span></p>
        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <strong class="sitename">Device4Rent</strong>. All Rights Reserved</p>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    const dailyPrice = <?php echo floatval($device['dprice']); ?>;
    function updateEstimate() {
      const days = parseInt(document.getElementById('duration').value) || 0;
      const total = (days * dailyPrice).toFixed(2);
      document.getElementById('estimate_text').innerText = 'Estimated Total: ₹' + total + ' (' + days + ' days)';
    }
  </script>
</body>
</html>
