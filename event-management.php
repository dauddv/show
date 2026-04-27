<?php require('function.php') ?>
<?php
$pagename = basename($_SERVER['PHP_SELF']);
$query26 = mysqli_query($conn, "SELECT * FROM system_settings WHERE 1");
$row26 = mysqli_fetch_assoc($query26);
?>
<?php 
error_reporting(0);
$cat_slug = $_GET['id'];


// Fetching the category row based on the slug
$categoryQuery = mysqli_query($conn, "SELECT * FROM category_tbl WHERE slug = '$cat_slug'");
$category = mysqli_fetch_array($categoryQuery);
$cat_id = $category['id'];

// Fetching all products belonging to the category
$productQuery = mysqli_query($conn, "SELECT * FROM product_tbl WHERE cat_id='$cat_id'");


if (mysqli_num_rows($productQuery) > 0) {
    // Looping through each product
    while ($product = mysqli_fetch_array($productQuery)) {
        $banner_img = $product['banner_img'];
        $banner_title = $product['banner_title'];
        $title     = $product['title'];
        $short_description     = $product['short_description'];
        $about     = $product['about'];
        $meta_title     = $product['meta_title'];
        $meta_description     = $product['meta_description'];
        $meta_keywords     = $product['meta_keywords'];
        $second_content_img=$product['second_content_img'];
      $pro_id=$product['id'];

    }
} else {
    // echo "No products found for this category.";


    echo"<script>alert('Not Event Found! pls add Event from the admin panel');
window.location='".$base_url."home.php';
    </script>";

}
?>

<!-- Start Header -->

<!DOCTYPE html>
<html lang="en">
<head>

  <title><?=$meta_title?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <meta name="description" content="<?=$meta_description?>">
  <meta name="keywords" content="<?=$meta_keywords?>">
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
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/webslidemenu.css">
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
  <link rel="stylesheet" type="text/css" href="<?= $base_url ?>css/style.css?v=5">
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


  <!-- End Header -->

<div class="breadcrumb bread-img text-white text-center" style="background-image: url('<?=$base_url?>images/Upload/product/<?=$banner_img?>');background-size:cover;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1><?=$banner_title?></h1>
            </div>
        </div>
    </div>
</div>

<section class="event-detail pt-80 pb-80">
    <div class="container">
        <div class="row">
            
            <div class="col-md-12">
                <?php if(!empty($title)){
                    echo'<h1>'.$title.'</h1>';
                }?>
              
                <div class="my-5"><?=$short_description?></div>


                <div class="row">

                    <div class="col-md-10 offset-md-1">
                        <div class="event-slick">
                            <?php
// echo $pro_id;
            $fetQuery22=mysqli_query($conn,"SELECT * FROM product_img_tbl WHERE product_id='$pro_id'");  
while($row=mysqli_fetch_assoc($fetQuery22)){

                            ?>
                          <div><img src="<?=$base_url?>images/Upload/product/<?=$row['image_atb']?>" class="img-fluid w-100"></div>
                           <?php }?>
                        </div>

                        <div class="slider-nav mt-5">
                             <?php
           $fetQuery222=mysqli_query($conn,"SELECT * FROM product_img_tbl WHERE product_id='$pro_id'");  
while($row2=mysqli_fetch_assoc($fetQuery222)){
                            ?>
                          <div><img src="<?=$base_url?>images/Upload/product/<?=$row2['image_atb']?>" class="img-fluid w-100"></div>
                          <?php }?>
                        </div>
                    </div>
                </div>
                <br>
             
            </div>
        </div>
    </div>
</section>

<section class="category bg-black pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="heading text-center mb-5">
                    <h6 class="text-white text-uppercase">We cater to various events in the following areas:</h6>
                </div>
            </div>
        </div>
        <div class="row">
           <div class="slick4">
            <?php
                $fetQuery222=mysqli_query($conn,"SELECT * FROM `events_following_area_tbl` WHERE status=1 AND serv_id='$cat_id'");  
                while($row2=mysqli_fetch_assoc($fetQuery222)){
            ?>
            <div>
                <div class="team-flex">
                    <div class="team-img">
                        <img src="<?=$base_url?>images/Upload/art_team/<?=$row2['image']?>" class="img-fluid">
                    </div>
                    <div class="team-cont">
                        <h4><?=$row2['title']?></h4>
                    </div>
                </div>
              </div>
              <?php } ?>
           </div>
        </div>
    </div>
</section>

<section class="lcri pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="lcont">
                    <div><?=$about?></div>
                    <a href="<?=$base_url?>contact.php" class="golden-btn">let's talk</a>
                </div>
            </div>
            <div class="col-md-6">
                <img src="<?=$base_url?>images/Upload/product/<?=$second_content_img?>" class="img-fluid">
            </div>
        </div>
    </div>
</section>
<?php ?>
<section id="service" class="pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                                    <?php
$query22=mysqli_query($conn,"SELECT * FROM our_services_design_tbl");
$row22=mysqli_fetch_assoc($query22);
?>      
                <div class="heading text-center">
                   <h3 class="heading-bold text-uppercase text-white">
  <?php
$title=$row22['heading'];
if($row22['heading']!=''){

       $pieces = explode(" ", $title);
    array_pop($pieces);
     $piece = implode(" ", $pieces);
   
   if($piece!=''){
     echo $piece;}

  $piecess = explode(" ", $title);
    echo ' <span>'.end($piecess).'</span>';
}
                                ?>

                    </h3>
                  <div class="text-white"><?=$row22['content']?></div>
                </div>
            </div>
        </div>
        <div class="row">
        <?php
$categories = [];
$query26 = mysqli_query($conn, "SELECT * FROM category_tbl WHERE status=1");
while ($row26 = mysqli_fetch_assoc($query26)) {
    $categories[] = $row26;
}
$services = [];
$query11 = mysqli_query($conn, "SELECT * FROM our_services_tbl WHERE status=1");
while ($row11 = mysqli_fetch_assoc($query11)) {
    $services[] = $row11;
}

$total = min(count($categories), count($services)); 

for ($i = 0; $i < $total; $i++) {
    $category = $categories[$i];
    $service = $services[$i];
?>
    <div class="col-md-3 col-6">
        <div class="yellow-box mb-70">
            <a href="<?=$base_url?>events/<?=$category['slug']?>">
                <img src="<?=$base_url?>images/Upload/our_services/<?=$service['image1']?>" class="img-fluid" alt="<?=$service['title']?>">
                <h6><?=$category['title']?></h6> 
              
            </a>
        </div>
    </div>
<?php } ?>
         

        </div>
    </div>
</section>

<section class="become-imagine pt-80 pb-80">
    <div class="container">
        <div class="row align-items-center">
            <?php
$query44=mysqli_query($conn,"SELECT * FROM about_video_tbl WHERE 1");
$row44=mysqli_fetch_assoc($query44);
?>
            <div class="col-md-6">
                <video width="100%" height="" muted loop playsinline autoplay>
                 <source src="<?=$base_url?>images/Upload/about/<?=$row44['video']?>" type="video/mp4">
                </video>
            </div>
            <div class="col-md-6">
             <h1 class="becomeimagine">

             <?php
			$string = $row44['title']; 
			$words = explode(" ", $string);

			$colored_string = '';
			
			if (count($words) >= 6) {
			$colored_string .= "<span style='color: black'>{$words[0]}</span> <br> ";
			$colored_string .= "<span style='color: #f7941e'>{$words[1]}</span><br>";
			$colored_string .= "<span style='color: black'>{$words[2]}  {$words[3]} {$words[4]}</span><br>";
			$colored_string .= "<span style='color: #f7941e'>{$words[5]}</span>";
			} else {
			$colored_string .= "<span style='color: black'>{$string}</span>";
			}
			echo $colored_string;
			?>


                </h1>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php');  ?>