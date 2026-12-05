<!-- PHP Code -->
<?php
session_start();
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';
require_once 'classes/AddPlace.php';

$session = new SessionManager();
$session->checkLogin();

$db = new Database();
$addPlace = new AddPlace($db->getConnection(), $session);
$message = $addPlace->message;

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = $db->getConnection();
    if ($conn) {
        $country_name = $conn->real_escape_string($_POST['country_name'] ?? '');
        $city_name = $conn->real_escape_string($_POST['city_name'] ?? '');
        $location_name = $conn->real_escape_string($_POST['location_name'] ?? '');
        $location_type = $conn->real_escape_string($_POST['location_type'] ?? '');
        $rating = $conn->real_escape_string($_POST['rating'] ?? '');
        $entry_ticket = $conn->real_escape_string($_POST['entry_ticket'] ?? '');
        $explore_time = $conn->real_escape_string($_POST['explore_time'] ?? '');
        $accessibility_rating = $conn->real_escape_string($_POST['accessibility_rating'] ?? '');
        $activities = isset($_POST['activities']) ? implode(',', array_map([$conn, 'real_escape_string'], $_POST['activities'])) : '';
        $experience = $conn->real_escape_string($_POST['experience'] ?? '');

        $sql = "INSERT INTO travel_blogs (country_name, city_name, location_name, location_type, rating, entry_ticket, explore_time, accessibility_rating, activities, experience) VALUES ('$country_name', '$city_name', '$location_name', '$location_type', '$rating', '$entry_ticket', '$explore_time', '$accessibility_rating', '$activities', '$experience')";

        if ($conn->query($sql)) {
            $_SESSION['message'] = "Your blog has been submitted successfully.";
            header("Location: blog.php");
            exit;
        } else {
            // Optionally, you can set an error message here or leave it blank
            header("Location: blog.php");
            exit;
        }
    } else {
        // Optionally, you can set an error message here or leave it blank
        header("Location: blog.php");
        exit;
    }
}

// Fetch blogs from ravel_blogs table using mysqli
$blogs = [];
$conn = $db->getConnection();
if ($conn) {
$query = "SELECT id, location_name, city_name, country_name, location_type, SUBSTRING(experience, 1, 150) AS excerpt FROM travel_blogs ORDER BY id DESC LIMIT 4";
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $blogs[] = $row;
        }
        $result->free();
    } else {
        echo "SQL query error: " . htmlspecialchars($conn->error);
    }
} else {
    echo "Database connection error.";
}


?>
<?php
// Removed duplicate message display near the top of the page
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Your Travel Guide - Blog</title>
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
    <link
      rel="icon"
      type="image/png"
      sizes="16x16"
      href="assets/img/favicons/favicon.png"
    />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <meta
      name="msapplication-TileImage"
      content="assets/img/favicons/ms-icon-144x144.png"
    />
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
    <style>
      /* Custom styles for blog cards */
      #blog-list .blog-card {
        background: #f4f6fa;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 82, 204, 0.1);
        padding: 1.5rem;
        display: block;
        color: #0d2a66;
        text-decoration: none;
      }
      /* Add subtle hover effect for non-clickable blocks */
      #blog-list .blog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0, 82, 204, 0.15);
        background: #e9f1ff;
        color: #0d2a66;
        cursor: default;
      }
      #blog-list .post-title {
        font-weight: 700;
        font-size: 1.4rem;
        margin-bottom: 0.5rem;
        color: #004e89; /* Theme blue */
      }
      #blog-list .text-muted small {
        font-weight: 600;
        color: #004e89;
      }
      #blog-list .text-muted strong {
        color: #003080;
      }
      #blog-list p.mb-0 {
        font-size: 1rem;
        color: #1a1a1a;
      }
      .white-bg{
          background-color: white;
      }
      @media (max-width: 767px) {
        #blog-list .col-md-6 {
          flex: 0 0 100%;
          max-width: 100%;
        }
      }
    </style>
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
          <h3 class="widget_title">Recent Posts</h3>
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
                  <a href="blog.php"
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
                  <a href="blog.php"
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
    <div class="breadcumb-wrapper" data-bg-src="assets/img/bg/blog.png">
      <div class="container">
        <div class="breadcumb-content">
          <h1 class="breadcumb-title">Our Blogs</h1>
          <ul class="breadcumb-menu">
            <!-- <li><a href="index.php">Home</a></li>
            <li>Our Blogs</li> -->
          </ul>
        </div>
      </div>
    </div>
    <!--Success Message-->
<?php
if (isset($_SESSION['message'])) {
  echo '<div class="alert alert-info text-center mb-4">' . $_SESSION['message'] . '</div>';
  unset($_SESSION['message']);
}
?>
    <!--==============================
Blog Area
==============================-->
    <section class="pt-60 pb-40">
      <div class="container">
        <div class="text-center mb-40">
          <h2 class="sec-title mt-5">Traveler Blogs</h2>
          <p class="sec-text">Explore real stories from real places</p>
        </div>

        <div class="row" id="blog-list">
          <?php if (!empty($blogs)): ?>
          <?php foreach ($blogs as $blog): ?>
              <div class="col-md-6 mb-30">
                <div
                  class="blog-card d-block"
                >
                  <div class="p-4 white-bg rounded shadow-sm h-100">
                    <h4 class="post-title mb-2"><?= htmlspecialchars($blog['location_name']) ?></h4>
                    <p class="text-muted small">
                      <strong>City:</strong> <?= htmlspecialchars($blog['city_name']) ?> |
                      <strong>Country:</strong> <?= htmlspecialchars($blog['country_name']) ?> |
                      <strong>Type:</strong> <?= htmlspecialchars($blog['location_type']) ?>
                    </p>
                    <p class="mb-0 text-dark"><?= htmlspecialchars($blog['excerpt']) ?>...</p>
                  </div>
                </div>
              </div>
          <?php endforeach; ?>
          <?php else: ?>
            <p>No blogs found.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <!-- Submit blog section  -->
    <section class="pt-60 pb-60">
      <div class="container">
        <div class="blog-form-wrapper">
          <section class="pt-60 pb-60">
            <div class="container">
              <div class="text-center mb-30">
                <h2 class="sec-title pt-5">Share Your Travel Experience</h2>
                <p class="sec-text pb-5">
                  Tell us about the amazing places you've explored!
                </p>
              </div>
              <form class="form-style" action="" method="post" id="blogForm">
                <div class="row">
                  <!-- Country Name -->
                  <div class="col-md-6 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Country Name</label
                    >
                    <input
                      type="hidden"
                      name="country_name"
                      value="Pakistan"
                    />
                    <input
                      type="text"
                      class="form-control"
                      value="Pakistan"
                      readonly
                    />
                  </div>

                  <!-- City Name -->
                  <div class="col-md-6 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >City Name</label
                    >
                    <input
                      type="text"
                      class="form-control"
                      name="city_name"
                      id="city_name"
                      placeholder="Lahore, Islamabad etc"
                      required
                    />
                    <div id="city-error" style="color: red; display: none; margin-top: 5px;">
                      Please enter a valid city in Pakistan.
                    </div>
                  </div>
                  <!-- Location Name -->
                  <div class="col-md-6 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Location Name</label
                    >
                    <input
                      type="text"
                      class="form-control"
                      name="location_name"
                      id="location_name"
                      placeholder="Lahore Fort, Faisal Mosque etc"
                      required
                    />
                    <div id="location-error" style="color: red; display: none; margin-top: 5px;">
                      Location Name must contain alphabets.
                    </div>
                  </div>

                  <!-- Type of Location -->
                  <div class="col-md-6 mb-20">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Select Location Type</label
                    >
                    <select class="form-select" name="location_type" required>
                      <option value="">- Select -</option>
                      <option>Historical</option>
                      <option>Adventure</option>
                      <option>Nature-Based</option>
                      <option>Cultural</option>
                    </select>
                  </div>

                  <!-- Rating -->
                  <div class="col-md-6 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Rate this Location (1 to 5)</label
                    >
                    <select class="form-select" name="rating" required>
                      <option value="">- Select Rating -</option>
                      <option>1</option>
                      <option>2</option>
                      <option>3</option>
                      <option>4</option>
                      <option>5</option>
                    </select>
                  </div>

                  <!-- Entry Ticket Cost -->
                  <div class="col-md-6 mb-4">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Entry Ticket Price (if any) <span class="text-muted">(PKR)</span></label
                    >
                    <div class="input-group">
                      <span class="input-group-text">PKR</span>
                      <input
                        type="text"
                        class="form-control"
                        name="entry_ticket"
                        id="entry_ticket"
                        placeholder="e.g. 300"
                      />
                    </div>
                    <div id="entry-ticket-error" style="color: red; display: none; margin-top: 5px;">
                      Please enter a valid price in digits only.
                    </div>
                  </div>

                  <!-- Explore Time -->
                  <div class="col-md-6 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >How much time is needed to explore?</label
                    >
                    <select class="form-select" name="explore_time" required>
                      <option value="">- Select Time -</option>
                      <option>1 hour or less</option>
                      <option>2–3 hours</option>
                      <option>Half day</option>
                      <option>Full day</option>
                      <option>2 days</option>
                      <option>3 days</option>
                    </select>
                  </div>

                  <!-- Accessibility Rating -->
                  <div class="col-md-6 mb-4">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Accessibility Rating</label
                    >
                    <select
                      class="form-select"
                      name="accessibility_rating"
                      required
                    >
                      <option value="">- Select Accessibility Rating -</option>
                      <option>1 (Very Difficult)</option>
                      <option>2</option>
                      <option>3 (Moderate)</option>
                      <option>4</option>
                      <option>5 (Very Easy)</option>
                    </select>
                  </div>

                  <!-- Actvities -->
                  <div class="col-12 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Select Activities Available at this Location:</label
                    >
                    <div class="activity-groups row g-3">
                      <!-- Historical Activities -->
                      <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                          <div class="card-header bg-light">
                            <h6 class="mb-0 blog-form-h6">
                              Historical Activities
                            </h6>
                          </div>
                          <div class="card-body">
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Museum Visit"
                                id="museum"
                              /><label class="form-check-label" for="museum"
                                >Museum Visit</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Historical Site Tour"
                                id="site-tour"
                              /><label class="form-check-label" for="site-tour"
                                >Historical Site Tour</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Guided Heritage Walk"
                                id="heritage"
                              /><label class="form-check-label" for="heritage"
                                >Guided Heritage Walk</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Castle or Fort Visit"
                                id="fort"
                              /><label class="form-check-label" for="fort"
                                >Castle or Fort Visit</label
                              >
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Adventure Activities -->
                      <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                          <div class="card-header bg-light">
                            <h6 class="mb-0 blog-form-h6">
                              Adventure Activities
                            </h6>
                          </div>
                          <div class="card-body">
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Jet Skiing"
                                id="jet-ski"
                              /><label class="form-check-label" for="jet-ski"
                                >Jet Skiing</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Paragliding"
                                id="paragliding"
                              /><label
                                class="form-check-label"
                                for="paragliding"
                                >Paragliding</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Zip Lining"
                                id="zip"
                              /><label class="form-check-label" for="zip"
                                >Zip Lining</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="ATV Riding"
                                id="atv"
                              /><label class="form-check-label" for="atv"
                                >ATV Riding</label
                              >
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Nature-Based Activities -->
                      <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                          <div class="card-header bg-light">
                            <h6 class="mb-0 blog-form-h6">
                              Nature-Based Activities
                            </h6>
                          </div>
                          <div class="card-body">
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Hiking"
                                id="hiking"
                              /><label class="form-check-label" for="hiking"
                                >Hiking</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Camping"
                                id="camping"
                              /><label class="form-check-label" for="camping"
                                >Camping</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Boating"
                                id="boating"
                              /><label class="form-check-label" for="boating"
                                >Boating</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Waterfall Visit"
                                id="waterfall"
                              /><label class="form-check-label" for="waterfall"
                                >Waterfall Visit</label
                              >
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Cultural Activities -->
                      <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm">
                          <div class="card-header bg-light">
                            <h6 class="mb-0 blog-form-h6">
                              Cultural Activities
                            </h6>
                          </div>
                          <div class="card-body">
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Local Food Tasting"
                                id="food"
                              /><label class="form-check-label" for="food"
                                >Local Food Tasting</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Festival Participation"
                                id="festival"
                              /><label class="form-check-label" for="festival"
                                >Festival Participation</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Handicraft Shopping"
                                id="handicraft"
                              /><label class="form-check-label" for="handicraft"
                                >Handicraft Shopping</label
                              >
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="checkbox"
                                name="activities[]"
                                value="Cultural Dance or Music Show"
                                id="dance"
                              /><label class="form-check-label" for="dance"
                                >Cultural Dance or Music Show</label
                              >
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Blog Experience -->
                  <div class="col-12 mb-30">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label"
                      >Describe Your Experience</label
                    >
                    <textarea
                      name="experience"
                      rows="6"
                      class="form-control"
                      placeholder="Describe your experience..."
                      required
                    ></textarea>
                  </div>

                  <!-- Submit Button -->
                  <div class="col-12 text-center">
                    <button type="submit" class="th-btn">
                      Submit Your Blog
                    </button>
                  </div>
                  <?php if (isset($_SESSION['message'])): ?>
                    <div id="submission-alert" class="alert alert-info mt-3" role="alert" style="max-width: 600px; margin: 1rem auto 0 auto; position: relative; z-index: 1050;">
                      <?= htmlspecialchars($_SESSION['message']) ?>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                  <?php endif; ?>
                </div>
              </form>
            </div>
          </section>
        </div>
      </div>
    </section>
    <script>
      /*
      // Auto-hide alert after 5 seconds
      window.addEventListener('DOMContentLoaded', (event) => {
        const alert = document.getElementById('submission-alert');
        if (alert) {
          setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
          }, 5000);
        }
      });
      */
    </script>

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

    <!-- form script -->
    <script>
      const locationTypeSelect = document.querySelector(
        'select[name="location_type"]'
      );
      const activityGroups = document.querySelectorAll(
        ".activity-groups .card"
      );
      const allCheckboxes = document.querySelectorAll(
        '.activity-groups input[type="checkbox"]'
      );

      let userSelectedActivities = false;

      // 1. Detect if user manually clicks any checkbox
      allCheckboxes.forEach((cb) => {
        cb.addEventListener("change", () => {
          userSelectedActivities = true;
        });
      });

      // 2. Location Type Change Handler
      locationTypeSelect.addEventListener("change", function () {
        const selectedType = this.value;

        // Reset all checkboxes if user previously selected activities
        if (userSelectedActivities) {
          allCheckboxes.forEach((cb) => {
            cb.checked = false;
          });
          userSelectedActivities = false;
          alert("Location type changed. Please select your activities again.");
        }

        // Loop through all activity cards
        activityGroups.forEach((card) => {
          const heading = card.querySelector(".card-header h6").textContent;

          const isMatch = heading
            .toLowerCase()
            .includes(selectedType.toLowerCase());

          // Enable/Disable checkboxes inside
          const checkboxes = card.querySelectorAll('input[type="checkbox"]');
          checkboxes.forEach((cb) => {
            cb.disabled = !isMatch;
            cb.closest(".form-check").style.opacity = isMatch ? "1" : "0.5";
          });
        });
      });

      // Pakistani cities array 
      const pakistaniCities = [
        "Islamabad",
        "Karachi",
        "Lahore",
        "Faisalabad",
        "Rawalpindi",
        "Multan",
        "Peshawar",
        "Quetta",
        "Sialkot",
        "Gujranwala",
        "Bahawalpur",
        "Sargodha",
        "Sukkur",
        "Hunza",
        "Naran",
        "Murree",
        "Kaghan",
        "Larkana",
        "Sheikhupura",
        "Rahim Yar Khan",
        "Jhang",
        "Dera Ghazi Khan",
        "Mardan",
        "Kasur",
        "Okara",
        "Wah Cantonment",
        "Chiniot",
        "Mingora",
        "Muzaffarabad",
        "Gujrat",
        "Sahiwal",
        "Kamoke",
        "Burewala",
        "Khanewal",
        "Jhelum",
        "Chakwal",
        "Tando Adam",
        "Mirpur Khas",
        "Nawabshah",
        "Jacobabad",
        "Dadu",
        "Khuzdar",
        "Lodhran",
        "Shikarpur",
        "Mandi Bahauddin",
        "Vehari",
        "Kotri",
        "Chishtian",
        "Karak",
        "Swabi",
        "Haripur",
        "Bannu",
        "Dera Ismail Khan",
        "Kohat",
        "Tank",
        "Zhob",
        "Gwadar",
        "Skardu",
        "Gilgit",
        "Chilas",
        "Khairpur",
        "Jacobabad",
        "Nowshera",
        "Mianwali",
        "Attock",
        "Sadiqabad",
        "Kashmore",
        "Jaccobabad"
      ];

      // Form validation for city name
      const blogForm = document.getElementById("blogForm");
      const cityInput = document.getElementById("city_name");
      const cityError = document.getElementById("city-error");
      const locationError = document.getElementById("location-error");
      const locationInput = document.querySelector('input[name="location_name"]');
      const entryTicketInput = document.getElementById("entry_ticket");
      const entryTicketError = document.getElementById("entry-ticket-error");

      blogForm.addEventListener("submit", function (event) {
        const cityValue = cityInput.value.trim();
        if (!pakistaniCities.includes(cityValue)) {
          event.preventDefault();
          cityError.style.display = "block";
          cityInput.focus();
          return;
        } else {
          cityError.style.display = "none";
        }

        // Validate location_name: must contain alphabets (and digits/characters)
        const locationValue = locationInput.value.trim();
        const locationValid = /[a-zA-Z]/.test(locationValue);
        if (!locationValid) {
          event.preventDefault();
          locationError.style.display = "block";
          locationInput.focus();
    return;
  } else {
    locationError.style.display = "none";
        }

        // Validate entry_ticket: must be digits only or empty
        const entryTicketValue = entryTicketInput.value.trim();
        if (entryTicketValue !== "" && !/^\d+$/.test(entryTicketValue)) {
          event.preventDefault();
          entryTicketError.style.display = "block";
          entryTicketInput.focus();
          return;
        } else {
          entryTicketError.style.display = "none";
        }
      });
    </script>
  </body>
</html>
