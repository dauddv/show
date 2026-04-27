<?php include('header.php'); ?>
<?php
$query=mysqli_query($conn,"SELECT * FROM client_banner_section");
$row=mysqli_fetch_assoc($query);
?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('<?=$base_url?>images/Upload/clients/<?=$row['image']?>');">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1><?=$row['title']?></h1>
			</div>
		</div>
	</div>
</div>

<section class="who-we pt-80 pb-80">
	<div class="container">
		<div class="row align-items-center">
			<?php
$query1=mysqli_query($conn,"SELECT * FROM client_top_section_tbl");
$row1=mysqli_fetch_assoc($query1);
?>
			<div class="col-md-12">
				<h3 class="text-uppercase text-center">
<?php
$string = $row1['title'];
$words = explode(" ", $string);
$first_word = $words[0];
$second_word = $words[1];
echo $first_word . "  " . $second_word;
$ignored_words = array_slice($words, 2);
$ignored_string = implode(" ", $ignored_words);
echo "<span>".$ignored_string."</span>";
?>


					</h3>
				<div class="my-5"><?=$row1['content']?></div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="client-logo">
						<?php
$query12=mysqli_query($conn,"SELECT * FROM partner_tbl WHERE status=1");
while($row12=mysqli_fetch_assoc($query12)){
?>
					<div>
						<img src="<?=$base_url?>images/Upload/clients/<?=$row12['image1']?>" class="img-fluid">
					</div>
					
<?php }?>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="occasion pt-80 pb-80">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="heading text-center">
					<h3 class="heading-bold text-uppercase text-white mb-5">testimonial </h3>
				</div>
			</div>
		</div>

		<div class="row">
		   <div class="slick2">
		   		<?php
$query5=mysqli_query($conn,"SELECT * FROM testimonial_tbl WHERE status=1");
while($row5=mysqli_fetch_assoc($query5)){
?>
		   	<div>
			   	<div class="team-flex1">
			   		<div class="">
			   			<div class="team-img">
				   			<img src="<?=$base_url?>admin/assets/img/team/<?=$row5['image1']?>" class="img-fluid">
				   		</div>
			   			<h1><?=$row5['name']?></h1>
			   			<h3><?=$row5['title1']?></h3>
			   		</div>
			   		<div class="team-cont">
			   			<span>&#8220;</span>
			   			<p><?=$row5['about']?></p>
			   		</div>
			   	</div>
			  </div>

		<?php }?>
			 

		   </div>
		</div>

	</div>
</section>

<section class="subscribe bg-black">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<h4 class="text-white my-0">Subscribe to our newsletter to stay informed!</h4>
			</div>
			<div class="col-md-6">
				<form method="POST" class="d-flex"  id="email-form">
					<input type="email" name="subscriberemail" class="form-control rounded-0 " id='search' placeholder="Enter your email...*">
					<button type="submit" name="subscriberemail" class="golden-btn">Subscribe</button>
				</form>
			</div>
		</div>
	</div>
</section>

<section class="who-we pt-80 pb-80">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-md-6">
				<h3 class="text-uppercase">Let's <span> Get it Started!</span></h3>
					<form method="POST" action="mail" onsubmit="return validateCaptcha();">
					<div class="row">
						<div class="col-md-6">
							<label>Name <span class="text-danger">*</span></label>
							<input type="text" name="name" class="form-control" required>
						</div>
						<div class="col-md-6">
							<label>Phone <span class="text-danger">*</span></label>
							<input type="text" name="phone" class="form-control" required>
						</div>
						<div class="col-md-12 mt-3">
							<label>Email <span class="text-danger">*</span></label>
							<input type="email" name="email" class="form-control" required>
						</div>
						
						<div class="col-md-12">
							<label class="mt-3">Message:</label>
							<textarea class="form-control" cols="5" rows="5" name="message" required></textarea>
						</div>
						 <div class="col-md-12 mt-3">
                         <div class="g-recaptcha" data-sitekey="6Lfm4AorAAAAAK1y-o-OekexFdanTe8ha6EUy7-l"></div>
                         <small id="captcha-error" class="text-danger" style="display:none;">Please complete the CAPTCHA.</small>
                       </div>
						<div class="col-md-12">
							<button class="golden-btn mt-4" name="contact">SEND</button>
						</div>
					</div>
				</form>
				<script>
    function validateCaptcha() {
        var response = grecaptcha.getResponse();
        if (response.length === 0) {
            document.getElementById("captcha-error").style.display = "block";
            return false;
        } else {
            document.getElementById("captcha-error").style.display = "none";
            return true;
        }
    }
</script>

			</div>
			<div class="col-md-6 text-end">
				<img src="img/whoweare.png" class="img-fluid w-75">
			</div>
		</div>
	</div>
</section>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php include('footer.php'); ?>