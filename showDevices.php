<?php
include 'connects.php';
session_start();

$category_filter = trim($_GET['category'] ?? '');
$search_query = trim($_GET['search'] ?? '');
$sort_by = trim($_GET['sort'] ?? 'newest');

$conn = connectdb();

// Build dynamic query
$sql = "SELECT d.*, v.name AS vendor_name, v.city AS vendor_city 
        FROM add_device d 
        LEFT JOIN vendor_registration v ON (d.vid = v.email OR d.vid = CAST(v.vid AS CHAR))
        WHERE 1=1";
$params = [];
$types = "";

if (!empty($category_filter)) {
    $sql .= " AND d.category = ?";
    $params[] = $category_filter;
    $types .= "s";
}

if (!empty($search_query)) {
    $sql .= " AND (d.dname LIKE ? OR d.company LIKE ? OR d.category LIKE ?)";
    $search_param = "%" . $search_query . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

switch ($sort_by) {
    case 'price_asc':
        $sql .= " ORDER BY d.dprice ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY d.dprice DESC";
        break;
    default:
        $sql .= " ORDER BY d.dno DESC";
        break;
}

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

// Fetch total count for each category
$counts_res = $conn->query("SELECT category, COUNT(*) as cnt FROM add_device GROUP BY category");
$cat_counts = [];
$total_devices = 0;
if ($counts_res) {
    while ($c = $counts_res->fetch_assoc()) {
        $cat_counts[$c['category']] = $c['cnt'];
        $total_devices += $c['cnt'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Available Devices - Device4Rent</title>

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
  <style>
    .search-filter-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 20px 24px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
      margin-bottom: 30px;
    }
    .filter-btn {
      border-radius: 20px;
      padding: 6px 14px;
      font-size: 13px;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .filter-btn.active {
      background-color: #2563eb !important;
      color: #ffffff !important;
      border-color: #2563eb !important;
    }
    .product-meta-item {
      font-size: 13px;
      color: #64748b;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 4px;
    }
  </style>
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
          <li><a href="showDevices.php" class="active">Browse Devices</a></li>
          <?php if (isset($_SESSION['USER_NO'])): ?>
            <li><a href="userdashboard.php">User Dashboard</a></li>
            <li><a href="viewUserBooking.php">My Bookings</a></li>
            <li><a href="user_logout.php" class="text-danger">Logout</a></li>
          <?php elseif (isset($_SESSION['VID']) || isset($_SESSION['vid'])): ?>
            <li><a href="vendor_dashboard.php">Vendor Dashboard</a></li>
            <li><a href="show_perticular_vdevice.php">My Devices</a></li>
            <li><a href="vendor_logout.php" class="text-danger">Logout</a></li>
          <?php else: ?>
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
          <?php endif; ?>
          <li><a href="feedback_form.php">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-4">
      <div class="page-title-box">
        <h2>Available Electronic Gadgets</h2>
        <p>Explore all available equipment verified and ready for rental</p>
      </div>

      <!-- Search and Filter Bar -->
      <div class="search-filter-card">
        <form action="showDevices.php" method="GET" class="row g-3 align-items-center">
          <?php if (!empty($category_filter)): ?>
            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_filter); ?>">
          <?php endif; ?>

          <div class="col-lg-6 col-md-6">
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
              <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, brand (e.g. Nikon, JBL, Dell)..." value="<?php echo htmlspecialchars($search_query); ?>">
            </div>
          </div>

          <div class="col-lg-3 col-md-3">
            <select name="sort" class="form-control" onchange="this.form.submit()">
              <option value="newest" <?php echo ($sort_by === 'newest') ? 'selected' : ''; ?>>Newest Added</option>
              <option value="price_asc" <?php echo ($sort_by === 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
              <option value="price_desc" <?php echo ($sort_by === 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
            </select>
          </div>

          <div class="col-lg-3 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Apply</button>
            <?php if (!empty($search_query) || !empty($category_filter) || $sort_by !== 'newest'): ?>
              <a href="showDevices.php" class="btn btn-outline-secondary" title="Reset all filters"><i class="bi bi-x-circle"></i> Clear</a>
            <?php endif; ?>
          </div>
        </form>

        <!-- Category Pills -->
        <hr class="my-3 text-muted opacity-25">
        <div class="d-flex align-items-center flex-wrap gap-2">
          <span class="text-muted small fw-bold me-2">Category:</span>
          
          <a href="showDevices.php?<?php echo http_build_query(array_merge($_GET, ['category' => ''])); ?>" 
             class="btn btn-sm filter-btn <?php echo empty($category_filter) ? 'active' : 'btn-outline-secondary'; ?>">
            All Devices (<?php echo $total_devices; ?>)
          </a>

          <a href="showDevices.php?<?php echo http_build_query(array_merge($_GET, ['category' => 'Photography'])); ?>" 
             class="btn btn-sm filter-btn <?php echo ($category_filter === 'Photography') ? 'active' : 'btn-outline-secondary'; ?>">
            <i class="bi bi-camera me-1"></i> Photography (<?php echo $cat_counts['Photography'] ?? 0; ?>)
          </a>

          <a href="showDevices.php?<?php echo http_build_query(array_merge($_GET, ['category' => 'Music_Speaker'])); ?>" 
             class="btn btn-sm filter-btn <?php echo ($category_filter === 'Music_Speaker') ? 'active' : 'btn-outline-secondary'; ?>">
            <i class="bi bi-speaker me-1"></i> Music & Speakers (<?php echo $cat_counts['Music_Speaker'] ?? 0; ?>)
          </a>

          <a href="showDevices.php?<?php echo http_build_query(array_merge($_GET, ['category' => 'Projectors'])); ?>" 
             class="btn btn-sm filter-btn <?php echo ($category_filter === 'Projectors') ? 'active' : 'btn-outline-secondary'; ?>">
            <i class="bi bi-projector me-1"></i> Projectors (<?php echo $cat_counts['Projectors'] ?? 0; ?>)
          </a>

          <a href="showDevices.php?<?php echo http_build_query(array_merge($_GET, ['category' => 'PC_Systems'])); ?>" 
             class="btn btn-sm filter-btn <?php echo ($category_filter === 'PC_Systems') ? 'active' : 'btn-outline-secondary'; ?>">
            <i class="bi bi-laptop me-1"></i> PC &amp; Laptops (<?php echo $cat_counts['PC_Systems'] ?? 0; ?>)
          </a>

          <a href="showDevices.php?<?php echo http_build_query(array_merge($_GET, ['category' => 'Gaming'])); ?>" 
             class="btn btn-sm filter-btn <?php echo ($category_filter === 'Gaming') ? 'active' : 'btn-outline-secondary'; ?>">
            <i class="bi bi-controller me-1"></i> Gaming (<?php echo $cat_counts['Gaming'] ?? 0; ?>)
          </a>

          <a href="showDevices.php?<?php echo http_build_query(array_merge($_GET, ['category' => 'Other'])); ?>" 
             class="btn btn-sm filter-btn <?php echo ($category_filter === 'Other') ? 'active' : 'btn-outline-secondary'; ?>">
            <i class="bi bi-tablet me-1"></i> Other (<?php echo $cat_counts['Other'] ?? 0; ?>)
          </a>
        </div>
      </div>

      <!-- Products Grid -->
      <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4">
          <?php while ($row = $result->fetch_assoc()): 
            $img = !empty($row['dimage']) ? htmlspecialchars($row['dimage']) : 'assets/img/blog/blog-1.jpg';
            $city = !empty($row['vendor_city']) ? htmlspecialchars($row['vendor_city']) : 'Karwar';
            $vendor = !empty($row['vendor_name']) ? htmlspecialchars($row['vendor_name']) : 'Verified Vendor';
          ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
              <div class="device-card">
                <div class="device-img-wrap">
                  <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['dname']); ?>" class="device-img">
                  <span class="device-badge"><?php echo htmlspecialchars($row['category']); ?></span>
                  <span class="device-status-badge"><i class="bi bi-check2"></i> Available</span>
                </div>
                
                <div class="device-body">
                  <div class="product-meta-item">
                    <i class="bi bi-building"></i> <?php echo htmlspecialchars($row['company']); ?>
                  </div>
                  
                  <h3 class="device-title" title="<?php echo htmlspecialchars($row['dname']); ?>">
                    <?php echo htmlspecialchars($row['dname']); ?>
                  </h3>
                  
                  <div class="product-meta-item mt-1 mb-3">
                    <i class="bi bi-geo-alt"></i> Location: <?php echo $city; ?>
                  </div>

                  <div class="device-price-row">
                    <div class="device-price">
                      ₹<?php echo number_format($row['dprice'], 2); ?>
                      <small>/ day</small>
                    </div>
                    <a href="rentDevice.php?dno=<?php echo $row['dno']; ?>" class="btn btn-primary btn-sm px-3">
                      <i class="bi bi-bag-check me-1"></i> Rent Now
                    </a>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="card p-5 text-center border-0 shadow-sm rounded-4" style="border: 1px solid #e2e8f0 !important; background: #ffffff;">
          <i class="bi bi-search text-muted mb-3" style="font-size: 48px;"></i>
          <h4 class="fw-bold mb-2">No Matching Devices Found</h4>
          <p class="text-muted mb-4">We couldn't find any gadgets matching your filter or search keywords.</p>
          <div>
            <a href="showDevices.php" class="btn btn-primary px-4 py-2">
              <i class="bi bi-arrow-clockwise me-1"></i> View All Available Devices
            </a>
          </div>
        </div>
      <?php endif; ?>

      <?php $conn->close(); ?>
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
          <div class="social-links d-flex mt-3">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6 footer-links">
          <h4>Quick Navigation</h4>
          <ul class="list-unstyled">
            <li><a href="index.php">Home</a></li>
            <li><a href="showDevices.php">Browse Devices</a></li>
            <li><a href="user_login.php">Customer Login</a></li>
            <li><a href="vendor_login.php">Vendor Login</a></li>
            <li><a href="feedback_form.php">Contact & Support</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-contact text-center text-md-start">
          <h4>Contact & Location</h4>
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
