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


$id=$_GET['id'];
$query = "SELECT * FROM categories";
$result=mysqli_query($con,$query) or die("erreur de connect");
$Categories=mysqli_fetch_all($result,MYSQLI_ASSOC);

$query="SELECT * from news where id='$id'";
$result=mysqli_query($con,$query) or die("erreur de connect");
$new=mysqli_fetch_assoc($result);


if (isset($_POST["edit"])) {
    extract($_POST);
    $nom = mysqli_real_escape_string($con, $nom);
    $date = mysqli_real_escape_string($con, $date);
    $time = mysqli_real_escape_string($con, $time);
    $Categorie_id = mysqli_real_escape_string($con, $Categorie_id);
    $title = mysqli_real_escape_string($con, $title);
    $title2 = mysqli_real_escape_string($con, $title2);
    $text = mysqli_real_escape_string($con, $text);
    $text2 = mysqli_real_escape_string($con, $text2);
    $text3 = mysqli_real_escape_string($con, $text3);

    $old = mysqli_fetch_assoc(mysqli_query($con, "SELECT photo, photo2, photo3 FROM news WHERE id='$id'"));

    if (!empty($_FILES['photo']['name'])) {
        $filename = $_FILES['photo']['name'];
        $destination = "photos/" . basename($filename);
        move_uploaded_file($_FILES['photo']['tmp_name'], $destination);
    } else {
        $destination = $old['photo']; // keep old photo
    }

    // --- PHOTO 2 ---
    if (!empty($_FILES['photo2']['name'])) {
        $filename1 = $_FILES['photo2']['name'];
        $destination1 = "photos/" . basename($filename1);
        move_uploaded_file($_FILES['photo2']['tmp_name'], $destination1);
    } else {
        $destination1 = $old['photo2']; // keep old photo
    }

    // --- PHOTO 3 ---
    if (!empty($_FILES['photo3']['name'])) {
        $filename2 = $_FILES['photo3']['name'];
        $destination2 = "photos/" . basename($filename2);
        move_uploaded_file($_FILES['photo3']['tmp_name'], $destination2);
    } else {
        $destination2 = $old['photo3']; // keep old photo
    }
    $query="UPDATE news set 
    nom='$nom',
    date='$date',
    time='$time',
    Categorie_id='$Categorie_id',
    title='$title',
    text='$text',
    photo='$destination',
    title2='$title2',
    text2='$text2',
    photo2='$destination1',
    text3='$text3',
    photo3='$destination2' where id='$id'";
    mysqli_query($con,$query) or die ("erreur de requte");
    header("location:news.php");
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wowdash - Bootstrap 5 Admin Dashboard HTML Template</title>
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
  <link rel="stylesheet" href="create.css">
      <style>
          body {
            margin: 0;
            padding: 0;
            overflow: hidden; /* prevent scroll behind modal */
          }
          #news-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            border: none;
            z-index: 0;
          }

          #overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6); 
            backdrop-filter: blur(3px);  
            z-index: 1;
          }

          .modal.show {
            z-index: 2; 
          }

    </style>
</head>
<body>
<iframe id="news-bg" src="news.php" title="News Page"></iframe>
<div id="overlay"></div>
<div class="modal fade show" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-modal="true" style="display: block;">
<div class="modal-dialog modal-lg">
      <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title">Edit Article</h5>
        <a href="news.php" class="btn-close"></a>
          <div class="navbar-header">
              <div class="row align-items-center justify-content-between">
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
      </div>

      <div class="modal-body">
<main>


  <div class="dashboard-main-body">

    
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
  <h6 class="fw-semibold mb-0">New Article</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Dashboard
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">New Article</li>
  </ul>
</div>
<div>
  
                <div class="main-content">
                <div class="content-wrapper card">
                    <div>
                        <h3>Edit article</h3>
                    </div>
                <form  action="" method="post" enctype="multipart/form-data">
                <div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label for="nom" class="form-label fw-medium" style="font-size: 15px;">
                                <i class="bi bi-person-circle me-2"></i>Admin name
                            </label>
                            <input type="text" class="form-control" id="nom" name="nom" value="<?php echo $new['nom']?>" placeholder="Enter last name" required style="padding: 10px 12px; border: 1px solid #dee2e6; border-radius: 6px;">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="date" class="form-label fw-medium" style="font-size: 15px;">
                                <i class="bi bi-calendar3 me-2"></i>Date
                            </label>
                            <input type="date" class="form-control" id="date" name="date" value="<?php echo $new['date']?>" required style="padding: 10px 12px; border: 1px solid #dee2e6; border-radius: 6px;">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="time" class="form-label fw-medium" style="font-size: 15px;">
                                <i class="bi bi-clock me-2"></i>Time
                            </label>
                            <input type="time" class="form-control" id="time" name="time" value="<?php echo $new['time']?>" required style="padding: 10px 12px; border: 1px solid #dee2e6; border-radius: 6px;">
                        </div>
                        <div class="col-md-4">
                                <select name="Categorie_id" id="" class="form-control" >
                                    <option  class="form-label"> Select Categorie</option>
                                    <?php  foreach($Categories as $Categorie):?>
                                    <option value="<?= $Categorie['id'] ?>" <?php if($Categorie['id'] == $new['Categorie_id']) echo 'selected'; ?>>
                                        <?= $Categorie['nomCategories']?> 
                                    <?php endforeach ?>
                                </select>
                        </div>
                    </div> <br>

  
                    <input type="text" name="title" value="<?php echo $new['title']?>" placeholder="Title" class="input1" >
                <div class="size0">
                    <label class="file-input1" id="fileLabel" style="background-image:url('<?php echo $new['photo'] ?>')"><span>Click to upload</span>
                        <input type="file" name="photo" id="fileInput" accept="image/*" onchange="showImage(event)" value="<?php echo $new['photo']?>" >
                    </label>
                </div>

                <div class="input-container">
                    <label class="input-label ">Text</label>
                    <textarea name="text" class="input2 "><?php echo $new['text']?></textarea>
                </div>

                <div class="text-photo-container">
                    <div class="size">
                        <label class="file-input2" id="fileLabel2" style="background-image:url('<?php echo $new['photo2'] ?>')">><span>Click to upload</span>
                            <input type="file" name="photo2" id="fileInput2" accept="image/*" onchange="showImage2(event)"  value="<?php echo $new['photo2']?>" >
                        </label>
                    </div>
                    <div class="input-container1">
                        <label class="input-label">Text 2</label>
                        <textarea name="text2" class="input3"><?php echo $new['text2']?></textarea>
                    </div>
                </div>

                <div class="size0">
                    <label class="file-input1" id="fileLabel3" style="background-image:url('<?php echo $new['photo3'] ?>')"><span>Click to upload</span>
                        <input type="file" name="photo3"  id="fileInput3" accept="image/*" onchange="showImage3(event)" value="<?php echo $new['photo3']?>" >
                    </label>


                </div>

                <div class="input-container">
                    <label class="input-label" >Text 3</label>
                    <textarea name="text3" class="input4"><?php echo $new['text3']?></textarea>
                </div>
                <input type="text" name="title2"  value="<?php echo $new['title2']?>" placeholder="Title" class="input1">
                <button type="submit" name="edit" class="btn-custom btn-draft" style="margin-top: 30px; width: 200px; justify-content: center;">
                    <i class="fas fa-paper-plane"></i> Save your edit 
                </button>
            </form>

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
function showImage(event) {
    const label = document.getElementById('fileLabel');
    const span = label.querySelector('span');
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => { label.style.backgroundImage = `url(${e.target.result})`; span.style.display='none'; };
        reader.readAsDataURL(file);
    }
}
function showImage2(event) {
    const label = document.getElementById('fileLabel2');
    const span = label.querySelector('span');
    const file = event.target.files[0];
    if(file){ const reader = new FileReader(); reader.onload = e => {label.style.backgroundImage=`url(${e.target.result})`; span.style.display='none';}; reader.readAsDataURL(file);}
}
function showImage3(event) {
    const label = document.getElementById('fileLabel3');
    const span = label.querySelector('span');
    const file = event.target.files[0];
    if(file){ const reader = new FileReader(); reader.onload = e => {label.style.backgroundImage=`url(${e.target.result})`; span.style.display='none';}; reader.readAsDataURL(file);}
}
</script>
</body>
</html>