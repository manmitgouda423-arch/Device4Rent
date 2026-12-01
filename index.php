<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Device4Rent - Rent Cameras, Laptops, Audio & Tech Gear</title>
  <meta name="description" content="Affordable electronics and gadget rental platform for creators, students, and professionals.">

  <!-- Favicons -->
  <link href="assets/img/device4rent-logo.png" rel="icon">
  <link href="assets/img/device4rent-logo.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    .hero-banner {
      background: #0f172a;
      color: #ffffff;
      padding: 120px 0 90px 0;
      position: relative;
      overflow: hidden;
      min-height: 540px;
      display: flex;
      align-items: center;
    }
    .hero-bg-layer {
      position: absolute;
      inset: -24px;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      transition: background-image 0.6s ease, transform 0.18s ease-out;
      will-change: transform;
      z-index: 0;
    }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(105deg, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.76) 55%, rgba(15, 23, 42, 0.48) 100%);
      z-index: 1;
    }
    .hero-spotlight {
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(600px circle at var(--mx, 70%) var(--my, 40%), rgba(59, 130, 246, 0.22), transparent 60%);
      z-index: 1;
      transition: opacity 0.3s ease;
    }
    .hero-glass-card {
      background: rgba(15, 23, 42, 0.65);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 18px;
      padding: 20px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
      transition: transform 0.25s ease, border-color 0.25s ease;
    }
    .hero-glass-card:hover {
      transform: translateY(-4px);
      border-color: rgba(96, 165, 250, 0.5);
    }
    .hero-bg-switcher {
      display: inline-flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 24px;
    }
    .hero-bg-pill {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #e2e8f0;
      border-radius: 999px;
      padding: 6px 14px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .hero-bg-pill:hover,
    .hero-bg-pill.active {
      background: #2563eb;
      border-color: #3b82f6;
      color: #ffffff;
    }
    .feature-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 28px;
      transition: all 0.25s ease;
      height: 100%;
    }
    .feature-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
      border-color: #cbd5e1;
    }
    .feature-icon-wrap {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      background: #eff6ff;
      color: #2563eb;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      margin-bottom: 18px;
    }
  </style>
</head>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/device4rent-logo.png" alt="Device4Rent">
      </a>
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="showDevices.php">Browse Devices</a></li>
          <li class="dropdown"><a href="#"><span>Portals</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="userdashboard.php">Customer Dashboard</a></li>
              <li><a href="vendor_dashboard.php">Vendor Dashboard</a></li>
            </ul>
          </li>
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

  <main class="main" style="padding-top: 0;">
    <!-- Interactive Hero Banner with Background Image & Text -->
    <section class="hero-banner" id="heroBanner">
      <div class="hero-bg-layer" id="heroBgLayer" style="background-image: url('assets/img/hero-bg-new.avif');"></div>
      <div class="hero-overlay"></div>
      <div class="hero-spotlight" id="heroSpotlight"></div>

      <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center gy-4">
          <div class="col-lg-7">
            <span class="badge bg-primary px-3 py-2 mb-3" id="heroBadge" style="font-size: 13px; font-weight: 600;">
              <i class="bi bi-lightning-charge-fill me-1"></i> The Smart Way to Access Tech
            </span>
            <h1 class="text-white mb-3" id="heroTitle" style="font-size: 44px; font-weight: 800; line-height: 1.2;">
              Rent Top Electronic Devices &amp; Equipment on Demand
            </h1>
            <p class="text-light text-opacity-75 mb-4" id="heroSubtitle" style="font-size: 18px; max-width: 600px;">
              Access high-end DSLR cameras, studio speakers, 4K projectors, and performance laptops at affordable daily rental prices. No expensive investments needed.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a href="showDevices.php" class="btn btn-primary btn-lg px-4 py-3">
                <i class="bi bi-grid-fill me-2"></i> Browse Devices
              </a>
              <a href="vendor_register.php" class="btn btn-outline-light btn-lg px-4 py-3">
                <i class="bi bi-shop me-2"></i> Become a Vendor
              </a>
            </div>

            <div class="hero-bg-switcher" role="group" aria-label="Interactive hero scenes">
              <button type="button" class="hero-bg-pill active"
                data-bg="assets/img/hero-bg-new.avif"
                data-preview="assets/img/tech-workspace.jpg"
                data-badge="The Smart Way to Access Tech"
                data-title="Rent Top Electronic Devices &amp; Equipment on Demand"
                data-subtitle="Access high-end DSLR cameras, studio speakers, 4K projectors, and performance laptops at affordable daily rental prices. No expensive investments needed."
                data-card-title="All-in-One Tech Rentals"
                data-card-meta="Cameras • Laptops • Audio • Projectors"
                data-card-link="showDevices.php">
                <i class="bi bi-stars me-1"></i> Tech Workspace
              </button>
              <button type="button" class="hero-bg-pill"
                data-bg="uploads/gaming_rog_laptop.jpg"
                data-preview="uploads/gaming_racing_wheel.jpg"
                data-badge="Next-Gen Consoles, VR &amp; Gaming Gear"
                data-title="Level Up with PlayStation 5, VR &amp; Gaming Laptops"
                data-subtitle="Rent Sony PS5, ASUS ROG Strix laptops, Meta Quest 3 VR headsets, Nintendo Switch OLED, and racing wheels at affordable daily rates."
                data-card-title="Gaming Gadgets"
                data-card-meta="Starting from ₹400 / day"
                data-card-link="showDevices.php?category=Gaming">
                <i class="bi bi-controller me-1"></i> Gaming Gadgets
              </button>
              <button type="button" class="hero-bg-pill"
                data-bg="uploads/device_685866dd2a7de5.62685342.png"
                data-preview="uploads/device_685867bdeedb49.50761171.jpg"
                data-badge="Pro Photography &amp; Filmmaking"
                data-title="Capture Every Moment with Flagship Cameras"
                data-subtitle="Book Nikon Z8, Canon EOS R, and studio lenses by the day for shoots, weddings, and travel projects."
                data-card-title="Photography Gear"
                data-card-meta="Starting from ₹450 / day"
                data-card-link="showDevices.php?category=Photography">
                <i class="bi bi-camera me-1"></i> Photography
              </button>
              <button type="button" class="hero-bg-pill"
                data-bg="uploads/device_68559c5b005781.49045782.jpg"
                data-preview="uploads/device_68528ac933ee20.87946976.jpg"
                data-badge="Events, Presentations &amp; Sound"
                data-title="Power Your Events with 4K Projectors &amp; Audio"
                data-subtitle="Rent JBL PartyBox speakers, portable boAt audio, and bright Full HD / 4K projectors with doorstep delivery."
                data-card-title="Audio &amp; Projectors"
                data-card-meta="Starting from ₹250 / day"
                data-card-link="showDevices.php?category=Projectors">
                <i class="bi bi-projector me-1"></i> Audio &amp; Cinema
              </button>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="hero-glass-card text-center">
              <img src="assets/img/tech-workspace.jpg" id="heroPreviewImg" alt="Gadget Rentals" class="img-fluid rounded-3 mb-3" style="max-height: 270px; width: 100%; object-fit: cover;">
              <div class="d-flex justify-content-between align-items-center text-start">
                <div>
                  <h5 class="text-white fw-bold mb-1" id="heroCardTitle">All-in-One Tech Rentals</h5>
                  <small class="text-light text-opacity-75" id="heroCardMeta">Cameras • Laptops • Audio • Projectors</small>
                </div>
                <a href="showDevices.php" id="heroCardLink" class="btn btn-sm btn-primary px-3">
                  Explore <i class="bi bi-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Why Choose Us / Features -->
    <section id="about" class="py-5" style="background: #ffffff;">
      <div class="container py-4">
        <div class="page-title-box">
          <h2>Why Choose Device4Rent?</h2>
          <p>We provide a streamlined, reliable, and secure platform connecting gadget owners with renters</p>
        </div>

        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="feature-card">
              <div class="feature-icon-wrap">
                <i class="bi bi-shield-check"></i>
              </div>
              <h5 class="fw-bold mb-2">Verified Equipment</h5>
              <p class="text-muted mb-0" style="font-size: 14px;">Every gadget listed by our registered vendors is tested and confirmed in working order.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3">
            <div class="feature-card">
              <div class="feature-icon-wrap">
                <i class="bi bi-calendar2-week"></i>
              </div>
              <h5 class="fw-bold mb-2">Flexible Durations</h5>
              <p class="text-muted mb-0" style="font-size: 14px;">Rent for a day, a weekend, or multiple weeks. Pay transparent daily rates with no hidden fees.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3">
            <div class="feature-card">
              <div class="feature-icon-wrap">
                <i class="bi bi-truck"></i>
              </div>
              <h5 class="fw-bold mb-2">Doorstep Delivery</h5>
              <p class="text-muted mb-0" style="font-size: 14px;">Vendors deliver the equipment directly to your event venue, office, or home location.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3">
            <div class="feature-card">
              <div class="feature-icon-wrap">
                <i class="bi bi-cash-stack"></i>
              </div>
              <h5 class="fw-bold mb-2">Monetize Your Tech</h5>
              <p class="text-muted mb-0" style="font-size: 14px;">Have unused camera gear or laptops? List them as a vendor and generate recurring passive income.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Browse by Category Section -->
    <section id="categories" class="py-5" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
      <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
          <div>
            <h2 class="mb-1" style="font-weight: 700; color: #0f172a;">Browse by Device Category</h2>
            <p class="text-muted mb-0">Choose a category to explore available rental gear</p>
          </div>
          <a href="showDevices.php" class="btn btn-outline-primary">
            View All Categories <i class="bi bi-grid ms-1"></i>
          </a>
        </div>

        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-6">
          <?php
          $categories = [
              [
                  'slug' => 'Photography',
                  'title' => 'Photography',
                  'desc' => 'DSLR, mirrorless cameras & lenses',
                  'img' => 'uploads/device_685867bdeedb49.50761171.jpg',
                  'icon' => 'bi-camera'
              ],
              [
                  'slug' => 'Music_Speaker',
                  'title' => 'Music & Speakers',
                  'desc' => 'Party speakers & studio audio',
                  'img' => 'uploads/device_68528ac933ee20.87946976.jpg',
                  'icon' => 'bi-speaker'
              ],
              [
                  'slug' => 'Projectors',
                  'title' => 'Projectors',
                  'desc' => '4K home cinema & office projectors',
                  'img' => 'uploads/device_68559c5b005781.49045782.jpg',
                  'icon' => 'bi-projector'
              ],
              [
                  'slug' => 'PC_Systems',
                  'title' => 'PC & Laptops',
                  'desc' => 'Workstations, desktops & laptops',
                  'img' => 'uploads/device_6854068af308f4.64312057.jpg',
                  'icon' => 'bi-laptop'
              ],
              [
                  'slug' => 'Gaming',
                  'title' => 'Gaming',
                  'desc' => 'Consoles, VR headsets & racing wheels',
                  'img' => 'uploads/gaming_ps5.jpg',
                  'icon' => 'bi-controller'
              ],
              [
                  'slug' => 'Other',
                  'title' => 'Other Electronics',
                  'desc' => 'Smartwatches, tablets & accessories',
                  'img' => 'assets/img/portfolio/product-1.jpg',
                  'icon' => 'bi-smartwatch'
              ],
          ];

          foreach ($categories as $cat): ?>
            <div class="col">
              <a href="showDevices.php?category=<?php echo urlencode($cat['slug']); ?>" class="text-decoration-none">
                <div class="device-card">
                  <div class="device-img-wrap" style="height: 170px;">
                    <img src="<?php echo htmlspecialchars($cat['img']); ?>" alt="<?php echo htmlspecialchars($cat['title']); ?>" class="device-img" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                  </div>
                  <div class="device-body text-center">
                    <h5 class="device-title mb-1" style="font-size: 16px;">
                      <i class="bi <?php echo $cat['icon']; ?> text-primary me-1"></i>
                      <?php echo htmlspecialchars($cat['title']); ?>
                    </h5>
                    <p class="text-muted mb-0" style="font-size: 13px;"><?php echo htmlspecialchars($cat['desc']); ?></p>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Featured Devices Section -->
    <section id="featured-devices" class="py-5" style="background: #ffffff; border-top: 1px solid #e2e8f0;">
      <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
          <div>
            <h2 class="mb-1" style="font-weight: 700; color: #0f172a;">Featured Gadgets</h2>
            <p class="text-muted mb-0">Browse our recently added high-demand tech equipment</p>
          </div>
          <a href="showDevices.php" class="btn btn-outline-primary">
            Explore All Devices <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>

        <div class="row g-4">
          <?php
          include_once 'connects.php';
          $conn = connectdb();
          $feat_sql = "SELECT * FROM add_device ORDER BY dno DESC LIMIT 4";
          $feat_res = $conn->query($feat_sql);
          if ($feat_res && $feat_res->num_rows > 0) {
              while ($d = $feat_res->fetch_assoc()) {
                  $img = !empty($d['dimage']) ? htmlspecialchars($d['dimage']) : 'assets/img/blog/blog-1.jpg';
                  echo '
                  <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="device-card">
                      <div class="device-img-wrap">
                        <img src="' . $img . '" alt="' . htmlspecialchars($d["dname"]) . '">
                        <span class="device-badge">' . htmlspecialchars($d["category"]) . '</span>
                      </div>
                      <div class="device-body">
                        <small class="text-muted fw-semibold">' . htmlspecialchars($d["company"]) . '</small>
                        <h5 class="device-title">' . htmlspecialchars($d["dname"]) . '</h5>
                        <div class="device-price-row">
                          <div class="device-price">
                            ₹' . number_format($d["dprice"], 2) . ' <small>/ day</small>
                          </div>
                          <a href="rentDevice.php?dno=' . $d["dno"] . '" class="btn btn-primary btn-sm px-3">
                            Rent Now
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>';
              }
          }
          $conn->close();
          ?>
        </div>
      </div>
    </section>

    <!-- Call To Action -->
    <section class="py-5 bg-primary text-white text-center">
      <div class="container py-3">
        <h2 class="text-white fw-bold mb-3">Own Technology Equipment?</h2>
        <p class="text-white text-opacity-75 mb-4 mx-auto" style="max-width: 600px;">
          Join dozens of vendors earning with Device4Rent. It takes less than 2 minutes to register your store and list your devices.
        </p>
        <a href="vendor_register.php" class="btn btn-light btn-lg px-4 fw-semibold text-primary">
          Start Listing Today
        </a>
      </div>
    </section>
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
          <h4>Quick Navigation</h4>
          <ul>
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
    (function () {
      const hero = document.getElementById('heroBanner');
      const bgLayer = document.getElementById('heroBgLayer');
      const spotlight = document.getElementById('heroSpotlight');
      const pills = document.querySelectorAll('.hero-bg-pill');

      const heroBadge = document.getElementById('heroBadge');
      const heroTitle = document.getElementById('heroTitle');
      const heroSubtitle = document.getElementById('heroSubtitle');
      const heroPreviewImg = document.getElementById('heroPreviewImg');
      const heroCardTitle = document.getElementById('heroCardTitle');
      const heroCardMeta = document.getElementById('heroCardMeta');
      const heroCardLink = document.getElementById('heroCardLink');

      if (hero && bgLayer) {
        hero.addEventListener('mousemove', function (e) {
          const rect = hero.getBoundingClientRect();
          const x = (e.clientX - rect.left) / rect.width;
          const y = (e.clientY - rect.top) / rect.height;
          const moveX = (0.5 - x) * 20;
          const moveY = (0.5 - y) * 14;
          bgLayer.style.transform = `translate3d(${moveX}px, ${moveY}px, 0) scale(1.04)`;
          if (spotlight) {
            spotlight.style.setProperty('--mx', `${x * 100}%`);
            spotlight.style.setProperty('--my', `${y * 100}%`);
          }
        });

        hero.addEventListener('mouseleave', function () {
          bgLayer.style.transform = 'translate3d(0, 0, 0) scale(1)';
        });
      }

      function activatePill(pill) {
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        bgLayer.style.backgroundImage = `url('${pill.dataset.bg}')`;
        heroBadge.innerHTML = `<i class="bi bi-lightning-charge-fill me-1"></i> ${pill.dataset.badge}`;
        heroTitle.textContent = pill.dataset.title;
        heroSubtitle.textContent = pill.dataset.subtitle;
        heroPreviewImg.src = pill.dataset.preview;
        heroCardTitle.textContent = pill.dataset.cardTitle;
        heroCardMeta.textContent = pill.dataset.cardMeta;
        heroCardLink.href = pill.dataset.cardLink;
      }

      pills.forEach(pill => {
        pill.addEventListener('click', () => activatePill(pill));
      });
    })();
  </script>
</body>
</html>
