
<?php
include "connect.php";

if (isset($_POST["submit"])) {
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $number = $_POST["number"];
    $password = $_POST["password"];
    $confirmePassword = $_POST["confirmePassword"];
    $photo = "";

    if (empty($nom) || empty($email) || empty($number) || empty($password) || empty($confirmePassword)) {
        echo "<script>alert('Complete your information please');</script>";
    } elseif ($password != $confirmePassword) {
        echo "<script>alert('Your password confirmation does not match');</script>";
    } else {

        $check = mysqli_query($con, "SELECT * FROM admin WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Email already exists');</script>";
        } else {
            if (!empty($_FILES['photo']['name'])) {
                $filename = $_FILES['photo']['name'];
                $source = $_FILES['photo']['tmp_name'];
                $destination = "photos/" . $filename;
                move_uploaded_file($source, $destination);
                $photo = $destination;
            }

            // Hash password for security
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO admin (nom, email, number, password, photo)
                      VALUES ('$nom', '$email', '$number', '$hashedPassword', '$photo')";
            if (mysqli_query($con, $query)) {
                echo "<script>alert('Registration successful');</script>";
            } else {
                echo "<script>alert('Error: Could not register user');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wowdash - Bootstrap 5 Admin Dashboard HTML Template</title>

  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <link rel="icon" type="image/png" href="assets/images/favicon.png" sizes="16x16">
  <link rel="stylesheet" href="assets2/css/remixicon.css">
  <link rel="stylesheet" href="assets2/css/lib/bootstrap.min.css">
  <link rel="stylesheet" href="assets2/css/lib/apexcharts.css">
  <link rel="stylesheet" href="assets2/css/lib/dataTables.min.css">
  <link rel="stylesheet" href="assets2/css/lib/editor-katex.min.css">
  <link rel="stylesheet" href="assets2/css/lib/editor.atom-one-dark.min.css">
  <link rel="stylesheet" href="assets2/css/lib/editor.quill.snow.css">
  <link rel="stylesheet" href="assets2/css/lib/flatpickr.min.css">
  <link rel="stylesheet" href="assets2/css/lib/full-calendar.css">
  <link rel="stylesheet" href="assets2/css/lib/jquery-jvectormap-2.0.5.css">
  <link rel="stylesheet" href="assets2/css/lib/magnific-popup.css">
  <link rel="stylesheet" href="assets2/css/lib/slick.css">
  <link rel="stylesheet" href="assets2/css/lib/prism.css">
  <link rel="stylesheet" href="assets2/css/lib/file-upload.css">
  <link rel="stylesheet" href="assets2/css/lib/audioplayer.css">
  <link rel="stylesheet" href="assets2/css/style.css">
</head>
  <body>
  <aside class="sidebar">
    <button type="button" class="sidebar-close-btn">
      <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>
    <div>
      <a href="index.html" class="sidebar-logo">
        <img src="assets/images/logo.png" alt="site logo" class="light-logo">
        <img src="assets/images/logo-light.png" alt="site logo" class="dark-logo">
        <img src="assets/images/logo-icon.png" alt="site logo" class="logo-icon">
      </a>
    </div>

    <div class="sidebar-menu-area">
      <ul class="sidebar-menu" id="sidebar-menu">
        <li class="dropdown">
          <a href="javascript:void(0)">
            <iconify-icon icon="simple-line-icons:vector" class="menu-icon"></iconify-icon>
            <span>Authentication</span>
          </a>
          <ul class="sidebar-submenu">
            <li><a href="login.php"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i> Sign In</a></li>
            <li><a href="register.php"><i class="ri-circle-fill circle-icon text-warning-main w-auto"></i> Sign Up</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="javascript:void(0)">
            <iconify-icon icon="solar:gallery-wide-linear" class="menu-icon"></iconify-icon>
            <span>Gallery</span>
          </a>
          <ul class="sidebar-submenu">
            <li><a href="photos.php"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i> Gallery Grid</a></li>
          </ul>
        </li>

        <li>
          <a href="create.php"><i class="fas fa-plus-square text-xl me-14 d-flex w-auto"></i><span>New Article</span></a>
        </li>
        <li>
          <a href="news.php"><i class="fas fa-newspaper text-xl me-14 d-flex w-auto"></i><span>News</span></a>
        </li>
        <li>
          <a href="setting.php"><iconify-icon icon="icon-park-outline:setting-two" class="menu-icon"></iconify-icon><span>Settings</span></a>
        </li>
      </ul>
    </div>
  </aside>

<main class="dashboard-main">
    <div class="navbar-header">
      <div class="row align-items-center justify-content-between">
        <div class="col-auto">
          <div class="d-flex flex-wrap align-items-center gap-4">
            <button type="button" class="sidebar-toggle">
              <iconify-icon icon="heroicons:bars-3-solid" class="icon text-2xl non-active"></iconify-icon>
              <iconify-icon icon="iconoir:arrow-right" class="icon text-2xl active"></iconify-icon>
            </button>
            <button type="button" class="sidebar-mobile-toggle">
              <iconify-icon icon="heroicons:bars-3-solid" class="icon"></iconify-icon>
            </button>
          </div>
        </div>
        <div class="col-auto">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <button type="button" data-theme-toggle class="w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"></button>
            <div class="dropdown">
              <button class="d-flex justify-content-center align-items-center rounded-circle" type="button" data-bs-toggle="dropdown">
                <img src="assets/images/user.png" alt="image" class="w-40-px h-40-px object-fit-cover rounded-circle">
              </button>
              <div class="dropdown-menu to-top dropdown-menu-sm">
                <div class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between gap-2">
                  <div>
                    <h6 class="text-lg text-primary-light fw-semibold mb-2">Shaidul Islam</h6>
                    <span class="text-secondary-light fw-medium text-sm">Admin</span>
                  </div>
                  <button type="button" class="hover-text-danger">
                    <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon>
                  </button>
                </div>
                <ul class="to-top-list">
                  <li>
                    <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-primary d-flex align-items-center gap-3" href="profile.php">
                      <iconify-icon icon="solar:user-linear" class="icon text-xl"></iconify-icon> My Profile
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-danger d-flex align-items-center gap-3" href="logout.php">
                      <iconify-icon icon="lucide:power" class="icon text-xl"></iconify-icon> Log Out
                    </a>
                  </li>
                </ul>
              </div>
            </div><!-- Profile dropdown end -->
          </div>
        </div>
      </div>
    </div>
    
    <div class="dashboard-main-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
  <h6 class="fw-semibold mb-0">Add User</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Dashboard
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Add User</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-6 col-xl-8 col-lg-10">
                        <div class="card border">
                            <div class="card-body">
                                <form action=""method="post" enctype="multipart/form-data">
                                    <div class="mb-20">
                                        <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Full Name <span class="text-danger-600">*</span></label>
                                        <input type="text" class="form-control radius-8" id="name" placeholder="Enter Full Name" name="nom">
                                    </div>
                                    <div class="mb-20">
                                        <label for="email" class="form-label fw-semibold text-primary-light text-sm mb-8">Email <span class="text-danger-600">*</span></label>
                                        <input type="email" class="form-control radius-8" id="email" placeholder="Enter email address" name="email">
                                    </div>
                                    <div class="mb-20">
                                        <label for="number" class="form-label fw-semibold text-primary-light text-sm mb-8">Phone</label>
                                        <input type="text" class="form-control radius-8" id="number" placeholder="Enter phone number" name="number">
                                    </div>
                                    <div class="mb-20">
                                        <label for="Password" class="form-label fw-semibold text-primary-light text-sm mb-8">Password</label>
                                        <input type="password" class="form-control radius-8" id="password" placeholder="Enter  Password" name="password">
                                    </div>

                                    <div class="mb-20">
                                        <label for="rebitpassword" class="form-label fw-semibold text-primary-light text-sm mb-8">confirme Password</label>
                                        <input type="text" class="form-control radius-8" id="confirmePassword" placeholder="confirme Password" name="confirmePassword">
                                    </div>

                                    <div class="mb-20">
                                        <label for="rebitpassword" class="form-label fw-semibold text-primary-light text-sm mb-8">Photo</label>
                                        <input type="file" class="form-control radius-8" id="confirmePassword" placeholder="Enter photo" name="photo"  accept="image/*">
                                    </div> 

                                    <div class="d-flex align-items-center justify-content-center gap-3">
                                        <button type="button" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-56 py-11 radius-8"> 
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn btn-primary border border-primary-600 text-md px-56 py-12 radius-8" name="submit"> 
                                            Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  
    <footer class="d-footer">
  <div class="row align-items-center justify-content-between">
    <div class="col-auto">
      <p class="mb-0">© 2024 WowDash. All Rights Reserved.</p>
    </div>
    <div class="col-auto">
      <p class="mb-0">Made by <span class="text-primary-600">wowtheme7</span></p>
    </div>
  </div>
</footer>
  </main>
  
  <!-- jQuery library js -->
  <script src="assets/js/lib/jquery-3.7.1.min.js"></script>
  <!-- Bootstrap js -->
  <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
  <!-- Apex Chart js -->
  <script src="assets/js/lib/apexcharts.min.js"></script>
  <!-- Data Table js -->
  <script src="assets/js/lib/dataTables.min.js"></script>
  <!-- Iconify Font js -->
  <script src="assets/js/lib/iconify-icon.min.js"></script>
  <!-- jQuery UI js -->
  <script src="assets/js/lib/jquery-ui.min.js"></script>
  <!-- Vector Map js -->
  <script src="assets/js/lib/jquery-jvectormap-2.0.5.min.js"></script>
  <script src="assets/js/lib/jquery-jvectormap-world-mill-en.js"></script>
  <!-- Popup js -->
  <script src="assets/js/lib/magnifc-popup.min.js"></script>
  <!-- Slick Slider js -->
  <script src="assets/js/lib/slick.min.js"></script>
  <!-- prism js -->
  <script src="assets/js/lib/prism.js"></script>
  <!-- file upload js -->
  <script src="assets/js/lib/file-upload.js"></script>
  <!-- audioplayer -->
  <script src="assets/js/lib/audioplayer.js"></script>
  
  <!-- main js -->
  <script src="assets/js/app.js"></script>


<script>
    // ================== Image Upload Js Start ===========================
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').css('background-image', 'url('+e.target.result +')');
                $('#imagePreview').hide();
                $('#imagePreview').fadeIn(650);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#imageUpload").change(function() {
        readURL(this);
    });
    // ================== Image Upload Js End ===========================
</script>

</body>
</html>
