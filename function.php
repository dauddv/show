<?php
include("config.php"); ?>

<?php
$query_website=mysqli_query($conn,"SELECT * FROM `system_settings` WHERE `id`=1");
$rows_website=mysqli_fetch_array($query_website);
global $rows_website;
$base_url=$rows_website['website_url'];
$admin_url=$rows_website['website_url']."admin/";
$favicon=$rows_website['favicon'];

function title(){
	global $conn;
$query_website=mysqli_query($conn,"SELECT * FROM `system_settings` WHERE `id`=1");
$rows_website=mysqli_fetch_array($query_website);

	echo $rows_website['website_name'];
}
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$domain = $_SERVER['HTTP_HOST'];
$actual_link = $protocol . $domain . $_SERVER['REQUEST_URI'];

if(isset($_POST['currency_btn'])){
	//die('dfghfdgdf');
$currency_type=$_POST['currency_id'];
   setcookie('currency_id',$_SESSION['currency_id'],60);
   unset($_SESSION['currency_type']); 
   $_SESSION['currency_id']=$currency_type;
   setcookie('currency_id',$currency_type,time()+ 60*60*24*365);  
  /* die('dhbjbd');*/
    echo "<script>window.location='".$actual_link."';</script>";
}
 function create_url($value){    
	if($value!=""){
	$value= strtolower(trim($value));
	$string = str_replace('   ', '-', $value); 
	$string = str_replace('  ', '-', $string); 
	$string = str_replace(' ', '-', $string); 
	return preg_replace('/[^A-Za-z0-9\-]/', '', $string); 
	}
	return false;

	} 
	

?>