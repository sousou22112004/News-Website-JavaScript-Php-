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




$news = [];
$total_pages = 0;

$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;


if (isset($_POST['Categorie_id']) && $_POST['Categorie_id'] !== 'Categorie') {
    $Categorie_id = (int) $_POST['Categorie_id'];
    $query = "SELECT * FROM news WHERE Categorie_id='$Categorie_id' ORDER BY id DESC LIMIT $start, $limit";
    $count_query = "SELECT COUNT(*) AS total FROM news WHERE Categorie_id='$Categorie_id'";
} 
else {
    $query = "SELECT * FROM news ORDER BY id DESC LIMIT $start, $limit";
    $count_query = "SELECT COUNT(*) AS total FROM news";
}

$result = mysqli_query($con, $query) or die("Erreur de requête (news)");
$news = mysqli_fetch_all($result, MYSQLI_ASSOC);

$result_count = mysqli_query($con, $count_query);
$total_rows = mysqli_fetch_assoc($result_count)['total'];
$total_pages = ceil($total_rows / $limit);


$query = "SELECT * FROM categories";
$result = mysqli_query($con, $query) or die("erreur de requete");
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (isset($_GET['id'])) {
    $id = (int) $_GET['id']; // cast to int to avoid injection

    $query1 = "DELETE FROM comments WHERE new_id='$id'";
    $query  = "DELETE FROM news WHERE id='$id'";

    mysqli_query($con, $query1) or die("Erreur de requête (comments)");
    mysqli_query($con, $query)  or die("Erreur de requête (news)");

    header("Location: news.php");
    exit;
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
  <!-- End Sidebar -->

  <!-- Main -->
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
    <!-- End Navbar -->

    <div class="dashboard-main-body">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">News List</h6>
        <ul class="d-flex align-items-center gap-2">
          <li class="fw-medium">
            <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
              <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
              Dashboard
            </a>
          </li>
          <li>-</li>
          <li class="fw-medium">News List</li>
        </ul>
      </div>

      <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <form method="post">
              <select class="form-select form-select-sm w-auto" name="Categorie_id" onchange="submit()">
                <option>Categorie</option>
                <?php foreach ($categories as $categorie) : ?>
                  <option <?php if (isset($_POST['Categorie_id']) && $_POST['Categorie_id'] == $categorie['id']) echo 'selected' ?>
                    value="<?= $categorie['id'] ?>"><?= $categorie['nomCategories'] ?></option>
                <?php endforeach ?>
              </select>
            </form>
            <a href="create.php" class="btn btn-sm btn-primary-600">
              <i class="ri-add-line"></i> Create Article
            </a>
          </div>
        </div>

        <div class="card-body">
          <table class="table bordered-table mb-0">
            <thead>
              <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Title</th>
                <th>Date</th>
                <th>Time</th>
                <th>Categorie</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($news as $new): ?>
              <tr>
                <td><?= $new['id'] ?></td>
                <td><?= $new['nom'] ?></td>
                <td>
                  <div class="d-flex align-items-center p1">
                    <img src="<?= $new['photo'] ?>" alt="<?= $new['photo'] ?>" class="flex-shrink-0 me-12 radius-8" style="width: 60px; height: 60px; object-fit: cover;">
                    <h8 class="text-md mb-0 fw-medium flex-grow-1 form-check-label" style="width: 160px; height: 60px;"><?= $new['title'] ?></h8>
                  </div>
                </td>
                <td><?= $new['date'] ?></td>
                <td><?= $new['time'] ?></td>
                <td>
                  <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm"><?= $new['Categorie_id'] ?></span>
                </td>
                <td>
                  <a href="view.php?id=<?= $new['id'] ?>" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                    <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                  </a>
                  <a href="update.php?id=<?= $new['id'] ?>" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                    <iconify-icon icon="lucide:edit"></iconify-icon>
                  </a>
                  <a href="news.php?id=<?= $new['id'] ?>" onclick="return confirm('are you sure ?')" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                    <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                  </a>
                  <a href="comments.php?id=<?= $new['id'] ?>"  class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
                    <iconify-icon icon="mdi:comment-outline"></iconify-icon>
                  </a>
                </td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>

          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-24">
            <ul class="pagination d-flex flex-wrap align-items-center gap-2 justify-content-center">
              <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                  <a class="page-link text-secondary-light fw-medium radius-4 border-0 px-10 py-10 d-flex align-items-center justify-content-center h-32-px w-32-px bg-base"
                    href="?page=<?= $i ?>">
                    <?= $i ?>
                  </a>
                </li>
              <?php endfor; ?>
            </ul>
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

  <!-- JS -->
  <script src="assets/js/lib/jquery-3.7.1.min.js"></script>
  <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
  <script src="assets/js/lib/apexcharts.min.js"></script>
  <script src="assets/js/lib/dataTables.min.js"></script>
  <script src="assets/js/lib/iconify-icon.min.js"></script>
  <script src="assets/js/lib/jquery-ui.min.js"></script>
  <script src="assets/js/lib/jquery-jvectormap-2.0.5.min.js"></script>
  <script src="assets/js/lib/jquery-jvectormap-world-mill-en.js"></script>
  <script src="assets/js/lib/magnifc-popup.min.js"></script>
  <script src="assets/js/lib/slick.min.js"></script>
  <script src="assets/js/lib/prism.js"></script>
  <script src="assets/js/lib/file-upload.js"></script>
  <script src="assets/js/lib/audioplayer.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
