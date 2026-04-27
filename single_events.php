<?php include('header.php'); 
if(!empty($_GET['blog_id'])){
echo  $slug=$_GET['blog_id'];
}
?>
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

$query2=mysqli_query($conn,"SELECT * FROM events_tbl WHERE status=1 and `slug`='$slug'");
while($row2=mysqli_fetch_assoc($query2)){
?>
			<div class="col-md-9">
				<h4 class="fw-bold mb-3"><?=$row2['heading1']?></h4>
	    		<img src="<?=$base_url?>admin/assets/img/blog/<?=$row2['image1']?>" class="img-fluid">

                <div class="blog-w">
	    		<div class="sharethis-inline-share-buttons my-4"></div>
	    	<?=$row2['about2']?>
	    		</div>
	    		<div class="next-prev my-5">
	    		<!-- 	<div>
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




                    <ul class="no-bullet ps-0 category mb-50">
                    <?php
                    $query2=mysqli_query($conn,"SELECT * FROM blog_category_tbl WHERE status=1");
                    while($row2=mysqli_fetch_assoc($query2)){
                    ?>
                    <li>
                    <?php 
                    $cat_id=$row2['id'];
                    $query28=mysqli_query($conn,"SELECT * FROM events_tbl WHERE status=1 and `cat_id`='$cat_id'");
                    $row28=mysqli_fetch_assoc($query28);		
                    if($row28==true){
                    echo '<a href="blog.php"';
                    echo ($row2['slug'] == $slug) ? ' class="active"' : '';
                    echo '>' . $row2['name'] . '</a>';
                    }else{
                    echo $row2['name'];
                    }
                    ?>
                    </li>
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

 if($query = mysqli_query($conn,"SELECT * FROM `events_tbl` WHERE `latest_news`='1'")) {
        if(mysqli_num_rows($query) > 0) {
            while($rows=mysqli_fetch_assoc($query)){
            echo'   <div class="flex-news">
                                <div>
                                    <img src="img/blog3.png">
                                </div>
                                <div>
                                    <p>June 6, 2016</p>
                                    <h6>'.$rows['heading1'].'</h6>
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

<?php include('footer.php'); ?>