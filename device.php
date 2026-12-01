<?php
session_start();
if (!isset($_SESSION['VID']) && !isset($_SESSION['vid'])) {
    echo '<script>alert("Unauthorized access. Please login as vendor."); window.location="vendor_login.php";</script>';
    exit();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Add Device - Device4Rent</title>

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
          <li><a href="showBooking.php">Bookings</a></li>
          <li><a href="device.php" class="active">+ Add Device</a></li>
          <li><a href="view_user_feedback.php">Feedbacks</a></li>
          <li><a href="vendor_logout.php" class="text-danger">Logout</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="page-title-box">
        <h2>List a New Electronic Device</h2>
        <p>Add gadgets and equipment to your inventory to start earning rental income</p>
      </div>

      <div class="form-card" style="max-width: 620px;">
        <form name="registerForm" action="device_check.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
          
          <div class="mb-3">
            <label class="form-label" for="category">Category</label>
            <select class="form-control" id="category" name="category" required onchange="loadDnames()">
              <option value="">-- Select Category --</option>
              <option value="Photography">Photography (Cameras, Drones, Lenses)</option>
              <option value="Music_Speaker">Music & Speakers (Audio, PA Systems, Monitors)</option>
              <option value="Projectors">Projectors (Home Cinema, 4K Projectors, Screens)</option>
              <option value="PC_Systems">PC & Laptops (Gaming Laptops, Workstations)</option>
              <option value="Gaming">Gaming (Consoles, VR Headsets, Racing Wheels)</option>
              <option value="Other">Other Electronics (Tablets, Phones, Action Cams)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label" for="dname">Device Name / Model</label>
            <input type="text" class="form-control" id="dname" name="dname" list="dname_list" placeholder="Type or select model (e.g. Sony Alpha A7 III)..." required autocomplete="off" />
            <datalist id="dname_list"></datalist>
            <small class="text-muted">You can choose from popular suggestions or type your custom device name.</small>
          </div>

          <div class="mb-3">
            <label class="form-label" for="company">Manufacturer / Brand</label>
            <input type="text" class="form-control" id="company" name="company" placeholder="e.g. Sony, Canon, Dell, JBL, Apple" required />
          </div>

          <div class="mb-3">
            <label class="form-label" for="dprice">Daily Rent Price (₹ / day)</label>
            <div class="input-group">
              <span class="input-group-text bg-light">₹</span>
              <input type="number" step="0.01" min="1" class="form-control" id="dprice" name="dprice" placeholder="e.g. 500" required />
              <span class="input-group-text bg-light text-muted">/ day</span>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label" for="dimage">Device Photo</label>
            <input type="file" class="form-control" name="dimage" id="dimage" accept="image/*" required>
            <small class="text-muted">Upload a clear product photo (JPG, PNG, or GIF up to 2MB).</small>
          </div>
          
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg">Publish Listing</button>
            <a href="show_perticular_vdevice.php" class="btn btn-outline-secondary">Cancel and Return</a>
          </div>
        </form>
      </div>
    </div>
  </main>

  <footer id="footer" class="footer position-relative light-background mt-5 border-top py-4">
    <div class="container text-center text-muted">
      <small>© <strong>Device4Rent</strong> Vendor Portal. All Rights Reserved.</small>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
  function loadDnames() {
      const category = document.getElementById("category").value;
      const dlist = document.getElementById("dname_list");
      dlist.innerHTML = '';

      const dnames = {
          "Photography": ["Canon EOS 1500D", "Nikon D3500", "Sony Alpha A7 IV", "Phase One XF", "Fujifilm X-T4", "DJI Mini 3 Pro", "GoPro Hero 11"],
          "Music_Speaker": ["Boat Stone 1500", "JBL PartyBox 310", "Marshall Stanmore II", "Sony Extra Bass SRS-XB43", "Yamaha Studio Monitors"],
          "Projectors": ["Epson Full HD Home Cinema", "Sony 4K HDR Projector", "Nebula Capsule Smart Projector", "BenQ 1080p Theater"],
          "PC_Systems": ["Dell Latitude i7", "Lenovo ThinkPad X1", "HP Pavilion Gaming", "Asus ROG Strix", "Apple MacBook Pro M3"],
          "Other": ["Apple iPad Pro 12.9", "Samsung Galaxy Tab S9", "Apple iPhone 15 Pro", "Oculus Quest 2 VR"]
      };

      if (dnames[category]) {
          dnames[category].forEach(c => {
              const opt = document.createElement("option");
              opt.value = c;
              dlist.appendChild(opt);
          });
      }
  }
  </script>
</body>
</html>
