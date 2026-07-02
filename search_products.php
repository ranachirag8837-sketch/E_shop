<?php
session_start();
require_once 'db_connect.php';

$search = $_GET['search'] ?? '';
$search_sql = $search ? "WHERE name LIKE '%" . $conn->real_escape_string($search) . "%'" : "";

$sql = "SELECT id, name, price, image FROM products $search_sql LIMIT 50";
$result = $conn->query($sql);

$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($products);
exit;
