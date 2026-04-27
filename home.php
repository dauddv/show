<?php include('header.php'); ?>
<style>
	@supports (-webkit-touch-callout: none) {
    #statistic {
        background-attachment: scroll !important;
    }
}

</style>
<!-- Carousel -->
<!-- <div class="slider">
	<video width="100%" height="" muted loop autoplay>
	  <source src="img/slider.mp4" type="video/mp4">
	</video>
	<div class="slider_text">
		<h1>you <span class="text-yellow">imagine</span> <br> we make it <span class="text-yellow"> happen...</span></h1>
		<p>making events that everyone remembers</p>
		<div class="slider-btns">
			<div>
				<a class="read-more-btn" href="#">our works</a>
			</div>
			<div>
				<a class="golden-btn" href="#">inquire now</a>
			</div>
		</div>
	</div>
</div> -->
<div id="demo" class="carousel slide" data-bs-ride="carousel">
	<!-- Indicators/dots -->
	<div class="carousel-indicators">
		<?php
		$sql11 = mysqli_query($conn, "SELECT * FROM slider_tbl WHERE status=1");
		$num_rows = mysqli_num_rows($sql11);
		for ($i = 0; $i < $num_rows; $i++) {
			echo '<button type="button" data-bs-target="#demo" data-bs-slide-to="' . $i . '"';
			if ($i === 0) {
				echo ' class="active"';
			}
			echo '></button>';
		}
		?>
	</div>
	<!-- The slideshow/carousel -->
	<div class="carousel-inner">
		<?php
		$active = true;
		while ($rows21 = mysqli_fetch_assoc($sql11)) {
			$videoPath = $base_url . 'images/Upload/slider/' . $rows21["image1"];
			$videoExtensions = array('mp4', 'webm', 'ogg');
			// Get the file extension
			$fileInfo = pathinfo($videoPath);
			$fileExtension = strtolower($fileInfo['extension']);
			// Check if the file extension is in the list of video extensions
			if (in_array($fileExtension, $videoExtensions)) {
		?>
				<!--   <video autoplay muted loop id="myVideo">
            <source src="<?php echo $videoPath; ?>" type="video/mp4">
        </video> -->
				<div class="carousel-item active">
					<video width="100%" height="" muted loop playsinline autoplay>
						<source src="<?php echo $videoPath; ?>" type="video/mp4">
					</video>
				</div>
		<?php
			} else {
				echo '<div class="carousel-item';
				if ($active) {
					echo ' active';
					$active = false;
				}
				echo '">';
				echo '<img src="' . $base_url . 'images/Upload/slider/' . $rows21['image1'] . '" alt="" class="d-block w-100">';
				echo '<div class="slider_text">';
				echo '<h1>';
				$string = $rows21['title1'];
				$words = explode(" ", $string);
				$first_word = isset($words[0]) ? $words[0] : '';
				$second_word = isset($words[1]) ? $words[1] : '';
				echo $first_word . ' ' . $second_word . '<br>';
				$ignored_words = array_slice($words, 2);
				$ignored_string = implode(" ", $ignored_words);
				echo " <span class='yellow-text'>" . $ignored_string . "</span></h1>";
				echo '<p>' . $rows21['paragraph'] . '</p>';
				echo '<div class="slider-btns">';
				echo '<div><a class="golden-btn" href="our-work.php">our works</a></div>';
				echo '<div><a class="golden-btn" href="contact.php">inquire now</a></div>';
				echo '</div></div></div>';
			}
		}
		?>
	</div>
	<button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
		<span class="carousel-control-prev-icon"></span>
	</button>
	<button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
		<span class="carousel-control-next-icon"></span>
	</button>
</div>
<section class="about pt-80 pb-80">
	<div class="container">
		<div class="row text-center align-items-center">
			<div class="col-md-12">
				<div class="about-us">
					<?php
					$sql1 = mysqli_query($conn, "SELECT * FROM work_tbl WHERE 1");
					$rows2 = mysqli_fetch_assoc($sql1);
					?> <h3><?php
		$string = $rows2['heading'];
		$words = explode(" ", $string);
		$first_word = $words[0];
		$second_word = $words[1];
		echo $first_word . ' ' . $second_word;
		$words = explode(" ", $string);
		$ignored_words = array_slice($words, 2);
		$ignored_string = implode(" ", $ignored_words);
		echo " <span>" . $ignored_string . "</span>";
		?></h3>
					<p><?= $rows2['small_desc'] ?></p>
				</div>
			</div>
		</div>
		<div class="row mt-4">
			<div class="col-md-4">
				<div class="about-sec">
					<h4 class="text-uppercase"><img src="<?= $base_url ?>images/Upload/slider/<?= $rows2['image1'] ?>" /> <?php
																														$string = $rows2['title1'];
																														$words = explode(" ", $string);
																														$first_word = $words[0];
																														echo $first_word;
																														$words = explode(" ", $string);
																														$ignored_words = array_slice($words, 1);
																														$ignored_string = implode(" ", $ignored_words);
																														echo " <span class='yellow-text'>" . $ignored_string . "</span>";
																														?></h4>
					<p><?= $rows2['desc1'] ?></p>
					<div class="my-4">
						<a href="<?= $base_url ?>services.php" class="golden-btn">read More</a>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="about-sec">
					<h4 class="text-uppercase"><img src="<?= $base_url ?>images/Upload/slider/<?= $rows2['image2'] ?>" /> <?php

																														$string = $rows2['title2'];
																														$words = explode(" ", $string);
																														$first_word = $words[0];
																														echo $first_word;


																														$words = explode(" ", $string);
																														$ignored_words = array_slice($words, 1);
																														$ignored_string = implode(" ", $ignored_words);
																														echo " <span class='yellow-text'>" . $ignored_string . "</span>";
																														?></span> </h4>
					<p><?= $rows2['desc2'] ?></p>
					<div class="my-4">
						<a href="<?= $base_url ?>about.php" class="golden-btn">read More</a>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="about-sec">
					<h4 class="text-uppercase"><img src="<?= $base_url ?>images/Upload/slider/<?= $rows2['image3'] ?>" /> <?php

																														$string = $rows2['title3'];
																														$words = explode(" ", $string);
																														$first_word = $words[0];
																														echo $first_word;


																														$words = explode(" ", $string);
																														$ignored_words = array_slice($words, 1);
																														$ignored_string = implode(" ", $ignored_words);
																														echo " <span class='yellow-text'>" . $ignored_string . "</span>";
																														?></h4>
					<p><?= $rows2['desc3'] ?></p>
					<div class="my-4">
						<a href="<?= $base_url ?>our-work.php" class="golden-btn">read More</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
$query2 = mysqli_query($conn, "SELECT * FROM about_countdown_tbl WHERE 1");
$row2 = mysqli_fetch_assoc($query2);
$imagePath = $base_url . "images/Upload/about/" . $row2['image1'];
?>
<section id="statistic" class="statistic-section one-page-section" style="
    background: url('<?= $imagePath ?>') no-repeat center center;
    background-size: cover;
    background-attachment: fixed;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;height: 100%;">
    <div class="container">
        <div class="row text-center">
            <?php for ($i = 1; $i <= 4; $i++) { ?>
                <div class="col-xs-12 col-md-3">
                    <div class="counter">
                        <i class="fa fa-coffee fa-2x stats-icon"></i>
                        <h2 class="timer count-title count-number"><?= $row2["num$i"] ?></h2>
                        <div class="stats-line-black"></div>
                        <p class="stats-text"><?= $row2["title$i"] ?></p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>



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
					$string = $row1['title'];
					$words = explode(" ", $string);
					$first_word = $words[0];
					echo $first_word;
					$words = explode(" ", $string);
					$ignored_words = array_slice($words, 1);
					$ignored_string = implode(" ", $ignored_words);
					echo "<span>" . $ignored_string . "</span>";
					?>
				</h3>
				<p><?= $row1['content'] ?></p>
				<div style="height: 20px;"></div>
				<a href="about.php" class="golden-btn">read More</a>
			</div>
			<div class="col-md-6 text-end">
				<img src="<?= $base_url ?>images/Upload/about/<?= $row1['image2'] ?>" class="img-fluid w-75">
			</div>
		</div>
	</div>
</section>
<section id="service" class="pt-80 pb-80">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<?php
				$query22 = mysqli_query($conn, "SELECT * FROM our_services_design_tbl");
				$row22 = mysqli_fetch_assoc($query22);
				?>
				<div class="heading text-center">
					<h3 class="heading-bold text-uppercase text-white">
						<?php
						$title = $row22['heading'];
						if ($row22['heading'] != '') {

							$pieces = explode(" ", $title);
							array_pop($pieces);
							$piece = implode(" ", $pieces);

							if ($piece != '') {
								echo $piece;
							}

							$piecess = explode(" ", $title);
							echo ' <span>' . end($piecess) . '</span>';
						}
						?>
					</h3>
					<div class="text-white"><?= $row22['content'] ?></div>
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
						<a href="<?= $base_url ?>events/<?= $category['slug'] ?>">
							<img src="<?= $base_url ?>images/Upload/category/<?= $category['image1'] ?>" class="img-fluid" alt="<?= $service['title'] ?>">
							<h6><?= $category['title'] ?></h6>
						</a>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
</section>
<section class="category pt-80 pb-80">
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
			<div class="slick1 team-slider">
				<?php
				$query4 = mysqli_query($conn, "SELECT * FROM show_art_team_tbl WHERE 1");
				while ($row4 = mysqli_fetch_assoc($query4)) {
				?>
					<div>
						<div class="team-flex1">
							<div class="team-img">
								<img src="<?= $base_url ?>images/Upload/art_team/<?= $row4['image'] ?>" class="img-fluid">
							</div>
							<div class="team-cont">
								<h2><?= $row4['name'] ?></h2>
								<h5><?= $row4['designation'] ?></h5>
								<p><?= $row4['content'] ?></p>
								<ul class="team-social no-bullet ps-0">
									<!-- <li><a class="text-dark" href="#"><i class="ri-linkedin-fill"></i></a></li> -->
								</ul>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</section>
<!-------== testimonial section start --------------->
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
				$query5 = mysqli_query($conn, "SELECT * FROM testimonial_tbl WHERE status=1");
				while ($row5 = mysqli_fetch_assoc($query5)) {
				?>
					<div>
						<div class="team-flex1">
							<div class="">
								<div class="team-img">
									<img src="<?= $base_url ?>admin/assets/img/team/<?= $row5['image1'] ?>" class="img-fluid">
								</div>
								<h1><?= $row5['name'] ?></h1>
								<h3><?= $row5['title1'] ?></h3>
							</div>
							<div class="team-cont">
								<span>&#8220;</span>
								<p><?= $row5['about'] ?></p>
							</div>
						</div>
					</div>

				<?php } ?>

			</div>
		</div>

	</div>
</section>

<section class="category bg-white pt-80 pb-80">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="heading text-center">
					<h3 class="heading-bold text-uppercase">Our <span> News & Events</span></h3>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="slick3">
				<?php
				$query28 = mysqli_query($conn, "SELECT * FROM blog_tbl WHERE status=1 ORDER BY id DESC");
				while ($row28 = mysqli_fetch_assoc($query28)) {
					if ($row28) {
				?>
						<div>
							<a href="<?= $base_url ?>blg_dlt/<?= $row28['slug'] ?>">
								<div class="video">
									<div class="bg-white-video">
										<div class="zoom-350">
											<img src="<?= $base_url . 'admin/assets/img/blog/' . htmlspecialchars($row28['image1']) ?>" class="img-fluid" alt="Blog Image">
										</div>
										<div class="d-patch">
											<p><i class="ri-calendar-2-line"></i> <?= htmlspecialchars(date('d M, Y', strtotime($row28['posted_date']))) ?></p>
										</div>
										<div class="yellow-bg-text">
											<h5><?= htmlspecialchars($row28['heading1']) ?></h5>

										</div>
									</div>
								</div>
							</a>
						</div>
				<?php
					}
				}
				?>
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
				<form method="POST" action="addsubscriberdata.php" class="d-flex">
					<input type="email" name="email" class="form-control rounded-0" placeholder="Enter your email..." required>
					<button type="submit" name="submit" class="golden-btn">Subscribe</button>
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
				<form method="POST" action="mail.php" onsubmit="return validateCaptcha();">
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
<!-- jQuery load hona zaruri hai isse pehle -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Slick Carousel JS -->
<script type="text/javascript">
	$(document).ready(function() {

		function fetchBlogs() {
			var searchQuery = $('#searchInput').val();
			var selectedCategory = $('.category-link.active').data('catid') || '';

			$.ajax({
				url: 'manage_blog.php',
				method: 'GET',
				data: {
					search_query: searchQuery,
					cat_blog: selectedCategory
				},
				success: function(response) {
					$('#blog-list').html(response);
				},
				error: function(xhr, status, error) {
					console.error('Error:', error);
				}
			});
		}

		// 1. Search input listener
		$('#searchInput').on('input', function() {
			fetchBlogs();
		});

		// 2. Category link click listener
		$('.category-link').on('click', function(e) {
			e.preventDefault();
			$('.category-link').removeClass('active'); // पहले सब से active class हटाओ
			$(this).addClass('active'); // जिसपे click किया उसपर active class लगाओ
			fetchBlogs();
		});

	});
</script>


<?php include('footer.php'); ?>