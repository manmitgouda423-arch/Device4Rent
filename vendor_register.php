<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Vendor Registration - Device4Rent</title>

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
      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
      </a>
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="index.php#about">About</a></li>
          <li><a href="showDevices.php">Browse Devices</a></li>
          <li class="dropdown"><a href="#" class="active"><span>Register</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="register.php">Customer Registration</a></li>
              <li><a href="vendor_register.php" class="active">Vendor Registration</a></li>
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
    <div class="container py-5">
      <div class="form-card" style="max-width: 680px;">
        <div class="text-center mb-4">
          <div class="d-inline-flex p-3 rounded-circle bg-primary bg-opacity-10 text-primary mb-3">
            <i class="bi bi-shop" style="font-size: 32px;"></i>
          </div>
          <h2 style="font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Vendor Registration</h2>
          <p class="text-muted" style="font-size: 14px;">Become a partner, list your equipment, and earn recurring rental income</p>
        </div>

        <!-- Role Toggle Pills -->
        <div class="d-flex bg-light p-1 rounded-3 mb-4" style="border: 1px solid #e2e8f0;">
          <a href="register.php" class="btn btn-sm btn-light text-muted flex-fill" style="border-radius: 6px;">Customer Account</a>
          <a href="vendor_register.php" class="btn btn-sm btn-primary flex-fill" style="border-radius: 6px;">Vendor Account</a>
        </div>

        <form name="registerForm" action="vendor_register_check.php" method="POST" onsubmit="return validatePassword();">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

          <div class="row g-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Vendor / Store Name</label>
              <input type="text" class="form-control" name="name" id="name" required pattern="[A-Za-z\s]+" placeholder="Gadget Hub Rentals">
            </div>

            <div class="col-md-6">
              <label for="email" class="form-label">Business Email</label>
              <input type="email" class="form-control" name="email" id="email" required placeholder="contact@gadgethub.com">
            </div>

            <div class="col-md-6">
              <label for="phone" class="form-label">Business Phone Number</label>
              <input type="tel" class="form-control" name="phone" id="phone" required placeholder="9876543210" pattern="[0-9]{10}">
            </div>

            <div class="col-md-6">
              <label for="state" class="form-label">State</label>
              <select class="form-control" name="state" id="state" required onchange="loadCities()">
                <option value="">-- Select State --</option>
                <option value="Karnataka">Karnataka</option>
                <option value="Goa">Goa</option>
              </select>
            </div>

            <div class="col-md-12">
              <label for="city" class="form-label">City</label>
              <select class="form-control" name="city" id="city" required>
                <option value="">-- Select State First --</option>
              </select>
            </div>

            <div class="col-md-12">
              <label for="address" class="form-label">Store / Warehouse Address</label>
              <textarea class="form-control" name="address" id="address" rows="2" required placeholder="Shop number, building, street, area"></textarea>
            </div>

            <div class="col-md-6">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="password" required placeholder="Min 6 chars (letters, nums, symbols)">
            </div>

            <div class="col-md-6">
              <label for="repassword" class="form-label">Confirm Password</label>
              <input type="password" class="form-control" name="repassword" id="repassword" required placeholder="Repeat password">
            </div>
          </div>

          <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Complete Vendor Registration</button>
          </div>

          <div class="text-center mt-3" style="font-size: 14px;">
            <span class="text-muted">Already a registered vendor?</span> 
            <a href="vendor_login.php" class="fw-semibold">Log into Vendor Portal</a>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background">
    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="index.php" class="logo d-flex align-items-center">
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
          <h4>Explore</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="showDevices.php">Browse Devices</a></li>
            <li><a href="user_login.php">Customer Login</a></li>
            <li><a href="vendor_login.php">Vendor Login</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-contact text-center text-md-start">
          <h4>Support & Help</h4>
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
  <script src="assets/js/locations.js"></script>
  <script>
  function validatePassword() {
      const password = document.getElementById('password').value;
      const repassword = document.getElementById('repassword').value;

      const pwdPattern = /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[!@#$%^&*]).{6,}$/;

      if (!pwdPattern.test(password)) {
          alert('Password must be at least 6 characters and include letters, numbers, and symbols.');
          return false;
      }

      if (password !== repassword) {
          alert('Passwords do not match.');
          return false;
      }

      return true;
  }
  </script>
</body>
</html>
