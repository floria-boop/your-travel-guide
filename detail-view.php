<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

$session = new SessionManager();
$session->checkLogin();

class PlaceLookup {
    private $conn;
    private $location;

    public function __construct($dbConn) {
        $this->conn = $dbConn;
        $this->location = $this->getLocation();
        if ($this->location === '') {
            die("No location specified.");
        }
    }

    private function getLocation() {
        if (!isset($_GET['location'])) {
            return '';
        }
        // Use real_escape_string to sanitize input
        return $this->conn->real_escape_string($_GET['location']);
    }

    public function getLocationValue() {
        return $this->location;
    }
}

$db = new Database();
$placeLookup = new PlaceLookup($db->getConnection());
$location = $placeLookup->getLocationValue();
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Your Travel Guide - Detail View</title>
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
    
    <!-- Leaflet -->
    <!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  </head>

  <body>
    <!-- Header and navigation can be included here as in explore.php -->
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

    <div class="breadcumb-wrapper" data-bg-src="assets/img/bg/explore.png">
      <div class="container">
        <div class="breadcumb-content">
          <h1 class="breadcumb-title">
            Everything you need to explore <br />
            this destination.
          </h1>
          <ul class="breadcumb-menu"></ul>
        </div>
      </div>
    </div>

    <section class="space">
      <div class="container">
        <div class="row">
          <div class="col-xxl-8 col-lg-7">
            <div class="tour-page-single">
              <!-- pictures section -->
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
              <!-- Sidebar content can be added here -->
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
        <!-- map section -->
        <div class="location-map">
          <h3 class="page-title mt-45 mb-30">Map</h3>
          <div id="map" style="height: 400px; width: 100%;"></div>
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
      // Initialize currentLocation from PHP variable
      const currentLocation = "<?php echo htmlspecialchars($location); ?>";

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

      // Fetch Historical Facts from Wikipedia API
      async function fetchHistoricalFacts(location) {
        let wikiAPI = `https://en.wikipedia.org/w/api.php?action=query&prop=extracts&exintro&explaintext&format=json&origin=*&titles=${encodeURIComponent(
          location
        )}`;

        try {
          let response = await fetch(wikiAPI);
          if (!response.ok) throw new Error("Failed to fetch historical data.");

          let data = await response.json();
          let pages = data.query.pages;
          let pageId = Object.keys(pages)[0];
          let historyContent = pages[pageId].extract;

          let historyText = document.getElementById("historyText");
          let additionalHistoryText = document.getElementById("additionalHistoryText");
          let wikiLink = document.getElementById("wikiLink");

          if (historyContent) {
            let paragraphs = historyContent.split("\n");
            let firstParagraph = paragraphs.slice(0, 2).join(" ");
            let secondParagraph = paragraphs.slice(2, 4).join(" ");

            historyText.innerHTML = firstParagraph;
            additionalHistoryText.innerHTML = secondParagraph;

            wikiLink.href = `https://en.wikipedia.org/wiki/${encodeURIComponent(location)}`;
            wikiLink.style.display = "block";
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

      // Fetch YouTube Vlogs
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
          vlogContainer.innerHTML = "";

          let validVideos = [];
          let videoIds = [];

          for (let video of data.items) {
            let videoId = video.id.videoId;
            let videoTitle = video.snippet.title;

            if (videoTitle.toLowerCase().includes("shorts")) continue;

            videoIds.push(videoId);
          }

          let detailsAPI = `https://www.googleapis.com/youtube/v3/videos?part=contentDetails&id=${videoIds.join(
            ","
          )}&key=${apiKey}`;
          let detailsResponse = await fetch(detailsAPI);
          let detailsData = await detailsResponse.json();

          for (let i = 0; i < detailsData.items.length; i++) {
            let duration = detailsData.items[i].contentDetails.duration;
            let videoId = detailsData.items[i].id;

            if (duration.includes("M") || duration.includes("H")) {
              validVideos.push(videoId);
            }

            if (validVideos.length >= 4) break;
          }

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

      // Fetch Nearby Places (placeholder, requires API key)
      async function fetchNearbyPlaces(location) {
        // Placeholder function, can be implemented with Google Places API
        let nearbyContainer = document.getElementById("nearbyLandmarks");
        if (nearbyContainer) {
          nearbyContainer.innerHTML = "<li>Nearby places feature not implemented.</li>";
        }
      }

      // Fetch Activities (placeholder)
      async function fetchActivities(location) {
        let activitiesContainer = document.getElementById("activitiesWidget");
        if (activitiesContainer) {
          activitiesContainer.innerHTML = "<li>Activities feature not implemented.</li>";
        }
      }

      // Fetch Weather (placeholder)
      async function fetchWeather(location) {
        let weatherReport = document.getElementById("weatherReport");
        if (weatherReport) {
          weatherReport.innerHTML = "<p>Weather feature not implemented.</p>";
        }
      }
      
      
    </script>
    
    <!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  
  <script>
      // Initialize Google Map (placeholder)
      function initMap(location) {
  const mapContainer = document.getElementById("map");
  mapContainer.innerHTML = ""; // clear placeholder

  fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(location)}`)
    .then(response => response.json())
    .then(data => {
      if (data.length > 0) {
        const lat = parseFloat(data[0].lat);
        const lon = parseFloat(data[0].lon);

        const map = L.map('map').setView([lat, lon], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lon]).addTo(map)
          .bindPopup(`${location}`)
          .openPopup();
      } else {
        mapContainer.innerHTML = "<p>Could not locate this place on the map.</p>";
      }
    })
    .catch(error => {
      console.error("Error loading Leaflet map:", error);
      mapContainer.innerHTML = "<p>Error loading map.</p>";
    });
}


      document.addEventListener("DOMContentLoaded", function () {
        if (currentLocation) {
          updateContent(currentLocation);
        }
      });
  </script>

  </body>
</html>
