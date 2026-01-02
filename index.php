
<?php 
include "connect.php";
$query = "SELECT * FROM news ORDER BY id DESC LIMIT 6";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$news = mysqli_fetch_all($result, MYSQLI_ASSOC);


$query = "SELECT * FROM news WHERE Categorie_id!=1  ORDER BY id DESC LIMIT 2";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$newss2 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query = "SELECT * FROM news WHERE Categorie_id!=3 ORDER BY id DESC LIMIT 3";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$newss3 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query = "SELECT * FROM news WHERE Categorie_id=1 ORDER BY id DESC LIMIT 1";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$new1 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query = "SELECT * FROM news WHERE Categorie_id=2 ORDER BY id DESC LIMIT 1";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$new2 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query = "SELECT * FROM news WHERE Categorie_id=3 ORDER BY id DESC LIMIT 1";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$new3 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query = "SELECT * FROM news WHERE Categorie_id=4 ORDER BY id DESC LIMIT 1";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$new4 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query = "SELECT * FROM news WHERE Categorie_id=5 ORDER BY id DESC LIMIT 1";
$result = mysqli_query($con, $query) or die("Erreur de requête");
$new5 = mysqli_fetch_all($result, MYSQLI_ASSOC);





$query="SELECT * from categories ";
$result=mysqli_query($con,$query) or die("erreur de requete");
$categories=mysqli_fetch_all($result,MYSQLI_ASSOC);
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
        <link rel="stylesheet" href="recherche.js">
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
                                        <a href="index.html"><img src="assets/img/logo/w_logo.png" alt="Logo"></a>
                                    </div>
                                    <div class="mobile-search">
                                        <form action="#" id="searchForm">
                                            <input type="text" placeholder="Search here..." id="searchInput">
                                            <button><i class="flaticon-search"></i></button>
                                        </form>
                                    </div>
                                    <div class="menu-outer">
                                        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                                    </div>
                                    <div class="social-links">
                                        <ul class="clearfix list-wrap">
                                            <li><a href="javascript:void(0)"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="javascript:void(0)"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="javascript:void(0)"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="javascript:void(0)"><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href="javascript:void(0)"><i class="fab fa-youtube"></i></a></li>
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
                            <li><a href="javascript:void(0)"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="javascript:void(0)"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="javascript:void(0)"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="javascript:void(0)"><i class="fab fa-youtube"></i></a></li>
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
  <div id="itemList">
            <section class="featured-post-area pt-60 pb-30">
                <div class="container">
                    <div class="featured-post-wrap">
                        <div class="row featured-post-active">
                            <?php foreach ($news as $new):?>
                            <div class="col-lg-3">
                                <div class="featured-post-item">
                                    <div class="featured-post-thumb">
                                        <a href="details.php?id=<?= $new['id']?>"><img src="<?php echo $new['photo']?>" alt="<?php echo $new['photo']?>"></a>
                                    </div>
                                    <div class="featured-post-content">
                                        <a href="details.php?id=<?= $new['id']?>" class="post-tag"><?php echo $new['Categorie_id']?></a>
                                        <h2 class="post-title"><a href="details.php?id=<?= $new['id']?>"><?php echo $new['title']?></a></h2>
                                        <div class="blog-post-meta">
                                            <ul class="list-wrap">
                                                <li><i class="flaticon-user"></i>by<a href="details.php?id=<?= $new['id']?>"><?php echo $new['nom']?></a></li>
                                                <li><i class="flaticon-calendar"></i><?php echo $new['date']?></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach?>
                        </div>
                    </div>
                </div>
            </section>
            <!-- featured-post-area-end -->

            <!-- latest-post-area -->
            <section class="latest-post-area pt-60 pb-60">
                <div class="container">
                    <div class="latest-post-inner-wrap">
                        <div class="row">
                            <div class="col-70">
                                <div class="section-title-wrap mb-30">
                                    <div class="section-title">
                                        <h2 class="title">Explore Latest News</h2>
                                    </div>
                                    <div class="view-all-btn">
                                        <a href="author.php" class="link-btn">View All
                                            <span class="svg-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10" fill="none">
                                                    <path d="M1.07692 10L0 8.92308L7.38462 1.53846H0.769231V0H10V9.23077H8.46154V2.61538L1.07692 10Z" fill="currentColor" />
                                                    <path d="M1.07692 10L0 8.92308L7.38462 1.53846H0.769231V0H10V9.23077H8.46154V2.61538L1.07692 10Z" fill="currentColor" />
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="section-title-line"></div>
                                </div>
                                <div class="latest-post-item-wrap">
                                    <div class="row">
                                        <div class="col-66">
                                            <div class="featured-post-item latest-post-item big-post">
                                                <?php foreach ($new1 as $newss):?>
                                                <div class="featured-post-thumb">
                                                    <a href="details.php?id=<?php echo $newss['id']?>"><img src="<?php echo $newss['photo3']?>" alt="<?php echo $newss['photo3']?>"></a>
                                                </div>
                                                <div class="featured-post-content">
                                                    <a href="details.php?id=<?php echo $newss['id']?>" class="post-tag"><?php echo $newss['Categorie_id']?></a>
                                                    <h2 class="post-title bold-underline"><a href="details.php?id=<?php echo $newss['id']?>"><?php echo $newss['title']?></a></h2>
                                                    <div class="blog-post-meta">
                                                        <ul class="list-wrap">
                                                            <li><i class="flaticon-user"></i>by<a href="details.php?id=<?php echo $newss['id']?>"><?php echo $newss['nom']?></a></li>
                                                            <li><i class="flaticon-calendar"></i><?php echo $newss['date']?></li>
                                                            <li><i class="flaticon-history"></i><?php echo $newss['time']?></li>
                                                        </ul>
                                                    </div>
                                                    <p><?php echo $newss['text']?></p>
                                                </div>
                                                <?php endforeach ?>
                                            </div>
                                        </div>

                                        <div class="col-34">
                                            <div class="latest-post-wrap">
                                                <div class="featured-post-item latest-post-item small-post">
                                                    <?php foreach ($newss2 as $news2):?>
                                                    <div class="featured-post-thumb">
                                                        <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $news2['photo2']?>" alt="<?php echo $news2['photo2']?>"></a>
                                                    </div>
                                                    <div class="featured-post-content">
                                                        <a href="details.php?id=<?php echo $new['id']?>" class="post-tag"><?php echo $news2['Categorie_id']?></a>
                                                        <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"> <?php echo $news2['title']?></a>
                                                        </h2>
                                                        <div class="blog-post-meta">
                                                            <ul class="list-wrap">
                                                                <li><i class="flaticon-user"></i>by<a href="details.php?id=<?php echo $new['id']?>"><?php echo $news2['nom']?></a></li>
                                                                <li><i class="flaticon-calendar"></i><?php echo $news2['date']?></li>
                                                            </ul>
                                                        </div>
                                                    </div> <br/>
                                                    <?php endforeach ?>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-30">
                                <div class="sidebar-wrap">
                                    <div class="sidebar-widget">
                                    </div>
                                    <div class="sidebar-widget">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- latest-post-area-end -->

            <!-- categories-area -->
            <section class="categories-area">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="section-title section-title-two text-center mb-30">
                                <h2 class="title">Our Top Categories</h2>
                                <p>Get the latest updates on politics, economy, sports, and more — covering key events in Morocco and around the world.</p>
                            </div>
                        </div>
                    </div>
                    <div class="categories-item-wrap">
                        <div class="row justify-content-center">
                        <?php foreach ($categories as $categorie):?>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                                <div class="categories-item">
                                    <div class="categories-img">
                                        <a href="Categorie.php?Categorie_id=<?=$categorie['id'] ?>"><img src="<?php echo $categorie['img'] ?>" alt="<?php echo $categorie['img'] ?>" class="images"></a>
                                    </div>
                                    <div class="categories-content">
                                        <a href="Categorie.php?Categorie_id=<?=$categorie['id'] ?>"><?php echo $categorie['nomCategories'] ?></a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach?>
                        </div>
                    </div>
                </div>
                <div class="categories-shape-wrap">
                    <img src="assets/img/images/categories_shape02.png" alt="">
                    <img src="assets/img/images/categories_shape01.png" alt="">
                </div>
            </section>
            <!-- categories-area-end -->

            <!-- recipe-area -->
            <section class="recipe-area pt-70 pb-40">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title-wrap mb-30">
                                <div class="section-title">
                                    <h2 class="title">Weekly Best News</h2>
                                </div>
                                <div class="view-all-btn">
                                    <a href="author.php" class="link-btn">View All
                                        <span class="svg-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10" fill="none">
                                                <path d="M1.07692 10L0 8.92308L7.38462 1.53846H0.769231V0H10V9.23077H8.46154V2.61538L1.07692 10Z" fill="currentColor" />
                                                <path d="M1.07692 10L0 8.92308L7.38462 1.53846H0.769231V0H10V9.23077H8.46154V2.61538L1.07692 10Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                                <div class="section-title-line"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="ta-overlay-post">
                                <?php foreach ($new3 as $new):?>
                                <div class="overlay-post-thumb">
                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo']?>" alt="<?php echo $new['photo']?>"></a>
                                </div>
                                <div class="overlay-post-content">
                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag"><?php echo $new['Categorie_id']?></a>
                                    <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title']?></a></h2>
                                    <div class="blog-post-meta">
                                        <ul class="list-wrap">
                                            <li><i class="flaticon-user"></i>by<a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['nom']?></a></li>
                                            <li><i class="flaticon-calendar"></i><?php echo $new['date']?></li>
                                        </ul>
                                    </div>
                                </div>
                                <?php endforeach?>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <?php foreach ($newss3 as $new):?>
                            <div class="ta-horizontal-post">
               
                                <div class="horizontal-post-thumb">
                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo']?>" alt="<?php echo $new['photo']?>"></a>
                                </div>
                                <div class="horizontal-post-content">
                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag"><?php echo $new['Categorie_id']?></a>
                                    <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title']?> </a></h2>
                                    <div class="blog-post-meta">
                                        <ul class="list-wrap">
                                            <li><i class="flaticon-user"></i>by<a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['nom']?></a></li>
                                            <li><i class="flaticon-calendar"></i><?php echo $new['date']?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach?>
                        </div>
                    </div>
                </div>
            </section>
            <!-- recipe-area-end -->

            <!-- ad-banner-area -->
            <div class="ad-banner-area">
                <div class="container">
                    <div class="ad-banner-img">
                        <img src="assets/img/images/advertisement01.png" alt="">
                        <div class=".button-wrapper">
                        <a href="#" class="buttonx">
                            <button type="button" class="btn btn-dark" >Chick our books</button>
                        </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ad-banner-area-end -->

            <!-- healthy-area -->
            <section class="healthy-area pt-60 pb-30">
                <div class="container">
                    <div class="healthy-inner-wrap">
                        <div class="row">
                            <div class="col-70">
                                <div class="section-title-wrap mb-30">
                                    <div class="section-title">
                                        <h2 class="title">Last news</h2>
                                    </div>
                                    <div class="section-title-line"></div>
                                </div>
                                <div class="row">
                                    <?php foreach ($news as $new) :?>
                                    <div class="col-lg-4 col-md-6 col-sm-6">
                                        <div class="featured-post-item healthy-post">
                                            <div class="featured-post-thumb">
                                                <a href="details.php?id=<?= $new['id']?>"><img src="<?php echo $new['photo2']?>" alt="<?php echo $new['photo2']?>"></a>
                                            </div>
                                            <div class="featured-post-content">
                                                <a href="details.php?id=<?= $new['id']?>" class="post-tag"><?php echo $new['Categorie_id']?></a>
                                                <h2 class="post-title"><a href="details.php?id=<?= $new['id']?>"><?php echo $new['title']?></a></h2>
                                                <div class="blog-post-meta">
                                                    <ul class="list-wrap">
                                                        <li><i class="flaticon-user"></i>by<a href="details.php?id=<?= $new['id']?>"><?php echo $new['nom']?></a></li>
                                                        <li><i class="flaticon-calendar"></i><?php echo $new['date']?></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach ?>
                                </div>
                            </div>
                            <div class="col-30">
                                <div class="sidebar-wrap no-sticky">
                                    <div class="sidebar-widget">
                                        <div class="widget-title mb-25">
                                            <h2 class="title">Popular News</h2>
                                            <div class="section-title-line"></div>
                                        </div>
                                        <div class="popular-post-wrap">
                                            <?php foreach ($new1 as $new): ?>
                                            <div class="popular-post">
                                                <div class="thumb">
                                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo3'] ?>" alt="<?php echo $new['photo3'] ?>"></a>
                                                </div>
                                                <div class="content">
                                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag-two"><?php echo $new['Categorie_id'] ?></a>
                                                    <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title'] ?></a></h2>
                                                    <div class="blog-post-meta">
                                                        <ul class="list-wrap">
                                                            <li><i class="flaticon-calendar"></i><?php echo $new['date'] ?></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                             <?php endforeach ?>


                                            <?php foreach ($new2 as $new): ?>
                                            <div class="popular-post">
                                                <div class="thumb">
                                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo3'] ?>" alt="<?php echo $new['photo3'] ?>"></a>
                                                </div>
                                                <div class="content">
                                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag-two"><?php echo $new['Categorie_id'] ?></a>
                                                    <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title'] ?></a></h2>
                                                    <div class="blog-post-meta">
                                                        <ul class="list-wrap">
                                                            <li><i class="flaticon-calendar"></i><?php echo $new['date'] ?></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                             <?php endforeach ?>


                                            <?php foreach ($new3 as $new): ?>
                                            <div class="popular-post">
                                                <div class="thumb">
                                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo3'] ?>" alt="<?php echo $new['photo3'] ?>"></a>
                                                </div>
                                                <div class="content">
                                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag-two"><?php echo $new['Categorie_id'] ?></a>
                                                    <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title'] ?></a></h2>
                                                    <div class="blog-post-meta">
                                                        <ul class="list-wrap">
                                                            <li><i class="flaticon-calendar"></i><?php echo $new['date'] ?></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                             <?php endforeach ?>



                                            <?php foreach ($new4 as $new): ?>
                                            <div class="popular-post">
                                                <div class="thumb">
                                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo3'] ?>" alt="<?php echo $new['photo3'] ?>"></a>
                                                </div>
                                                <div class="content">
                                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag-two"><?php echo $new['Categorie_id'] ?></a>
                                                    <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title'] ?></a></h2>
                                                    <div class="blog-post-meta">
                                                        <ul class="list-wrap">
                                                            <li><i class="flaticon-calendar"></i><?php echo $new['date'] ?></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                             <?php endforeach ?>


                                            <?php foreach ($new5 as $new): ?>
                                            <div class="popular-post">
                                                <div class="thumb">
                                                    <a href="details.php?id=<?php echo $new['id']?>"><img src="<?php echo $new['photo3'] ?>" alt="<?php echo $new['photo3'] ?>"></a>
                                                </div>
                                                <div class="content">
                                                    <a href="details.php?id=<?php echo $new['id']?>" class="post-tag-two"><?php echo $new['Categorie_id'] ?></a>
                                                    <h2 class="post-title"><a href="details.php?id=<?php echo $new['id']?>"><?php echo $new['title'] ?></a></h2>
                                                    <div class="blog-post-meta">
                                                        <ul class="list-wrap">
                                                            <li><i class="flaticon-calendar"></i><?php echo $new['date'] ?></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- healthy-area-end -->

            <section class="newsletter-area-three">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-14">
                            <div class="newsletter-wrap">
                                <div class="newsletter-content">
                                    <h2 class="title">Want to Get New News New Daily?</h2>
                                </div>
                                <div class="newsletter-form">
                                <form action="mailer.php" method="POST">
                                <div class="form-grp">
                                    <input type="text" placeholder="Your Name" id="nom" name="nom" required>
                                </div>

                                <div class="form-grp">
                                    <input type="email" placeholder="Your Email" id="email" name="email" required>
                                </div>

                                <button type="submit" name="send" class="btn">Submit Now</button>
                                </form>
                                </div>
                                <div class="newsletter-shape-wrap">
                                    <img src="assets/img/images/background-removebg-preview.png" alt="">
                                    <img src="assets/img/images/background.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
           </div>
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
                                        <a href="index.html"><img src="assets/img/logo/LOGO.png" alt=""></a>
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
                    <div class="footer-shape" ></div>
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

<script>
const searchInput = document.getElementById("searchInput");
const itemList = document.getElementById("itemList");


const items = itemList.querySelectorAll(".featured-post-item, .ta-overlay-post, .ta-horizontal-post, .popular-post");

searchInput.addEventListener("keyup", function() {
  const filter = searchInput.value.toLowerCase().trim();

  if (filter === "") {
    items.forEach(item => {
      item.style.display = "";
    });
    return;
  }
  items.forEach(item => {
    const text = item.textContent.toLowerCase();

    if (text.includes(filter)) {
      item.style.display = "";
    } else {
      item.style.display = "none";
    }
  });
});

</script>



    </div>
    </body>

</html>

