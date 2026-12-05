<?php
session_start();
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is super admin (id == 1)
$user_id = $_SESSION['admin_id'] ?? $_SESSION['user_id'] ?? null;
if ($user_id !== 1 && $user_id !== "1") {
    echo "<h2 style='color:red; text-align:center; margin-top:50px;'>You are not super admin so you can't access this page.</h2>";
    exit();
}

// Database connection
$__cfg = require __DIR__ . '/config.php';
$conn = new mysqli($__cfg['db_host'], $__cfg['db_user'], $__cfg['db_pass'], $__cfg['db_name']);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Handle Add Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_admin') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admins (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $hashed_password);
        if ($stmt->execute()) {
            $_SESSION['message'] = "New admin added successfully.";
        } else {
            $_SESSION['message'] = "Error adding admin: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Invalid email or password.";
    }
    header("Location: manage-admins.php");
    exit();
}

// Handle Edit Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_admin') {
    $admin_id = intval($_POST['admin_id'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($admin_id > 0 && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admins SET email = ?, password = ? WHERE admin_id = ?");
            $stmt->bind_param("ssi", $email, $hashed_password, $admin_id);
        } else {
            $stmt = $conn->prepare("UPDATE admins SET email = ? WHERE admin_id = ?");
            $stmt->bind_param("si", $email, $admin_id);
        }
        if ($stmt->execute()) {
            $_SESSION['message'] = "Admin updated successfully.";
        } else {
            $_SESSION['message'] = "Error updating admin: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Invalid input for update.";
    }
    header("Location: manage-admins.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_admin') {
    $delete_id = intval($_POST['delete_id'] ?? 0);
    if ($delete_id > 0) {
        // Debug: confirm delete handler triggered
        // Uncomment the next line to test

        $stmt = $conn->prepare("DELETE FROM admins WHERE admin_id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Admin deleted successfully.";
        } else {
            $_SESSION['message'] = "Error deleting admin: " . $stmt->error;
        }
        $stmt->close();
    }
    header("Location: manage-admins.php");
    exit();
}

// Fetch total number of admins
$total_admins_result = $conn->query("SELECT COUNT(*) AS total FROM admins");
$total_admins = 0;
if ($total_admins_result) {
    $row = $total_admins_result->fetch_assoc();
    $total_admins = $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Edit the Places</title>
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
              <a href=""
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
          <a href=""
            ><img src="assets/img/logo.svg" alt="Your Travel Guide"
          /></a>
        </div>
        <div class="th-mobile-menu">
          <ul>
            <li>
              <a href="add-place.php">Add New place</a>
            </li>
            <li class="mega-menu-wrap">
              <a href="view-places.php">View & Edit Places</a>
            </li>
            <li><a href="manage-admins.php">View & Edit Admins</a></li>

            <li>
              <a href="quick-stats.php">Quick Stats Overview</a>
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
                      <a href=""
                        ><img src="assets/img/footer-logo.png" alt="Your Travel Guide"
                      /></a>
                    </div>
                  </div>
                  <div class="col-auto me-xl-auto">
                    <nav class="main-menu d-none d-xl-inline-block">
                      <ul>
                      <li>
                        <a href="add-place.php">Add New place</a>
                      </li>
                      <li class="mega-menu-wrap">
                        <a href="view-places.php">View & Edit Places</a>
                      </li>
                      <li><a href="manage-admins.php">View & Edit Admins</a></li>

                      <li>
                        <a href="quick-stats.php">Quick Stats Overview</a>
                      </li>
                    </ul>
                    </nav>
                    <button type="button" class="th-menu-toggle d-block d-xl-none">
                      <i class="far fa-bars"></i>
                    </button>
                  </div>
                  <div class="col-auto d-none d-xl-block">
                    <div class="header-button">
                      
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
    
    <section class="blog-area pt-90 pb-60" style="padding-top:90px">
  <div class="container">
    <div class="section-title text-center mb-4">
      <h2 class="title">Manage Admins</h2>
      <p>You can add, edit, or delete admins here.</p>
      <a href="admin-dashboard.php" class="main-btn main-btn-2 mt-2">← Back to Dashboard</a>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
      <div class="alert-box text-center mb-3">
        <?= htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
      </div>
    <?php endif; ?>

    <!-- Display total number of admins -->
    <div class="admin-count-list" style="margin-bottom: 20px; text-align: center;">
        <h3>Total Admins: <?= $total_admins ?></h3>
    </div>

    <!-- Button to toggle add admin form -->
    <div class="mb-3 text-center">
      <button id="showAddAdminFormBtn" class="th-btn style3 th-icon">+ Add New Admin</button>
    </div>

    <!-- Add Admin Form (hidden by default) -->
    <div id="addAdminForm" style="display:none; max-width: 400px; margin: 0 auto 20px auto; border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
      <form method="POST" action="manage-admins.php">
        <input type="hidden" name="action" value="add_admin" />
        <div class="mb-3">
          <label for="email" class="form-label">Email:</label>
          <input type="email" id="email" name="email" class="form-control" required />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password:</label>
          <input type="password" id="password" name="password" class="form-control" required />
        </div>
        <button type="submit" class="main-btn style3 th-icon">Add Admin</button>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered text-center bg-white">
        <thead class="thead-dark">
          <tr>
            <th>#</th>
            <th>Email</th>
            <th>Password (Hashed)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php
            $result = $conn->query("SELECT * FROM admins");
            if ($result && $result->num_rows > 0) {
                $i = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$i}</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['password']) . "</td>";
                    echo "<td>
                            <button class='edit-btn main-btn style3 th-icon btn-sm' data-id='{$row['id']}' data-email='" . htmlspecialchars($row['email'], ENT_QUOTES) . "'>Edit</button>
                            <form method='POST' action='manage-admins.php' style='display:inline;' onsubmit='return confirm(\"Delete this admin?\");'>
                              <input type='hidden' name='action' value='delete_admin' />
                              <input type='hidden' name='delete_id' value='{$row['id']}' />
                              <button type='submit' class='main-btn main-btn-2 btn-sm'>Delete</button>
                            </form>
                          </td>";
                    echo "</tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='4'>No admins found.</td></tr>";
            }
        ?>
        </tbody>
      </table>
    </div>

    <!-- Edit Admin Modal -->
    <div id="editAdminModal" style="display:none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
         background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.3); max-width: 400px; width: 100%;">
      <form method="POST" action="manage-admins.php" id="editAdminForm">
        <input type="hidden" name="action" value="edit_admin" />
        <input type="hidden" name="admin_id" id="editAdminId" />
        <div class="mb-3">
          <label for="editEmail" class="form-label">Email:</label>
          <input type="email" id="editEmail" name="email" class="form-control" required />
        </div>
        <div class="mb-3">
          <label for="editPassword" class="form-label">Password: (leave blank to keep current)</label>
          <input type="password" id="editPassword" name="password" class="form-control" />
        </div>
        <button type="submit" class="main-btn style3 th-icon">Update Admin</button>
        <button type="button" id="closeEditModal" class="main-btn main-btn-2">Cancel</button>
      </form>
    </div>

    <style>
      #editAdminModal {
        z-index: 1050; /* higher than typical buttons */
      }
    </style>
    <script>
      document.getElementById('showAddAdminFormBtn').addEventListener('click', function() {
        var form = document.getElementById('addAdminForm');
        if (form.style.display === 'none') {
          form.style.display = 'block';
        } else {
          form.style.display = 'none';
        }
      });

      // Edit modal logic
      var editButtons = document.querySelectorAll('.edit-btn');
      var editModal = document.getElementById('editAdminModal');
      var editAdminIdInput = document.getElementById('editAdminId');
      var editEmailInput = document.getElementById('editEmail');
      var editPasswordInput = document.getElementById('editPassword');
      var closeEditModalBtn = document.getElementById('closeEditModal');
      var addAdminFormBtn = document.getElementById('showAddAdminFormBtn');
      var addAdminForm = document.getElementById('addAdminForm');

      editButtons.forEach(function(button) {
        button.addEventListener('click', function() {
          var adminId = this.getAttribute('data-id');
          var email = this.getAttribute('data-email');
          editAdminIdInput.value = adminId;
          editEmailInput.value = email;
          editPasswordInput.value = '';
          editModal.style.display = 'block';

          // Hide add admin button and form when edit modal is open
          addAdminFormBtn.style.visibility = 'hidden';
          addAdminForm.style.display = 'none';
        });
      });
 
      closeEditModalBtn.addEventListener('click', function() {
        editModal.style.display = 'none';
 
        // Show add admin button when edit modal is closed
        addAdminFormBtn.style.visibility = 'visible';
      });
    </script>
  </div>
</section>

<!-- [Footer & scripts remain unchanged] -->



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
                    <a href=""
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
                <h3 class="widget_title">Admin Functions</h3>
                <div class="menu-all-pages-container">
                  <ul class="menu">
                    <li>
                      <a href="add-place.php">Add New place</a>
                    </li>
                    <li class="mega-menu-wrap">
                      <a href="view-places.php">View & Edit Places</a>
                    </li>
                    <li><a href="manage-admins.php">View & Edit Admins</a></li>
                    <li>
                      <a href="quick-stats.php">Quick Stats Overview</a>
                    </li>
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
