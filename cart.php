<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $new_qty = $row['quantity'] + $quantity;
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_qty, $row['id']);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $product_id, $quantity);
        $insert->execute();
    }
}

// Fetch Cart Items
$stmt = $conn->prepare("SELECT 
    c.id AS cart_id,
    p.name AS product_name,
    p.price AS product_price,
    p.image AS product_image,
    c.quantity
 FROM cart c
 JOIN products p ON c.product_id = p.id
 WHERE c.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total_price = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 900px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; }
        .product-img { width: 80px; height: 80px; object-fit: cover; }
        .total-price { font-weight: bold; font-size: 1.2em; }
        button { padding: 6px 12px; background: #4a55a2; color: white; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background: #373f88; }
        input[type="number"] { width: 60px; }
        form { display: inline; }
    </style>
</head>
<body>
<body class="bg-gray-100">
  <div class="container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold mb-6 text-center text-blue-700">Your Shopping Cart</h2>

    <?php if ($result->num_rows > 0): ?>
      <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-left">
          <thead class="bg-blue-100 text-blue-800">
            <tr>
              <th class="px-6 py-3">Product</th>
              <th class="px-6 py-3">Price</th>
              <th class="px-6 py-3">Quantity</th>
              <th class="px-6 py-3">Subtotal</th>
              <th class="px-6 py-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()):
              $subtotal = $row['product_price'] * $row['quantity'];
              $total_price += $subtotal;
            ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="px-6 py-4 flex items-center space-x-4">
                <img src="<?= htmlspecialchars($row['product_image']) ?>" class="w-16 h-16 object-cover rounded" onerror="this.src='https://via.placeholder.com/80x80?text=No+Image';">
                <span><?= htmlspecialchars($row['product_name']) ?></span>
              </td>
              <td class="px-6 py-4">Rs.<?= number_format($row['product_price'], 2) ?></td>
              <td class="px-6 py-4">
                <form method="post" action="update_cart.php" class="flex items-center space-x-2">
                  <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
                  <input type="number" name="quantity" value="<?= $row['quantity'] ?>" min="1" class="w-16 border rounded px-2 py-1">
                  <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Update</button>
                </form>
              </td>
              <td class="px-6 py-4">Rs.<?= number_format($subtotal, 2) ?></td>
              <td class="px-6 py-4">
                <form method="post" action="remove_cart.php">
                  <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
                  <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Remove</button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <div class="mt-6 text-right">
        <div class="text-xl font-bold text-gray-800">Total: Rs.<?= number_format($total_price, 2) ?></div>
        <a href="checkout.php" class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded shadow">Proceed to Checkout</a>
      </div>

    <?php else: ?>
      <p class="text-center text-gray-600">Your cart is empty.</p>
    <?php endif; ?>

    <div class="text-center mt-10">
      <a href="products.php" class="text-blue-600 hover:underline">← Continue Shopping</a>
    </div>
  </div>
</body>

</div>
</body>
</html>
