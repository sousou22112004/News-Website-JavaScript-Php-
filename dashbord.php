<?php
session_start();
include "connect.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$admin_query = "SELECT * FROM admin WHERE id='$admin_id'";
$admin_result = mysqli_query($con, $admin_query);
$admin = mysqli_fetch_assoc($admin_result);

$query="SELECT COUNT(*) AS total FROM news ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$row=mysqli_fetch_assoc($result);

$query="SELECT COUNT(*) AS total1 FROM news where Categorie_id=2 ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$row1=mysqli_fetch_assoc($result);

$query="SELECT COUNT(*) AS total2 FROM news where Categorie_id=3 ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$row2=mysqli_fetch_assoc($result);

$query="SELECT COUNT(*) AS total3 FROM news where Categorie_id=4 ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$row3=mysqli_fetch_assoc($result);

$query="SELECT COUNT(*) AS total4 FROM news where Categorie_id=6 ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$row4=mysqli_fetch_assoc($result);

$query="SELECT COUNT(*) AS total5 FROM news where Categorie_id=7 ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$row5=mysqli_fetch_assoc($result);



$query="SELECT * FROM contact ORDER BY id DESC";
$result=mysqli_query($con,$query);
$contacts=mysqli_fetch_all($result,MYSQLI_ASSOC);


$query="SELECT * FROM client ORDER BY id DESC";
$result=mysqli_query($con,$query);
$clients=mysqli_fetch_all($result,MYSQLI_ASSOC);

$query="SELECT * FROM admin ORDER BY id DESC";
$result=mysqli_query($con,$query);
$admins=mysqli_fetch_all($result,MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wowdash - Bootstrap 5 Admin Dashboard HTML Template</title>
  <link rel="icon" type="image/png" href="assets2/images/favicon.png" sizes="16x16">
  <!-- remix icon font css  -->
  <link rel="stylesheet" href="assets2/css/remixicon.css">
  <!-- BootStrap css -->
  <link rel="stylesheet" href="assets2/css/lib/bootstrap.min.css">
  <!-- Apex Chart css -->
  <link rel="stylesheet" href="assets2/css/lib/apexcharts.css">
  <!-- Data Table css -->
  <link rel="stylesheet" href="assets2/css/lib/dataTables.min.css">
  <!-- Text Editor css -->
  <link rel="stylesheet" href="assets2/css/lib/editor-katex.min.css">
  <link rel="stylesheet" href="assets2/css/lib/editor.atom-one-dark.min.css">
  <link rel="stylesheet" href="assets2/css/lib/editor.quill.snow.css">
  <!-- Date picker css -->
  <link rel="stylesheet" href="assets2/css/lib/flatpickr.min.css">
  <!-- Calendar css -->
  <link rel="stylesheet" href="assets2/css/lib/full-calendar.css">
  <!-- Vector Map css -->
  <link rel="stylesheet" href="assets2/css/lib/jquery-jvectormap-2.0.5.css">
  <!-- Popup css -->
  <link rel="stylesheet" href="assets2/css/lib/magnific-popup.css">
  <!-- Slick Slider css -->
  <link rel="stylesheet" href="assets2/css/lib/slick.css">
  <!-- prism css -->
  <link rel="stylesheet" href="assets2/css/lib/prism.css">
  <!-- file upload css -->
  <link rel="stylesheet" href="assets2/css/lib/file-upload.css">
  
  <link rel="stylesheet" href="assets2/css/lib/audioplayer.css">
  <!-- main css -->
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
        <li>
          <a href="dashbord.php">
          <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
          <span>Dashboard</span>
          </a>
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
            <img src="<?php echo $admin['photo']?>" alt="image" class="w-40-px h-40-px object-fit-cover rounded-circle">
          </button>
          <div class="dropdown-menu to-top dropdown-menu-sm">
            <div class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between gap-2">
              <div>
                <h6 class="text-lg text-primary-light fw-semibold mb-2"><?php echo $admin['nom']?></h6>
                <span class="text-secondary-light fw-medium text-sm"><?php echo $admin['email']?></span>
              </div>
              <button type="button" class="hover-text-danger">
                <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon> 
              </button>
            </div>
            <ul class="to-top-list">
              <li>
                <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-primary d-flex align-items-center gap-3" href="profile.php"> 
                <iconify-icon icon="solar:user-linear" class="icon text-xl"></iconify-icon>  My Profile</a>
              </li>
              <li>
                <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-danger d-flex align-items-center gap-3" href="logout.php"> 
                <iconify-icon icon="lucide:power" class="icon text-xl"></iconify-icon>  Log Out</a>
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
  <h6 class="fw-semibold mb-0">Dashboard</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Dashboard
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">AI</li>
  </ul>
</div>

    <div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4">
      <div class="col">
        <div class="card shadow-none border bg-gradient-start-1 h-60">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div>
                <p class="fw-medium text-primary-light mb-1">Total News</p>
                <h6 class="mb-0"><?php echo $row['total']?></h6>
              </div>
              <div class="w-50-px h-50-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
                <iconify-icon icon="gridicons:multiple-users" class="text-white text-2xl mb-0"></iconify-icon>
              </div>
            </div>
          </div>
        </div><!-- card end -->
      </div>
      <div class="col">
        <div class="card shadow-none border bg-gradient-start-2 h-60">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div>
                <p class="fw-medium text-primary-light mb-1">Sport News</p>
                <h6 class="mb-0"><?php echo $row1['total1']?></h6>
              </div>
              <div class="w-50-px h-50-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                <iconify-icon icon="fa-solid:award" class="text-white text-2xl mb-0"></iconify-icon>
              </div>
            </div>
          </div>
        </div><!-- card end -->
      </div>
      <div class="col">
        <div class="card shadow-none border bg-gradient-start-3 h-60">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div>
                <p class="fw-medium text-primary-light mb-1">Economic News</p>
                <h6 class="mb-0"><?php echo $row2['total2']?></h6>
              </div>
              <div class="w-50-px h-50-px bg-info rounded-circle d-flex justify-content-center align-items-center">
                <iconify-icon icon="fluent:people-20-filled" class="text-white text-2xl mb-0"></iconify-icon>
              </div>
            </div>
          </div>
        </div><!-- card end -->
      </div>
      <div class="col">
        <div class="card shadow-none border bg-gradient-start-5 h-60">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div>
                <p class="fw-medium text-primary-light mb-1">Politics News</p>
                <h6 class="mb-0"><?php echo $row4['total4']?></h6>
              </div>
              <div class="w-50-px h-50-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                <iconify-icon icon="fa6-solid:file-invoice-dollar" class="text-white text-2xl mb-0"></iconify-icon>
              </div>
            </div>
          </div>
        </div><!-- card end -->
      </div>


    <div class="col">
        <div class="card shadow-none border bg-gradient-start-5 h-60">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div>
                <p class="fw-medium text-primary-light mb-1">National News</p>
                <h6 class="mb-0"><?php echo $row5['total5']?></h6>
              </div>
              <div class="w-50-px h-50-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                <iconify-icon icon="fa6-solid:file-invoice-dollar" class="text-white text-2xl mb-0"></iconify-icon>
              </div>
            </div>
          </div>
        </div><!-- card end -->
    </div>
    <div class="col">
        <div class="card shadow-none border bg-gradient-start-4 h-60">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div>
                <p class="fw-medium text-primary-light mb-1">International News</p>
                <h6 class="mb-0"><?php echo $row3['total3']?></h6>
              </div>
              <div class="w-50-px h-50-px bg-success-main rounded-circle d-flex justify-content-center align-items-center">
                <iconify-icon icon="solar:wallet-bold" class="text-white text-2xl mb-0"></iconify-icon>
              </div>
            </div>
          </div>
        </div><!-- card end -->
      </div>
    </div>

    <div class="row gy-4 mt-1">
      <div class="col-xxl-9 col-xl-12">
        <div class="card h-100">
            <div class="card-body p-24">

              <div class="d-flex flex-wrap align-items-center gap-1 justify-content-between mb-16">
                <ul class="nav border-gradient-tab nav-pills mb-0" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link d-flex align-items-center active" id="pills-to-do-list-tab" data-bs-toggle="pill" data-bs-target="#pills-to-do-list" type="button" role="tab" aria-controls="pills-to-do-list" aria-selected="true">
                      Contact 
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link d-flex align-items-center" id="pills-recent-leads-tab" data-bs-toggle="pill" data-bs-target="#pills-recent-leads" type="button" role="tab" aria-controls="pills-recent-leads" aria-selected="false" tabindex="-1">
                      Client
                    </button>
                  </li>
                </ul>
              </div>

              <div class="tab-content" id="pills-tabContent">   
                <div class="tab-pane fade show active" id="pills-to-do-list" role="tabpanel" aria-labelledby="pills-to-do-list-tab" tabindex="0">
                  <div class="table-responsive scroll-sm">
                    <table class="table bordered-table sm-table mb-0">
                      <thead>
                        <tr>
                          <th scope="col">Nom</th>
                          <th scope="col">Phone</th>
                          <th scope="col">Message</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($contacts as $contact):?>
                        <tr>
                          <td>
                            <div class="d-flex align-items-center">
                              <div class="flex-grow-1">
                                <h6 class="text-md mb-0 fw-medium"><?php echo $contact['nom']?></h6>
                                <span class="text-sm text-secondary-light fw-medium"><?php echo $contact['email']?></span>
                              </div>
                            </div>
                          </td>
                          <td><?php echo $contact['phone']?></td>
                          <td> 
                            <span><?php echo $contact['messagee']?></span> 
                          </td>
                        </tr>
                        <?php endforeach?>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="tab-pane fade" id="pills-recent-leads" role="tabpanel" aria-labelledby="pills-recent-leads-tab" tabindex="0">
                  <div class="table-responsive scroll-sm">
                    <table class="table bordered-table sm-table mb-0">
                      <thead>
                        <tr>
                          <th scope="col">Id</th>
                          <th scope="col">Client </th>
                          <th scope="col">Email</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php foreach ($clients as $client):?>
                        <tr>
                          <td><?php echo $client['id']?></td>
                          <td>
                            <div class="d-flex align-items-center">
                              <div class="flex-grow-1">
                                <h6 class="text-md mb-0 fw-medium"><?php echo $client['nom']?></h6>
                              </div>
                            </div>
                          </td>
                          <td><?php echo $client['email']?></td>
                        </tr>
                        <?php endforeach ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
      <div class="col-xxl-3 col-xl-12">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between">
              <h6 class="mb-2 fw-bold text-lg mb-0">Admins</h6>
            </div>

            <div class="mt-32">
            <?php foreach ($admins as $admin1):?>
              <div class="d-flex align-items-center justify-content-between gap-3 mb-24">
                <div class="d-flex align-items-center">
                  <img src="<?php echo $admin1['photo']?>" alt="<?php echo $admin1['photo']?>" class="w-40-px h-40-px rounded-circle flex-shrink-0 me-12 overflow-hidden">
                  <div class="flex-grow-1">
                    <h6 class="text-md mb-0 fw-medium"><?php echo $admin1['nom']?></h6>
                    <span class="text-sm text-secondary-light fw-medium"><?php echo $admin1['email']?></span>
                  </div>
                </div>
                <span class="text-primary-light text-md fw-medium"><?php echo $admin1['number']?></span>
              </div>
            <?php endforeach ?>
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

<script src="assets/js/homeOneChart.js"></script>

</body>
</html>