<?php
require('function.php');


    
if(isset($_GET['search_query'])) {
    // Sanitize the search query
      $searchQuery = mysqli_real_escape_string($conn, $_GET['search_query']);

    // Construct the SQL query to fetch products based on the search query
    $query = "SELECT * FROM events_tbl WHERE title LIKE '%$searchQuery%'";

}else{

$current_page=$_GET['current_page'];
 $offset=$_GET['offset'];
$eventsPerPage=$_GET['eventsPerPage'];


$query = "SELECT * FROM events_tbl WHERE status=1 LIMIT $offset, $eventsPerPage";
}
// Execute the query and fetch events
$events = mysqli_query($conn, $query);

// Loop through $events and echo HTML for each event
while ($row = mysqli_fetch_assoc($events)) {
    echo '
    <div class="bg-white my-3 p-4" id="count-box">
        <div class="row ai-center">
            <div class="col-md-3">
                <img src="'.$base_url.'admin/assets/img/events/'.$row['image'].'" class="w-100 br-20">
            </div>
            <div class="col-md-9">
                <h3 class="fw-bold"><a class="text-dark" href="'.$row['slug'].'-event.php">'.$row['title'].'</a></h3>
                <p class="text-justify">';
                $content = $row['content'];
                echo substr($content, 0, 120) . '...';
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
    </div>
    <hr>';
}
?>
