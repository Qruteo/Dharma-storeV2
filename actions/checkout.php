<?php
include '../includes/init.php';
include '../includes/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $products = $_POST['product_name'];
    $price = $_POST['product_price'];
    $qty = $_POST['product_qty'];
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $metode = $_POST['metode'];
    $take_address = $_POST['take_address'];
    $send_address = $_POST['send_address'];
    $payment = $_POST['payment'];
    $message = $_POST['message'];
    $total = $_POST['total'];

    $products_string = implode(", ", $products);
    $price_string = implode(", ", $price);
    $qty_string = implode(", ", $qty);

    $query = "INSERT INTO orders (user_id, products, product_price, product_qty, name, contact, metode, take_address, send_address, payment, message, total_price) VALUES ('$user_id', '$products_string', '$price_string', '$qty_string', '$name', '$contact', '$metode', '$take_address', '$send_address', '$payment', '$message', '$total')";

    mysqli_query($conn, $query);
    echo("data terkirim!");
    //header("Location: ?page=product_form");
} else {
    echo("masih belum bisa!");
}
?>