<?php include('header.php'); 
?>
<!-- PAGE'S BASE CSS -->
<style type="text/css">
	/*.lcl_fade_oc.lcl_pre_show #lcl_overlay,
.lcl_fade_oc.lcl_pre_show #lcl_window,
.lcl_fade_oc.lcl_is_closing #lcl_overlay,
.lcl_fade_oc.lcl_is_closing #lcl_window {
	opacity: 0 !important;
}
.lcl_fade_oc.lcl_is_closing #lcl_overlay {
	-webkit-transition-delay: .15s !important; 
	transition-delay: .15s !important;
}*/
</style>
<style>
	.elem,
	.elem * {
		box-sizing: border-box;
		margin: 0 !important;
	}

	.elem {
		display: inline-block;
		font-size: 0;
		width: 33%;
		border: 20px solid transparent;
		border-bottom: none;
		padding: 10px;
		height: auto;
		background-clip: padding-box;
		position: relative;
	}

	.elem>a>span {
		display: block;
		cursor: pointer;
		height: 0;
		padding-bottom: 70%;
		background-size: cover;
		background-position: center center;
	}

	.image-profolio {
		position: relative;
		overflow: hidden;
	}

	.profolio-show {
		position: absolute;
		bottom: 0px !important;
		left: 0%;
		width: 100%;
		height: 100%;
		opacity: 0;
		background-color: #000000a3;
		padding: 30px;
		display: flex;
		box-shadow: 0 3px 16px rgba(0, 0, 0, 0.06);
		transition: all 0.5s ease;
	}

	.image-profolio:hover .profolio-show {
		bottom: 27px;
		opacity: 1;
	}

	.profolio-show .content-title {
		float: left;
	}

	.profolio-show .content-title h4 {
		font-size: 20px;
		line-height: 30px;
		font-weight: bold;
		color:rgb(255, 255, 255) !important;
	}

	.profolio-show .content-title h4 a {
		font-size: 20px;
		line-height: 30px;
		font-weight: bold;
		color:rgb(247, 134, 5) !important;
	}


	.profolio-show .content-title p {
		font-size: 15px;
		line-height: 30px;
		font-weight: bold;
		color:rgb(252, 249, 245) !important;
	}
   
	@media (max-width: 575.98px) {
		.elem {
			width: 100% !important;
			padding: 10px;
		}
	}

	/* Tablet: 50% width */
	@media (min-width: 576px) and (max-width: 767.98px) {
		.elem {
			width: 50% !important;
		}
	}

	/* Small desktops (optional): 33.33% width (same as your original) */
	@media (min-width: 768px) and (max-width: 991.98px) {
		.elem {
			width: 33.3333% !important;
		}
	}

	/* On mobile, show overlay on tap */
	@media (max-width: 767.98px) {
		.image-profolio {
			cursor: pointer;
		}
		.image-profolio .profolio-show {
			pointer-events: none;
		}
		.image-profolio.active .profolio-show {
			opacity: 1 !important;
			bottom: 0 !important;
			pointer-events: auto;
		}
	}
	
	@media only screen and (max-width:480px)
	{
	    .elem>a>span
	    {
	        height: 400px;
	    }
	}


</style>



<!-- //////////////////////////////////////////////// -->
<!-- REQUIRED ELEMENTS -->

<script src="lib/jquery.js" type="text/javascript"></script>

<script src="js/lc_lightbox.lite.js" type="text/javascript"></script>
<link rel="stylesheet" href="css/lc_lightbox.css" />


<!-- SKINS -->
<link rel="stylesheet" href="skins/minimal.css" />


<!-- ASSETS -->
<script src="lib/AlloyFinger/alloy_finger.min.js" type="text/javascript"></script>

<?php
$query = mysqli_query($conn, "SELECT * FROM galler_banner_tbl");
$row = mysqli_fetch_assoc($query);
?>
<div class="breadcrumb bread-img text-white text-center" style="background-image: url('<?= $base_url ?>images/Upload/gallery/<?= $row['image'] ?>');">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1><?= $row['title'] ?></h1>
			</div>
		</div>
	</div>
</div>

<section class="who-we pt-80 pb-80">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="row">
					<?php
					$query12 = mysqli_query($conn, "SELECT * FROM gallery_tbl WHERE status=1");
					while ($row12 = mysqli_fetch_assoc($query12)) {
					?>
						<div class="elem image-profolio col-md-3" style="position: relative;">
							<a href="<?= $base_url ?>images/Upload/gallery/<?= $row12['image'] ?>" title="<?= $row12['title'] ?>" data-lcl-thumb="<?= $base_url ?>images/Upload/gallery/<?= $row12['image'] ?>">
								<span style="background-image: url('<?= $base_url ?>images/Upload/gallery/<?= $row12['image'] ?>');"></span>
							</a>
							<div class="profolio-show">
								<div class="content-title">
									<h4><a href="#"><?= $row12['title'] ?></a></h4>
									<p><?= $row12['title_description'] ?></p>
								</div>
							</div>

						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</section>


<script>
	// Enable tap-to-toggle overlay on mobile
	document.addEventListener("DOMContentLoaded", function () {
		if (window.innerWidth <= 767) {
			const items = document.querySelectorAll(".image-profolio");
			items.forEach(item => {
				item.addEventListener("click", function (e) {
					e.preventDefault();
					items.forEach(i => {
						if (i !== this) i.classList.remove("active");
					});
					this.classList.toggle("active");
				});
			});
		}
	});
</script>




<?php include('footer.php'); ?>