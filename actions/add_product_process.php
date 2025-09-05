<?php
include '../includes/init.php';
include '../includes/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];

    $query = "INSERT INTO products (name, price, stock, image) VALUES ('$name', '$price', '$stock', '$image')";

    mysqli_query($conn, $query);
    echo("data terkirim!");
    //header("Location: ?page=product_form");
}
?>