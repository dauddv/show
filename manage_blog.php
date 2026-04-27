<?php
require('function.php');
error_reporting(1);
// Fetch products based on selected categories

if (isset($_GET['cat_blog'])) {
    $selectedCategories = explode(',', $_GET['cat_blog']);


// Initialize variables
$current_page = isset($_GET['current_page']) ? $_GET['current_page'] : 1;
$offset = isset($_GET['offset']) ? $_GET['offset'] : 0;
$eventsPerPage = isset($_GET['eventsPerPage']) ? $_GET['eventsPerPage'] : 10;

    // Construct the SQL query
    $whereClause = '';
    if (!empty($selectedCategories)) {
    $whereClause = 'WHERE cat_id IN (' . implode(',', $selectedCategories) . ')';
    }
    //print_r($selectedCategories);
    $query = "SELECT * FROM blog_tbl $whereClause LIMIT $offset, $eventsPerPage";

    // Query products from the database based on selected categories
   // $query = "SELECT * FROM blog_tbl WHERE cat_id IN (" . implode(',', $selectedCategories) . ")";
 }
    // Execute the query and fetch products
    $products = mysqli_query($conn, $query);
    if(mysqli_num_rows($products)){
        
 
    // Loop through $products and echo HTML for each product
    while ($row27 = mysqli_fetch_assoc($products)) {
           
 echo'<div class="blog-box">
                    <div class="blog-img">
                        <img src="'.$base_url.'admin/assets/img/blog/'.$row27["image1"].'" class="img-fluid">
                    </div>
                    <div class="blog-cont">
                        <div class="row">
                          
                            <div class="col-md-12">';
                                echo '<h4>'.$row27["heading1"].'</h4>
                                <ul class="no-bullet ps-0">
                                    <li>By <span class="text-red">'.$row27["author"].'</span></li>
                                    <li>in <span class="text-red">'.$row27["location"].'</span></li>
 <li>Posted by :<span class="text-red">'. 
 
date('d-M-Y',strtotime($row27["posted_date"])).'</span></li>

                                  
                                </ul>
                                <div>'.substr_replace($row27["about2"],' ...',340).'</div>

                                <a href="'.$base_url.'blg_dlt/'.$row27["slug"].'" class="text-red">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>';

            }
            
    }
    
    else{
        
        echo '<div class="blog-box"><h1>No Blog Found</h1></div>';
    }
  
// } else {
//     echo "No categories selected";
// }
?>
