<?php 

include 'connect.php';


if (isset($_GET['id'])) {
    extract($_GET);
    $new_id=$_GET['id'];
    $query="SELECT * from comments where new_id='$new_id'";
    $result=mysqli_query($con,$query) or die("erreur de requete");
    $newcomment=mysqli_fetch_all($result,MYSQLI_ASSOC);
} 


if (isset($_POST['submit'])) {
    extract($_POST);
    $nom = mysqli_real_escape_string($con, $nom);
    $date = mysqli_real_escape_string($con, $email);
    $time = mysqli_real_escape_string($con, $comment);
    $new_id = $_GET['id'];
    $query = "INSERT INTO comments (nom, email, comment,new_id) VALUES ('$nom','$email','$comment','$new_id')";
    mysqli_query($con, $query) or die("Erreur de requête: " . mysqli_error($con));
    header("location:details.php?id=$new_id");
}
if (isset($_POST['save'])) {
    extract($_POST);
    $nom = mysqli_real_escape_string($con, $nom);
    $date = mysqli_real_escape_string($con, $email);
    $time = mysqli_real_escape_string($con, $comment);
    $comment_id = $_GET['id'];
    $query = "INSERT INTO comments (nom, email, comment,comment_id) VALUES ('$nom','$email','$comment','$comment_id')";
    mysqli_query($con, $query) or die("Erreur de requête: " . mysqli_error($con));
    header("location:details.php?id=$new_id");
}



$id=$_GET['id'];
$query="SELECT * from news where id='$id'";
$result=mysqli_query($con,$query) or die("erreur de connect");
$row=mysqli_fetch_assoc($result);


$query="SELECT * from news ORDER BY id DESC LIMIT 3";
$result=mysqli_query($con,$query) or die("erreur de requete");
$news=mysqli_fetch_all($result,MYSQLI_ASSOC);



include "connect.php";
$query="SELECT * from categories ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$categories=mysqli_fetch_all($result,MYSQLI_ASSOC);


$query = "SELECT * FROM news ORDER BY id DESC LIMIT 1";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$new1 = mysqli_fetch_all($result, MYSQLI_ASSOC);



 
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
    </head>
    <body>

        <!-- preloader -->
        <div id="preloader">
            <div class="loader-inner">
                <div id="loader">
                    <h2 id="bg-loader">News<span>.</span></h2>
                    <h2 id="fg-loader">News<span>.</span></h2>
                </div>
            </div>
        </div>
        <!-- preloader-end -->

        <!-- Dark/Light-toggle -->
        <div class="darkmode-trigger">
            <label class="modeSwitch">
                <input type="checkbox">
                <span class="icon"></span>
            </label>
        </div>
        <!-- Dark/Light-toggle-end -->

		<!-- Scroll-top -->
        <button class="scroll-top scroll-to-target" data-target="html">
            <i class="fas fa-angle-up"></i>
        </button>
        <!-- Scroll-top-end-->

        <!-- header-area -->
          <header>
            <div id="header-fixed-height"></div>
            <div id="sticky-header" class="menu-area">
                <div class="container-fluid p-0">
                    <div class="row g-0">
                        <div class="col-12">
                            <div class="menu-wrap">
                                <div class="row align-items-center g-0">
                                    <div class="col-xl-5">
                                        <div class="header-left-side">
                                            <div class="offcanvas-toggle">
                                                <a href="javascript:void(0)" class="menu-tigger">
                                                    <span></span>
                                                    <span></span>
                                                    <span></span>
                                                </a>
                                            </div>
                                              <div class="navbar-wrap main-menu d-none d-xl-flex">
                                                <ul class="navigation ">
                                                    <li class="active menu-item-has-children"><a href="index.php">Home</a>

                                                    </li>
                                                    <li><a href="about.php">About Us</a></li>
                                                    <li class="menu-item-has-children"><a href="#">Features</a>
                                                        <ul class="sub-menu">
                                                            <li><a href="author.php">Author Details</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="menu-item-has-children"><a  href="#">Categories</a>
                                                    
                                                        <ul class="sub-menu">
                                                            <?php foreach ($categories as $categorie):?>
                                                            <li><a href="Categorie.php?Categorie_id=<?=$categorie['id'] ?>"><?php echo $categorie['nomCategories'] ?></a></li>
                                                             <?php endforeach ?>
                                                        </ul>
                                                   
                                                    </li>
                                                    <li><a href="contact.php">Contact</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-2 col-lg-3 col-md-4">
                                        <div class="logo text-center">
                                            <a href="index.html"><img src="assets/img/logo/logo.png" alt="Logo"></a>
                                        </div>
                                        <div class="logo d-none text-center">
                                            <a href="index.html"><img src="assets/img/logo/logo.png" alt="Logo"></a>
                                        </div>
                                    </div>
                                    <div class="col-xl-5 col-lg-9 col-md-8">
                                    <div class="header-right-side">
                                    <div class="header-search-wrap">
                                    <form action="#" id="searchForm">
                                        <input type="text" placeholder="Search here . . ." id="searchInput">
                                        <button type="submit"><i class="flaticon-search"></i></button>
                                    </form>
                                    </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="mobile-nav-toggler"><i class="fas fa-bars"></i></div>
                            </div>

                            <!-- Mobile Menu  -->
                            <div class="mobile-menu">
                                <nav class="menu-box">
                                    <div class="close-btn"><i class="fas fa-times"></i></div>
                                    <div class="nav-logo">
                                        <a href="index.html"><img src="assets/img/logo/logo.png" alt="Logo"></a>
                                    </div>
                                    <div class="nav-logo d-none">
                                        <a href="index.html"><img src="assets/img/logo/logo.png" alt="Logo"></a>
                                    </div>
                                    <div class="mobile-search">
                                        <form action="#">
                                            <input type="text" placeholder="Search here...">
                                            <button><i class="flaticon-search"></i></button>
                                        </form>
                                    </div>
                                    <div class="menu-outer">
                                        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                                    </div>
                                    <div class="social-links">
                                        <ul class="clearfix list-wrap">
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                        </ul>
                                    </div>
                                </nav>
                            </div>
                            <div class="menu-backdrop"></div>
                            <!-- End Mobile Menu -->

                        </div>
                    </div>
                </div>
            </div>

            <!-- offCanvas-area -->
            <div class="offCanvas-wrap">
                <div class="offCanvas-body">
                    <div class="offCanvas-toggle">
                        <span></span>
                        <span></span>
                    </div>
                    <div class="offCanvas-content">
                        <div class="offCanvas-logo logo">
                            <a href="index.html" class="logo-dark"><img src="assets/img/logo/logo.png" alt="Logo"></a>
                            <a href="index.html" class="logo-light"><img src="assets/img/logo/w_logo.png" alt="Logo"></a>
                        </div>
                        <p>The argument in favor of using filler text goes something like this: If you use any real content in the Consulting Process anytime you reach.</p>
                        <ul class="offCanvas-instagram list-wrap">
                            <li><a href="assets/img/blog/hr_post01.jpg" class="popup-image"><img src="assets/img/blog/hr_post01.jpg" alt="img"></a></li>
                            <li><a href="assets/img/blog/hr_post02.jpg" class="popup-image"><img src="assets/img/blog/hr_post02.jpg" alt="img"></a></li>
                            <li><a href="assets/img/blog/hr_post03.jpg" class="popup-image"><img src="assets/img/blog/hr_post03.jpg" alt="img"></a></li>
                            <li><a href="assets/img/blog/hr_post04.jpg" class="popup-image"><img src="assets/img/blog/hr_post04.jpg" alt="img"></a></li>
                            <li><a href="assets/img/blog/hr_post05.jpg" class="popup-image"><img src="assets/img/blog/hr_post05.jpg" alt="img"></a></li>
                            <li><a href="assets/img/blog/hr_post06.jpg" class="popup-image"><img src="assets/img/blog/hr_post06.jpg" alt="img"></a></li>
                        </ul>
                    </div>
                    <div class="offCanvas-contact">
                        <h4 class="title">Get In Touch</h4>
                        <ul class="offCanvas-contact-list list-wrap">
                            <li><i class="fas fa-envelope-open"></i><a href="mailto:info@webmail.com">info@webmail.com</a></li>
                            <li><i class="fas fa-phone"></i><a href="tel:88899988877">888 999 888 77</a></li>
                            <li><i class="fas fa-map-marker-alt"></i> 12/A, New Booston, NYC</li>
                        </ul>
                        <ul class="offCanvas-social list-wrap">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="offCanvas-overlay"></div>
            <!-- offCanvas-area-end -->
        </header>
        <!-- header-area-end -->


        <!-- main-area -->
        <main class="fix">

            <!-- breadcrumb-area -->
            <div class="breadcrumb-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcrumb-content">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                        <li class="breadcrumb-item" aria-current="page"><a href="blog.html">Blogs</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Inauguration and World Cup Qualifier Victory</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- breadcrumb-area-end -->

            <!-- blog-details-area -->
            <section class="blog-details-area pt-60 pb-60">
                <div class="container">
                    <div class="author-inner-wrap">
                        <div class="row justify-content-center">
                            <div class="col-70">
                                <div class="blog-details-wrap">
                                    <div class="blog-details-content">
                                        <div class="blog-details-content-top">
                                            <a href="blog.html" class="post-tag"><?php echo $row['Categorie_id']?></a>
                                            <h2 class="title"><?php echo $row['title']?></h2>
                                            <div class="bd-content-inner">
                                                <div class="blog-post-meta">
                                                    <ul class="list-wrap">
                                                        <li><i class="flaticon-user"></i>by<a href="author.html"><?php echo $row['nom']?></a></li>
                                                        <li><i class="flaticon-calendar"></i><?php echo $row['date']?></li>
                                                        <li><i class="flaticon-chat"></i><a href="blog-details.html">05 Comments</a></li>
                                                        <li><i class="flaticon-history"></i><?php echo $row['time']?></li>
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
                                            <img src="<?php echo $row['photo']?>" alt="<?php echo $row['photo']?>">
                                        </div>
                                        <p class="first-info"><?php echo $row['text']?></p>
                                        <div class="blog-details-inner">
                                            <div class="row align-items-center">
                                                <div class="col-md-6">
                                                    <div class="blog-details-inner-img">
                                                        <img src="<?php echo $row['photo2']?>" alt="<?php echo $row['photo2']?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="blog-details-inner-content">
                                                        <h3 class="title-two"><?php echo $row['title2']?></h3>
                                                        <p><?php echo $row['text2']?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="blog-details-video">
                                            <img src="<?php echo $row['photo3']?>" alt="<?php echo $row['photo3']?>">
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
                                    <div class="blog-avatar-wrap mb-50">
                                        <div class="blog-avatar-img">
                                            <a href="#"><img src="assets/img/images/authorimg.png"alt="img"></a>
                                        </div>
                                        <div class="blog-avatar-info">
                                            <span class="designation">Author</span>
                                            <h4 class="name"><a href="author.html">Cameron Williamson</a></h4>
                                            <p>Finanappreciate your trust greatly Our clients choose dentace ducts because kneer ow we are the best area Awaitingare really.</p>
                                        </div>
                                    </div>
                                    <div class="comments-wrap">
                                        <h3 class="comments-wrap-title">02 Comments</h3>
                                        <div class="latest-comments">
                                            <?php foreach($newcomment as $new): ?>
                                                <ul class="list-wrap">
                                                    <li>
                                                        <div class="comments-box">
                                                            <div class="comments-text">
                                                                <div class="avatar-name">
                                                                    <h6 class="name"><?php echo $new['nom']?></h6>
                                                                </div>
                                                                <p><?php echo $new['comment']?></p>
                                                                <a href="#" class="reply-btn">Reply</a>
                                                            </div>
                                                        </div>

                                                        <?php
                                                        
                                                        $comment_id = $new['id'];
                                                        $query = "SELECT * FROM replys WHERE comment_id='$comment_id'";
                                                        $result = mysqli_query($con, $query) or die("Erreur de requete");
                                                        $replys = mysqli_fetch_all($result, MYSQLI_ASSOC);
                                                        ?>
                                                        <?php foreach($replys as $reply):?>
                                                        <ul class="children">
                                                            <li>
                                                                <div class="comments-box">
                                                                    <div class="comments-text">
                                                                        <div class="avatar-name">
                                                                            <h6 class="name"><?php echo $reply['nom'] ?></h6>
                                                                        </div>
                                                                        <p><?php echo $reply['comment'] ?></p>
                                                                        <a href="#" class="reply-btn" id="button1">Reply</a>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                        <?php endforeach?>
                                                    </li>
                                                </ul>
                                            <?php endforeach ?>

                                        </div>
                                    </div>
                                    <div class="comment-respond">
                                        <h3 class="comment-reply-title">Post a comment</h3>
                                        <form action="#" class="comment-form" method="post">
                                            <p class="comment-notes">Your email address will not be published. Required fields are marked *</p>
                                            <div class="form-grp">
                                                <textarea name="comment" placeholder="Comment" name="comment" id="comment"></textarea>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-grp">
                                                        <input type="text" placeholder="Name" name="nom" id="name">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-grp">
                                                        <input type="email" placeholder="Email" name="email" id="email">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="form-grp checkbox-grp">
                                                <input type="checkbox" id="checkbox_two">
                                                <label for="checkbox_two">Save my name, email, and website in this browser for the next time I comment.</label>
                                            </div>
                                            <button type="submit" class="btn btn-two" name="submit" id="save">Post Comment</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-30">
                                <div class="sidebar-wrap">
                                    <div class="sidebar-widget">
                                        <div class="sidebar-search">
                                            <form action="#">
                                                <input type="text" placeholder="Search . . .">
                                                <button type="submit"><i class="flaticon-search"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="sidebar-widget sidebar-widget-two">
                                        <div class="widget-title mb-30">
                                            <h6 class="title">Hot Categories</h6>
                                            <div class="section-title-line"></div>
                                        </div>
                                        <div class="sidebar-categories">
                                            <ul class="list-wrap">
                                                <?php foreach ($categories as $categorie):?>
                                                <li>
                                                    <a href="Categorie.php?Categorie_id=<?=$categorie['id'] ?>" data-background="<?php echo $categorie['img'] ?>">
                                                        <span class="post-tag post-tag-three"><?php echo $categorie['nomCategories'] ?></span>
                                                        <span class="right-arrow">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none">
                                                                <path d="M1.72308 16L0 14.2769L11.8154 2.46154H1.23077V0H16V14.7692H13.5385V4.18462L1.72308 16Z" fill="currentcolor"></path>
                                                                <path d="M1.72308 16L0 14.2769L11.8154 2.46154H1.23077V0H16V14.7692H13.5385V4.18462L1.72308 16Z" fill="currentcolor"></path>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </li>
                                                <?php endforeach ?>
                                            </ul>
                                        </div>
                                    
                                    </div>
                                    <div class="sidebar-widget sidebar-widget-two">
                                        <div class="widget-title mb-25">
                                            <h2 class="title">Subscribe & Followers</h2>
                                            <div class="section-title-line"></div>
                                        </div>
                                        <div class="sidebar-social-wrap">
                                            <ul class="list-wrap">
                                                <li><a href="#"><i class="fab fa-facebook-f"></i>facebook</a></li>
                                                <li><a href="#"><i class="fab fa-twitter"></i>twitter</a></li>
                                                <li><a href="#"><i class="fab fa-instagram"></i>instagram</a></li>
                                                <li><a href="#"><i class="fab fa-youtube"></i>youtube</a></li>
                                                <li><a href="#"><i class="fab fa-linkedin-in"></i>LinkedIn</a></li>
                                                <li><a href="#"><i class="fab fa-pinterest-p"></i>Pinterest</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="sidebar-widget sidebar-widget-two">
                                        <div class="widget-title mb-30">
                                            <h6 class="title">Recent News</h6>
                                            <div class="section-title-line"></div>
                                        </div>
                                        <div class="hot-post-wrap">
                                            <div class="hot-post-item">
                                                <?php foreach ($new1 as $new):?>
                                                <div class="hot-post-thumb">
                                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo2']?>" alt="<?php echo $new['photo2']?>"></a>
                                                </div>
                                                <?php endforeach ?>


                                                <?php foreach ($news as $new):?>
                                                <div class="hot-post-content">
                                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag"><?php echo $new['Categorie_id']?></a>
                                                    <h4 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title']?></a></h4>
                                                    <div class="blog-post-meta">
                                                        <ul class="list-wrap">
                                                            <li><i class="flaticon-calendar"></i><?php echo $new['date']?></li>
                                                            <li><i class="flaticon-history"></i><?php echo $new['time']?></li>
                                                        </ul>
                                                    </div>
                                                </div> <br>
                                                <?php endforeach ?>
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
        <!-- main-area-end -->

        <!-- footer-area -->
        <footer>
            <div class="footer-area">
                <div class="footer-top">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-3 col-md-7">
                                <div class="footer-widget">
                                    <div class="fw-logo">
                                        <a href="index.html"><img src="assets/img/logo/logo.png" alt=""></a>
                                    </div>
                                    <div class="footer-content">
                                        <p>Browned butter and brown sugar caramelly goodness, crispy edges thick and soft centers and melty little puddles of chocolate.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-5 col-sm-6">
                                <div class="footer-widget">
                                    <h4 class="fw-title">Company</h4>
                                    <div class="footer-link-wrap">
                                        <ul class="list-wrap">
                                            <li><a href="about.html">About Us</a></li>
                                            <li><a href="contact.html">The Test Kitchen</a></li>
                                            <li><a href="contact.html">Podcast</a></li>
                                            <li><a href="contact.html">Events</a></li>
                                            <li><a href="contact.html">Jobs</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="footer-widget">
                                    <h4 class="fw-title">Get Help</h4>
                                    <div class="footer-link-wrap">
                                        <ul class="list-wrap">
                                            <li><a href="contact.html">Contact & Faq</a></li>
                                            <li><a href="contact.html">Oders & Returns</a></li>
                                            <li><a href="contact.html">Gift Cards</a></li>
                                            <li><a href="contact.html">Register</a></li>
                                            <li><a href="contact.html">Catalog</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <div class="footer-widget">
                                    <h4 class="fw-title">Explore</h4>
                                    <div class="footer-link-wrap">
                                        <ul class="list-wrap">
                                            <li><a href="contact.html">The Shop</a></li>
                                            <li><a href="contact.html">Recipes</a></li>
                                            <li><a href="contact.html">Food</a></li>
                                            <li><a href="contact.html">Travel</a></li>
                                            <li><a href="contact.html">Hotline</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <div class="footer-widget">
                                    <h4 class="fw-title">Follow us On</h4>
                                    <div class="footer-link-wrap">
                                        <ul class="list-wrap">
                                            <li><a href="#">facebook</a></li>
                                            <li><a href="#">Twitter</a></li>
                                            <li><a href="#">Instagram</a></li>
                                            <li><a href="#">Youtube</a></li>
                                            <li><a href="#">Pinterest</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="footer-bottom-menu">
                                    <ul class="list-wrap">
                                        <li><a href="contact.html">Privacy Policy & Terms</a></li>
                                        <li><a href="contact.html">Site Credits</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="copyright-text">
                                    <p>© 2023 All Rights Reserved</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- footer-area-end -->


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
</html>
