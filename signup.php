<?php
session_start();
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Register your account</title>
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
    <link
      rel="icon"
      type="image/png"
      sizes="16x16"
      href="assets/img/favicons/favicon.png"
    />
    <link rel="manifest" href="assets/img/favicons/favicon.png" />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <meta
      name="msapplication-TileImage"
      content="assets/img/favicons/favicon.png"
    />
    <meta name="theme-color" content="#ffffff" />

    <!--==============================
	  Google Fonts
	============================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <!-- <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Manrope:wght@200..800&family=Montez&display=swap"
      rel="stylesheet"
    /> -->

    <!-- Poppins font -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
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
    <link rel="stylesheet" href="assets/css/style1.css" />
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
     <header class="th-header header-layout1 header-layout2">
      <div class="header-top">
        <div class="container th-container">
          <div
            class="row justify-content-center justify-content-lg-between align-items-center"
          >
            <div class="col-auto d-none d-md-block">
              <div class="header-links">
                <!-- <ul>
                  <li class="d-none d-xl-inline-block">
                    <i class="fa-sharp fa-regular fa-location-dot"></i>
                    <span>45 New Eskaton Road, Austria</span>
                  </li>
                  <li class="d-none d-xl-inline-block">
                    <i class="fa-regular fa-clock"></i>
                    <span>Sun to Friday: 8.00 am - 7.00 pm</span>
                  </li>
                </ul> -->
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
        <div class="menu-area" data-bg-src="assets/img/bg/line-pattern.png">
          <div class="container th-container">
            <div class="row align-items-center justify-content-between">
              <div class="col-auto">
                <div class="header-logo" style="padding:10px">
                  <a href=""
                    ><img src="assets/img/logo.svg" alt="Your Travel Guide"
                  /></a>
                </div>
              </div>
              
              
              <div class="col-auto d-none d-xl-block">
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
    <!-- form -->

    <!-- Signup Section -->
    <section class="pb-60" style="padding-top: 60px">
      <div class="container">
        <div class="blog-form-wrapper">
          <section class="pt-60 pb-60">
            <div class="container">
              <div class="text-center mb-30">
                <h2 class="sec-title pt-5">Register your Account</h2>
              </div>
              <?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger text-center mb-4" role="alert" style="font-weight: 500;">
    <i class="fas fa-exclamation-circle me-2"></i> <?= $_SESSION['error']; ?>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success text-center mb-4" role="alert" style="font-weight: 500;">
    <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['success']; ?>
  </div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

              <form
                class="form-style d-flex flex-column align-items-center"
                action="auth.php"
                method="post"
              >
                <div class="row">
                  <!-- Country Name -->
                  <div class="col-md-12 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label text-center"
                      >Enter Your First Name</label
                    >
                    <input
                      type="text"
                      class="form-control text-center"
                      name="firstname"
                      placeholder="Enter your first name..."
                      required
                    />
                  </div>
                  <div class="col-md-12 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label text-center"
                      >Enter Your Last Name</label
                    >
                    <input
                      type="text"
                      class="form-control text-center"
                      name="lastname"
                      placeholder="Enter your last name..."
                      required
                    />
                  </div>
                  <div class="col-md-12 mb-50">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label text-center"
                      >Enter Your Email</label
                    >
                    <input
                      type="email"
                      class="form-control text-center"
                      name="email"
                      placeholder="Enter your registered email..."
                      required
                    />
                  </div>

                  <!-- City Name -->
                  <div class="col-md-12 mb-4">
                    <label
                      class="mb-2 fw-bold text-dark d-block blog-form-label text-center"
                      >Enter Your Password</label
                    >
                    <input
                      type="password"
                      class="form-control text-center"
                      name="password"
                      placeholder="Enter your registered password..."
                      required
                    />
                  </div>

                  <!-- Submit Button -->
                  <div class="col-12 text-center mb-4">
                    <button type="submit" class="th-btn">
                      Register your account
                    </button>
                  </div>

                  <!-- Sign Up Prompt -->
                  <!-- Sign Up Prompt -->
                  <div class="text-center">
                    <p class="mb-0">
                      Already have an account?
                      <a
                        href="login.php"
                        class="fw-semibold"
                        style="color: #004e89"
                        >Login</a
                      >
                    </p>
                  </div>
                </div>
              </form>
            </div>
          </section>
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
  </body>
</html>
