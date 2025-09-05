<?php
include '../includes/connection.php';

$query = "SELECT * FROM orders";
$result = mysqli_query($conn, $query);

$rows = [];

while ($row = mysqli_fetch_assoc($result)) {
    // reset items setiap order baru
    $items = [];

    $products = isset($row['products']) && $row['products'] !== ''
        ? explode(',', $row['products'])
        : [];

    $prices = isset($row['product_price']) && $row['product_price'] !== ''
        ? explode(',', $row['product_price']) 
        : [];

    $qtys = isset($row['product_qty']) && $row['product_qty'] !== ''
        ? explode(',', $row['product_qty']) 
        : [];

    for ($i = 0; $i < count($products); $i++) {
        $items[] = [
            'products' => trim($products[$i]),
            'price' => isset($prices[$i]) ? (int) $prices[$i] : 0,
            'qty' => isset($qtys[$i]) ? (int) $qtys[$i] : 0
        ];
    }

    $rows[] = [
        'id' => $row['id'],
        'user_id' => $row['user_id'],
        'items' => $items,
        'name' => $row['name'],
        'contact' => $row['contact'],
        'metode' => $row['metode'],
        'address' => isset($row['take_address']) ? $row['take_address'] : $row['send_address'],
        'payment' => $row['payment'],
        'message' => $row['message'],
        'total_price' => (int) $row['total_price'],
        'status' => $row['status'],
        'created_at' => $row['created_at']
    ];
}

header('Content-Type: application/json');
echo json_encode($rows);
?>