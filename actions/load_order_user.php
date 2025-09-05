<?php
session_start(); 
include '../includes/connection.php';

// ambil user_id dari sesi login (hasil OAuth/login kamu)
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    http_response_code(401); // unauthorized
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$query = "SELECT * FROM orders WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];

while ($row = $result->fetch_assoc()) {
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