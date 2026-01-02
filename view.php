<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("location: login.php");
    exit;
}
include 'connect.php';
$id=$_GET['id'];
$query="SELECT * from news where id='$id'";
$result=mysqli_query($con,$query) or die("erreur de connect");
$rows=mysqli_fetch_assoc($result);


?>
<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Shared on THEMELOCK.COM - Zaira - News Magazine HTML Template</title>
        <meta name="description" content="Zaira - News Magazine HTML Template">
        <meta name="viewport" content="width=device-width, initial-scale=1">

		<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
        <!-- Place favicon.ico in the root directory -->

        <!-- CSS here -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/animate.min.css">
        <link rel="stylesheet" href="assets/css/magnific-popup.css">
        <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
        <link rel="stylesheet" href="assets/css/flaticon.css">
        <link rel="stylesheet" href="assets/css/slick.css">
        <link rel="stylesheet" href="assets/css/swiper-bundle.css">
        <link rel="stylesheet" href="assets/css/default.css">
        <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/responsive.css">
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
        <!-- Dark/Light-toggle -->
        <div class="darkmode-trigger">
            <label class="modeSwitch">
                <input type="checkbox">
                <span class="icon"></span>
            </label>
        </div>
        <!-- Dark/Light-toggle-end -->
        <!-- main-area -->
      <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title">View Article</h5>
        <a href="news.php" class="btn-close"></a>
      </div>
        <div class="modal-body">
        <main class="fix">
            <!-- blog-details-area -->
            <section class="blog-details-area pt-20 pb-20">
                <div class="container">
                    <div class="author-inner-wrap">
                        <div class="row justify-content-center">
                            <div class="col-40">
                                <div class="blog-details-wrap">
                                    <div class="blog-details-content">
                                        <div class="blog-details-content-top">
                                            <a href="blog.html" class="post-tag"><?php echo $rows['Categorie_id']?></a>
                                            <h2 class="title"><?php echo $rows['title']?></h2>
                                            <div class="bd-content-inner">
                                                <div class="blog-post-meta">
                                                    <ul class="list-wrap">
                                                        <li><i class="flaticon-user"></i>by<a href="author.html"><?php echo $rows['nom']?></a></li>
                                                        <li><i class="flaticon-calendar"></i><?php echo $rows['date']?></li>
                                                        <li><i class="flaticon-chat"></i><a href="blog-details.html">05 Comments</a></li>
                                                        <li><i class="flaticon-history"></i><?php echo $rows['time']?></li>
                                                    </ul>
                                                </div>
                                                <div class="blog-details-social">
                                                    <ul class="list-wrap">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="blog-details-thumb">
                                            <img src="<?php echo $rows['photo']?>" alt="<?php echo $rows['photo']?>">
                                        </div>
                                        <p class="first-info"><?php echo $rows['text']?></p>
                                        <div class="blog-details-inner">
                                            <div class="row align-items-center">
                                                <div class="col-md-6">
                                                    <div class="blog-details-inner-img">
                                                        <img src="<?php echo $rows['photo2']?>" alt="<?php echo $rows['photo2']?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="blog-details-inner-content">
                                                        <h3 class="title-two"><?php echo $rows['title2']?></h3>
                                                        <p><?php echo $rows['text2']?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="blog-details-video">
                                            <img src="<?php echo $rows['photo3']?>" alt="<?php echo $rows['photo3']?>">
                                            <a href="https://www.youtube.com/watch?v=G_AEL-Xo5l8" class="paly-btn popup-video"><i class="fas fa-play"></i></a>
                                        </div>
                                        <p><?php echo $row['text3']?></p>
                                        <div class="blog-details-bottom">
                                            <div class="row align-items-center">
                                                <div class="col-lg-6">
                                                    <div class="post-tags">
                                                        <h5 class="title">Tags:</h5>
                                                        <ul class="list-wrap">
                                                            <li><a href="blog.html">Morocco</a></li>
                                                            <li><a href="blog.html">Fotboll</a></li>
                                                            <li><a href="blog.html">world Cup</a></li>

                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="post-share">
                                                        <h5 class="title">Share:</h5>
                                                        <ul class="list-wrap">
                                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- blog-details-area-end -->
        </main>
        </div>
        <!-- main-area-end -->



        <!-- JS here -->
        <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/jquery.magnific-popup.min.js"></script>
        <script src="assets/js/slick.min.js"></script>
        <script src="assets/js/swiper-bundle.js"></script>
        <script src="assets/js/ajax-form.js"></script>
        <script src="assets/js/wow.min.js"></script>
        <script src="assets/js/main.js"></script>
    </body>
</div>
</div>
</div>
</div>
</html>
