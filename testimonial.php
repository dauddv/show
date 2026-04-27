<?php require('header.php');?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('img/contact-bread.jpg');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Testimonials</h1>
            </div>
        </div>
    </div>
</div>
<section class="container my-4">
	<div class="row">
		<?php
$query5=mysqli_query($conn,"SELECT * FROM testimonial_tbl WHERE status=1");
while($row5=mysqli_fetch_assoc($query5)){

		?>
		<div class="col-md-3 " style="">
			<div class="shadow testi-height m-2 p-3">
			<div class="my-2">
				   			<img src="<?=$base_url?>admin/assets/img/team/<?=$row5['image1']?>" class="img-fluid">
				   		</div>
		
			<h3><?=$row5['name']?></h3>
			   			<h5 class="text-warning"><?=$row5['title1']?></h5>
			   		
			   		<div class="team-cont">
			   			
			   			<p><?=$row5['about']?></p>
			   		</div>
		</div></div>
	<?php }?>
	</div>
</section>


<?php require('footer.php');?>