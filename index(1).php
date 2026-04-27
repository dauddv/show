<?php require('function.php');?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?=$rows_website['website_name']?></title>
  <link rel="icon" type="image/x-icon" href="<?=$base_url.'images/Upload/logo/'.$favicon?>">
  <!-- bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- montstrrat font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <style>

    body
    {
      margin: 0;
      /*background: url('img/black-logo.png') #000;*/
      background: #000;
      background-position: 45% 0%;
      background-repeat: no-repeat;
    }

    #myVideo {
    position: fixed;
    right: 0;
    left: 0;
    top: 0;
    bottom: 0;
    min-width: 100%; 
    min-height: 100%;
    width: 100%;
  }

    .curtain {
      width: 100%;
      height: 100vh;
      overflow: hidden;
      position: relative;
      transition: transform 2s ease; /* Changed transition duration */
      transform: translateX(0%);
    }

    .curtain-left,
    .curtain-right {
      position: absolute;
      top: 0;
      width: 50%;
      height: 100%;
      overflow: hidden;
    }
    .curtain-left {
      left: 0;
/*      clip-path: polygon(0 0, 50% 0, 50% 100%, 0% 100%);*/
      transition: transform 2s ease; /* Added transition for smooth slide */
    }
    .curtain-right {
      right: 0;
/*      clip-path: polygon(50% 0, 100% 0, 100% 100%, 50% 100%);*/
      transition: transform 2s ease; /* Added transition for smooth slide */
    }
    .curtain-left:before,
    .curtain-right:before {
      content: "";
      display: block;
      width: 200%;
      height: 100%;
      background: url('img/left.jpg') no-repeat;
      background-size: cover;
    }
    .curtain-right:before {
      position: absolute;
      left: -100%;
      top: 0;
    }

    .wrap {
      position: relative;
      width: 100%;
      height: 100%;
    }

    .curtain.reverse .curtain-left {
      transform: translateX(-100%); /* Adjusted transform for smooth slide */
    }
    .curtain.reverse .curtain-right {
      transform: translateX(100%); /* Adjusted transform for smooth slide */
    }

    .web_opener
    {
      display: flex;
      justify-content: center;
      align-items: center;
      background: #000;
      position: absolute;
      bottom: 0;
      width: 100%;
      padding: 10px 0;
    }

    .web_opener img
    {
      width: 150px;margin: 0 25px;
    }

    .web_opener button.golden-btn{
      background: linear-gradient(#f3bc2c 100%, #c77e0c 60%);
      border-radius: 5px;
      padding: 7px 20px;
      border: none;
      color: #fff;
    }

    .face
    {
      position: absolute;
      top: 35%;
      width: 100%;
      text-align: center;
    }
  </style>
</head>
<body>
    <?php
$sql11 = mysqli_query($conn, "SELECT * FROM slider_tbl WHERE status=1");

while($rowss=mysqli_fetch_assoc($sql11)){
    $videoPath = $base_url.'images/Upload/slider/'.$rowss["image1"]; 
    $videoExtensions = array('mp4', 'webm', 'ogg'); 
    
    
    $fileInfo = pathinfo($videoPath);
    $fileExtension = strtolower($fileInfo['extension']);
    
    
    if (in_array($fileExtension, $videoExtensions)) {
?>
        <video autoplay muted loop id="myVideo">
            <source src="<?php echo $videoPath; ?>" type="video/mp4">
        </video>
<?php
    }
}
?>

<div class="curtain">
  <div class="wrap">
    <div class="curtain-left"></div>
    <div class="curtain-right"></div>
  </div>
</div>

<div class="face" id="facehappy">
  <img src="img/happyface.png">
</div>
<div class="web_opener" id="curtainopener">
  <div>
    <button id="openCurtain" class="golden-btn">English</button>
  </div>
  <div>
    <img src="img/footer-logo.png">
  </div>
  <div>
    <button id="openCurtain" class="golden-btn">Arabic</button>
  </div>
</div>

<script type="text/javascript">
  const openCurtainButton = document.getElementById("curtainopener");
  const facehappy = document.getElementById("facehappy");
  const curtain = document.querySelector(".curtain");

  openCurtainButton.addEventListener("click", reverseAnimation);

  function reverseAnimation() {
    curtain.classList.toggle("reverse");
    openCurtainButton.style.display = "none"; // Hide the button
    facehappy.style.display = "none"; // Hide the button
    setTimeout(() => {
      window.location.href = "home.php"; // Open the URL in the same tab/window
    }, 2000); // Adjust the time according to your transition duration
  }
</script>

</body>
</html>
