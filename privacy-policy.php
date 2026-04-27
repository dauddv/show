<?php include('header.php'); 
error_reporting(0);
?>
<?php
$query=mysqli_query($conn,"SELECT * FROM privacy_policy_banner");
$row=mysqli_fetch_assoc($query);
?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('<?=$base_url?>images/Upload/banner/<?=$row['banner']?>');">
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
$query1=mysqli_query($conn,"SELECT * FROM privacy_policy_tbl WHERE status=1");
while($row1=mysqli_fetch_assoc($query1)){
?>
			<div class="col-md-12">
				<h3 class="text-uppercase">
<?php
// Example string
if(!empty($row1['title'])){
$string = $row1['title'];

// Split the string into an array of words
$words = explode(" ", $string);

// Get the first two words
$first_word = $words[0];
$second_word = $words[1];

// Output the first two words
echo $first_word . " " . $second_word;



// Ignore the first two words by slicing the array starting from the third element
$ignored_words = array_slice($words, 2);

// Convert the array back into a string
$ignored_string = implode(" ", $ignored_words);

// Output the result
echo "<span>".$ignored_string."</span>";
}
?>


					</h3>
				<div><?=$row1['content']?></div>
			</div>
<?php }?>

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
				<form method="POST">
					<div class="row">
						<div class="col-md-6">
							<label>Name <span class="text-danger">*</span></label>
							<input type="text" name="name" class="form-control">
						</div>
						<div class="col-md-6">
							<label>Phone <span class="text-danger">*</span></label>
							<input type="text" name="phone" class="form-control">
						</div>
						<div class="col-md-12">
							<label class="mt-3">Message:</label>
							<textarea class="form-control" cols="5" rows="5" name="message"></textarea>
						</div>
						<div class="col-md-12">
							<button class="golden-btn mt-4">SEND</button>
						</div>
					</div>
				</form>
			</div>
			<div class="col-md-6 text-end">
				<img src="img/whoweare.png" class="img-fluid w-75">
			</div>
		</div>
	</div>
</section>

<?php include('footer.php'); ?>