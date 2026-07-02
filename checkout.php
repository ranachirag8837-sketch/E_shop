<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';
$message = "";
$orderPlaced = false;
$orderId = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['address'])) {
    
    // Validate inputs (basic server-side)
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $message = "Phone number must be 10 digits.";
    } else {
        // Fetch cart items to get total and details
        $sql = "SELECT c.product_id, p.name, p.price, c.quantity
                FROM cart c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $message = "Your cart is empty. Please add products before checking out.";
        } else {
            $total = 0;
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $subtotal = $row['price'] * $row['quantity'];
                $total += $subtotal;
                $products[] = $row;
            }

            // Insert order into orders table (adjust columns to your DB)
            $insertOrder = $conn->prepare("INSERT INTO orders (user_id, name, email, phone, address, total_price, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $insertOrder->bind_param("issssd", $user_id, $name, $email, $phone, $address, $total);

            if ($insertOrder->execute()) {
                $orderId = $insertOrder->insert_id;

                // Insert order items into order_items table
                $insertItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                foreach ($products as $prod) {
                    $insertItem->bind_param("iiid", $orderId, $prod['product_id'], $prod['quantity'], $prod['price']);
                    $insertItem->execute();
                }

                // Clear user's cart
                $clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
                $clearCart->bind_param("i", $user_id);
                $clearCart->execute();

                $orderPlaced = true;
            } else {
                $message = "Failed to place the order. Please try again.";
            }
        }
    }
}

// Fetch cart items for display (only if order not placed)
if (!$orderPlaced) {
    $sql = "SELECT c.product_id, p.name, p.price, c.quantity
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $message = "Your cart is empty. Please add products before checking out.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Checkout - Electronic Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 min-h-screen text-gray-800 p-4">

<!-- Header -->
<header class="max-w-6xl mx-auto flex justify-between items-center mb-8">
  <h1 class="text-3xl font-bold text-indigo-700">Electronic Shop</h1>
  <nav class="space-x-4 text-indigo-600 font-semibold">
    <a href="index.php" class="hover:underline">Home</a>
    <a href="logout.php" class="hover:underline">Logout (<?= htmlspecialchars($username); ?>)</a>
  </nav>
</header>

<!-- Main -->
<main class="max-w-4xl mx-auto bg-white/30 border border-white/20 backdrop-blur-lg shadow-lg rounded-2xl p-8">

  <h2 class="text-3xl font-bold text-indigo-800 mb-6">Checkout</h2>

  <?php if ($message): ?>
    <div class="bg-yellow-100/60 text-yellow-900 border border-yellow-300 px-4 py-3 rounded mb-6 shadow">
      <?= htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <?php if ($orderPlaced): ?>
      <div class="flex flex-col items-center justify-center gap-4 mb-6">
    <div id="successMessage" class="text-center p-6 rounded-lg bg-green-100 text-green-800 font-semibold mb-6 text-xl shadow-lg">
      🎉 Order placed successfully! Your Order ID is <strong>#<?= htmlspecialchars($orderId) ?></strong> 🎆
    </div>
    <div class="flex flex-col md:flex-row items-center justify-between bg-white/70 px-6 py-4 rounded-lg shadow w-full gap-4 md:gap-8">
      <div class="text-indigo-800 font-medium text-lg flex items-center gap-2">
        🕒 Order Sent to your location within 2 days
      </div>
  </div> 
  <?php elseif ($result && $result->num_rows > 0): ?>
    <div class="overflow-x-auto mb-8 rounded-lg shadow">
      <table class="min-w-full text-sm text-left bg-white/40 backdrop-blur-md rounded-lg border border-white/30">
        <thead class="bg-indigo-700 text-white rounded">
          <tr>
            <th class="px-4 py-2">Product</th>
            <th class="px-4 py-2 text-right">Price</th>
            <th class="px-4 py-2 text-center">Qty</th>
            <th class="px-4 py-2 text-right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
        <?php 
          $total = 0;
          while ($row = $result->fetch_assoc()):
            $subtotal = $row['price'] * $row['quantity'];
            $total += $subtotal;
        ?>
          <tr class="border-b border-white/30 hover:bg-white/20 transition">
            <td class="px-4 py-2"><?= htmlspecialchars($row['name']); ?></td>
            <td class="px-4 py-2 text-right">₹<?= number_format($row['price'], 2); ?></td>
            <td class="px-4 py-2 text-center"><?= $row['quantity']; ?></td>
            <td class="px-4 py-2 text-right">₹<?= number_format($subtotal, 2); ?></td>
          </tr>
        <?php endwhile; ?>
          <tr class="font-bold bg-white/20 text-indigo-900">
            <td class="px-4 py-2" colspan="3">Total</td>
            <td class="px-4 py-2 text-right">₹<?= number_format($total, 2); ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Checkout Form -->
    <form id="checkoutForm" method="POST" action="" class="space-y-5">
      <div>
        <label for="name" class="block text-sm font-medium mb-1 text-indigo-800">Full Name *</label>
        <input type="text" name="name" id="name" required class="w-full px-4 py-2 rounded-lg bg-white/70 border border-white/40 focus:outline-none focus:ring-2 focus:ring-indigo-600" />
      </div>

      <div>
        <label for="email" class="block text-sm font-medium mb-1 text-indigo-800">Email Address *</label>
        <input type="email" name="email" id="email" required class="w-full px-4 py-2 rounded-lg bg-white/70 border border-white/40 focus:outline-none focus:ring-2 focus:ring-indigo-600" />
      </div>

      <div>
        <label for="phone" class="block text-sm font-medium mb-1 text-indigo-800">Phone Number *</label>
        <input type="tel" name="phone" id="phone" required class="w-full px-4 py-2 rounded-lg bg-white/70 border border-white/40 focus:outline-none focus:ring-2 focus:ring-indigo-600" />
      </div>

      <div>
        <label for="address" class="block text-sm font-medium mb-1 text-indigo-800">Shipping Address *</label>
        <textarea name="address" id="address" rows="4" required class="w-full px-4 py-2 rounded-lg bg-white/70 border border-white/40 focus:outline-none focus:ring-2 focus:ring-indigo-600"></textarea>
      </div>

      <!-- Buttons -->
      <div class="flex flex-wrap gap-4 pt-4">
        <button type="submit" id="placeOrderBtn" class="bg-indigo-700 hover:bg-indigo-800 text-white px-6 py-2 rounded-lg shadow transition font-semibold">
          Place Order
        </button>

        <button type="button" onclick="generatePDF()" class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-lg shadow transition font-semibold">
          🖨️ Print Invoice
        </button>
      </div>
    </form>
  <?php endif; ?>
</main>

<script>
const placeOrderBtn = document.getElementById("placeOrderBtn");
const form = document.getElementById("checkoutForm");

placeOrderBtn.addEventListener("click", (e) => {
  if (!form.checkValidity()) {
    form.reportValidity();
    e.preventDefault();
    return;
  }

  const email = form.email.value.trim();
  const phone = form.phone.value.trim();
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!emailPattern.test(email)) {
    alert("Please enter a valid email address.");
    e.preventDefault();
    return;
  }

  if (phone.length < 10 || !/^\d+$/.test(phone)) {
    alert("Please enter a valid 10-digit phone number.");
    e.preventDefault();
    return;
  }
});

// Generate PDF
function generatePDF() {
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const formData = new FormData(form);
  const pdfWindow = window.open('', '_blank');
  let formHtml = `<form id="pdfForm" method="POST" action="generate_pdf.php">`;

  for (const [key, value] of formData.entries()) {
    formHtml += `<input type="hidden" name="${key}" value="${value.replace(/"/g, '&quot;')}">`;
  }

  formHtml += `</form><script>document.getElementById('pdfForm').submit();<\/script>`;
  pdfWindow.document.write(formHtml);
}
</script>

<?php if ($orderPlaced): ?>
<script>
  confetti({
    particleCount: 150,
    spread: 80,
    origin: { y: 0.6 }
  });
</script>
<?php endif; ?>

</body>
</html>
