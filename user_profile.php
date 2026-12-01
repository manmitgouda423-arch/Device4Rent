<?php
session_start();
include 'connects.php';

if (!isset($_SESSION['USER_NO'])) {
    echo '<script>alert("Please login to access your profile."); window.location="user_login.php";</script>';
    exit();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_no = $_SESSION['USER_NO'];
$conn = connectdb();
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error_msg = 'Invalid request token. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($name === '' || $phone === '' || $state === '' || $city === '' || $address === '') {
            $error_msg = 'All profile fields are required.';
        } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
            $error_msg = 'Please enter a valid 10-digit phone number.';
        } else {
            $upd = $conn->prepare("UPDATE users_registration SET name = ?, phone = ?, state = ?, city = ?, address = ? WHERE user_no = ?");
            $upd->bind_param("sssssi", $name, $phone, $state, $city, $address, $user_no);
            if ($upd->execute()) {
                if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
                    $_SESSION['user']['name'] = $name;
                }
                $success_msg = 'Profile updated successfully!';
            } else {
                $error_msg = 'Failed to update profile. Please try again.';
            }
            $upd->close();
        }
    }
}

$stmt = $conn->prepare("SELECT user_no, email, name, phone, address, state, city, created_at FROM users_registration WHERE user_no = ?");
$stmt->bind_param("i", $user_no);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>My Profile - Device4Rent</title>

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
          <li><a href="user_profile.php" class="active">Profile</a></li>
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
          <h2 class="h3 fw-bold text-dark mb-1">My Profile</h2>
          <p class="text-muted mb-0">View and update your personal details and delivery address</p>
        </div>
        <a href="userdashboard.php" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
          <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
      </div>

      <div class="row g-4">
        <div class="col-lg-4">
          <div class="bg-white border rounded-4 shadow-sm p-4 text-center h-100">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3" style="width: 84px; height: 84px;">
              <i class="bi bi-person-circle" style="font-size: 46px;"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($user['name'] ?? ''); ?></h4>
            <p class="text-muted small mb-3"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">Verified Customer</span>
            <hr class="my-3">
            <div class="text-start small text-muted">
              <div class="mb-2"><i class="bi bi-telephone me-2 text-primary"></i> <?php echo htmlspecialchars($user['phone'] ?? ''); ?></div>
              <div class="mb-2"><i class="bi bi-geo-alt me-2 text-primary"></i> <?php echo htmlspecialchars(($user['city'] ?? '') . ', ' . ($user['state'] ?? '')); ?></div>
              <div><i class="bi bi-calendar3 me-2 text-primary"></i> Member since <?php echo !empty($user['created_at']) ? date('M Y', strtotime($user['created_at'])) : 'N/A'; ?></div>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="bg-white border rounded-4 shadow-sm p-4">
            <h5 class="fw-bold text-dark mb-3">Edit Profile Details</h5>

            <?php if ($success_msg !== ''): ?>
              <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div><?php echo htmlspecialchars($success_msg); ?></div>
              </div>
            <?php endif; ?>

            <?php if ($error_msg !== ''): ?>
              <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?php echo htmlspecialchars($error_msg); ?></div>
              </div>
            <?php endif; ?>

            <form action="user_profile.php" method="POST">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="name" class="form-label">Full Name</label>
                  <input type="text" class="form-control" id="name" name="name" required pattern="[A-Za-z\s]+" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
                </div>

                <div class="col-md-6">
                  <label for="email" class="form-label">Email Address</label>
                  <input type="email" class="form-control bg-light" id="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" readonly>
                </div>

                <div class="col-md-6">
                  <label for="phone" class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" id="phone" name="phone" required pattern="[0-9]{10}" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>

                <div class="col-md-6">
                  <label for="state" class="form-label">State</label>
                  <select class="form-control" id="state" name="state" required onchange="loadCities()">
                    <option value="">-- Select State --</option>
                  </select>
                </div>

                <div class="col-md-12">
                  <label for="city" class="form-label">City</label>
                  <select class="form-control" id="city" name="city" required>
                    <option value="">-- Select City --</option>
                  </select>
                </div>

                <div class="col-md-12">
                  <label for="address" class="form-label">Full Address</label>
                  <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
              </div>

              <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="userdashboard.php" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background mt-5 border-top py-4">
    <div class="container text-center text-muted">
      <small>© <strong>Device4Rent</strong>. All Rights Reserved.</small>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/locations.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const savedState = <?php echo json_encode($user['state'] ?? ''); ?>;
      const savedCity = <?php echo json_encode($user['city'] ?? ''); ?>;
      const stateSelect = document.getElementById("state");
      const citySelect = document.getElementById("city");

      if (savedState && stateSelect) {
        stateSelect.value = savedState;
        loadCities();
        if (savedCity && citySelect) {
          citySelect.value = savedCity;
        }
      }
    });
  </script>
</body>
</html>
