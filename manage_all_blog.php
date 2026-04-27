<?php
require('function.php');
error_reporting(0);
    if(isset($_GET['search_query'])) {
        
    $searchQuery = mysqli_real_escape_string($conn, $_GET['search_query']);
    
    $query = "SELECT * FROM blog_tbl WHERE heading1 LIKE '%$searchQuery%'";
    }else{
    $current_page=$_GET['current_page'];
    $offset=$_GET['offset'];
    $eventsPerPage=$_GET['eventsPerPage'];
    
    $query = "SELECT * FROM blog_tbl WHERE status=1 LIMIT $offset, $eventsPerPage";
    }
    $products = mysqli_query($conn, $query);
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
  

?>
