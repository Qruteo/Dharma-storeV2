<?php
include '../includes/connection.php';

// Ambil data dari fetch (JSON body)
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id']) || !isset($data['status'])) {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit;
}

$orderId = intval($data['id']);
$status = $conn->real_escape_string($data['status']);

// Update status pesanan
$sql = "UPDATE orders SET status = '$status' WHERE id = $orderId";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Order status updated to $status"]);
} else {
    echo json_encode(["success" => false, "message" => "Error updating order: " . $conn->error]);
}

$conn->close();
?>
