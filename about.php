<?php include('header.php'); ?>
<?php
$query = mysqli_query($conn, "SELECT * FROM about_banner_tbl");
$row = mysqli_fetch_assoc($query);
?>

<style>
	.team-flex1 {
		display: flex;
		justify-content: center;
		align-items: center;
	}
	
	@supports (-webkit-touch-callout: none) {
    #statistic, #imagine {
        background-attachment: scroll !important;
    }
}
</style>

<div class="breadcrumb bread-img text-white text-center" style="background-image: url('<?= $base_url ?>images/Upload/about/banner/<?= $row["image"] ?>');">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1><?= $row["title"] ?></h1>
			</div>
		</div>
	</div>
</div>

<section class="who-we pt-80 pb-80">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-md-6">
				<?php
				$query1 = mysqli_query($conn, "SELECT * FROM about_who_we_are_tbl WHERE 1");
				$row1 = mysqli_fetch_assoc($query1);
				?>
				<h3 class="text-uppercase">
					<?php
					// Example string
					$string = $row1['title'];

					// Split the string into an array of words
					$words = explode(" ", $string);

					// Get the first word (element 0 of the array)
					$first_word = $words[0];

					// Output the first word
					echo $first_word;



					// Split the string into an array of words
					$words = explode(" ", $string);

					// Ignore the first word by slicing the array starting from the second element
					$ignored_words = array_slice($words, 1);

					// Convert the array back into a string
					$ignored_string = implode(" ", $ignored_words);
					echo " <span>" . $ignored_string . "</span>";
					?>
				</h3>
				<p><?= $row1['content'] ?></p>
			</div>
			<div class="col-md-6 text-end">
				<img src="<?= $base_url ?>images/Upload/about/<?= $row1['image1'] ?>" class="img-fluid w-75">
			</div>
		</div>
	</div>
</section>
<?php
$query2 = mysqli_query($conn, "SELECT * FROM about_countdown_tbl WHERE 1");
$row2 = mysqli_fetch_assoc($query2);
?>
<section id="statistic" class="statistic-section one-page-section" style='background-image: url("<?= $base_url ?>images/Upload/about/<?= $row2['image1'] ?>"); background-size: cover;
    background-attachment: fixed;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;height: 100%;'>
	<div class="container">
		<div class="row text-center">

			<div class="col-xs-12 col-md-3">
				<div class="counter">
					<i class="fa fa-coffee fa-2x stats-icon"></i>
					<h2 class="timer count-title count-number"><?= $row2['num1'] ?></h2>
					<div class="stats-line-black"></div>
					<p class="stats-text"><?= $row2['title1'] ?></p>
				</div>
			</div>

			<div class="col-xs-12 col-md-3">
				<div class="counter">
					<i class="fa fa-coffee fa-2x stats-icon"></i>
					<h2 class="timer count-title count-number"><?= $row2['num2'] ?></h2>
					<div class="stats-line-black"></div>
					<p class="stats-text"><?= $row2['title2'] ?></p>
				</div>
			</div>

			<div class="col-xs-12 col-md-3">
				<div class="counter">
					<i class="fa fa-coffee fa-2x stats-icon"></i>
					<h2 class="timer count-title count-number"><?= $row2['num3'] ?></h2>
					<div class="stats-line-black"></div>
					<p class="stats-text"><?= $row2['title3'] ?></p>
				</div>
			</div>

			<div class="col-xs-12 col-md-3">
				<div class="counter">
					<i class="fa fa-coffee fa-2x stats-icon"></i>
					<h2 class="timer count-title count-number"><?= $row2['num4'] ?></h2>
					<div class="stats-line-black"></div>
					<p class="stats-text"><?= $row2['title4'] ?></p>
				</div>
			</div>


		</div>
	</div>
</section>

<section class="who-we pt-80 pb-80">
	<div class="container">
		<div class="row align-items-center">
			<?php
			$query22 = mysqli_query($conn, "SELECT * FROM about_what_we_can_do_tbl WHERE 1");
			$row22 = mysqli_fetch_assoc($query22);
			?>
			<div class="col-md-6">
				<img src="<?= $base_url ?>images/Upload/about/<?= $row22['image1'] ?>" class="img-fluid w-75">
			</div>
			<div class="col-md-6">
				<h3 class="text-uppercase">
					<?php
					// Example string
					$string = $row22['title'];

					// Split the string into an array of words
					$words = explode(" ", $string);

					// Get the first word (element 0 of the array)
					$first_word = $words[0];

					// Output the first word
					echo $first_word;



					// Split the string into an array of words
					$words = explode(" ", $string);

					// Ignore the first word by slicing the array starting from the second element
					$ignored_words = array_slice($words, 1);

					// Convert the array back into a string
					$ignored_string = implode(" ", $ignored_words);
					echo " <span>" . $ignored_string . "</span>";
					?>
				</h3>
				<div><?= $row22['content'] ?></div>
			</div>
		</div>
	</div>
</section>
<?php
$fetQuery2 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM about_sec_banner_tbl WHERE id=1"));
?>
<section id="imagine" style="background-image: url('<?= $base_url ?>images/Upload/about/banner/<?= $fetQuery2['image'] ?>');background-position: center;background-attachment: fixed;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;height: 100%;">
	<div class="container">
		<div class="row text-center">
			<div class="col-xs-12 col-md-12">
				<h1>
				<?php
			$string = $fetQuery2['title']; 
			$words = explode(" ", $string);

			$colored_string = '';
			
			if (count($words) >= 6) {
			$colored_string .= "<span style='color: white'>{$words[0]}</span> <br> ";
			$colored_string .= "<span style='color: #f7941e'>{$words[1]}</span><br>";
			$colored_string .= "<span style='color: white'>{$words[2]}  {$words[3]} {$words[4]}</span><br>";
			$colored_string .= "<span style='color: #f7941e'>{$words[5]}</span> <br>";
			} else {
			$colored_string .= "<span style='color: white'>{$string}</span> <br>";
			}
			echo $colored_string;
			?>
				</h1>

			</div>
		</div>
	</div>
</section>

<section class="team pt-80 pb-80">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="heading text-center">
					<h3 class="heading-bold text-uppercase">Show Art <span> Team</span></h3>
					<p class="">Our dedicated and professional team delivers outstanding and unique events that are <br> on-budget and on-time.</p>
				</div>
			</div>
		</div>
		<div class="row">
			<?php
			$query4 = mysqli_query($conn, "SELECT * FROM show_art_team_tbl WHERE 1");
			while ($row4 = mysqli_fetch_assoc($query4)) {
			?>
				<div class="col-md-6">
					<div class="team-flex1 mb-3">
						<div class="team-img w-50">
							<img src="<?= $base_url ?>images/Upload/art_team/<?= $row4['image'] ?>" class="img-fluid p-1">
						</div>
						<div class="team-cont">
							<h2><?= $row4['name'] ?></h2>
							<h5><?= $row4['designation'] ?></h5>
							<p><?= $row4['content'] ?></p>
							<ul class="team-social no-bullet ps-0">
								<li><a class="text-dark" href="<?= $row4['linkedin_url'] ?>" target="_blank"><i class="ri-linkedin-fill"></i></a></li>
							</ul>
						</div>
					</div>
				</div>

			<?php } ?>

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
				<form method="POST" action="addsubscriberdata.php" class="d-flex">
					<input type="email" name="email" class="form-control rounded-0" placeholder="Enter your email..." required>
					<button type="submit" name="submit" class="golden-btn">Subscribe</button>
				</form>
			</div>
		</div>
	</div>
</section>

<section class="become-imagine pt-80 pb-80">
	<div class="container">
		<div class="row align-items-center">
			<?php
			$query44 = mysqli_query($conn, "SELECT * FROM about_video_tbl WHERE 1");
			$row44 = mysqli_fetch_assoc($query44);
			?>
			<div class="col-md-6">
				<video width="100%" height="" muted loop playsinline autoplay>
					<source src="<?= $base_url ?>images/Upload/about/<?= $row44['video'] ?>" type="video/mp4">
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


<?php include('footer.php'); ?>