<?php include('header.php'); ?>
<?php
$eventsPerPage = 2;
// Get current page number (default to 1 if not provided)
// echo "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];



$current_page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
// echo "Current page: " . $current_page;
// echo "<br>";
// echo "GET['page']: " . $_GET['page'];

// Calculate the offset for the SQL query
 $offset = ($current_page - 1) * $eventsPerPage;
// Pagination
// Calculate total number of pages
$totalEvents = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM events_tbl WHERE `status`=1"));
   $totalPages = ceil($totalEvents / $eventsPerPage);



$query=mysqli_query($conn,"SELECT * FROM event_banner_tbl");
$row=mysqli_fetch_assoc($query);
?>
<div class="breadcrumb bread-img text-white text-center" style="    background-image: url('<?=$base_url?>admin/assets/img/events/<?=$row["image1"]?>');">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1><?=$row['title1']?></h1>
				<ul class="ps-0">
					<li><a href="index.php">Home</a></li><span class="pipe"> / </span>
					<li><?=$row['title1']?></li>
				</ul>
			</div>
		</div>
	</div>
</div>

<div class="container pt-80 pb-80">
    <div class="row">
        <div class="col-md-3">
            <div class="side-sticky">
                <div class="sidebar side-cover bg-white p-4">
                    <h6 class="mb-3 text-dark fw-bold">Search by Keyword</h6>
                <form method="GET" action="">
                        <input type="text" id="searchInput" placeholder="What are you looking for?" name="" class="form-control" />
                   
                    <hr />
                    <h6 class="mb-3 text-dark fw-bold">Events Category</h6>
                    <?php
                    $total_count=0;
$query2=mysqli_query($conn,"SELECT * FROM event_category_tbl where status=1");
while($row2=mysqli_fetch_assoc($query2)){
 $cat_id=$row2['id'];
    // $checkbox_id = "checkbox_" . $cat_id;
 
$query21 = mysqli_query($conn, "SELECT COUNT(*) AS count FROM events_tbl WHERE status=1 AND cat_id='$cat_id'");
 $row21 = mysqli_fetch_assoc($query21);
    $total_count = $row21['count'];


?>
<input type="checkbox" class="mb-3 category-checkbox" data-catid="<?=$cat_id?>"/> <?=$row2['name']?> (<?=$total_count;?>) <br />
                       
                    <?php }?>
                    <hr />

<?php
$query212 = mysqli_query($conn, "SELECT * FROM events_tbl WHERE status=1 AND featured_category_id='1'");
$total_count2 = mysqli_num_rows($query212);


$querys = mysqli_query($conn, "SELECT * FROM events_tbl WHERE status=1 AND featured_category_id='2'");
$total_counts = mysqli_num_rows($querys);


$query66 = mysqli_query($conn, "SELECT * FROM events_tbl WHERE status=1 AND featured_category_id='3'");
$total_counts66 = mysqli_num_rows($query66);
?>

                    <h6 class="mb-3 text-dark fw-bold ">Featured Category</h6>
                    	<input type="checkbox" value="1" class="mb-3 featured-category-checkbox"  data-catid='1'/> Top Trending (<?=$total_count2?>) <br />
                        <input type="checkbox" value="2" class="mb-3 featured-category-checkbox"  data-catid='2'/> Upcoming (<?=$total_counts?>) <br />
                        <input type="checkbox" value="3" class="mb-3 featured-category-checkbox"  data-catid='3'/> Sold Out (<?=$total_counts66?>) <br />
                   <!--  <hr /> -->
                  <!--   <h6 class="mb-3 text-dark fw-bold">Select Date</h6>
                        <div id="datepicker" class="calendar"></div> -->
                    <hr />
                    <h6 class="mb-3 text-dark fw-bold">Sponsors</h6>  
                    	<div class="side-sponsor-logo" >  
	                

                              <?php
$query22=mysqli_query($conn,"SELECT * FROM events_sponsor_tbl where status=1");
while($row22=mysqli_fetch_assoc($query22)){
?>
                            <div><a href="#"><img src="<?=$base_url?>admin/assets/img/events/sponsors/<?=$row22['image']?>"></a></div>
                        <?php }?>
	                    	
	                    </div>
                    </form>

                 <!--    <a href="#" class="btn-red w-100">Filter</a> -->
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <!-- <div class="bg-white side-cover mb-3 p-4">
                <ul class="d-flex align-items-center justify-content-between no-bullet ps-0 mb-0">
                    <li class="fs-18 fw-bold">Found 12 Results</li>
                    <li>
                        <a href="user-profile.php" class="btn-red"><i class="ri-arrow-go-back-line"></i> Back</a>
                    </li>
                </ul>
            </div> -->

              <div class=""   id="product-list">
          
</div>
<!--             <div class="row">
		        <nav aria-label="Page navigation example">
		            <ul class="pagination justify-content-center">
		                <li class="page-item"><a class="page-link" href="#">Previous</a></li>
		                <li class="page-item"><a class="page-link" href="#">1</a></li>
		                <li class="page-item"><a class="page-link" href="#">2</a></li>
		                <li class="page-item"><a class="page-link" href="#">3</a></li>
		                <li class="page-item"><a class="page-link" href="#">Next</a></li>
		            </ul>
		        </nav>
		    </div> -->

        </div>
    </div>
</div>
<?php


// Generate pagination links
echo '<div class="row"><nav aria-label="Page navigation example"><ul class="pagination justify-content-center">';
if ($current_page > 1) {
  echo '<li class="page-item"><a class="page-link" href="event-listing.php?page='.($current_page - 1).'">Previous</a></li>';
}

for ($i = 1; $i <= $totalPages; $i++) {
    echo '<li class="page-item '.($current_page == $i ? 'active' : '').'"><a class="page-link" href="event-listing.php?page='.$i.'">'.$i.'</a></li>';
}



if ($current_page < $totalPages) {
  echo '<li class="page-item"><a class="page-link" href="event-listing.php?page='.($current_page + 1).'">Next</a></li>';
}
echo '</ul></nav></div>';


?>


<?php include('footer.php'); ?>


<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/prefixfree/1.0.7/prefixfree.min.js"></script> -->
<!-- <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script> -->
<!-- calender -->
<!-- <script src='https://code.jquery.com/ui/1.10.3/jquery-ui.js'></script> -->
<script type="text/javascript">
 // $(function() {
   // $( "#datepicker" ).datepicker({ firstDay: 1});
 // });
</script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
 
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Event listener for category checkbox change
    document.querySelectorAll('.category-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            // Call function to fetch products when a category checkbox is changed
            fetchProducts();
        });
    });

    // Event listener for featured category checkbox change
    document.querySelectorAll('.featured-category-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            // Call function to fetch products when a featured category checkbox is changed
            fetchFeaturedProducts();
        });
    });
});

function fetchProducts() {
    var selectedCategories = [];
    // Get the IDs of selected categories
    document.querySelectorAll('.category-checkbox:checked').forEach(function(checkbox) {
        selectedCategories.push(checkbox.getAttribute('data-catid'));
    });
    // Make AJAX request to fetch products based on selected categories
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                // Update the product list with fetched products
                document.getElementById('product-list').innerHTML = xhr.responseText;
            } else {
                console.error('Error fetching products:', xhr.status);
            }
        }
    };

            const url = 'manage_event.php';

const params = 'offset=<?=$offset?>&current_page=<?=$current_page?>&eventsPerPage=<?=$eventsPerPage?>'; // Adjust variable names and values accordingly
$f_category='&categories=' + selectedCategories.join(',');

xhr.open('GET', url + '?' + params + $f_category, true);

    // xhr.open('GET', 'manage_event.php?categories=' + selectedCategories.join(','), true);
    xhr.send();
}

function fetchFeaturedProducts() {
    var selectedCategories = [];
    // Get the IDs of selected featured categories
    document.querySelectorAll('.featured-category-checkbox:checked').forEach(function(checkbox) {
        selectedCategories.push(checkbox.getAttribute('data-catid'));
    });
    // Make AJAX request to fetch products based on selected featured categories
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                // Update the product list with fetched products
                document.getElementById('product-list').innerHTML = xhr.responseText;
            } else {
                console.error('Error fetching products:', xhr.status);
            }
        }
    };
            const url = 'featured-category-checkbox.php';

const params = 'offset=<?=$offset?>&current_page=<?=$current_page?>&eventsPerPage=<?=$eventsPerPage?>'; // Adjust variable names and values accordingly
$f_category='&featured-categories=' + selectedCategories.join(',');

xhr.open('GET', url + '?' + params + $f_category, true);


    // xhr.open('GET', 'featured-category-checkbox.php?featured-categories=' + selectedCategories.join(','), true);
    xhr.send();
}


////////////////////// FOR SHOW ALL EVENTS //////////////////////////////////
document.addEventListener('DOMContentLoaded', function() {
    const categoryCheckboxes = document.querySelectorAll('.category-checkbox');
    const featuredCheckboxes = document.querySelectorAll('.featured-category-checkbox');
    const productList = document.getElementById('product-list');

    function products() {
        const selectedCategories = Array.from(categoryCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.getAttribute('data-catid'));

        const selectedFeaturedCategories = Array.from(featuredCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.getAttribute('data-catid'));

        if (selectedCategories.length === 0 && selectedFeaturedCategories.length === 0) {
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
            const url = 'for_all_product.php';



const params = 'offset=<?=$offset?>&current_page=<?=$current_page?>&eventsPerPage=<?=$eventsPerPage?>'; // Adjust variable names and values accordingly


xhr.open('GET', url + '?' + params, true);
            xhr.send();
        } else {
            // Some checkboxes are checked, perform filtering
            productList.innerHTML = '<p>Perform AJAX request to fetch filtered products</p>';
        }
    }

    // Attach event listeners to checkboxes
    categoryCheckboxes.forEach(checkbox => checkbox.addEventListener('change', products));
    featuredCheckboxes.forEach(checkbox => checkbox.addEventListener('change', products));

    // Initially, load all products
    products();
});

</script>

<!-- for search -->
<script type="text/javascript">
    $(document).ready(function() {
    $('#searchInput').on('input', function() {
        // Get the value of the search input
        var searchQuery = $(this).val();

        // Send an AJAX request to the server
        $.ajax({
            url: 'for_all_product.php',
            method: 'GET',
            data: { search_query: searchQuery },
            success: function(response) {
                // Update the search results container with the response
                $('#product-list').html(response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });
});

</script>