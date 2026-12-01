<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Contact & Feedback - Device4Rent</title>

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
          <li><a href="feedback_form.php" class="active">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <div class="container py-5">
      <div class="page-title-box">
        <h2>Get in Touch</h2>
        <p>Have questions about renting, listing equipment, or feedback? Send us a message.</p>
      </div>

      <div class="row g-4 justify-content-center">
        <!-- Contact Information Cards -->
        <div class="col-lg-5">
          <div class="row g-3">
            <div class="col-12">
              <div class="card p-3 border-0 shadow-sm rounded-3 d-flex flex-row align-items-center" style="border: 1px solid #e2e8f0 !important;">
                <div class="stat-icon me-3">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div>
                  <h6 class="mb-1" style="font-weight: 700;">Location</h6>
                  <p class="mb-0 text-muted" style="font-size: 14px;">Karwar - 581301, Uttar Kannada, Karnataka, India</p>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="card p-3 border-0 shadow-sm rounded-3 d-flex flex-row align-items-center" style="border: 1px solid #e2e8f0 !important;">
                <div class="stat-icon me-3">
                  <i class="bi bi-telephone"></i>
                </div>
                <div>
                  <h6 class="mb-1" style="font-weight: 700;">Phone / WhatsApp</h6>
                  <p class="mb-0 text-muted" style="font-size: 14px;">+91 9481112143 / +91 7411267640</p>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="card p-3 border-0 shadow-sm rounded-3 d-flex flex-row align-items-center" style="border: 1px solid #e2e8f0 !important;">
                <div class="stat-icon me-3">
                  <i class="bi bi-envelope"></i>
                </div>
                <div>
                  <h6 class="mb-1" style="font-weight: 700;">Email Support</h6>
                  <p class="mb-0 text-muted" style="font-size: 14px;">support@device4rent.com</p>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="card p-3 border-0 shadow-sm rounded-3 d-flex flex-row align-items-center" style="border: 1px solid #e2e8f0 !important;">
                <div class="stat-icon me-3">
                  <i class="bi bi-clock"></i>
                </div>
                <div>
                  <h6 class="mb-1" style="font-weight: 700;">Operational Hours</h6>
                  <p class="mb-0 text-muted" style="font-size: 14px;">Monday – Saturday, 9:00 AM – 7:00 PM</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
          <div class="card p-4 border-0 shadow-sm rounded-4" style="border: 1px solid #e2e8f0 !important; background: #ffffff;">
            <h4 class="mb-3" style="font-weight: 700; color: #0f172a;">Send us a Direct Message</h4>
            <form action="feedback_save.php" method="POST">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="name">Your Name</label>
                  <input type="text" name="name" id="name" class="form-control" placeholder="John Doe" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="email">Your Email Address</label>
                  <input type="email" class="form-control" name="email" id="email" placeholder="john@example.com" required>
                </div>

                <div class="col-12">
                  <label class="form-label" for="message">Your Message / Feedback</label>
                  <textarea class="form-control" name="message" id="message" rows="5" placeholder="Write your question, inquiry, or suggestion here..." required></textarea>
                </div>

                <div class="col-12">
                  <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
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
            <li><a href="register.php">Customer Registration</a></li>
            <li><a href="vendor_register.php">Vendor Registration</a></li>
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
</body>
</html>
