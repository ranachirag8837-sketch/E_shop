<?php
session_start();
require_once 'db_connect.php';

// Fetch first 5 product images for hero carousel (if needed later)
$slider = $conn->query("SELECT image, name FROM products LIMIT 5");

// Fetch featured products (limit 8)
$products = $conn->query("SELECT id, name, price, image FROM products LIMIT 8");

// Get current user ID
$user_id = $_SESSION['user_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Electronic Shop - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Bootstrap CSS (for optional components) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Navbar -->
<nav class="bg-white shadow">
  <div class="container mx-auto px-4 py-4 flex justify-between items-center">
    <a href="index.php" class="text-2xl font-bold text-blue-600">Electronic_shop</a>
    <div class="space-x-4">
      <a href="products.php" class="text-gray-700 hover:text-blue-600">Products</a>
      <a href="cart.php" class="text-gray-700 hover:text-blue-600">Cart</a>
      <a href="contact_us.php" class="text-gray-700 hover:text-blue-600">Contact</a>
      <?php if ($user_id): ?>
        <a href="logout.php" class="text-gray-700 hover:text-blue-800">Logout</a>
      <?php else: ?>
        <a href="login.php" class="text-gray-700 hover:text-blue-600">Login</a>
        <a href="register.php" class="text-gray-700 hover:text-blue-600">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="bg-blue-100 py-20 text-center">
  <h1 class="text-5xl font-bold mb-4 text-blue-800">Welcome to Electronic_shop</h1>
  <p class="text-lg mb-6 text-gray-700">Your one-stop destination for the best electronics</p>
  <a href="products.php" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition shadow-lg">Shop Now</a>
</section>

<!-- Featured Products -->
<section class="py-12">
  <div class="container mx-auto px-4">
    <h2 class="text-3xl font-semibold mb-8 text-center">Featured Products</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php while ($row = $products->fetch_assoc()): ?>
        <div class="bg-white shadow rounded-lg overflow-hidden flex flex-col min-h-[320px]">
          <div class="flex justify-center items-center bg-gray-50 p-4" style="height: 200px;">
            <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"
                 class="max-h-full max-w-full object-contain"
                 onerror="this.src='https://via.placeholder.com/200x200?text=No+Image';" />
          </div>
          <div class="p-4 flex flex-col justify-between flex-grow">
            <div>
              <h3 class="text-lg font-semibold"><?= htmlspecialchars($row['name']) ?></h3>
              <p class="text-blue-600 font-bold mt-2 mb-4">Rs.<?= number_format($row['price'], 2) ?></p>
            </div>
            <a href="products.php" class="mt-auto inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-md">View Product</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>

    <div class="text-center mt-10">
      <a href="products.php" class="text-blue-600 hover:underline">Browse All Products →</a>
    </div>
  </div>
</section>

<!-- Newsletter -->
<section class="bg-white py-16 mt-8">
  <div class="container mx-auto px-4 text-center">
    <h2 class="text-2xl font-semibold mb-4">Stay Updated</h2>
    <p class="mb-6 text-gray-600">Subscribe to our newsletter for the latest offers and updates</p>
    <form class="max-w-md mx-auto flex gap-2" onsubmit="event.preventDefault(); alert('Subscribed!');">
      <input type="email" placeholder="Enter your email" class="w-full px-4 py-2 border border-gray-300 rounded" required />
      <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Subscribe</button>
    </form>
  </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 mt-16">
  <div class="container mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
    <!-- About -->
    <div>
      <h4 class="text-lg font-semibold mb-4 text-white">About Electronic_shop</h4>
      <p class="text-sm leading-6">
        Electronic_shop offers the latest gadgets, accessories, and tech essentials. 
        Quality and customer satisfaction are at the heart of everything we do.
      </p>
    </div>

    <!-- Quick Links -->
    <div>
      <h4 class="text-lg font-semibold mb-4 text-white">Quick Links</h4>
      <ul class="space-y-2 text-sm">
        <li><a href="products.php" class="hover:underline">Products</a></li>
        <li><a href="cart.php" class="hover:underline">Cart</a></li>
        <li><a href="login.php" class="hover:underline">Login</a></li>
        <li><a href="register.php" class="hover:underline">Register</a></li>
        <li><a href="contact_us.php" class="hover:underline">Contact Us</a></li>
      </ul>
    </div>

    <!-- Contact -->
    <div>
      <h4 class="text-lg font-semibold mb-4 text-white">Contact Us</h4>
      <ul class="text-sm space-y-2">
        <li><i class="bi bi-geo-alt-fill"></i> Main Road, Tech City</li>
        <li><i class="bi bi-telephone-fill"></i> +1 234 567 890</li>
        <li><i class="bi bi-envelope-fill"></i> chirag@gmail.com</li>
      </ul>
    </div>

    <!-- Social -->
    <div>
      <h4 class="text-lg font-semibold mb-4 text-white">Follow Us</h4>
      <div class="flex space-x-4 text-lg">
        <a href="https://www.facebook.com/" class="hover:text-white" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/" class="hover:text-white" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
        <a href="https://x.com/?lang=en" class="hover:text-white" target="_blank" rel="noopener"><i class="bi bi-twitter"></i></a>
        <a href="#" class="hover:text-white"><i class="bi bi-youtube"></i></a>
      </div>
    </div>
  </div>

  <div class="border-t border-gray-700 mt-8 text-center py-4 text-sm">
    &copy; <?= date("Y") ?> Electronic_shop. All rights reserved.
  </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
