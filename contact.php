<?php include('header.php'); ?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('img/contact-bread.jpg');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Contact Us</h1>
            </div>
        </div>
    </div>
</div>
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
                           <button type="submit" class="golden-btn mt-4" name="contact">SEND</button>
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

                <!-- Add this script before </body> tag -->
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            </div>
            <div class="col-md-6 text-end">
                <?php
                $fetQuery = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM system_settings WHERE id=1"));
                ?>
                <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3607.8327608591076!2d55.3443559!3d25.2762107!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f5dd676c7fbeb%3A0x8657b55d6b98eec7!2sShow%20Art%20Production%20%26%20Entertainment!5e0!3m2!1sen!2sin!4v1715249435206!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                <div><?= $fetQuery['map'] ?></div>
          </div>
        </div>
      </div>
</section>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<section id="imagine" style="background-image: url('img/contact-bg.jpg');background-position: center;background-size: cover;">
    <div class="container">
        <div class="row text-center">
            <div class="col-xs-12 col-md-12">
                <h1><span>you</span><br><span class="text-yellow">imagine</span><br><span>we make it</span><br><span class="text-yellow">happen</span></h1>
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
                <form method="POST" class="d-flex" id="email-form">
                    <input type="email" name="subscriberemail" class="form-control rounded-0 " id='search' placeholder="Enter your email...*">
                    <button type="submit" name="subscriberemail" class="golden-btn">Subscribe</button>
                </form>
            </div>
            <div id="submessage" class="p-3"></div>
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

<?php include('footer.php'); ?>