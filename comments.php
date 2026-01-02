<?php
include "connect.php";

session_start();
if (!isset($_SESSION['admin'])) {
    header("location: login.php");
    exit;
}

$admin_id = $_SESSION['admin'];

$admin_query = "SELECT * FROM admin WHERE id='$admin_id'";
$admin_result = mysqli_query($con, $admin_query);
$admin = mysqli_fetch_assoc($admin_result);

$id = $_GET['id'];
$query = "SELECT * FROM comments WHERE new_id='$id' ORDER BY id DESC";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$comments = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $query1 = "DELETE FROM replys WHERE comment_id='$delete_id'";
    $query = "DELETE FROM comments WHERE id='$delete_id'";
    mysqli_query($con, $query1) or die("Erreur de requête");
    mysqli_query($con, $query) or die("Erreur de requête");
    header("Location: comments.php?id=$id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comments</title>

  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets2/css/remixicon.css">
  <link rel="stylesheet" href="assets2/css/lib/bootstrap.min.css">
  <link rel="stylesheet" href="assets2/css/style.css">
  <link rel="stylesheet" href="create.css">
</head>

<body>

  <!-- Sidebar -->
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
  <!-- End Sidebar -->

  <!-- Main Content -->
  <main class="dashboard-main">
    <!-- Navbar -->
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
                <img src="<?= $admin['photo'] ?>" alt="image" class="w-40-px h-40-px object-fit-cover rounded-circle">
              </button>
              <div class="dropdown-menu to-top dropdown-menu-sm">
                <div class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between gap-2">
                  <div>
                    <h6 class="text-lg text-primary-light fw-semibold mb-2"><?= $admin['nom'] ?></h6>
                    <span class="text-secondary-light fw-medium text-sm"><?= $admin['email'] ?></span>
                  </div>
                  <button type="button" class="hover-text-danger">
                    <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon>
                  </button>
                </div>
                <ul class="to-top-list">
                  <li><a class="dropdown-item hover-text-primary d-flex align-items-center gap-3" href="profile.php"><iconify-icon icon="solar:user-linear"></iconify-icon> My Profile</a></li>
                  <li><a class="dropdown-item hover-text-danger d-flex align-items-center gap-3" href="logout.php"><iconify-icon icon="lucide:power"></iconify-icon> Log Out</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Navbar -->

    <!-- Page Body -->
    <div class="dashboard-main-body">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Comments</h6>
        <ul class="d-flex align-items-center gap-2">
          <li class="fw-medium">
            <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
              <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon> Dashboard
            </a>
          </li>
          <li>-</li>
          <li class="fw-medium">Comments</li>
        </ul>
      </div>

      <div class="row gy-4">
        <?php foreach ($comments as $comment): ?>
          <div class="col-xxl-4 col-md-6 col-sm-12">
            <div class="card rounded-3 overflow-hidden h-100 shadow-sm">
              <div class="card-body p-24">
                <div class="d-flex align-items-start justify-content-between gap-2">
                  <div class="d-flex align-items-center gap-12 flex-wrap">
                    <div class="d-flex flex-column flex-grow-1">
                      <div class="d-flex align-items-center gap-2">
                        <p class="mb-0 text-white rounded-circle d-flex align-items-center justify-content-center" style="width:30px; height:30px; background-color:green; font-weight:bold;">
                          <?= $comment['new_id']; ?>
                        </p>
                        <h6 class="text-xl mb-0"><?= $comment['nom']; ?></h6>
                      </div>
                      <span class="text-neutral-500"><?= $comment['email']; ?></span>
                    </div>
                  </div>
                </div>

                <p class="mt-24 text-neutral-500 text-lg mb-3"><?= $comment['comment']; ?></p>

                <div class="d-flex gap-2">
                  <a href="reply.php?id=<?= $comment['id']; ?>" class="w-90-px h-35-px bg-success-focus text-success-main d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-reply"></i> Reply
                  </a>
                  <a href="comments.php?id=<?= $comment['new_id']; ?>&delete_id=<?= $comment['id']; ?>" class="w-90-px h-35-px bg-danger-focus text-danger-main d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                  <a href="replysComments.php?id=<?= $comment['id']; ?>" class="w-120-px h-35-px bg-info text-white d-inline-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-comments"></i> Replies
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <!-- End Page Body -->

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

  <!-- JS -->
  <script src="assets/js/lib/jquery-3.7.1.min.js"></script>
  <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
  <script src="assets/js/lib/apexcharts.min.js"></script>
  <script src="assets/js/lib/dataTables.min.js"></script>
  <script src="assets/js/lib/iconify-icon.min.js"></script>
  <script src="assets/js/lib/jquery-ui.min.js"></script>
  <script src="assets/js/lib/magnifc-popup.min.js"></script>
  <script src="assets/js/lib/slick.min.js"></script>
  <script src="assets/js/lib/prism.js"></script>
  <script src="assets/js/lib/file-upload.js"></script>
  <script src="assets/js/lib/audioplayer.js"></script>
  <script src="assets/js/app.js"></script>

</body>
</html>
