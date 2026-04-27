<?php include('header.php'); ?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('img/service-bread.jpg');background-repeat: no-repeat;background-size: cover;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Services</h1>
            </div>
        </div>
    </div>
</div>
<section class="who-we pt-80 pb-80">
    <div class="container">
    <?php
$sql = "SELECT * FROM service_features_title WHERE status = 1 LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $service_title = $row['service_title']; 
    $service_content_description = $row['service_content_description'];
} else {
    $service_title = "THEEVENT MANAGEMENTSPECIALIST"; 
    $service_content_description = "Default description goes here.";
}
$the = "THE";
$event_management = "EVENT MANAGEMENT";
$specialist = "SPECIALIST";
?>
    <div class="row align-items-center">
    <div class="col-md-12 text-center">
        <h3 class="text-uppercase">
            <?php echo htmlspecialchars($the); ?>
            <span style="color: orange;"><?php echo htmlspecialchars($event_management); ?></span>
            <?php echo htmlspecialchars($specialist); ?>
        </h3>
        <p><?php echo nl2br(htmlspecialchars($service_content_description)); ?></p>
    </div>
</div>
        <div class="row mt-4">
        <?php
$query = mysqli_query($conn, "SELECT * FROM service_page_content WHERE status='1' ORDER BY id ASC");
if(mysqli_num_rows($query) > 0){
    while($row = mysqli_fetch_array($query)){
        
        
        $full_title = htmlspecialchars($row['service_title']);
        $title_parts = explode(" ", $full_title, 2); 
        
        $first_word = $title_parts[0];
        $remaining_words = isset($title_parts[1]) ? $title_parts[1] : '';

        
        $icon = !empty($row['image']) ? $base_url.'images/Upload/gallery/'.$row['image'] : $base_url.'images/default-icon.png';
?>
<div class="col-md-4 mb-4">
    <div class="about-sec">
        <h4 class="text-uppercase d-flex align-items-center">
            <img src="<?= $icon; ?>" alt="Icon" style="width:35px; height:35px; margin-right:10px;" />
            <span><?= $first_word; ?> <span class="yellow-text"><?= $remaining_words; ?></span></span>
        </h4>
        <p><?= htmlspecialchars($row['service_content_description']); ?></p>
    </div>
</div>
<?php 
    }
} else {
    echo "<p>No Services Found!</p>";
}
?>



        </div>
    </div>
</section>

<?php
$query = mysqli_query($conn, "SELECT * FROM service_overview_title WHERE status = 1 ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

$title = $data['service_title'];
$title = str_replace('EVENT PLANNING SERVICES', '<span class="text-yellow">EVENT PLANNING SERVICES</span>', $title);
?>

<section id="statistic" class="statistic-section one-page-section" style="background-color: black;">
    <div class="container">
        <div class="row text-center">
            <div class="col-xs-12 col-md-12">
                <h3 class="text-uppercase text-white">
                    <?= $title; ?>
                </h3>
                <p class="text-white">
                    <?= htmlspecialchars($data['service_content_description']); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php
$query = mysqli_query($conn, "SELECT * FROM category_tbl WHERE status = 1 ORDER BY id ASC");
$bg_class = ''; 
$counter = 0; 
while($row = mysqli_fetch_assoc($query)){
    
    $product_query = mysqli_query($conn, "SELECT * FROM product_tbl WHERE cat_id = '".$row['id']."' AND status = 1 LIMIT 1");
    $product = mysqli_fetch_assoc($product_query);

    if ($product) {
        $bg_class = ($counter % 2 == 0) ? 'bg-white' : 'bg-black';
        $text_class = ($counter % 2 == 0) ? 'text-dark' : 'text-white';

        
        $title_words = explode(' ', $row['title'], 2);
        $first_word = isset($title_words[0]) ? $title_words[0] : '';
        $remaining_words = isset($title_words[1]) ? $title_words[1] : '';

        
        $first_word_color = ($bg_class == 'bg-white') ? '#000000' : '#ffffff';
?>
<section class="lcri <?= $bg_class ?> pt-80 pb-80">
    <div class="container">
        <div class="row align-items-center">
            <?php if($counter % 2 == 0){ ?>
                <div class="col-md-6">
                    <div class="lcont <?= $text_class ?>">
                        <h1 class="text-uppercase">
                            <span style="color: <?= $first_word_color ?>;"><?= $first_word ?></span> 
                            <span style="color: #ffa500;"><?= $remaining_words ?></span>
                        </h1>
                        <p><?= $product['service_description']; ?></p>
                        <a href="<?=$base_url?>events/<?= $row['slug'] ?>" class="golden-btn">Read More</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="images/Upload/product/<?= $product['second_content_img']; ?>" class="img-fluid" alt="<?= $row['title']; ?>">
                </div>
            <?php } else { ?>
                <div class="col-md-6">
                    <img src="images/Upload/product/<?= $product['second_content_img']; ?>" class="img-fluid" alt="<?= $row['title']; ?>">
                </div>
                <div class="col-md-6">
                    <div class="lcont <?= $text_class ?>">
                        <h1 class="text-uppercase">
                            <span style="color: <?= $first_word_color ?>;"><?= $first_word ?></span> 
                            <span style="color: #ffa500;"><?= $remaining_words ?></span>
                        </h1>
                        <p><?= $product['service_description']; ?></p>
                        <a href="<?=$base_url?>events/<?= $row['slug'] ?>" class="golden-btn">Read More</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php
        $counter++;
    }
}
?>
<section class="subscribe bg-black">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h4 class="text-white my-0">Subscribe to our newsletter to stay informed!</h4>
            </div>
            <div class="col-md-6">
                <form method="POST" action="addsubscriberdata.php" class="d-flex">
                    <input type="email" name="email" class="form-control rounded-0 " placeholder="Enter your email...*">
                    <button type="submit" class="golden-btn">Subscribe</button>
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
                <form method="POST" action="mail"enctype="multipart/form-data" onsubmit="return validateCaptcha();">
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
                <?=$rows_website['map']?>
            </div>
        </div>
    </div>
</section>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php include('footer.php'); ?>