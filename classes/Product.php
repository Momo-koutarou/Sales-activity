<?php
require_once "Database.php";

class Product extends Database
{
    public function store($request)
    {
        //$request holds all the data form the form. This will catch the value of $_POST from actions/regsister.php

        $name = $request['name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "INSERT INTO `Products`(`product_name`, `price`, `quantity`) VALUES ('$name','$price','$quantity')";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit; //same as die
        } else {
            die('Error creating the product: ' . $this->conn->error);
        }
    }

    public function getAllProducts()
    {
        $sql = "SELECT * FROM Products";

        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die("Error retrieving the product: " . $this->conn->error);
        }
    }

    //Get specific product from the products table
    public function getProduct($id)
    {
        $sql = "SELECT product_name, price, quantity FROM Products WHERE id = $id";

        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die("Error retrieving the product: " . $this->conn->error);
        }
    }

    public function updateProduct($request, $id)
    {
        //$request holds all the data form the form. This will catch the value of $_POST from actions/regsister.php

        $name = $request['name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "UPDATE `Products` SET `product_name`='$name',`price`='$price',`quantity`='$quantity' WHERE `id`='$id'";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit; //same as die
        } else {
            die('Error updating the product: ' . $this->conn->error);
        }
    }

    public function delete($id)
    {
        $sql = "DELETE FROM Products WHERE id = $id";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit; //same as die
        } else {
            die("Error deleting the product: " . $this->conn->error);
        }
    }

}
