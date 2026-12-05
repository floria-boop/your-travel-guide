<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

class Profile {
    private $sessionManager;
    private $db;
    private $conn;
    public $username = "";
    public $email = "";
    public $password_change_success = "";
    public $password_change_error = "";
    public $delete_error = "";

    public function __construct() {
        $this->sessionManager = new SessionManager();
        $this->sessionManager->checkLogin();

        $this->db = new Database();
        $this->conn = $this->db->getConnection();

        $this->loadUserDetails();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_account'])) {
                $this->handleAccountDeletion();
            } elseif (isset($_POST['current_password']) && isset($_POST['new_password'])) {
                $this->handleChangePassword();
            }
        }
    }

    private function getUserId() {
        if (isset($_SESSION['admin_id'])) {
            return $_SESSION['admin_id'];
        } elseif (isset($_SESSION['user_id'])) {
            return $_SESSION['user_id'];
        }
        return null;
    }

    private function loadUserDetails() {
        $user_id = $this->getUserId();
        if ($user_id !== null) {
            $stmt = $this->conn->prepare("SELECT first_name, last_name, email FROM users WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->bind_result($firstname, $lastname, $email);
            $stmt->fetch();
            $stmt->close();
            $this->username = trim($firstname . ' ' . $lastname);
            $this->email = $email;
        }
    }

    private function handleAccountDeletion() {
        $user_id = $this->getUserId();
        $stmt = $this->conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            session_unset();
            session_destroy();
            header("Location: login.php");
            exit();
        } else {
            $this->delete_error = "Failed to delete account. Please try again.";
        }
        $stmt->close();
    }

    private function handleChangePassword() {
        $user_id = $this->getUserId();
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];

        $stmt = $this->conn->prepare("SELECT password FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($hashed_password);
        $stmt->fetch();
        $stmt->close();

        if (password_verify($current_password, $hashed_password)) {
            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $this->conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $update_stmt->bind_param("si", $new_hashed_password, $user_id);

            if ($update_stmt->execute()) {
                $this->password_change_success = "Password updated successfully.";
            } else {
                $this->password_change_error = "Failed to update password. Please try again.";
            }
            $update_stmt->close();
        } else {
            $this->password_change_error = "Current password is incorrect.";
        }
    }
}

$profile = new Profile();
$username = $profile->username;
$email = $profile->email;
$password_change_success = $profile->password_change_success;
$password_change_error = $profile->password_change_error;
$delete_error = $profile->delete_error;
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Your Profile</title>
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
    <!-- form -->

    <section class="pb-60" style="padding-top: 60px">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-6">
            <div class="bg-white shadow p-5 rounded-4 text-center">
              <h2 class="mb-4 fw-bold" style="color: #004e89">Your Profile</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['current_password']) && isset($_POST['new_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    // Step 1: Fetch the stored hashed password from the DB
    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    $stmt->close();

    // Step 2: Verify current password
    if (password_verify($current_password, $hashed_password)) {
        // Step 3: Hash and update the new password
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        $update_stmt->bind_param("si", $new_hashed_password, $user_id);

        if ($update_stmt->execute()) {
            $password_change_success = "Password updated successfully.";
        } else {
            $password_change_error = "Failed to update password. Please try again.";
        }
        $update_stmt->close();
    } else {
        $password_change_error = "Current password is incorrect.";
    }
}
?>
<?php if (isset($password_change_success)): ?>
  <div class="alert alert-success"><?php echo $password_change_success; ?></div>
<?php endif; ?>

<?php if (isset($password_change_error)): ?>
  <div class="alert alert-danger"><?php echo $password_change_error; ?></div>
<?php endif; ?>

<?php if (isset($delete_error)): ?>
  <div class="alert alert-danger"><?php echo $delete_error; ?></div>
<?php endif; ?>

              <form action="#" method="post">
                <!-- Full Name -->
                <div class="mb-4 text-start">
                  <label class="fw-bold text-dark mb-2">Your Full Name</label>
                  <input
                    type="text"
                    class="form-control rounded-pill"
                    value="<?php echo htmlspecialchars($username); ?>"
                    readonly
                  />
                </div>

                <!-- Email Address -->
                <div class="mb-4 text-start">
                  <label class="fw-bold text-dark mb-2"
                    >Your Email Address</label
                  >
                  <input
                    type="email"
                    class="form-control rounded-pill"
                    value="<?php echo htmlspecialchars($email); ?>"
                    readonly
                  />
                </div>

                <!-- Current Password -->
                <div class="mb-4 text-start">
                  <label class="fw-bold text-dark mb-2"
                    >Your Current Password</label
                  >
                  <input
                    type="password"
                    class="form-control rounded-pill"
                    name="current_password"
                    placeholder="Enter current password"
                    required
                  />
                </div>

                <!-- Change Password -->
                <div class="mb-5 text-start">
                  <label class="fw-bold text-dark mb-2"
                    >Change Your Password</label
                  >
                  <input
                    type="password"
                    class="form-control rounded-pill"
                    name="new_password"
                    placeholder="Enter new password"
                    required
                  />
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between flex-wrap gap-3">
                  <button
                    type="submit"
                    class="btn btn-primary px-4 py-2 rounded-pill th-btn style3"
                  >
                    Save Changes
                  </button>
                  <a
                    href="logout.php"
                    class="btn btn-outline-secondary px-4 py-2 rounded-pill"
                    >Logout</a
                  >
                </div>
              </form>
              <h2 class="mt-5 fw-bold" style="color: #004e89">Delete Your Account</h2>
              <form method="post" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                  <button
                    type="submit"
                    name="delete_account"
                    class="btn btn-danger mt-2 px-4 py-2 rounded-pill"
                  >
                    Delete Account
                  </button>
                </form>
            </div>
          </div>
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
  </body>
</html>
