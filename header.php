<?php require('function.php') ?>
<?php
$pagename = basename($_SERVER['PHP_SELF']);
$query26 = mysqli_query($conn, "SELECT * FROM system_settings WHERE 1");
$row26 = mysqli_fetch_assoc($query26);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php 
$page_name = basename($_SERVER['PHP_SELF']);
?>
  <?php
  if ($page_name == 'home.php' || $page_name == '') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='1'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'about.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='2'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'clients.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='3'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'our-work.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='4'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'blog.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='5'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'blog-detail.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='6'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'services.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='7'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'event-management.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='8'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  } else if ($page_name == 'contact.php') {
    $seo_query = mysqli_query($conn, "SELECT * FROM seo_section_tbl WHERE status=1 AND id='9'");
    $seo_fetch = mysqli_fetch_assoc($seo_query);
  }
  ?>
  <title><?= $seo_fetch['meta_title'] ?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <meta name="description" content="<?= $seo_fetch['meta_description'] ?>">
  <meta name="keywords" content="<?= $seo_fetch['meta_keyword'] ?>">
  <link rel="icon" type="image/x-icon" href="<?= $base_url . 'images/Upload/logo/' . $favicon ?>">
  <!-- bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- montstrrat font -->
  <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"> -->
  <!-- heading font verveine -->
  <!-- <link href="//db.onlinewebfonts.com/c/b3fb273a4c9c465126f860b59809fd4a?family=VerveineW01-Regular" rel="stylesheet" type="text/css"/> -->
  <!-- <link href="https://fonts.cdnfonts.com/css/century-gothic-paneuropean" rel="stylesheet"> -->
  <!--century gothic-->
  <link rel="stylesheet" href="https://use.typekit.net/oov2wcw.css">
  <!-- navbar -->
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/fade-down.css">
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/webslidemenu.css?v=2">
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/white-red.css">
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/demo.css">
  <!-- slick slider -->
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>slick/slick.css"/>
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>slick/slick-theme.css" />
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
  <!-- remix icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
  <!-- filter gallery -->
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/gallery-filter.css">
  <!-- fact counter -->
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/fact-counter.css">
  <!-- fancybox -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
  <!-- main css -->
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/style.css?v=20">
  <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=62ea68947c141b0012aef92d&product=inline-share-buttons' async='async'></script>
  <!-- social sharing -->
  <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=63ea336f4a4876001374e2a5&product=inline-share-buttons&source=platform" async="async"></script>
  <!-- calender -->
  <link rel="stylesheet" href="<?= $base_url ?>css/calender.css">
</head>

<body>

  <div class="curtain-open">
    <div class="curtain-top">
      <img src="img/curtain-top.png">
    </div>
    <div class="curtain-left-tie">
      <img src="img/curtain-left-tie.png">
    </div>
    <div class="curtain-left">
      <img src="img/curtain-left.png">
    </div>
    <div class="curtain-right-tie">
      <img src="img/curtain-right-tie.png">
    </div>
    <div class="curtain-right">
      <img src="img/curtain-right.png">
    </div>
  </div>
  <!-- Mobile Header -->
  <div class="wsmobileheader clearfix ">
    <a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
    <span class="smllogo">
      <img src="<?= $base_url ?>images/Upload/logo/<?= $row26['logo'] ?>" class="brand">
    </span>
    <a href="tel:<?= $row26['tel_number'] ?>" class="callusbtn"><i class="fas fa-phone"></i></a>
  </div>
  <!-- Mobile Header -->

  <div class="wx_overlap">
    <div class="headtoppart clearfix">
      <div class="headerwp clearfix">
        <div class="headertopleft">
          <ul class="no-bullet d-flex ps-0 mb-0">
            <li><a href="tel:<?= $row26['tel_number'] ?>"><i class="bi bi-telephone"></i> <?= $row26['tel_number'] ?></a></li> &nbsp;&nbsp;
            <li><a href="mailto:<?= $row26['website_email_id'] ?>"><i class="bi bi-envelope"></i> <?= $row26['website_email_id'] ?></a></li>
          </ul>
        </div>
        <div class="headertopright">
          <!--    <a class="googleicon" title="Google" href="<?= $row26[''] ?>"><i class="ri-youtube-fill"></i> <span class="mobiletext02 d-none">Google</span></a> -->
          <a class="intagramicon" title="Instagram" href="<?= $row26['instagram_url'] ?>" target="_blank"><i class="ri-instagram-line"></i> <span class="mobiletext02 d-none">Intagram</span></a>
          <a class="linkedinicon" title="Linkedin" href="<?= $row26['linkedin_url'] ?>" target="_blank"><i class="ri-linkedin-fill"></i> <span class="mobiletext02 d-none">Linkedin</span></a>
          <a class="twittericon" title="Twitter" href="<?= $row26['twitter_url'] ?>" target="_blank"><i class="ri-twitter-x-line"></i> <span class="mobiletext02 d-none">Twitter</span></a>
          <a class="facebookicon" title="Facebook" href="<?= $row26['facebook_url'] ?>" target="_blank"><i class="ri-facebook-fill"></i> <span class="mobiletext02 d-none">Facebook</span></a>
        </div>
      </div>
    </div>
    <div class="wsmainfull clearfix">
      <div class="wsmainwp clearfix">
        <div class="desktoplogo"><a href="<?= $base_url ?>home.php"><img src="<?= $base_url ?>images/Upload/logo/<?= $row26['logo'] ?>" class="brand"></a></div>
        <!--Main Menu HTML Code-->
        <nav class="wsmenu clearfix">
          <ul class="wsmenu-list">
            <li aria-haspopup="true">
              <a href="<?= $base_url ?>home.php" class="<?= ($pagename == 'home') ? ' active' : '' ?> menuhomeicon">
                <span class="pipe">Home</span>
              </a>
            </li>
            <li aria-haspopup="true">
              <a href="<?= $base_url ?>about.php" class="<?= ($pagename == 'about') ? ' active' : '' ?> menuhomeicon">
                <span class="pipe">About Us</span>
              </a>
            </li>
            <li aria-haspopup="true">
              <a href="<?= $base_url ?>clients.php" class="<?= ($pagename == 'clients') ? ' active' : '' ?> menuhomeicon">
                <span class="pipe">Clients</span>
              </a>
            </li>
            <li aria-haspopup="true"><a class="<?= ($pagename == 'services') ? ' active' : '' ?>
            <?php
            $query26 = mysqli_query($conn, "SELECT * FROM category_tbl WHERE status=1");
            while ($row26 = mysqli_fetch_assoc($query26)) {
              if ($row26['slug'] == $_GET['id']) {
                echo 'active';
              }
            } ?>
            " href="<?= $base_url ?>services.php">Services <span class="wsarrow"></span></a>
              <ul class="sub-menu">
                <?php
                $query26 = mysqli_query($conn, "SELECT * FROM category_tbl WHERE status=1");
                while ($row26 = mysqli_fetch_assoc($query26)) {
                ?>
                  <li aria-haspopup="true"><a href="<?=$base_url?>events/<?= $row26['slug'] ?>"><i class="fas fa-angle-right"></i><?= $row26['title'] ?> </a></li>
                <?php } ?>
              </ul>
            </li>
            <!--<li aria-haspopup="true">
            <a href="services.php" class="menuhomeicon">
              <span class="pipe">Services</span>
            </a>
          </li>-->
            <li aria-haspopup="true">
              <a href="<?= $base_url ?>our-work.php" class="<?= ($pagename == 'our-work') ? ' active' : '' ?> menuhomeicon">
                <span class="pipe">Our Works</span>
              </a>
            </li>
            <li aria-haspopup="true">
              <a href="<?= $base_url ?>blog.php" class="<?= ($pagename == 'blog') ? ' active' : '' ?> menuhomeicon">
                <span class="pipe">Blog</span>
              </a>
            </li>
            <li><a href="<?= $base_url ?>contact.php" class="<?= ($pagename == 'contact') ? ' active' : '' ?> menuhomeicon">Contact Us</a></li>
            <!-- <li class="carticon"><a href="#"><i class="ri-shopping-cart-line"></i><em class="roundpoint">8</em><span
                class="mobiletext">Shopping Cart</span></a></li> -->
          </ul>
        </nav>
        <!--Menu HTML Code-->
      </div>
    </div>
  </div>