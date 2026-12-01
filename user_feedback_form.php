<?php
session_start();
include 'connects.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_email = '';
$user_name = '';
if (isset($_SESSION['USER_NO'])) {
    $conn = connectdb();
    $u_stmt = $conn->prepare("SELECT email, name FROM users_registration WHERE user_no = ?");
    $u_stmt->bind_param("i", $_SESSION['USER_NO']);
    $u_stmt->execute();
    $u_res = $u_stmt->get_result();
    if ($u_row = $u_res->fetch_assoc()) {
        $user_email = $u_row['email'];
        $user_name = $u_row['name'];
    }
    $u_stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Customer Feedback & Review - Device4Rent</title>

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
          <li><a href="viewUserBooking.php">Bookings</a></li>
          <li><a href="return_device.php">Return</a></li>
          <li><a href="user_profile.php">Profile</a></li>
          <li><a href="user_feedback_form.php" class="active">Feedback</a></li>
          <?php if (isset($_SESSION['USER_NO'])): ?>
            <li><a href="user_logout.php" class="text-danger">Logout</a></li>
          <?php else: ?>
            <li><a href="user_login.php">Login</a></li>
          <?php endif; ?>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="page-title-box">
        <h2>Submit Your Rental Review</h2>
        <p>Tell us and our vendor partners about your equipment rental experience</p>
      </div>

      <div class="form-card" style="max-width: 600px;">
        <div class="text-center mb-4">
          <div class="d-inline-flex p-3 rounded-circle bg-primary bg-opacity-10 text-primary mb-3">
            <i class="bi bi-star-fill" style="font-size: 30px;"></i>
          </div>
          <h4 class="fw-bold mb-1">How was your rental experience?</h4>
          <p class="text-muted small">Your feedback helps improve our gadget catalog and vendor service</p>
        </div>

        <form name="feedbackForm" action="user_feedback_save.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

          <div class="mb-3">
            <label class="form-label" for="name">Your Name</label>
            <input type="text" class="form-control" name="name" id="name" required pattern="[A-Za-z\s]+" placeholder="John Doe" value="<?php echo htmlspecialchars($user_name); ?>" />
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">Your Email Address</label>
            <input type="email" class="form-control" name="email" id="email" required placeholder="john@example.com" value="<?php echo htmlspecialchars($user_email); ?>" />
          </div>

          <div class="mb-3">
            <label for="rating" class="form-label">Service & Device Rating</label>
            <select name="rating" id="rating" class="form-control" required>
              <option value="">-- Choose Rating --</option>
              <option value="5" selected>⭐⭐⭐⭐⭐ 5 - Excellent Experience</option>
              <option value="4">⭐⭐⭐⭐ 4 - Very Good</option>
              <option value="3">⭐⭐⭐ 3 - Average</option>
              <option value="2">⭐⭐ 2 - Needs Improvement</option>
              <option value="1">⭐ 1 - Unsatisfactory</option>
            </select>
          </div>

          <div class="mb-4">
            <label for="message" class="form-label">Your Review & Comments</label>
            <textarea name="message" id="message" class="form-control" rows="4" required placeholder="Describe condition of gadget, vendor communication, delivery punctuality..."></textarea>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" name="submit" class="btn btn-primary btn-lg">Publish Review</button>
            <a href="userdashboard.php" class="btn btn-outline-secondary">Return to Dashboard</a>
          </div>
        </form>
      </div>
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
