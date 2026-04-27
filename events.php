<?php include('header.php'); 

?>
<?php 
$fetQuery=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM blog_banner_tbl WHERE id=1"));                        
?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('<?=$base_url?>admin/assets/img/blog/<?=$fetQuery["image1"]?>');">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1><?=$fetQuery["title1"]?></h1>
			</div>
		</div>
	</div>
</div>

<section class="who-we pt-80 pb-80">
	<div class="container">
		<div class="row">
			<div class="col-md-9">
			<?php
                $query27=mysqli_query($conn,"SELECT * FROM blog_tbl WHERE status=1");
                while($row27=mysqli_fetch_assoc($query27)){
            ?>
				<div class="blog-box">
					<div class="blog-img">
						<img src="img/blog1.png" class="img-fluid">
					</div>
					<div class="blog-cont">
						<div class="row">
							<div class="col-md-3">
								<ul class="no-bullet ps-0">
									<li><i class="bi bi-calendar"></i> <?php
									$date=strtotime($row27["posted_date"]);
                                    echo date('d-M-Y',$date);
									?></li>
									<li><i class="bi bi-chat"></i> 0 comments</li>
									<li><i class="bi bi-heart"></i> 33 likes</li>
								</ul>
							</div>
							<div class="col-md-9">
								<h4><?=$row27["heading1"]?></h4>
								<ul class="no-bullet ps-0">
									<li>By <span class="text-red"><?=$row27["author"]?></span></li>
									<li>in <span class="text-red"><?=$row27["location"]?></span></li>
								</ul>
								<div><?=substr_replace($row27["about2"],' ...',340)?></div>

								<a href="blog-detail.php" class="text-red">Read More</a>
							</div>
						</div>
					</div>
				</div>
			<?php }?>
			</div>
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
while($row2=mysqli_fetch_assoc($query2)){
?>
						<li>
							<?php 
							$cat_id=$row2['id'];
				$query28=mysqli_query($conn,"SELECT * FROM blog_tbl WHERE status=1 and `cat_id`='$cat_id'");
$row28=mysqli_fetch_assoc($query28);		
if($row28==true){
	echo'<a href="'.$row2["slug"].'-bg.php">'.$row2['name'].'</a>';
}else{
	echo $row2['name'];
}
							?>
						</li>
						<?php }?>
					</ul>

					<h6 class="text-uppercase fw-bold mb-4">latest news</h6>

					<div class="lnews mb-50">
						<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
						  <li class="nav-item" role="presentation">
						    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Latest</button>
						  </li>
						  <li class="nav-item" role="presentation">
						    <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Popular</button>
						  </li>
						  <li class="nav-item" role="presentation">
						    <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Comments</button>
						  </li>
						</ul>
						<div class="tab-content" id="pills-tabContent">
						  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog1.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog2.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog3.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  </div>
						  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog3.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog2.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog1.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  </div>
						  <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog2.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog1.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
						  	<div class="flex-news">
						  		<div>
						  			<img src="img/blog3.png">
						  		</div>
						  		<div>
						  			<p>June 6, 2016</p>
						  			<h6>25 games for your 2016 halloween party</h6>
						  		</div>
						  	</div>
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