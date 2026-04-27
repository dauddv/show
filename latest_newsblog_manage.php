<?php
require('function.php');

 $pid = $_POST['pid'];
 $type = $_POST['type'];

// Check if the request is an AJAX request
if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    // This is an AJAX request
    if($query = mysqli_query($conn,"SELECT * FROM `blog_tbl` WHERE `latest_news`='$pid'")) {
        if(mysqli_num_rows($query) > 0) {
            // If blog posts exist with the provided 'pid', return 'Already Added'
            while($rows=mysqli_fetch_assoc($query)){
           

            echo'   <div class="flex-news">
                                <div>
                                    <img src="'.$base_url.'admin/assets/img/blog/'.$rows["image1"].'">
                                </div>
                                <div>
                                    <p>'. 
 
date('d-M-Y',strtotime($rows["posted_date"])).'</p>
                                    <h6><a href="'.$rows["slug"].'-bg.php">'.$rows['heading1'].'</a></h6>
                                </div>
                            </div>';
            }
         
        } else {
          echo'not working';
        }
    } else {
        // If there's an error with the query, you can return an error message
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // If it's not an AJAX request, handle accordingly (e.g., redirect or display an error message)
    echo "This endpoint is for AJAX requests only.";
}
?>
