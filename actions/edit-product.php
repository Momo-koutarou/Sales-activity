<?php
include "../classes/Product.php";

// Create an object
$product_obj = new Product;

// Call the method
$product_obj->updateProduct($_POST,$_GET['id']);

// $_POST holds all the data from the form in views/edit-user.php
//$_FILE holds an array items uploaded to the current script via the POST method.
    

?>