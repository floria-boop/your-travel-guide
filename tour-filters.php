<?php
session_start();
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$__cfg = require __DIR__ . '/config.php';
$host = $__cfg['db_host'];
$username = $__cfg['db_user'];
$password = $__cfg['db_pass'];
$dbname = $__cfg['db_name'];



// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$destination = isset($_GET['to']) ? $conn->real_escape_string($_GET['to']) : '';

if ($destination !== '') {
    // Filter locations by destination city (case-insensitive)
    $sql = "SELECT location_name, rating, explore_time, entry_ticket, location_type, experience FROM travel_blogs WHERE LOWER(city_name) = LOWER('$destination')";
} else {
    // No destination set, show no locations
    $sql = "SELECT location_name, rating, explore_time, entry_ticket, location_type, experience FROM travel_blogs WHERE 0";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
  </head>
  <body>
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Your Travel Guide - Explore</title>
    <meta name="author" content="Your Travel Guide Team" />
    <meta
      name="description"
      content="Your Travel Guide - A travel discovery web application for destinations across Pakistan"
    />
    <meta
      name="keywords"
      content="Your Travel Guide - A travel discovery web application for destinations across Pakistan"
    />
    <meta name="robots" content="INDEX,FOLLOW" />

    <!-- Mobile Specific Metas -->
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />

    <!-- Favicons - Place favicon.ico in the root directory -->
    
    <meta name="msapplication-TileColor" content="#ffffff" />
    
    <meta name="theme-color" content="#ffffff" />

    <!--==============================
	  Google Fonts
	============================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Manrope:wght@200..800&family=Montez&display=swap"
      rel="stylesheet"
    />

    <!--==============================
	    All CSS File
	============================== -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <!-- Fontawesome Icon -->
    <link rel="stylesheet" href="assets/css/fontawesome.min.css" />
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css" />

    <!-- Swiper css -->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css" />

    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/unsplash.css" />
    <link rel="icon" type="image/x-icon" href="assets/img/favicons/favicon.png">
    <link rel="shortcut icon" href="assets/img/favicons/favicon.png" type="image/x-icon" />

  </head>

  <body>
    <!--[if lte IE 9]>
      <p class="browserupgrade">
        You are using an <strong>outdated</strong> browser. Please
        <a href="https://browsehappy.com/">upgrade your browser</a> to improve
        your experience and security.
      </p>
    <![endif]-->

    <!--********************************
   		Code Start From Here 
	******************************** -->

    <!-- <div class="magic-cursor relative z-10">
      <div class="cursor"></div>
      <div class="cursor-follower"></div>
    </div> -->

    <!--==============================
     Preloader
  ==============================-->

    <!--==============================
    Sidemenu
============================== -->
    <div class="sidemenu-wrapper sidemenu-info">
      <div class="sidemenu-content">
        <button class="closeButton sideMenuCls">
          <i class="far fa-times"></i>
        </button>
        <div class="widget">
          <div class="th-widget-about">
            <div class="about-logo">
              <a href="index.php"
                ><img src="assets/img/logo2.svg" alt="Your Travel Guide"
              /></a>
            </div>
            <p class="about-text">
              Rapidiously myocardinate cross-platform intellectual capital
              model. Appropriately create interactive infrastructures
            </p>
            <div class="th-social">
              <a href="https://www.facebook.com/"
                ><i class="fab fa-facebook-f"></i
              ></a>
              <a href="https://www.twitter.com/"
                ><i class="fab fa-twitter"></i
              ></a>
              <a href="https://www.linkedin.com/"
                ><i class="fab fa-linkedin-in"></i
              ></a>
              <a href="https://www.whatsapp.com/"
                ><i class="fab fa-whatsapp"></i
              ></a>
            </div>
          </div>
        </div>
        <div class="widget">
          <h3 class="widget_title">Activities</h3>
          <div class="recent-post-wrap">
            <div class="recent-post">
              <div class="media-img">
                <a href="blog-details.html"
                  ><img
                    src="assets/img/blog/recent-post-1-1.jpg"
                    alt="Blog Image"
                /></a>
              </div>
              <div class="media-body">
                <div class="recent-post-meta">
                  <a href="blog.html"
                    ><i class="far fa-calendar"></i>24 Jun , 2024</a
                  >
                </div>
                <h4 class="post-title">
                  <a class="text-inherit" href="blog-details.html"
                    >Where Vision Meets Concrete Reality</a
                  >
                </h4>
              </div>
            </div>
            <div class="recent-post">
              <div class="media-img">
                <a href="blog-details.html"
                  ><img
                    src="assets/img/blog/recent-post-1-2.jpg"
                    alt="Blog Image"
                /></a>
              </div>
              <div class="media-body">
                <div class="recent-post-meta">
                  <a href="blog.html"
                    ><i class="far fa-calendar"></i>22 Jun , 2024</a
                  >
                </div>
                <h4 class="post-title">
                  <a class="text-inherit" href="blog-details.html"
                    >Raising the Bar in Construction.</a
                  >
                </h4>
              </div>
            </div>
          </div>
        </div>
        <div class="widget">
          <h3 class="widget_title">Get In Touch</h3>
          <div class="th-widget-contact">
            <div class="info-box_text">
              <div class="icon">
                <img src="assets/img/icon/phone.svg" alt="img" />
              </div>
              <div class="details">
                <p>
                  <a href="tel:+01234567890" class="info-box_link"
                    >+01 234 567 890</a
                  >
                </p>
                <p>
                  <a href="tel:+09876543210" class="info-box_link"
                    >+09 876 543 210</a
                  >
                </p>
              </div>
            </div>
            <div class="info-box_text">
              <div class="icon">
                <img src="assets/img/icon/envelope.svg" alt="img" />
              </div>
              <div class="details">
                <p>
                  <a href="mailto:mailinfo00@yourtravelguide.com" class="info-box_link"
                    >mailinfo00@yourtravelguide.com</a
                  >
                </p>
                <p>
                  <a href="mailto:support24@yourtravelguide.com" class="info-box_link"
                    >support24@yourtravelguide.com</a
                  >
                </p>
              </div>
            </div>
            <div class="info-box_text">
              <div class="icon">
                <img src="assets/img/icon/location-dot.svg" alt="img" />
              </div>
              <div class="details">
                <p>789 Inner Lane, Holy park, California, USA</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="popup-search-box">
      <button class="searchClose"><i class="fal fa-times"></i></button>
      <form action="#">
        <input type="text" placeholder="What are you looking for?" />
        <button type="submit"><i class="fal fa-search"></i></button>
      </form>
    </div>
    <!--==============================
    Mobile Menu
  ============================== -->
     <div class="th-menu-wrapper onepage-nav">
      <div class="th-menu-area text-center">
        <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
          <a href="index.php"
            ><img src="assets/img/logo2.svg" alt="Your Travel Guide"
          /></a>
        </div>
        <div class="th-mobile-menu">
          <ul>
            <li class="mega-menu-wrap">
              <a href="index.php">Home</a>
            </li>
            <li><a href="about.html">About Us</a></li>

            <li>
              <a href="blog.php">Our Blog</a>
            </li>
            <li>
              <a href="premium-lock.php">Tour Planner</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <!--==============================
	Header Area
==============================-->
     <header class="th-header header-layout1">
      <div class="header-top">
        <div class="container th-container">
          <div
            class="row justify-content-center justify-content-xl-between align-items-center"
          >
            <div class="col-auto d-none d-md-block">
              <div class="header-links">
                <ul></ul>
              </div>
            </div>
            <div class="col-auto">
              <div class="header-right">
                <div class="header-links">
                  <ul>
                    <!-- <li>
                      <a href="#login-form" class="popup-content"
                        >Sign In / Register<i class="fa-regular fa-user"></i
                      ></a>
                    </li> -->
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="sticky-wrapper">
        <!-- Main Menu Area -->
        <div class="menu-area">
          <div class="container th-container">
            <div class="row align-items-center justify-content-between">
              <div class="col-auto">
                <div class="header-logo">
                  <a href="index.php"
                    ><img src="assets/img/footer-logo.png" alt="Your Travel Guide"
                  /></a>
                </div>
              </div>
              <div class="col-auto me-xl-auto">
                <nav class="main-menu d-none d-xl-inline-block">
                  <ul>
                    <li class="mega-menu-wrap">
                      <a href="index.php">Home</a>
                    </li>
                    <li><a href="about.html">About Us</a></li>
                    <li>
                      <a href="blog.php">Our Blog</a>
                    </li>
                    <li>
                      <a href="premium-lock.php">Tour Planner</a>
                    </li>
                  </ul>
                </nav>
                <button type="button" class="th-menu-toggle d-block d-xl-none">
                  <i class="far fa-bars"></i>
                </button>
              </div>
              <div class="col-auto d-none d-xl-block">
                <div class="header-button">
                  <a href="discover.php" class="th-btn style3 th-icon"
                    >Start Exploring Now!</a
                  >
                  <a href="profile.php" class="th-btn" style="padding: 20px; margin:0"
                    ><i class="fas fa-user"></i></a
                  >
                </div>
              </div>
            </div>
          </div>
          <div
            class="logo-bg"
            data-mask-src="assets/img/logo_bg_mask.png"
          ></div>
        </div>
      </div>
    </header>
    <!--==============================
    Breadcumb
============================== -->
    <div class="breadcumb-wrapper" data-bg-src="assets/img/bg/explore.png">
      <div class="container">
        <div class="breadcumb-content">
          <h1 class="breadcumb-title">
            Everything you need to explore <br />
            this destination.
          </h1>
          <ul class="breadcumb-menu">
            <!-- <li><a href="index.php">Home</a></li>
            <li>Tour Details</li> -->
          </ul>
        </div>
      </div>
    </div>
    <!--==============================
tour Area
==============================-->
    <section class="space">
      <div class="container">
          <div class="row">
          <div class="col-12">
            <div class="row gy-24 gx-24">
              <?php
              // Use the previously executed $result with destination filter

              $counter = 0;
              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $counter++;
                  $locationName = htmlspecialchars($row['location_name']);
                  $rating = htmlspecialchars($row['rating']);
                  $exploreTime = htmlspecialchars($row['explore_time']);
                  $entryTicket = htmlspecialchars($row['entry_ticket']);
                  $locationType = htmlspecialchars($row['location_type']);
                  $locationUrl = "explore.php?location=" . urlencode($locationName);
                  echo '<div class="col-md-6 mb-30">';
                  echo '<div class="blog-card d-block" style="min-height: 380px; background: #f4f6fa; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 82, 204, 0.1); padding: 1.5rem; display: block; color: #0d2a66; text-decoration: none; flex-direction: column; display: flex;">';
                  echo '<div class="p-4 white-bg rounded shadow-sm h-100" style="background: white; box-shadow: none; flex: 1; display: flex; flex-direction: column; justify-content: space-between; padding: 0;">';
                  echo '<h4 class="post-title mb-2" style="margin-bottom: 1rem;"><a href="' . $locationUrl . '">' . $locationName . '</a></h4>';
                  echo '<div style="color: #0056d2; font-weight: 600; font-size: 1.1rem; margin-bottom: 0.5rem;">';
                  echo '<div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">';
                  echo '<div style="flex: 1; display: flex; align-items: center; gap: 0.25rem;"><i class="fas fa-star" style="color: #f1c40f;"></i><strong style="color: #003080;">Rating:</strong> ' . $rating . '</div>';
                  echo '<div style="flex: 1; display: flex; align-items: center; gap: 0.25rem;"><i class="fas fa-map-marker-alt" style="color: #e74c3c;"></i><strong style="color: #003080;">Type:</strong> ' . $locationType . '</div>';
                  echo '</div>';
                  echo '<div style="display: flex; justify-content: space-between;">';
                  echo '<div style="flex: 1; display: flex; align-items: center; gap: 0.25rem;"><i class="fas fa-ticket-alt" style="color: #27ae60;"></i><strong style="color: #003080;">Entry Ticket:</strong> ' . $entryTicket . '</div>';
                  echo '<div style="flex: 1; display: flex; align-items: center; gap: 0.25rem;"><i class="fas fa-clock" style="color: #2980b9;"></i><strong style="color: #003080;">Explore Time:</strong> ' . $exploreTime . '</div>';
                  echo '</div>';
                  echo '</div>';
                  echo '<p class="mb-0 text-dark" style="font-style: italic; margin-top: 1rem;">' . htmlspecialchars($row['experience']) . '</p>';
                  $btnClass = "th-btn style4 mt-3 d-inline-block";
                  echo '<a class="' . $btnClass . '" style="margin-top: auto;" href="detail-view.php?location=' . urlencode($locationName) . '">Detail View</a>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                  echo '<style>
                    .blog-card:hover {
                      transform: translateY(-4px);
                      box-shadow: 0 6px 16px rgba(0, 82, 204, 0.15);
                      background: #e9f1ff;
                      color: #0d2a66;
                      cursor: default;
                    }
                  </style>';
                }
              } else {
                echo '<p>No locations found.</p>';
              }
              ?>
            </div>
          </div>
        </div>

        <div
          class="shape-mockup about-shape movingX d-none d-xxl-block"
          data-bottom="40%"
          data-right="0%"
        >
          <img src="assets/img/normal/about-slide-img.png" alt="shape" />
        </div>
        <div
          class="shape-mockup about-rating d-none d-xxl-block"
          data-bottom="48%"
          data-right="-12%"
        >
          <i class="fa-sharp fa-solid fa-star"></i><span>4.9k</span>
        </div>
        <div
          class="shape-mockup about-emoji d-none d-xxl-block"
          data-bottom="45%"
          data-right="20%"
        >
          <img src="assets/img/icon/emoji.png" alt="" />
        </div>
        <div
          class="shape-mockup shape1 d-none d-xxl-block"
          data-bottom="55%"
          data-right="-12%"
        >
          <img src="assets/img/shape/shape_1.png" alt="shape" />
        </div>
        <div
          class="shape-mockup shape2 d-none d-xl-block"
          data-bottom="51%"
          data-right="-8%"
        >
          <img src="assets/img/shape/shape_2.png" alt="shape" />
        </div>
        <div
          class="shape-mockup shape3 d-none d-xxl-block"
          data-bottom="53%"
          data-right="-5%"
        >
          <img src="assets/img/shape/shape_3.png" alt="shape" />
        </div>
      </div>
    </section>
    <!--==============================
	Footer Area
==============================-->
    <footer class="footer-wrapper bg-title footer-layout2">
      <div class="widget-area">
        <div class="container">
          <div class="row justify-content-between">
            <div class="col-md-6 col-xl-3">
              <div class="widget footer-widget">
                <div class="th-widget-about">
                  <div class="about-logo">
                    <a href="index.php"
                      ><img src="assets/img/footer-logo.png" alt="Your Travel Guide"
                    /></a>
                  </div>
                  <p class="about-text">
                    Your Personal Guide to Every Destination!
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-auto">
              <div class="widget widget_nav_menu footer-widget">
                <h3 class="widget_title">Quick Links</h3>
                <div class="menu-all-pages-container">
                  <ul class="menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.html">About us</a></li>
                    <li><a href="blog.php">Our Blog</a></li>
                    <li><a href="premium-lock.php">Plan Your Tour</a></li>
                   
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-auto">
              <div class="widget widget_nav_menu footer-widget">
                <h3 class="widget_title">Our Policies</h3>
                <div class="menu-all-pages-container">
                  <ul class="menu">
                    <li><a href="privacy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms and Conditions</a></li>
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div
        class="shape-mockup movingX d-none d-xxl-block"
        data-top="24%"
        data-left="5%"
      >
        <img src="assets/img/shape/shape_8.png" alt="shape" />
      </div>
    </footer>

    <!--********************************
			Code End  Here 
	******************************** -->

    <!-- Scroll To Top -->
    <div class="scroll-top">
      <svg
        class="progress-circle svg-content"
        width="100%"
        height="100%"
        viewBox="-1 -1 102 102"
      >
        <path
          d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
          style="
            transition: stroke-dashoffset 10ms linear 0s;
            stroke-dasharray: 307.919, 307.919;
            stroke-dashoffset: 307.919;
          "
        ></path>
      </svg>
    </div>
    <!--==============================
modal Area  
==============================-->
    <!-- <div id="login-form" class="popup-login-register mfp-hide">
      <ul class="nav" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
          <button
            class="nav-menu"
            id="pills-home-tab"
            data-bs-toggle="pill"
            data-bs-target="#pills-home"
            type="button"
            role="tab"
            aria-controls="pills-home"
            aria-selected="false"
          >
            Login
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button
            class="nav-menu active"
            id="pills-profile-tab"
            data-bs-toggle="pill"
            data-bs-target="#pills-profile"
            type="button"
            role="tab"
            aria-controls="pills-profile"
            aria-selected="true"
          >
            Register
          </button>
        </li>
      </ul>
      <div class="tab-content" id="pills-tabContent">
        <div
          class="tab-pane fade"
          id="pills-home"
          role="tabpanel"
          aria-labelledby="pills-home-tab"
        >
          <h3 class="box-title mb-30">Sign in to your account</h3>
          <div class="th-login-form">
            <form
              action="mail.php"
              method="POST"
              class="login-form ajax-contact"
            >
              <div class="row">
                <div class="form-group col-12">
                  <label>Username or email</label>
                  <input
                    type="text"
                    class="form-control"
                    name="email"
                    id="email"
                    required="required"
                  />
                </div>
                <div class="form-group col-12">
                  <label>Password</label>
                  <input
                    type="password"
                    class="form-control"
                    name="pasword"
                    id="pasword"
                    required="required"
                  />
                </div>

                <div class="form-btn mb-20 col-12">
                  <button class="th-btn btn-fw th-radius2">Send Message</button>
                </div>
              </div>
              <div id="forgot_url">
                <a href="my-account.html">Forgot password?</a>
              </div>
              <p class="form-messages mb-0 mt-3"></p>
            </form>
          </div>
        </div>
        <div
          class="tab-pane fade active show"
          id="pills-profile"
          role="tabpanel"
          aria-labelledby="pills-profile-tab"
        >
          <h3 class="th-form-title mb-30">Sign in to your account</h3>
          <form action="mail.php" method="POST" class="login-form ajax-contact">
            <div class="row">
              <div class="form-group col-12">
                <label>Username*</label>
                <input
                  type="text"
                  class="form-control"
                  name="usename"
                  id="usename"
                  required="required"
                />
              </div>
              <div class="form-group col-12">
                <label>First name*</label>
                <input
                  type="text"
                  class="form-control"
                  name="firstname"
                  id="firstname"
                  required="required"
                />
              </div>
              <div class="form-group col-12">
                <label>Last name*</label>
                <input
                  type="text"
                  class="form-control"
                  name="lastname"
                  id="lastname"
                  required="required"
                />
              </div>
              <div class="form-group col-12">
                <label for="new_email">Your email*</label>
                <input
                  type="text"
                  class="form-control"
                  name="new_email"
                  id="new_email"
                  required="required"
                />
              </div>
              <div class="form-group col-12">
                <label for="new_email_confirm">Confirm email*</label>
                <input
                  type="text"
                  class="form-control"
                  name="new_email_confirm"
                  id="new_email_confirm"
                  required="required"
                />
              </div>
              <div class="statement">
                <span class="register-notes"
                  >A password will be emailed to you.</span
                >
              </div>

              <div class="form-btn mt-20 col-12">
                <button class="th-btn btn-fw th-radius2">Sign up</button>
              </div>
            </div>
            <p class="form-messages mb-0 mt-3"></p>
          </form>
        </div>
      </div>
    </div> -->

    <!--==============================
    All Js File
============================== -->
    <!-- Jquery -->
    <!-- Jquery -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <!-- Swiper Js -->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!-- Bootstrap -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Magnific Popup -->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!-- Counter Up -->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <!-- Range Slider -->
    <script src="assets/js/jquery-ui.min.js"></script>
    <!-- imagesloaded -->
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <!-- isotope -->
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <!-- gsap -->
    <script src="assets/js/gsap.min.js"></script>

    <!-- circle-progress -->
    <script src="assets/js/circle-progress.js"></script>

    <script src="assets/js/matter.min.js"></script>
    <script src="assets/js/matterjs-custom.js"></script>

    <!-- nice select -->
    <script src="assets/js/nice-select.min.js"></script>

    <!-- Main Js File -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/unsplash.js"></script>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        document
          .getElementById("exploreButton")
          .addEventListener("click", function () {
            let location = document
              .getElementById("locationInput")
              .value.trim();
            if (location === "") {
              alert("Please enter a location.");
              return;
            }

            // Update content dynamically
            fetchLocationImages(location);
            fetchHistoricalFacts(location);
            fetchVlogs(location);
            fetchNearbyPlaces(location);
            fetchActivities(location);
            fetchWeather(location);
            initMap(location);
          });
      });

      // ✅ Fetch Images through unspash, the code is in unsplash.js

      // ✅ Fetch Historical Facts
      document.addEventListener("DOMContentLoaded", function () {
        // ✅ Get location from URL
        const urlParams = new URLSearchParams(window.location.search);
        const location = urlParams.get("location");

        if (location) {
          document.getElementById("selectedLocation").innerText = location; // Update UI with the location name
          fetchHistoricalFacts(location); // Fetch history dynamically
        } else {
          document.getElementById("historySection").innerHTML =
            "<p>No location selected.</p>";
        }
      });

      // ✅ Function to fetch extended history from Wikipedia
      async function fetchHistoricalFacts(location) {
        let wikiAPI = `https://en.wikipedia.org/w/api.php?action=query&prop=extracts&exintro&explaintext&format=json&origin=*&titles=${encodeURIComponent(
          location
        )}`;

        try {
          let response = await fetch(wikiAPI);
          if (!response.ok) throw new Error("Failed to fetch historical data.");

          let data = await response.json();
          let pages = data.query.pages;
          let pageId = Object.keys(pages)[0]; // Get the first page ID
          let historyContent = pages[pageId].extract;

          let historyText = document.getElementById("historyText");
          let additionalHistoryText = document.getElementById(
            "additionalHistoryText"
          );
          let wikiLink = document.getElementById("wikiLink");

          if (historyContent) {
            let paragraphs = historyContent.split("\n");
            let firstParagraph = paragraphs.slice(0, 2).join(" "); // First 2 paragraphs
            let secondParagraph = paragraphs.slice(2, 4).join(" "); // Next 2 paragraphs

            historyText.innerHTML = firstParagraph;
            additionalHistoryText.innerHTML = secondParagraph;

            wikiLink.href = `https://en.wikipedia.org/wiki/${encodeURIComponent(
              location
            )}`;
            wikiLink.style.display = "block"; // Show "Read More" button
          } else {
            historyText.innerHTML = "No historical information found.";
            additionalHistoryText.innerHTML = "";
            wikiLink.style.display = "none";
          }
        } catch (error) {
          console.error("Error fetching history:", error);
          document.getElementById("historyText").innerHTML =
            "Error loading history.";
          document.getElementById("wikiLink").style.display = "none";
        }
      }

      // ✅ Fetch YouTube Vlogs
      async function fetchVlogs(location) {
        const apiKey = "AIzaSyAGuyAziaksrYlJZmcJrUUXAsLrSlVqgHM";
        const query = `${location} travel vlog`;
        const youtubeAPI = `https://www.googleapis.com/youtube/v3/search?part=snippet&q=${encodeURIComponent(
          query
        )}&key=${apiKey}&type=video&maxResults=10`;

        try {
          let response = await fetch(youtubeAPI);
          let data = await response.json();

          let vlogContainer = document.getElementById("vlogContainer");
          vlogContainer.innerHTML = ""; // Clear previous content

          let validVideos = [];
          let videoIds = [];

          // Collect video IDs for filtering
          for (let video of data.items) {
            let videoId = video.id.videoId;
            let videoTitle = video.snippet.title;

            // **Skip Shorts** (if title contains "Shorts" or is very short)
            if (videoTitle.toLowerCase().includes("shorts")) continue;

            videoIds.push(videoId);
          }

          // **Get video details for filtering**
          let detailsAPI = `https://www.googleapis.com/youtube/v3/videos?part=contentDetails&id=${videoIds.join(
            ","
          )}&key=${apiKey}`;
          let detailsResponse = await fetch(detailsAPI);
          let detailsData = await detailsResponse.json();

          for (let i = 0; i < detailsData.items.length; i++) {
            let duration = detailsData.items[i].contentDetails.duration;
            let videoId = detailsData.items[i].id;

            // **Remove Shorts (less than 60 seconds)**
            if (duration.includes("M") || duration.includes("H")) {
              validVideos.push(videoId);
            }

            // **Limit to 4 working videos**
            if (validVideos.length >= 4) break;
          }

          // **Display the valid vlogs**
          if (validVideos.length > 0) {
            for (let videoId of validVideos) {
              let videoHTML = `
                    <div class="col-md-6">
                        <div class="tour-gallery-card">
                            <div class="gallery-img global-img">
                                <iframe width="100%" height="250" src="https://www.youtube.com/embed/${videoId}" 
                                    frameborder="0" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                `;
              vlogContainer.innerHTML += videoHTML;
            }
          } else {
            vlogContainer.innerHTML =
              "<p>No working vlogs found for this location.</p>";
          }
        } catch (error) {
          console.error("Error fetching YouTube vlogs:", error);
          vlogContainer.innerHTML = "<p>Failed to load vlogs.</p>";
        }
      }

      // **Trigger vlogs fetching when the page loads**
      document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);
        const location = urlParams.get("location");

        if (location) {
          fetchVlogs(location);
        }
      });

      // ✅ Fetch Nearby Landmarks
      async function fetchNearbyPlaces(location) {
        let placesAPI = `https://maps.googleapis.com/maps/api/place/textsearch/json?query=landmarks+in+${location}&key=YOUR_GOOGLE_PLACES_API_KEY`;
        try {
          let response = await fetch(placesAPI);
          let data = await response.json();
          let nearbyContainer = document.getElementById("nearbyLandmarks");
          nearbyContainer.innerHTML = "";
          data.results.slice(0, 5).forEach((place) => {
            nearbyContainer.innerHTML += `<li>${place.name}</li>`;
          });
        } catch (error) {
          console.error("Error fetching nearby places:", error);
        }
      }

      // ✅ Fetch Activities
      async function fetchActivities(location) {
        let tripAdvisorAPI = `https://api.tripadvisor.com/api/v1/activities?location=${location}&key=YOUR_TRIPADVISOR_API_KEY`;
        try {
          let response = await fetch(tripAdvisorAPI);
          let data = await response.json();
          let activitiesContainer = document.getElementById("activitiesWidget");
          activitiesContainer.innerHTML = "";
          data.data.slice(0, 5).forEach((activity) => {
            activitiesContainer.innerHTML += `<li>${activity.name}</li>`;
          });
        } catch (error) {
          console.error("Error fetching activities:", error);
        }
      }

      // ✅ Fetch Weather Report
      
      // ✅ Fetch Weather Report
        document.addEventListener("DOMContentLoaded", function () {
          const urlParams = new URLSearchParams(window.location.search);
          const destination = urlParams.get("to");
          const API_KEY = "6767ff2bc72deba1aa1b9ceae7736821";
        
          if (destination) {
            fetch(`https://api.openweathermap.org/data/2.5/weather?q=${encodeURIComponent(destination)}&appid=${API_KEY}&units=metric`)
              .then(res => res.json())
              .then(data => {
                if (data && data.main && data.weather) {
                  const temp = data.main.temp;
                  const desc = data.weather[0].description;
                  const icon = data.weather[0].icon;
                  document.getElementById("destinationWeatherBox").innerHTML = `
                    <div style="display:flex;align-items:center;gap:8px;">
                      <img src="https://openweathermap.org/img/wn/${icon}@2x.png" alt="${desc}" style="width:40px;height:40px;">
                      <div>
                        <strong>${destination}</strong><br>
                        ${temp}°C, ${desc}
                      </div>
                    </div>
                  `;
                } else {
                  document.getElementById("destinationWeatherBox").innerText = "Weather not available.";
                }
              })
              .catch(() => {
                document.getElementById("destinationWeatherBox").innerText = "Error loading weather.";
              });
          } else {
            document.getElementById("destinationWeatherBox").innerText = "No destination selected.";
          }
        });


      // ✅ Initialize Google Map
      function initMap(location) {
        let googleMapAPI = `https://maps.googleapis.com/maps/api/geocode/json?address=${location}&key=YOUR_GOOGLE_MAPS_API_KEY`;
        fetch(googleMapAPI)
          .then((response) => response.json())
          .then((data) => {
            if (data.results.length > 0) {
              let { lat, lng } = data.results[0].geometry.location;
              let map = new google.maps.Map(document.getElementById("map"), {
                center: { lat, lng },
                zoom: 12,
              });
              new google.maps.Marker({
                position: { lat, lng },
                map,
                title: location,
              });
            }
          })
          .catch((error) => console.error("Error initializing map:", error));
      }
    </script>

    <!-- filter script -->
    <script>
      const locationTypeCheckboxes = document.querySelectorAll(
        'input[name="location_type[]"]'
      );
      const activityGroups = document.querySelectorAll(".activity-group");

      function updateActivityVisibility() {
        const selectedTypes = Array.from(locationTypeCheckboxes)
          .filter((cb) => cb.checked)
          .map((cb) => cb.value);

        activityGroups.forEach((group) => {
          const groupType = group.getAttribute("data-type");
          group.style.display = selectedTypes.includes(groupType)
            ? "block"
            : "none";
        });
      }

      locationTypeCheckboxes.forEach((cb) => {
        cb.addEventListener("change", updateActivityVisibility);
      });

      // Initial update on page load
      updateActivityVisibility();
    </script>
  </body>
</html>
