
<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

$session = new SessionManager();
$session->checkLogin();

class Explore {
    private $conn;

    public function __construct($dbConn) {
        $this->conn = $dbConn;
        $this->handleAjaxRequest();
    }

    private function handleAjaxRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax']) && $_POST['ajax'] == '1') {
            header('Content-Type: application/json');

            $city = isset($_POST['city']) ? $this->conn->real_escape_string($_POST['city']) : '';
            $location_types = isset($_POST['location_types']) ? $_POST['location_types'] : [];
            $activities = isset($_POST['activities']) ? $_POST['activities'] : [];

            if (empty($city) && empty($location_types) && empty($activities)) {
                echo json_encode(['error' => 'No filters provided']);
                exit();
            }

            $sql = "SELECT DISTINCT location_name FROM travel_blogs WHERE 1=1";

            if (!empty($city)) {
                $sql .= " AND city_name LIKE '%$city%'";
            }

            if (!empty($location_types)) {
                $escaped_types = array_map(function($type) {
                    return "'" . $this->conn->real_escape_string($type) . "'";
                }, $location_types);
                $types_list = implode(',', $escaped_types);
                $sql .= " AND location_type IN ($types_list)";
            }

            if (!empty($activities)) {
                $activity_conditions = [];
                foreach ($activities as $activity) {
                    $escaped_activity = $this->conn->real_escape_string($activity);
                    $activity_conditions[] = "FIND_IN_SET('$escaped_activity', activities)";
                }
                if (count($activity_conditions) > 0) {
                    $sql .= " AND (" . implode(" OR ", $activity_conditions) . ")";
                }
            }

            $sql .= " LIMIT 1";

            $result = $this->conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo json_encode(['location_name' => $row['location_name']]);
            } else {
                echo json_encode(['error' => 'No matching location found']);
            }

            $this->conn->close();
            exit();
        }
    }
}

$db = new Database();
$explore = new Explore($db->getConnection());
?>


<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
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
    <link rel="stylesheet" href="assets/css/unsplash.css" />
    
    <!-- leaflet -->
    <!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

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
          <div class="col-xxl-8 col-lg-7">
            <div class="tour-page-single">
              <!-- picturs section -->
              <section class="image-gallery">
                <h3 class="page-title mb-30">
                  Explore Stunning Views of <span id="location-name"></span>
                </h3>
                <div class="image-container">
                  <div id="image-gallery" class="row">
                    <!-- Images from Unsplash API will be dynamically inserted here -->
                  </div>
                </div>
              </section>

              <!-- history section -->
              <div class="page-content">
                <h2 class="box-title mt-5">
                  History of <span id="selectedLocation">the location</span>
                </h2>

                <p class="box-text mb-30" id="historyText">
                  Loading historical facts...
                </p>

                <p class="box-text mb-50" id="additionalHistoryText">
                  <!-- Additional info will be inserted here -->
                </p>

                <a
                  id="wikiLink"
                  href="#"
                  target="_blank"
                  class="th-btn"
                  style="display: none"
                  >Read More on Wikipedia</a
                >
              </div>
            </div>
          </div>
          <div class="col-xxl-4 col-lg-5">
            <aside class="sidebar-area">
              <!-- <div class="widget widget_search">
                <form class="search-form">
                  <input type="text" placeholder="Search" />
                  <button type="submit"><i class="far fa-search"></i></button>
                </form>
              </div> -->
              <div class="widget widget_categories">
                <h3 class="widget_title">Filter by Location Type</h3>
                <form id="locationTypeFilter">
                  <div class="filter-list">
                    <div class="form-check mb-2">
                      <input
                        class="form-check-input"
                        type="checkbox"
                        id="filter-historical"
                        name="location_type[]"
                        value="Historical"
                      />
                      <label class="form-check-label" for="filter-historical"
                        >Historical</label
                      >
                    </div>
                    <div class="form-check mb-2">
                      <input
                        class="form-check-input"
                        type="checkbox"
                        id="filter-adventure"
                        name="location_type[]"
                        value="Adventure"
                      />
                      <label class="form-check-label" for="filter-adventure"
                        >Adventure</label
                      >
                    </div>
                    <div class="form-check mb-2">
                      <input
                        class="form-check-input"
                        type="checkbox"
                        id="filter-natural"
                        name="location_type[]"
                        value="Natural"
                      />
                      <label class="form-check-label" for="filter-natural"
                        >Natural</label
                      >
                    </div>
                    <div class="form-check">
                      <input
                        class="form-check-input"
                        type="checkbox"
                        id="filter-cultural"
                        name="location_type[]"
                        value="Cultural"
                      />
                      <label class="form-check-label" for="filter-cultural"
                        >Cultural</label
                      >
                    </div>
                  </div>
                </form>
              </div>
              <!-- activities filter -->
              <div class="widget widget_categories mt-4">
                <h3 class="widget_title">Filter by Activities</h3>

                <!-- Historical Activities -->
                <div class="activity-group filter-list" data-type="Historical">
                  <h6 class="fw-bold mb-2">Historical Activities</h6>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="museum"
                      name="activities[]"
                      value="Museum Visit"
                    /><label class="form-check-label" for="museum"
                      >Museum Visit</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="site-tour"
                      name="activities[]"
                      value="Historical Site Tour"
                    /><label class="form-check-label" for="site-tour"
                      >Historical Site Tour</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="heritage"
                      name="activities[]"
                      value="Guided Heritage Walk"
                    /><label class="form-check-label" for="heritage"
                      >Guided Heritage Walk</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="fort"
                      name="activities[]"
                      value="Castle or Fort Visit"
                    /><label class="form-check-label" for="fort"
                      >Castle or Fort Visit</label
                    >
                  </div>
                </div>

                <!-- Adventure Activities -->
                <div class="activity-group filter-list" data-type="Adventure">
                  <h6 class="fw-bold mt-3 mb-2">Adventure Activities</h6>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="jet"
                      name="activities[]"
                      value="Jet Skiing"
                    /><label class="form-check-label" for="jet"
                      >Jet Skiing</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="para"
                      name="activities[]"
                      value="Paragliding"
                    /><label class="form-check-label" for="para"
                      >Paragliding</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="zip"
                      name="activities[]"
                      value="Zip Lining"
                    /><label class="form-check-label" for="zip"
                      >Zip Lining</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="atv"
                      name="activities[]"
                      value="ATV Riding"
                    /><label class="form-check-label" for="atv"
                      >ATV Riding</label
                    >
                  </div>
                </div>

                <!-- Nature-Based Activities -->
                <div class="activity-group filter-list" data-type="Natural">
                  <h6 class="fw-bold mt-3 mb-2">Nature-Based Activities</h6>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="hiking"
                      name="activities[]"
                      value="Hiking"
                    /><label class="form-check-label" for="hiking"
                      >Hiking</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="camping"
                      name="activities[]"
                      value="Camping"
                    /><label class="form-check-label" for="camping"
                      >Camping</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="boating"
                      name="activities[]"
                      value="Boating"
                    /><label class="form-check-label" for="boating"
                      >Boating</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="waterfall"
                      name="activities[]"
                      value="Waterfall Visit"
                    /><label class="form-check-label" for="waterfall"
                      >Waterfall Visit</label
                    >
                  </div>
                </div>

                <!-- Cultural Activities -->
                <div class="activity-group filter-list" data-type="Cultural">
                  <h6 class="fw-bold mt-3 mb-2">Cultural Activities</h6>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="food"
                      name="activities[]"
                      value="Local Food Tasting"
                    /><label class="form-check-label" for="food"
                      >Local Food Tasting</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="festival"
                      name="activities[]"
                      value="Festival Participation"
                    /><label class="form-check-label" for="festival"
                      >Festival Participation</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="handicraft"
                      name="activities[]"
                      value="Handicraft Shopping"
                    /><label class="form-check-label" for="handicraft"
                      >Handicraft Shopping</label
                    >
                  </div>
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="dance"
                      name="activities[]"
                      value="Cultural Dance or Music Show"
                    /><label class="form-check-label" for="dance"
                      >Cultural Dance or Music Show</label
                    >
                  </div>
                </div>
              </div>

              <!-- landmarks -->
              <div class="widget widget_categories">
                <h3 class="widget_title">Nearby Landmarks</h3>
                <ul>
                  <li>
                    <a href="blog.php
"
                      ><img src="assets/img/theme-img/map.svg" alt="" />City
                      Tour</a
                    >
                    <span>(8)</span>
                  </li>
                  <li>
                    <a href="blog.php
"
                      ><img src="assets/img/theme-img/map.svg" alt="" />Beach
                      Tours</a
                    >
                    <span>(6)</span>
                  </li>
                  <li>
                    <a href="blog.php
"
                      ><img src="assets/img/theme-img/map.svg" alt="" />Wildlife
                      Tours</a
                    >
                    <span>(2)</span>
                  </li>
                  <li>
                    <a href="blog.php
"
                      ><img src="assets/img/theme-img/map.svg" alt="" />News &
                      Tips</a
                    >
                    <span>(7)</span>
                  </li>
                  <li>
                    <a href="blog.php
"
                      ><img
                        src="assets/img/theme-img/map.svg"
                        alt=""
                      />Adventure Tours</a
                    >
                    <span>(9)</span>
                  </li>
                  <li>
                    <a href="blog.php
"
                      ><img src="assets/img/theme-img/map.svg" alt="" />Mountain
                      Tours</a
                    >
                    <span>(10)</span>
                  </li>
                </ul>
              </div>
              <!-- <div class="widget">
                <h3 class="widget_title">Activities</h3>
                <div class="recent-post-wrap" id="activitiesContainer">
                  <p>Loading activities...</p>
                </div>
              </div> -->

              <div class="widget widget_tag_cloud">
  <h3 class="widget_title">Weather</h3>
  <div id="weatherBox" style="font-size:14px; line-height:1.6;">Loading...</div>
</div>

<script>
  const urlParams = new URLSearchParams(window.location.search);
  const fallbackLocation = urlParams.get('location');
  const location = localStorage.getItem("userLocation") || fallbackLocation;
  const API_KEY = "6767ff2bc72deba1aa1b9ceae7736821";

  if (location) {
    fetch(`https://api.openweathermap.org/data/2.5/weather?q=${location}&appid=${API_KEY}&units=metric`)
      .then(response => response.json())
      .then(data => {
        if (data && data.main && data.weather) {
          const temp = data.main.temp;
          const desc = data.weather[0].description;
          const icon = data.weather[0].icon;
          document.getElementById("weatherBox").innerHTML = `
            <div style="display:flex;align-items:center;gap:8px;">
              <img src="https://openweathermap.org/img/wn/${icon}@2x.png" alt="${desc}" style="width:40px;height:40px;">
              <div>
                <strong>${location}</strong><br>
                ${temp}°C, ${desc}
              </div>
            </div>
          `;
        } else {
          document.getElementById("weatherBox").innerText = "Weather info not available.";
        }
      })
      .catch(() => {
        document.getElementById("weatherBox").innerText = "Failed to load weather.";
      });
  } else {
    document.getElementById("weatherBox").innerText = "No location selected.";
  }
</script>


            </aside>
          </div>
        </div>
        <!-- vlog section -->
        <div class="tour-gallery-wrapper">
          <h3 class="page-title mt-50 mb-30">
            Travel Vlogs About <span id="vlogLocation">this place</span>
          </h3>
          <div class="row gy-4" id="vlogContainer">
            <!-- YouTube videos will be inserted dynamically here -->
          </div>
        </div>
        <!-- mao section -->
        

        <div class="location-map">
          <h3 class="page-title mt-45 mb-30">Map</h3>
          <div id="map" style="height: 400px; width: 100%;"></div>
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
      // Initialize currentLocation from URL parameter
      const urlParams = new URLSearchParams(window.location.search);
      let currentLocation = urlParams.get("location") || "";

      // Function to update all content based on location
      function updateContent(location) {
        document.getElementById("selectedLocation").innerText = location;
        document.getElementById("location-name").innerText = location;
        document.getElementById("vlogLocation").innerText = location;

        fetchImages(location);
        fetchHistoricalFacts(location);
        fetchVlogs(location);
        fetchNearbyPlaces(location);
        fetchActivities(location);
        fetchWeather(location);
        initMap(location);
      }

      document.addEventListener("DOMContentLoaded", function () {
        // Initial content load
        if (currentLocation) {
          updateContent(currentLocation);
        }

        // Event listener for exploreButton
        const exploreButton = document.getElementById("exploreButton");
        if (exploreButton) {
          exploreButton.addEventListener("click", function () {
            let location = document.getElementById("locationInput").value.trim();
            if (location === "") {
              alert("Please enter a location.");
              return;
            }
            currentLocation = location;
            updateContent(location);
          });
        }
      });

      // ✅ Fetch Images through unspash, the code is in unsplash.js

      // ✅ Fetch Historical Facts
      document.addEventListener("DOMContentLoaded", function () {
        // ✅ Get location from URL
        const urlParams = new URLSearchParams(window.location.search);
        let currentLocation = urlParams.get("location") || "";

        if (currentLocation) {
          document.getElementById("selectedLocation").innerText = currentLocation; // Update UI with the location name
          fetchHistoricalFacts(currentLocation); // Fetch history dynamically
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
    let additionalHistoryText = document.getElementById("additionalHistoryText");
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
    document.getElementById("historyText").innerHTML = "Error loading history.";
    document.getElementById("wikiLink").style.display = "none";
  }
}
window.fetchHistoricalFacts = fetchHistoricalFacts;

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
      vlogContainer.innerHTML = "<p>No working vlogs found for this location.</p>";
    }
  } catch (error) {
    console.error("Error fetching YouTube vlogs:", error);
    vlogContainer.innerHTML = "<p>Failed to load vlogs.</p>";
  }
}
window.fetchVlogs = fetchVlogs;

      // **Trigger vlogs fetching when the page loads**
      document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);
        let currentLocation = urlParams.get("location") || "";

        if (currentLocation) {
          fetchVlogs(currentLocation);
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
      async function fetchWeather(location) {
  const API_KEY = "6767ff2bc72deba1aa1b9ceae7736821"; // Your real key
  const weatherBox = document.getElementById("weatherBox");

  try {
    const response = await fetch(`https://api.openweathermap.org/data/2.5/weather?q=${encodeURIComponent(location)}&appid=${API_KEY}&units=metric`);
    const data = await response.json();

    if (data.cod !== 200) {
      weatherBox.innerHTML = "Weather info not available.";
      return;
    }

    const temp = data.main.temp;
    const desc = data.weather[0].description;
    const icon = data.weather[0].icon;

    weatherBox.innerHTML = `
      <div style="display:flex;align-items:center;gap:8px;">
        <img src="https://openweathermap.org/img/wn/${icon}@2x.png" alt="${desc}" style="width:40px;height:40px;">
        <div>
          <strong>${location}</strong><br>
          ${temp}°C, ${desc}
        </div>
      </div>
    `;
  } catch (error) {
    console.error("Weather fetch error:", error);
    weatherBox.innerHTML = "Failed to load weather.";
  }
}


      // ✅ Initialize Google Map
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

      // Add Apply Filters button and AJAX functionality for filter-based location fetching
      // Move filter apply button event listener outside DOMContentLoaded to access global updateContent and currentLocation
      const filterCheckboxes = document.querySelectorAll(
        'input[name="location_type[]"]'
      );

      // Find the container that holds the filters checkboxes
      let filtersContainer = null;
      if (filterCheckboxes.length > 0) {
        filtersContainer = filterCheckboxes[0].parentElement;
        // Traverse up to find a container with class 'widget_categories' or similar
        while (
          filtersContainer &&
          !filtersContainer.classList.contains("widget_categories")
        ) {
          filtersContainer = filtersContainer.parentElement;
        }
      }

      if (filtersContainer) {
        const reloadButton = document.createElement("button");
        reloadButton.textContent = "Apply Filters";
        reloadButton.type = "button";
        reloadButton.className = "th-btn mt-3";
        reloadButton.style.display = "block";
        reloadButton.style.marginTop = "10px";
        filtersContainer.appendChild(reloadButton);

        reloadButton.addEventListener("click", function () {
          const selectedFilters = Array.from(
            document.querySelectorAll('input[name="location_type[]"]:checked')
          ).map((cb) => cb.value);

          const selectedActivities = Array.from(
            document.querySelectorAll('input[name="activities[]"]:checked')
          ).map((cb) => cb.value);

          // Use currentLocation variable updated on filter apply
          // AJAX request to fetch location from database based on city and filters
          const xhr = new XMLHttpRequest();
          xhr.open("POST", "", true);
          xhr.setRequestHeader(
            "Content-Type",
            "application/x-www-form-urlencoded"
          );

          const params = new URLSearchParams();
          params.append("ajax", "1");
          params.append("city", currentLocation);
          selectedFilters.forEach((filter) => {
            params.append("location_types[]", filter);
          });
          selectedActivities.forEach((activity) => {
            params.append("activities[]", activity);
          });

          xhr.onload = function () {
            if (xhr.status === 200) {
              const response = JSON.parse(xhr.responseText);
              if (response.location_name) {
                // Update page content with new location
                updateContent(response.location_name);
                currentLocation = response.location_name; // Update global currentLocation
              } else {
                alert("No matching location found for selected filters.");
              }
            } else {
              alert("Error fetching location data.");
            }
          };

          xhr.send(params.toString());
        });
      } else {
        console.error("Filters container not found. Cannot add Apply Filters button.");
      }
    </script>
    
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Your Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const locationName = "<?php echo isset($_GET['location']) ? htmlspecialchars($_GET['location']) : 'Lahore'; ?>";
  
  fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(locationName)}`)
    .then(response => response.json())
    .then(data => {
      if (data.length > 0) {
        const lat = data[0].lat;
        const lon = data[0].lon;

        const map = L.map('map').setView([lat, lon], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lon]).addTo(map)
          .bindPopup(locationName)
          .openPopup();
      } else {
        alert("Location not found");
      }
    });
});
</script>


  </body>
</html>
