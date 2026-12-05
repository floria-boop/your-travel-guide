<?php
require_once 'classes/SessionManager.php';

$session = new SessionManager();
$session->checkLogin();
?>

<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Your Travel Guide</title>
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
              <a class="active" href="index.php">Home</a>
            </li>
            
            <li><a href="about.html">About Us</a></li>
            <li class="menu-item-has-children">
              <a href="#">Destination</a>
              <ul class="sub-menu">
                <li><a href="destination.html">Destination</a></li>
                <li>
                  <a href="destination-details.html">Destination Details</a>
                </li>
              </ul>
            </li>
            <li class="menu-item-has-children">
              <a href="#">Service</a>
              <ul class="sub-menu">
                <li><a href="service.html">Services</a></li>
                <li><a href="service-details.html">Service Details</a></li>
              </ul>
            </li>
            <li class="menu-item-has-children">
              <a href="#">Activities</a>
              <ul class="sub-menu">
                <li><a href="activities.html">activities</a></li>
                <li>
                  <a href="activities-details.html">activities Details</a>
                </li>
              </ul>
            </li>

            <li class="menu-item-has-children">
              <a href="b">Blog</a>
              <ul class="sub-menu">
                <li><a href="blog.php">Blog</a></li>
                <li><a href="blog-details.html">Blog Details</a></li>
              </ul>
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
                <div class="header-logo">
                  <a href="index.php"
                    ><img src="assets/img/logo.svg" alt="Your Travel Guide"
                  /></a>
                </div>
              </div>
              <div class="col-auto">
                <nav class="main-menu d-none d-xl-inline-block">
                  <ul>
                    <li class="mega-menu-wrap">
                      <a class="active" href="index.php">Home</a>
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
        </div>
      </div>
    </header>
    <!--==============================
Hero Area
==============================-->
    <div class="hero-2" id="hero">
      <div
        class="hero2-overlay"
        data-bg-src="assets/img/bg/line-pattern.png"
      ></div>
      <div class="swiper hero-slider-2" id="heroSlide2">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="hero-inner">
              <video autoplay loop muted>
                <source src="assets/img/hero/hero-video.mp4" type="video/mp4" />
              </video>
              <div class="container">
                <div class="hero-style2">
                  <h1
                    class="hero-title"
                    data-ani="slideinup"
                    data-ani-delay="0.4s"
                  >
                    Find
                    <span class="hero-text">the Best Places to Visit!</span>
                  </h1>
                  <p
                    class="hero-desc"
                    data-ani="slideinup"
                    data-ani-delay="0.5s"
                  >
                    Discover famous landmarks and hidden gems worldwide with
                    historical insights and travel tips.
                  </p>
                  <div
                    class="btn-group"
                    data-ani="slideinup"
                    data-ani-delay="0.6s"
                  >
                    <a href="destination.html" class="th-btn white-btn th-icon"
                      >Explore Now</a
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="hero-inner">
              <video autoplay loop muted>
                <source
                  src="assets/img/hero/hero-video3.mov"
                  type="video/mp4"
                />
              </video>

              <div class="container">
                <div class="hero-style2">
                  <h1
                    class="hero-title"
                    data-ani="slideinup"
                    data-ani-delay="0.4s"
                  >
                    Experience
                    <span class="hero-text">Destinations Before You Go!</span>
                  </h1>
                  <p
                    class="hero-desc"
                    data-ani="slideinup"
                    data-ani-delay="0.5s"
                  >
                    Watch real travel vlogs from other explorers, see their
                    experiences, and plan better.
                  </p>
                  <div
                    class="btn-group"
                    data-ani="slideinup"
                    data-ani-delay="0.6s"
                  >
                    <a href="discover.php" class="th-btn white-btn th-icon"
                      >Explore Now</a
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="hero-inner">
              <video autoplay loop muted>
                <source src="assets/img/hero/hero-video.mp4" type="video/mp4" />
              </video>
              <div class="container">
                <div class="hero-style2">
                  <h1
                    class="hero-title"
                    data-ani="slideinup"
                    data-ani-delay="0.4s"
                  >
                    Find <span class="hero-text">Exciting Things to Do! </span>
                  </h1>
                  <p
                    class="hero-desc"
                    data-ani="slideinup"
                    data-ani-delay="0.5s"
                  >
                    Whether it's adventure, cultural experiences, or relaxation,
                    discover activities that match your interests.
                  </p>
                  <div
                    class="btn-group"
                    data-ani="slideinup"
                    data-ani-delay="0.6s"
                  >
                    <a href="discover.php" class="th-btn white-btn th-icon"
                      >Discover Now</a
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="hero-inner">
              <video autoplay loop muted>
                <source
                  src="assets/img/hero/hero-video3.mov"
                  type="video/mp4"
                />
              </video>

              <div class="container">
                <div class="hero-style2">
                  <h1
                    class="hero-title"
                    data-ani="slideinup"
                    data-ani-delay="0.4s"
                  >
                    Weather
                    <span class="hero-text"
                      >Updates for a Hassle-Free Trip!</span
                    >
                  </h1>
                  <p
                    class="hero-desc"
                    data-ani="slideinup"
                    data-ani-delay="0.5s"
                  >
                    Get real-time weather forecasts for your destination so you
                    can plan your day without surprises.
                  </p>
                  <div
                    class="btn-group"
                    data-ani="slideinup"
                    data-ani-delay="0.6s"
                  >
                    <a href="discover.php" class="th-btn white-btn th-icon"
                      >Explore Now</a
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="th-swiper-custom">
          <div class="swiper-pagination"></div>
          <div class="hero-icon">
            <button
              data-slider-prev="#heroSlide2, #heroSlide3"
              class="hero-arrow slider-prev"
            >
              <img src="assets/img/icon/hero-arrow-left.svg" alt="" />
            </button>
            <button
              data-slider-next="#heroSlide2, #heroSlide3"
              class="hero-arrow slider-next"
            >
              <img src="assets/img/icon/hero-arrow-right.svg" alt="" />
            </button>
          </div>
        </div>
      </div>
      <div class="swiper heroThumbs" id="heroSlide3">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="hero-inner">
              <div class="hero-card">
                <div class="hero-img">
                  <img src="assets/img/hero/1/1.png" alt="" />
                </div>
                <div class="hero-card_content">
                  <h3 class="box-title">Explore Landmarks</h3>
                  <h4 class="hero-card_price">
                    Curate famous landmarks and cultural sites.
                  </h4>
                  <!-- <span><i class="fa-light fa-clock"></i>7 Days</span> -->
                  <!-- <a href="destination-details.html" class="th-btn style2"
                    >Book Now</a
                  > -->
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="hero-inner">
              <div class="hero-card">
                <div class="hero-img">
                  <img src="assets/img/hero/1/4.png" alt="" />
                </div>
                <div class="hero-card_content">
                  <h3 class="box-title">
                    Interactive <br />
                    Map
                  </h3>
                  <h4 class="hero-card_price">
                    Display landmarks with navigation assistance.
                  </h4>
                  <!-- <span><i class="fa-light fa-clock"></i>6 Days</span> -->
                  <!-- <a href="destination-details.html" class="th-btn style2"
                    >Book Now</a
                  > -->
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="hero-inner">
              <div class="hero-card">
                <div class="hero-img">
                  <img src="assets/img/hero/1/2.png" alt="" />
                </div>
                <div class="hero-card_content">
                  <h3 class="box-title">Historical Information</h3>
                  <h4 class="hero-card_price">
                    Provide brief, reliable historical facts for each landmark.
                  </h4>
                  <!-- <span><i class="fa-light fa-clock"></i>7 Days</span>
                  <a href="destination-details.html" class="th-btn style2"
                    >Book Now</a
                  > -->
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="hero-inner">
              <div class="hero-card">
                <div class="hero-img">
                  <img src="assets/img/hero/1/3.png" alt="" />
                </div>
                <div class="hero-card_content">
                  <h3 class="box-title">Real-Time Weather</h3>
                  <h4 class="hero-card_price">
                    Show current <br />
                    weather for landmarks.
                  </h4>
                  <!-- <span><i class="fa-light fa-clock"></i>6 Days</span>
                  <a href="destination-details.html" class="th-btn style2"
                    >Book Now</a 
                  >-->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="scroll-down">
        <a href="#destination-sec" class="scroll-wrap"
          ><span><img src="assets/img/icon/down-arrow.svg" alt="" /></span>
          Scroll Down</a
        >
      </div>
    </div>

    <!--======== / Hero Section ========--><!--==============================
destination Area  
==============================-->
    <div
      class="bg-top-center position-relative space"
      id="destination-sec"
      data-bg-src="assets/img/bg/line-pattern2.webp"
    >
      <div class="container">
        <div class="title-area text-center">
          <!-- <span class="sub-title">Famous Landmarks</span> -->
          <h2 class="sec-title">Explore Breathtaking Destinations!</h2>
        </div>
        <div class="row">
          <div class="destination-list-area">
            <div class="destination-list-wrap">
              <div
                class="destination-list"
                data-bg-src="assets/img/destination/1.png"
              >
                
              </div>
            </div>
            <div class="destination-list-wrap">
              <div
                class="destination-list"
                data-bg-src="assets/img/destination/2.png"
              >
                
              </div>
            </div>
            <div class="destination-list-wrap">
              <div
                class="destination-list"
                data-bg-src="assets/img/destination/3.png"
              >
                
              </div>
            </div>
            <div class="destination-list-wrap active">
              <div
                class="destination-list"
                data-bg-src="assets/img/destination/4.png"
              >
                
              </div>
            </div>
          </div>
        </div>
        <div class="destination-btn text-center mt-60">
          <!-- <a href="destination.html" class="th-btn style3 th-icon">View All</a> -->
        </div>
        <div
          class="shape-mockup movingX d-none d-xl-block"
          data-top="8%"
          data-left="-15%"
        >
          <img src="assets/img/shape/shape_2_1.png" alt="shape" />
        </div>
        <div
          class="shape-mockup jump d-none d-xl-block"
          data-top="23%"
          data-right="-14%"
        >
          <img src="assets/img/shape/shape_2_2.png" alt="shape" />
        </div>
        <div
          class="shape-mockup spin d-none d-xl-block"
          data-bottom="21%"
          data-left="-14%"
        >
          <img src="assets/img/shape/shape_2_3.png" alt="shape" />
        </div>
        <div
          class="shape-mockup movingX d-none d-xl-block"
          data-bottom="12%"
          data-right="-14%"
        >
          <img src="assets/img/shape/shape_2_4.png" alt="shape" />
        </div>
      </div>
    </div>

    <!--  -->
    <section
      class="position-relative overflow-hidden space-bottom"
      id="destination-sec"
    >
      <div class="container">
        <div class="row gy-4 align-items-end">
          <div class="col-xl-4">
            <div class="title-area mt-40 mb-0 pe-xl-5">
              <!-- <span class="sub-title">Explorer Stories</span> -->
              <h2 class="sec-title">Experience Travel Through Real Vlogs!</h2>
              <a href="discover.php" class="th-btn style3 th-icon">Explore Now</a>
            </div>
          </div>
          <div class="col-xl-8">
            <div class="destination-wrapper">
              <div class="destination-item3">
                <div class="destination-img">
                  <img src="assets/img/destination/6.png" alt="" />
                </div>
                <div class="destination-content">
                  <h3 class="box-title">Attabad Lake</h3>
                  <!-- <span class="destination-subtitle">28 Listing</span> -->
                </div>
              </div>
              <div class="destination-item3">
                <div class="destination-img">
                  <img src="assets/img/destination/7.png" alt="" />
                </div>
                <div class="destination-content">
                  <h3 class="box-title">Naran Kaghan</h3>
                </div>
              </div>
              <div class="destination-item3">
                <div class="destination-img">
                  <img src="assets/img/destination/5.png" alt="" />
                </div>
                <div class="destination-content">
                  <h3 class="box-title">Passu Cones</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--==============================
Category Area  
==============================-->
    <!-- <section class="category-area2 bg-top-center">
      <div class="container th-container">
        <div class="title-area text-center">
          <span class="sub-title">Wornderful Place For You</span>
          <h2 class="sec-title">Tour Categories</h2>
        </div>
        <div class="swiper categorySlider2" id="categorySlide2">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_1.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Cruises</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_2.jpg" alt="Image" />
                </div>
                <h3 class="box-title"><a href="destination.html">Hiking</a></h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_3.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Airbirds</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_4.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Wildlife</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_5.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Walking</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_1.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Cruises</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_2.jpg" alt="Image" />
                </div>
                <h3 class="box-title"><a href="destination.html">Hiking</a></h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_3.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Airbirds</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_4.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Wildlife</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_5.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Walking</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_1.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Cruises</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_2.jpg" alt="Image" />
                </div>
                <h3 class="box-title"><a href="destination.html">Hiking</a></h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_3.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Airbirds</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_4.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Wildlife</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="category-card single2">
                <div class="box-img global-img">
                  <img src="assets/img/category/category_1_5.jpg" alt="Image" />
                </div>
                <h3 class="box-title">
                  <a href="destination.html">Walking</a>
                </h3>
                <a class="line-btn" href="destination.html">See more</a>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section> -->
    <!--==============================
Offer Deals Area  
==============================-->
    <section class="position-relative overflow-hidden space">
      <div class="container">
        <div class="offer-deals-accordion">
          <div class="row">
            <div class="col-xl-7">
              <div class="offer-deals-wrapp">
                <div class="accordion-item-wrapp" id="offerDeals">
                  <div class="accordion-item-content">
                    <div
                      class="accordion-tab-item"
                      data-bs-toggle="tab"
                      data-bs-target="#tab1"
                    >
                      <div class="accordion-item">
                        <div class="accordion-header" id="collapse-item-1">
                          <button
                            class="accordion-button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse-1"
                            aria-expanded="true"
                            aria-controls="collapse-1"
                          >
                            <span class="accordion-item_info">
                              <span class="box-title"> Chair Lift</span>
                              <i class="fa-thin fa-angle-down"></i>
                            </span>
                          </button>
                        </div>
                        <div
                          id="collapse-1"
                          class="accordion-collapse collapse show"
                          aria-labelledby="collapse-item-1"
                          data-bs-parent="#offerDeals"
                        >
                          <div class="accordion-body">
                            <span class="faq-price"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item-content">
                    <div
                      class="accordion-tab-item"
                      data-bs-toggle="tab"
                      data-bs-target="#tab2"
                    >
                      <div
                        class="accordion-item"
                        data-img="assets/img/normal/offer_img_2.jpg"
                      >
                        <div class="accordion-header" id="collapse-item-2">
                          <div
                            class="accordion-button collapsed"
                            role="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse-2"
                            aria-expanded="false"
                            aria-controls="collapse-2"
                          >
                            <span class="accordion-item_info">
                              <span class="box-title">Jet Skiing</span>
                              <i class="fa-thin fa-angle-down"></i>
                            </span>
                          </div>
                        </div>
                        <div
                          id="collapse-2"
                          class="accordion-collapse collapse"
                          aria-labelledby="collapse-item-2"
                          data-bs-parent="#offerDeals"
                        >
                          <div class="accordion-body">
                            <span class="faq-price"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item-content">
                      <div
                        class="accordion-tab-item"
                        data-bs-toggle="tab"
                        data-bs-target="#tab3"
                      >
                        <div
                          class="accordion-item"
                          data-img="assets/img/normal/offer_img_3.jpg"
                        >
                          <div class="accordion-header" id="collapse-item-3">
                            <button
                              class="accordion-button collapsed"
                              type="button"
                              data-bs-toggle="collapse"
                              data-bs-target="#collapse-3"
                              aria-expanded="false"
                              aria-controls="collapse-3"
                            >
                              <span class="accordion-item_info">
                                <span class="box-title">Rafting</span>
                                <i class="fa-thin fa-angle-down"></i>
                              </span>
                            </button>
                          </div>
                          <div
                            id="collapse-3"
                            class="accordion-collapse collapse"
                            aria-labelledby="collapse-item-3"
                            data-bs-parent="#offerDeals"
                          >
                            <div class="accordion-body">
                              <span class="faq-price"></span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item-content">
                      <div
                        class="accordion-tab-item"
                        data-bs-toggle="tab"
                        data-bs-target="#tab4"
                      >
                        <div
                          class="accordion-item"
                          data-img="assets/img/normal/offer_img_4.jpg"
                        >
                          <div class="accordion-header" id="collapse-item-4">
                            <button
                              class="accordion-button collapsed"
                              type="button"
                              data-bs-toggle="collapse"
                              data-bs-target="#collapse-4"
                              aria-expanded="false"
                              aria-controls="collapse-4"
                            >
                              <span class="accordion-item_info">
                                <span class="box-title"> Hiking</span>
                                <i class="fa-thin fa-angle-down"></i>
                              </span>
                            </button>
                          </div>
                          <div
                            id="collapse-4"
                            class="accordion-collapse collapse"
                            aria-labelledby="collapse-item-4"
                            data-bs-parent="#offerDeals"
                          >
                            <div class="accordion-body">
                              <span class="faq-price"></span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item-content">
                      <div
                        class="accordion-tab-item"
                        data-bs-toggle="tab"
                        data-bs-target="#tab5"
                      >
                        <div
                          class="accordion-item"
                          data-img="assets/img/normal/offer_img_5.jpg"
                        >
                          <div class="accordion-header" id="collapse-item-5">
                            <button
                              class="accordion-button collapsed"
                              type="button"
                              data-bs-toggle="collapse"
                              data-bs-target="#collapse-5"
                              aria-expanded="false"
                              aria-controls="collapse-5"
                            >
                              <span class="accordion-item_info">
                                <span class="box-title">Camping</span>
                                <i class="fa-thin fa-angle-down"></i>
                              </span>
                            </button>
                          </div>
                          <div
                            id="collapse-5"
                            class="accordion-collapse collapse"
                            aria-labelledby="collapse-item-5"
                            data-bs-parent="#offerDeals"
                          >
                            <div class="accordion-body">
                              <span class="faq-price"></span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div id="tabs-content">
                    <div id="tab1" class="according-img-tab">
                      <img src="assets/img/normal/1.png" alt="" />
                    </div>
                    <div id="tab2" class="according-img-tab">
                      <img src="assets/img/normal/2.png" alt="" />
                    </div>
                    <div id="tab3" class="according-img-tab">
                      <img src="assets/img/normal/3.png" alt="" />
                    </div>
                    <div id="tab4" class="according-img-tab">
                      <img src="assets/img/normal/4.png" alt="" />
                    </div>
                    <div id="tab5" class="according-img-tab">
                      <img src="assets/img/normal/5.png" alt="" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-5">
              <div class="title-area pe-xl-5 me-xl-5">
                <!-- <span class="sub-title">Last Discount for you</span> -->
                <h2 class="sec-title">Find Exciting Activities Near You!</h2>
              </div>
              <p>
                Make the most of your trip with exciting nearby activities!
                Whether you're seeking adventure or relaxation, explore top
                experiences like hiking, jet skiing, camping, and more—all based
                on your location.
              </p>
              <!-- <ul
                class="offer-deals-counter counter-list"
                data-offer-date="12/8/2024"
              >
                <li>
                  <div class="day count-number">00</div>
                  <span class="count-name">Days</span>
                </li>
                <li>
                  <div class="hour count-number">00</div>
                  <span class="count-name">Hours</span>
                </li>
                <li>
                  <div class="minute count-number">00</div>
                  <span class="count-name">Minutes</span>
                </li>
                <li>
                  <div class="seconds count-number">00</div>
                  <span class="count-name">Seconds</span>
                </li>
              </ul> -->
              <div class="mt-60">
                <a href="discover.php" class="th-btn style3 th-icon"
                  >Explore Now</a
                >
              </div>
            </div>
          </div>
        </div>
        <div
          class="shape-mockup movingX d-none d-xl-block"
          data-bottom="-8%"
          data-left="-15%"
        >
          <img src="assets/img/shape/shape_2_1.png" alt="shape" />
        </div>
      </div>
    </section>

    <!--==============================
Gallery Area  
==============================-->
    <div
      class="gallery-area2 bg-top-center space"
      data-bg-src="assets/img/bg/gallery_bg_1.webp"
    >
      <div class="container">
        <div
          class="row justify-content-lg-between justify-content-center align-items-center"
        >
          <div class="col-lg-7">
            <div
              class="title-area text-center text-lg-start mb-20 pe-xl-5 me-xl-5"
            >
              <!-- <span class="sub-title">Best Memorable Places</span> -->
              <h2 class="sec-title">
                Uncover the Stories Behind Every Landmark!
              </h2>
            </div>
            <p class="sec-text style2 text-title mb-50">
              Every place has a story to tell. Discover historical facts,
              architectural wonders, and cultural heritage from reliable
              sources, bringing the past to life as you travel.
            </p>
          </div>
          
        </div>
      </div>
      <div class="container th-container2">
        <div class="row gy-24 gx-24 justify-content-center">
          <div class="col-lg-3 gallery-box_wrapp">
            <div class="gallery-box">
              <div class="gallery-img global-img">
                <a href="assets/img/gallery/3/2.png" class="popup-image">
                  <div class="icon-btn">
                    <i class="fal fa-magnifying-glass-plus"></i>
                  </div>
                  <img src="assets/img/gallery/3/2.png" alt="gallery image" />
                </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3 gallery-box_wrapp">
            <div class="gallery-box">
              <div class="gallery-img global-img">
                <a href="assets/img/gallery/2/1.png" class="popup-image">
                  <div class="icon-btn">
                    <i class="fal fa-magnifying-glass-plus"></i>
                  </div>
                  <img src="assets/img/gallery/2/1.png" alt="gallery image" />
                </a>
              </div>
            </div>
            <div class="gallery-box">
              <div class="gallery-img global-img">
                <a href="assets/img/gallery/1/1.png" class="popup-image">
                  <div class="icon-btn">
                    <i class="fal fa-magnifying-glass-plus"></i>
                  </div>
                  <img src="assets/img/gallery/1/1.png" alt="gallery image" />
                </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3 gallery-box_wrapp">
            <div class="gallery-box">
              <div class="gallery-img global-img">
                <a href="assets/img/gallery/1/2.png" class="popup-image">
                  <div class="icon-btn">
                    <i class="fal fa-magnifying-glass-plus"></i>
                  </div>
                  <img src="assets/img/gallery/1/2.png" alt="gallery image" />
                </a>
              </div>
            </div>
            <div class="gallery-box">
              <div class="gallery-img global-img">
                <a href="assets/img/gallery/2/2.png" class="popup-image">
                  <div class="icon-btn">
                    <i class="fal fa-magnifying-glass-plus"></i>
                  </div>
                  <img src="assets/img/gallery/2/2.png" alt="gallery image" />
                </a>
              </div>
            </div>
          </div>
          <div class="col-lg-3 gallery-box_wrapp">
            <div class="gallery-box">
              <div class="gallery-img global-img">
                <a href="assets/img/gallery/3/1.png" class="popup-image">
                  <div class="icon-btn">
                    <i class="fal fa-magnifying-glass-plus"></i>
                  </div>
                  <img src="assets/img/gallery/3/1.png" alt="gallery image" />
                </a>
              </div>
            </div>
          </div>
        </div>
        <div
          class="shape-mockup movingX d-none d-xl-block"
          data-bottom="35%"
          data-right="-4%"
        >
          <img src="assets/img/shape/shape_2_1.png" alt="shape" />
        </div>
        <div
          class="shape-mockup movingX d-none d-xl-block"
          data-bottom="8%"
          data-left="-10%"
        >
          <img src="assets/img/shape/shape_2_4.png" alt="shape" />
        </div>
      </div>
    </div>

    <!--==============================
Testimonial Area  
==============================-->

    <section class="testimonial-area2 overflow-hidden space" id="testi-sec">
      <div class="container">
        <div class="title-area text-center">
          <!-- <span class="sub-title">Testimonial</span> -->
          <h2 class="sec-title">
            Navigate Smarter with <br />Our Interactive Map!
          </h2>
          <p>
            Our integrated map helps you find must-visit landmarks, nearby
            activities, and essential travel information with ease. <br />
            Get real-time navigation and make every journey effortless.
          </p>
        </div>

        <div class="row justify-content-center">
          <div class="col-xl-12">
            <div class="testi-review" data-bg-src="assets/img/bg/map.webp">
              <div class="testi-box hover-item item-active">
                <!-- <div class="testi-box_content feature-card-active-wrap">
                  <p class="testi-box_text">
                    “A home that perfectly blends sustainability with luxury
                    until discovered Ecoland Residence. The moment I stepped
                    community, I knew it was where I wanted to live.”
                  </p>
                  <div class="testi-box_review">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                  </div>
                </div> -->
                <div class="testi-box_profile">
                  <div class="testi-box_avater">
                    <span></span>
                    <img src="assets/img/testimonial/5.png" alt="testimonial" />
                  </div>
                  <div class="media-body">
                    <h3 class="box-title">Mansehra</h3>
                    <!-- <span class="testi-box_desig">Traveller</span> -->
                  </div>
                </div>
              </div>

              <div class="testi-box hover-item">
                <!-- <div class="testi-box_content feature-card-active-wrap">
                  <p class="testi-box_text">
                    “The home boasts sleek, contemporary architecture with clean
                    lines and expansive windows, allowing natural light to flood
                    the interiors It incorporates passive design principles”
                  </p>
                  <div class="testi-box_review">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                  </div>
                </div> -->
                <div class="testi-box_profile">
                  <div class="testi-box_avater">
                    <span></span>
                    <img src="assets/img/testimonial/1.png" alt="testimonial" />
                  </div>
                  <div class="media-body">
                    <h3 class="box-title">Naran Kaghan</h3>
                  </div>
                </div>
              </div>

              <div class="testi-box hover-item">
                <!-- <div class="testi-box_content feature-card-active-wrap">
                  <p class="testi-box_text">
                    “Solar panels adorn the roof, harnessing renewable energy to
                    power the home and even feed excess electricity back into
                    the grid. High-performance insulation and triple-glazed”
                  </p>
                  <div class="testi-box_review">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                  </div>
                </div> -->
                <div class="testi-box_profile">
                  <div class="testi-box_avater">
                    <span></span>
                    <img src="assets/img/testimonial/2.png" alt="testimonial" />
                  </div>
                  <div class="media-body">
                    <h3 class="box-title">Hunza Valley</h3>
                  </div>
                </div>
              </div>

              <div class="testi-box hover-item">
                <!-- <div class="testi-box_content feature-card-active-wrap">
                  <p class="testi-box_text">
                    A sophisticated rainwater harvesting system collects and
                    filters rainwater for irrigation and non-potable uses,
                    reducing reliance on municipal water sources. Greywater
                    systems
                  </p>
                  <div class="testi-box_review">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                  </div>
                </div> -->
                <div class="testi-box_profile">
                  <div class="testi-box_avater">
                    <span></span>
                    <img src="assets/img/testimonial/3.png" alt="testimonial" />
                  </div>
                  <div class="media-body">
                    <h3 class="box-title">Skardu</h3>
                  </div>
                </div>
              </div>

              <div class="testi-box hover-item">
                <!-- <div class="testi-box_content feature-card-active-wrap">
                  <p class="testi-box_text">
                    Throughout the interior, eco-friendly materials like
                    reclaimed wood, bamboo flooring, and recycled glass
                    countertops create a luxurious yet sustainable ambiance.
                  </p>
                  <div class="testi-box_review">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                  </div>
                </div> -->
                <div class="testi-box_profile">
                  <div class="testi-box_avater">
                    <span></span>
                    <img src="assets/img/testimonial/4.png" alt="testimonial" />
                  </div>
                  <div class="media-body">
                    <h3 class="box-title">Nagar Valley</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div
          class="shape-mockup movingX d-none d-xl-block"
          data-top="30%"
          data-left="-9%"
        >
          <img
            class="gmovingX"
            src="assets/img/shape/shape_7.png"
            alt="shape"
          />
        </div>
        <div
          class="shape-mockup spin d-none d-xl-block"
          data-bottom="30%"
          data-right="-10%"
        >
          <img src="assets/img/shape/shape_2_5.png" alt="shape" />
        </div>
        <div
          class="shape-mockup jump d-none d-xl-block"
          data-bottom="0%"
          data-left="-5%"
        >
          <img src="assets/img/shape/shape_2_2.png" alt="shape" />
        </div>
      </div>
    </section>

    <!--==============================
elements Area  
==============================-->
    <!-- <div class="elements-sec bg-smoke overflow-hidden">
      <div class="container-fluid">
        <div class="tags-container relative"></div>
      </div>
    </div> -->
    <!--  -->
    <div
      class="history-sec1 overflow-hidden space-top mb-60"
      id="story-sec"
      data-pos-for=".team-area7"
    >
      <div class="container">
        <div
          class="history-area overflow-hidden"
          data-bg-src="assets/img/bg/1.png"
        >
          <div class="history-content">
            <div class="title-area">
              <h3 class="sec-title">Your Journey Starts Here!</h3>
              <p class="sec-text">
                Plan your adventure with real-time travel insights. Explore
                iconic landmarks, uncover their history, check the weather, and
                find exciting activities nearby. Everything you need, just one
                click away!"
              </p>
            </div>
            <div class="btn-group">
              <a href="discover.php" class="th-btn style1 th-icon"
                >Start Exploring Now!</a
              >
            </div>
          </div>
        </div>
      </div>
    </div>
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
  </body>
</html>
