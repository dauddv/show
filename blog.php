<?php include('header.php'); ?>
<?php 
$eventsPerPage = 2;

$current_page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
 $offset = ($current_page - 1) * $eventsPerPage;
// Pagination
// Calculate total number of pages
$totalEvents = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blog_tbl WHERE `status`=1"));
   $totalPages = ceil($totalEvents / $eventsPerPage);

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
			<div class="col-md-9" id="blog-list">
			
			</div>
			<div class="col-md-3">
				<div class="blog-sidebar">
					<h6 class="text-uppercase fw-bold">Search</h6>

					<form method="POST" class="mb-50">
						<div class="input-group mb-3">
						  <input type="text" class="form-control" id="searchInput" placeholder="Type Keywords...">
						  <span class="input-group-text" id="basic-addon2"><i class="bi bi-search"></i></span>
						</div>
					</form>
					<h6 class="text-uppercase fw-bold">categories</h6>
					<ul class="no-bullet ps-0 blog_cat category mb-50">
						<?php
                    	    $query2=mysqli_query($conn,"SELECT * FROM blog_category_tbl WHERE status=1");
                                while ($row2 = mysqli_fetch_assoc($query2)) {
                                    $cat_id = $row2['id'];
                                    $query28 = mysqli_query($conn, "SELECT * FROM blog_tbl WHERE status=1 AND `cat_id`='$cat_id'");
                                    $row28 = mysqli_fetch_assoc($query28);
                                ?>
                                    <!--<li><a class="category-link" data-catid="'.$cat_id.'" href="#">'.$row2['name'].'</a><li>-->
                                    <li><a class="category-link" data-catid="<?= $cat_id ?>" href="<?=$base_url?>manage_blog.php?cat_blog=<?= $cat_id ?>"><?= htmlspecialchars($row2['name']) ?></a></li>
                        <?php } ?>                        
                    </ul>
					<h6 class="text-uppercase fw-bold mb-4">latest news</h6>
					<div class="lnews mb-50">
						<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
						  <li class="nav-item" role="presentation">
						    <button class="nav-link active" onclick="latest_news_manage('1','latest_news')" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Latest</button>
						  </li>
						  <li class="nav-item" role="presentation">
						    <button class="nav-link" onclick="latest_news_manage('2','latest_news')" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Popular</button>
						  </li>
						  <li class="nav-item" role="presentation">
						    <button class="nav-link" onclick="latest_news_manage('3','latest_news')" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Comments</button>
						  </li>
						</ul>
						<div class="tab-content" id="pills-tabContent">
						  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" >
                        	<?php
                        
                                 if($query = mysqli_query($conn,"SELECT * FROM `blog_tbl` WHERE `latest_news`='1'")) {
                                        if(mysqli_num_rows($query) > 0) {
                                            while($rows=mysqli_fetch_assoc($query)){
                                            echo'   <div class="flex-news">
                                                                <div>
                                                                    <img src="'.$base_url.'admin/assets/img/blog/'.$rows["image1"].'">
                                                                </div>
                                                                <div>
                                                                    <p>'. 
                                 
                                date('d-M-Y',strtotime($rows["posted_date"])).'</p>
                                                                    <h6><a href="'.$base_url.'blg_dlt/'.$rows["slug"].'">'.$rows['heading1'].'</a></h6>
                                                                </div>
                                                            </div>';
                                            }
                                           
                                        } 
                                        
                                    } 
                        	?>


						  </div>
						  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
						 
						 
						  </div>
						  <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
						
						  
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
							<li><a href="https://maps.app.goo.gl/XZpXP1fCZqW9fqHX6" target="_blank"><i class="bi bi-geo-alt"></i><?=$row24['website_address']?></a></li>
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
<?php


// Generate pagination links
echo '<div class="row"><nav aria-label="Page navigation example"><ul class="pagination justify-content-center">';
if ($current_page > 1) {
  echo '<li class="page-item"><a class="page-link" href="'.$base_url.'blog.php?page='.($current_page - 1).'">Previous</a></li>';
}

for ($i = 1; $i <= $totalPages; $i++) {
    echo '<li class="page-item '.($current_page == $i ? 'active' : '').'"><a class="page-link" href="'.$base_url.'blog.php?page='.$i.'">'.$i.'</a></li>';
}



if ($current_page < $totalPages) {
  echo '<li class="page-item"><a class="page-link" href="'.$base_url.'blog.php?page='.($current_page + 1).'">Next</a></li>';
}
echo '</ul></nav></div>';


?>

<?php include('footer.php'); ?>

<script type="text/javascript">
    $(document).ready(function() {
    $('#searchInput').on('input', function() {
        // Get the value of the search input
        var searchQuery = $(this).val();

        // Send an AJAX request to the server
        $.ajax({
            url: '<?=$base_url?>manage_all_blog.php',
            method: 'GET',
            data: { search_query: searchQuery },
            success: function(response) {
                // Update the search results container with the response
                $('#blog-list').html(response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });
});

</script>


<script type="text/javascript">
    // Function to handle fetching products
    function fetchProducts(selectedCategories) {
        // Make AJAX request to fetch products based on selected categories
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    // Update the product list with fetched products
                    document.getElementById('blog-list').innerHTML = xhr.responseText;
                } else {
                    console.error('Error fetching products:', xhr.status);
                }
            }
        };
        xhr.open('GET', '<?=$base_url?>manage_blog.php?cat_blog=' + selectedCategories.join(','), true);
        xhr.send();
    }

    // Attach event listeners to category links
    document.querySelectorAll('.category-link').forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent the default action of hyperlink
            var selectedCategories = [link.getAttribute('data-catid')];
            fetchProducts(selectedCategories); // Fetch products for the clicked category
            console.log(selectedCategories);
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryCheckboxes = document.querySelectorAll('.category-link');

    const productList = document.getElementById('blog-list');

    function  all_blog() {
        const selectedCategories = Array.from(categoryCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.getAttribute('data-catid'));



        if (selectedCategories.length === 0) {
            // No checkboxes are checked, fetch all products
            const xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        // Update the product list with fetched products
                        productList.innerHTML = xhr.responseText;
                    } else {
                        console.error('Error fetching products:', xhr.status);
                    }
                }
            };
           const url = '<?=$base_url?>manage_all_blog.php';

const params = 'offset=<?=$offset?>&current_page=<?=$current_page?>&eventsPerPage=<?=$eventsPerPage?>'; // Adjust 
xhr.open('GET', url + '?' + params, true);


            // xhr.open('GET', 'manage_all_blog.php', true);
            xhr.send();
        } else {
            // Some checkboxes are checked, perform filtering
            productList.innerHTML = '<p>Perform AJAX request to fetch filtered products</p>';
        }
    }

    // Attach event listeners to checkboxes
    categoryCheckboxes.forEach(checkbox => checkbox.addEventListener('change',  all_blog));
  

    // Initially, load all products
    all_blog();
});

</script>

