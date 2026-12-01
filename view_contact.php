<?php
session_start();
include 'connects.php';
$conn = connectdb();
$sql = "SELECT * FROM feedback ORDER BY f_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Contact Messages - Device4Rent</title>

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
      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
      </a>
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="showDevices.php">Browse Devices</a></li>
          <li class="dropdown"><a href="#"><span>Register</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="register.php">Customer Registration</a></li>
              <li><a href="vendor_register.php">Vendor Registration</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#"><span>Login</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="user_login.php">Customer Login</a></li>
              <li><a href="vendor_login.php">Vendor Login</a></li>
            </ul>
          </li>
          <li><a href="feedback_form.php">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="page-title-box">
        <h2>Contact Form Inquiries</h2>
        <p>Messages submitted through the public contact form</p>
      </div>

      <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4">
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-lg-4 col-md-6">
              <div class="card h-100 p-4 border-0 shadow-sm rounded-4 d-flex flex-column justify-content-between" style="border: 1px solid #e2e8f0 !important; background: #ffffff;">
                <div>
                  <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon me-3" style="width: 44px; height: 44px; font-size: 20px;">
                      <i class="bi bi-chat-left-dots"></i>
                    </div>
                    <div>
                      <h5 class="mb-0" style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($row['name']); ?></h5>
                      <small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small>
                    </div>
                  </div>

                  <p class="mt-2 text-secondary" style="font-size: 14.5px; line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                  </p>
                </div>

                <div class="text-end pt-3 border-top mt-3">
                  <a href="delete_contact.php?f_id=<?php echo $row['f_id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to delete this message?');">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="card p-5 text-center border-0 shadow-sm rounded-4" style="border: 1px solid #e2e8f0 !important;">
          <i class="bi bi-inbox text-muted mb-3" style="font-size: 48px;"></i>
          <h4>No Inquiries Received</h4>
          <p class="text-muted mb-0">Messages sent via the Contact page will be listed here.</p>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background mt-5">
    <div class="container footer-top py-4">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="index.php" class="logo d-flex align-items-center">
            <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
          </a>
          <p class="text-muted mt-2">Connecting device owners with verified renters for affordable, secure, and hassle-free electronic rentals.</p>
        </div>

        <div class="col-lg-3 col-6 footer-links">
          <h4>Explore</h4>
          <ul class="list-unstyled">
            <li><a href="index.php">Home</a></li>
            <li><a href="showDevices.php">Browse Devices</a></li>
            <li><a href="feedback_form.php">Contact & Support</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-contact text-center text-md-start">
          <h4>Support & Help</h4>
          <p>Karwar - 581301, Karnataka, India</p>
          <p class="mt-2"><strong>Email:</strong> <span>support@device4rent.com</span></p>
          <p><strong>Phone:</strong> <span>+91 9481112143</span></p>
        </div>
      </div>
    </div>

    <div class="container copyright text-center py-3 border-top mt-3">
      <p class="mb-0">© <strong class="sitename">Device4Rent</strong>. All Rights Reserved.</p>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
