<?php
include "../classes/Product.php";

// Create an object
$product = new Product();

// Call the method
$product->store($_POST);

// $_POST holds all the data from the form in views/register.php
?>