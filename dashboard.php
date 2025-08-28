<?php

$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "database_dashboard"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn) {

    echo"Connection True" ;

} 

if ($_SERVER["REQUEST_METHOD"] == "POST")  {

    $product_name = $_POST["product_name"];
    $category = $_POST["category"];
    $date = $_POST["date"];
    $quantity = $_POST["quantity"];

     $sql = "INSERT INTO product_inventory (product_name, category, quantity) 
             VALUES ('$product_name', '$category', '$quantity')";

    if($conn->query($sql) === TRUE) {

        echo"Data Transferred Successfully" ;
        print_r($_POST);

    } else {

        echo"Data Transferred Unsuccessfully" ;

    }

    } else {

    echo"No data found!!!";

    }



$conn->close();

?>