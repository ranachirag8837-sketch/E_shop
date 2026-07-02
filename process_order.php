<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $conn->real_escape_string(trim($_POST['name']));
$email = $conn->real_escape_string(trim($_POST['email']));
$phone = $conn->real_escape_string(trim($_POST['phone']));
$address = $conn->real_escape_string(trim($_POST['address']));

if (!$name || !$email || !$address) {
    die("Please fill in all required fields.");
}

// Fetch cart items again
$sql = "SELECT c.product_id, p.price, c.quantity
          FROM cart c
          JOIN products p ON c.product_id = p.id
         WHERE c.user_id = $user_id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Your cart is empty. Cannot proceed.");
}

$total_price = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total_price += $subtotal;
    $items[] = $row;
}

// Insert into orders
$stmt = $conn->prepare("INSERT INTO orders (user_id, name, email, phone, address, total_price) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssd", $user_id, $name, $email, $phone, $address, $total_price);

if ($stmt->execute()) {
    $order_id = $conn->insert_id;
    foreach ($items as $item) {
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt2->execute();
    }
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
    echo "Thank you for your order! Your order ID is #$order_id.";
} else {
    echo "Error processing your order: " . $conn->error;
}
