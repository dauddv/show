<?php
require('function.php');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize variables
$current_page = isset($_GET['current_page']) ? $_GET['current_page'] : 1;
$offset = isset($_GET['offset']) ? $_GET['offset'] : 0;
$eventsPerPage = isset($_GET['eventsPerPage']) ? $_GET['eventsPerPage'] : 10;

// Fetch products based on selected categories
if (isset($_GET['categories'])) {
    // Retrieve the categories from the request
    $selectedCategories = isset($_GET['categories']) ? explode(',', $_GET['categories']) : [];
    $selectedFeaturedCategories = isset($_GET['featuredCategories']) ? explode(',', $_GET['featuredCategories']) : [];

    // Construct the SQL query
    $whereClause = '';
    if (!empty($selectedCategories)) {
        $whereClause = 'WHERE cat_id IN (' . implode(',', $selectedCategories) . ')';
    }

    // Append conditions for featured categories if needed

    $query = "SELECT * FROM events_tbl $whereClause LIMIT $offset, $eventsPerPage";

    // Execute the query and fetch products
    $products = mysqli_query($conn, $query);
    
    // Check if there are products to display
    if (mysqli_num_rows($products) > 0) {
        // Loop through $products and echo HTML for each product
        while ($row23 = mysqli_fetch_assoc($products)) {
            echo '
                <div class="bg-white my-3 p-4">
                <div class="row ai-center product">
                    <div class="col-md-3">
                        <img src="'.$base_url.'admin/assets/img/events/'.$row23['image'].'" class="w-100 br-20">
                    </div>
                    <div class="col-md-9">
                        <h3 class="fw-bold"><a class="text-dark" href="'.$row23['slug'].'-event.php">'.$row23['title'].'</a></h3>
                        <p class="text-justify">';
                        $your_text = $row23['content'];
                        echo substr_replace($your_text, "...", 120);
                        echo '</p>
                        <div class="flex-event">
                            <div class="event-dtl">
                                <ul class="no-bullet list-inline ps-0 mb-0">
                                    <li><i class="ri-calendar-2-line"></i>'.date('d-M-Y', strtotime($row23['added_on'])).'</li>
                                    <li><i class="ri-coupon-3-line"></i>'.($row23['availability'] == 1 ? "Available" : "Not Available").'</li>
                                </ul>
                            </div>
                            <div class="share-event">
                                <ul class="no-bullet list-inline ps-0 mb-0">
                                    <li><a href="'.$row23['facebook'].'"><i class="ri-facebook-line"></i></a></li>
                                    <li><a href="'.$row23['twitter'].'"><i class="ri-twitter-line"></i></a></li>
                                    <li><a href="'.$row23['instagram'].'"><i class="ri-instagram-line"></i></a></li>
                                    <li><a href="'.$row23['youtube'].'"><i class="ri-youtube-line"></i></a></li>
                                    <li><a href="'.$row23['linkedin'].'"><i class="ri-linkedin-line"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <a href="'.$row23['slug'].'listing-detail.php" class="btn-red float-end mt-3">View Event</a>
                    </div>
                </div>
                <hr></div>';
        }
    } else {
        echo "No events found.";
    }
} else {
    echo "No categories selected";
}
?>
