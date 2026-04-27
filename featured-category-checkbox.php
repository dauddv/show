<?php
require('function.php');

// Initialize variables
$current_page = $_GET['current_page'];
$offset = $_GET['offset'];
$eventsPerPage = $_GET['eventsPerPage'];

// Fetch products based on featured categories
if (isset($_GET['featured-categories'])) {
    $selectedFeaturedCategories = explode(',', $_GET['featured-categories']);
    
    // Construct the SQL query for featured categories
    $featuredQuery = "SELECT * FROM events_tbl WHERE featured_category_id IN (" . implode(',', $selectedFeaturedCategories) . ") LIMIT $offset, $eventsPerPage";
    
    // Execute the query for featured categories
    $featuredProducts = mysqli_query($conn, $featuredQuery);

    // Loop through and display featured products
    while ($row = mysqli_fetch_assoc($featuredProducts)) {
        echo '
            <div class="bg-white my-3 p-4">
                <div class="row ai-center product">
                    <div class="col-md-3">
                        <img src="'.$base_url.'admin/assets/img/events/'.$row['image'].'" class="w-100 br-20">
                    </div>
                    <div class="col-md-9">
                        <h3 class="fw-bold"><a class="text-dark" href="'.$row['slug'].'-event.php">'.$row['title'].'</a></h3>
                        <p class="text-justify">';
                        $your_text = $row['content'];
                        echo substr_replace($your_text, "...", 120);
                        echo '</p>
                        <div class="flex-event">
                            <div class="event-dtl">
                                <ul class="no-bullet list-inline ps-0 mb-0">
                                    <li><i class="ri-calendar-2-line"></i>'.date('d-M-Y', strtotime($row['added_on'])).'</li>
                                    <li><i class="ri-coupon-3-line"></i>'.($row['availability'] == 1 ? "Available" : "Not Available").'</li>
                                </ul>
                            </div>
                            <div class="share-event">
                                <ul class="no-bullet list-inline ps-0 mb-0">
                                    <li><a href="'.$row['facebook'].'"><i class="ri-facebook-line"></i></a></li>
                                    <li><a href="'.$row['twitter'].'"><i class="ri-twitter-line"></i></a></li>
                                    <li><a href="'.$row['instagram'].'"><i class="ri-instagram-line"></i></a></li>
                                    <li><a href="'.$row['youtube'].'"><i class="ri-youtube-line"></i></a></li>
                                    <li><a href="'.$row['linkedin'].'"><i class="ri-linkedin-line"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <a href="'.$row['slug'].'listing-detail.php" class="btn-red float-end mt-3">View Event</a>
                    </div>
                </div>
                <hr></div>';
    }
}

// Fetch products based on regular categories
if (isset($_GET['categories'])) {
    $selectedCategories = explode(',', $_GET['categories']);

    // Construct the SQL query for regular categories
    $regularQuery = "SELECT * FROM events_tbl WHERE cat_id IN (" . implode(',', $selectedCategories) . ") LIMIT $offset, $eventsPerPage";
    
    // Execute the query for regular categories
    $regularProducts = mysqli_query($conn, $regularQuery);

    // Loop through and display regular products
    while ($row = mysqli_fetch_assoc($regularProducts)) {
        // Display HTML for regular products
        // Note: Adjust HTML output as per your requirements
        echo '<div class="regular-product">';
        echo '<h2>' . $row['title'] . '</h2>';
        // Display other product details
        echo '</div>';
    }
}
?>
