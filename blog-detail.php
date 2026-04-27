<?php include('function.php'); 
if(!empty($_GET['blog_id'])){
 $slug=$_GET['blog_id'];
}
?>
<?php
if (!empty($slug)) {
    $query = mysqli_query($conn, "SELECT * FROM blog_tbl WHERE status = 1 AND slug = '$slug'");
    if ($query && mysqli_num_rows($query) > 0) {
        $blogData = mysqli_fetch_assoc($query);
    }
}
?>



<!-- Start Header -->


<?php
$pagename = basename($_SERVER['PHP_SELF']);
$query26 = mysqli_query($conn, "SELECT * FROM system_settings WHERE 1");
$row26 = mysqli_fetch_assoc($query26);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  
  <title><?= $blogData['meta_title'] ?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <meta name="description" content="<?= $blogData['meta_description'] ?>">
  <meta name="keywords" content="<?= $blogData['meta_keywords'] ?>">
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


<?php 
$fetQuery=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM blog_banner_tbl WHERE id=1"));                        
?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('<?=$base_url?>admin/assets/img/blog/<?=$fetQuery["image2"]?>');">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1><?=$fetQuery["title2"]?></h1>
			</div>
		</div>
	</div>
</div>

<section class="who-we pt-80 pb-80">
	<div class="container">
		<div class="row">
				               					<?php

$query2=mysqli_query($conn,"SELECT * FROM blog_tbl WHERE status=1 and `slug`='$slug'");
while($row2=mysqli_fetch_assoc($query2)){
?>
			<div class="col-md-9" id="blog-list">
				<h4 class="fw-bold mb-3"><?=$row2['heading1']?></h4>
	    		<img src="<?=$base_url?>admin/assets/img/blog/<?=$row2['image1']?>" class="img-fluid">

                <div class="">
	    		<div class="sharethis-inline-share-buttons my-4"></div>
	    	<?=$row2['about2']?>
	    		</div>
	    		<div class="next-prev my-5">
	    		<!--<div>
	    				<a href="#" class="golden-btn"><i class="ri-arrow-left-line"></i> Preview</a>
	    			</div>
	    			<div>
	    				<a href="#" class="golden-btn">Next <i class="ri-arrow-right-line"></i></a>
	    			</div> -->
	    		</div>
			</div>
		<?php }?>
			<div class="col-md-3">
				<div class="blog-sidebar">
					<h6 class="text-uppercase fw-bold">Search</h6>

					<form method="POST" class="mb-50">
						<div class="input-group mb-3">
						  <input type="text" class="form-control" placeholder="Type Keywords...">
						  <span class="input-group-text" id="basic-addon2"><i class="bi bi-search"></i></span>
						</div>
					</form>

					<h6 class="text-uppercase fw-bold">categories</h6>




               <ul class="no-bullet ps-0 blog_cat category mb-50">
						 <?php
                    	    $query2=mysqli_query($conn,"SELECT * FROM blog_category_tbl WHERE status=1");	
                                while ($row2 = mysqli_fetch_assoc($query2)) {
                                    $cat_id = $row2['id'];
                                    $query28 = mysqli_query($conn, "SELECT * FROM blog_tbl WHERE status=1 AND `cat_id`='$cat_id'");
                                    $row28 = mysqli_fetch_assoc($query28);
                                ?>
                                    <!--<li><a class="category-link" data-catid="'.$cat_id.'" href="#">'.$row2['name'].'</a><li>-->
                                    <li><a class="category-link" data-catid="<?= $cat_id ?>" href="<?=$base_url?>manage_blog.php?cat_blog=<?= $cat_id ?>"><?= htmlspecialchars($row2['name']) ?></a></li>
                                <?php } ?>
                          
                    </ul>
                
                
                
                
					<h6 class="text-uppercase fw-bold mb-4">latest news</h6>

						<div class="lnews mb-50">
						<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
						  <li class="nav-item" role="presentation">
						    <button class="nav-link active" onclick="latest_news_manage('1','latest_news')" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Latest</button>
						  </li>
						  <li class="nav-item" role="presentation">
						    <button class="nav-link" onclick="latest_news_manage('2','latest_news')" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Popular</button>
						  </li>
						  <li class="nav-item" role="presentation">
						    <button class="nav-link" onclick="latest_news_manage('3','latest_news')" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Comments</button>
						  </li>
						</ul>
						<div class="tab-content" id="pills-tabContent">
						  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" >
						      
                        <?php
                        
                        if($query = mysqli_query($conn,"SELECT * FROM `blog_tbl` WHERE `latest_news`='1'")) {
                        if(mysqli_num_rows($query) > 0) {
                        while($rows=mysqli_fetch_assoc($query)){
                        echo'   <div class="flex-news">
                        <div>
                        <img src="'.$base_url.'admin/assets/img/blog/'.$rows['image1'].'">
                        </div>
                        <div>
                        <p>'. 
                        
                        date('d-M-Y',strtotime($rows["posted_date"])).'</p>
                        <a href="'.$base_url.'blg_dlt/'.$rows["slug"].'"><h6>'.$rows['heading1'].'</h6></a>
                        </div>
                        </div>';
                        }
                        
                        } 
                        } 
                        ?>


						  </div>
						  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
						 
						 
						  </div>
						  <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
						
						  
						  </div>
						</div>
					</div>

					<h6 class="text-uppercase fw-bold mb-4">contacts</h6>

					<div class="contact">
                    <?php
                    $query24=mysqli_query($conn,"SELECT * FROM system_settings");
                    $row24=mysqli_fetch_assoc($query24);
                    ?>
                    <ul class="no-bullet ps-0">
                    <?php if($row24['head_office']==true){
                    echo'<li class=""> <a href="#"><i class="bi bi-geo-alt"></i>'.$row24['head_office'].'</a></li>';
                    }?>
                    <li><a href="#"><i class="bi bi-geo-alt"></i><?=$row24['website_address']?></a></li>
                    <li><a href="mailto:<?=$row24['website_email_id']?>"><i class="bi bi-envelope"></i> <?=$row24['website_email_id']?></a></li>
                    <?php
                    if($row24['mobile_number1']==true){
                    echo'<li class=""><a href="tel:'.$row24['mobile_number1'].'"><i class="bi bi-phone"></i>'.$row24['mobile_number1'].'</a></li>';
                    }
                    
                    
                    if($row24['tel_number']==true){
                    echo'<li class=""><a href="tel:'.$row24['tel_number'].'"><i class="bi bi-phone"></i>'.$row24['tel_number'].'</a></li>';
                    }
                    ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>



<script type="text/javascript">
    $(document).ready(function() {
    $('#searchInput').on('input', function() {
        // Get the value of the search input
        var searchQuery = $(this).val();

        // Send an AJAX request to the server
        $.ajax({
            url: 'manage_all_blog.php',
            method: 'GET',
            data: { search_query: searchQuery },
            success: function(response) {
                // Update the search results container with the response
                $('#blog-list').html(response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });
});

</script>


<script type="text/javascript">
    // Function to handle fetching products
    function fetchProducts(selectedCategories) {
        // Make AJAX request to fetch products based on selected categories
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    // Update the product list with fetched products
                    document.getElementById('blog-list').innerHTML = xhr.responseText;
                } else {
                    console.error('Error fetching products:', xhr.status);
                }
            }
        };
        xhr.open('GET', 'manage_blog.php?cat_blog=' + selectedCategories.join(','), true);
        xhr.send();
    }

    // Attach event listeners to category links
    document.querySelectorAll('.category-link').forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent the default action of hyperlink
            var selectedCategories = [link.getAttribute('data-catid')];
            fetchProducts(selectedCategories); // Fetch products for the clicked category
            console.log(selectedCategories);
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryCheckboxes = document.querySelectorAll('.category-link');

    const productList = document.getElementById('blog-list');

    function  all_blog() {
        const selectedCategories = Array.from(categoryCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.getAttribute('data-catid'));



        if (selectedCategories.length === 0) {
            // No checkboxes are checked, fetch all products
            const xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        // Update the product list with fetched products
                        productList.innerHTML = xhr.responseText;
                    } else {
                        console.error('Error fetching products:', xhr.status);
                    }
                }
            };
           const url = 'manage_all_blog.php';

const params = 'offset=<?=$offset?>&current_page=<?=$current_page?>&eventsPerPage=<?=$eventsPerPage?>'; // Adjust 
xhr.open('GET', url + '?' + params, true);


            // xhr.open('GET', 'manage_all_blog.php', true);
            xhr.send();
        } else {
            // Some checkboxes are checked, perform filtering
            productList.innerHTML = '<p>Perform AJAX request to fetch filtered products</p>';
        }
    }

    // Attach event listeners to checkboxes
    categoryCheckboxes.forEach(checkbox => checkbox.addEventListener('change',  all_blog));
  

    // Initially, load all products
    all_blog();
});

</script>




<?php include('footer.php'); ?>