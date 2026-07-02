<?php 
session_start();
require_once 'db_connect.php';

$user_id = $_SESSION['user_id'] ?? null;

// Fetch all products initially (limit to 50 to avoid too much data)
$sql = "SELECT id, name, price, image FROM products LIMIT 50";
$result = $conn->query($sql);

$all_products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $all_products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Products - Electronic Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 min-h-screen text-gray-800">

<!-- Navbar -->
<nav class="bg-white/30 backdrop-blur-md border-b border-white/20 shadow-md">
  <div class="container mx-auto px-4 py-4 flex items-center justify-between flex-wrap">
    <!-- Logo -->
    <div class="w-full sm:w-auto flex justify-start mb-2 sm:mb-0">
      <a href="index.php" class="text-2xl font-bold text-blue-700">Electronic_shop</a>
    </div>

    <!-- Live Search Bar -->
    <div class="w-full sm:flex-1 sm:mx-8 mb-2 sm:mb-0">
      <input 
        type="text" 
        id="searchInput"
        placeholder="Search products..." 
        class="w-full sm:w-[400px] px-4 py-2 bg-white/70 backdrop-blur-sm border border-white/30 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 shadow"
        autocomplete="off"
      />
    </div>

    <!-- Nav Links -->
    <div class="w-full sm:w-auto flex justify-end items-center space-x-4 text-gray-700 font-medium">
      <a href="products.php" class="hover:text-blue-600">Products</a>
      <a href="cart.php" class="hover:text-blue-600">Cart</a>
      <?php if ($user_id): ?>
        <span class="text-gray-800">Welcome, User #<?= htmlspecialchars($user_id) ?></span>
        <a href="logout.php" class="hover:text-blue-600">Logout</a>
      <?php else: ?>
        <a href="login.php" class="hover:text-blue-600">Login</a>
        <a href="register.php" class="hover:text-blue-600">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Product Section -->
<section id="products" class="py-12">
  <div class="container mx-auto px-4">
    <h2 class="text-3xl font-bold text-center text-indigo-800 mb-8">Featured Products</h2>

    <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
      <?php if (count($all_products) === 0): ?>
        <p class="text-center col-span-4 text-gray-500 text-lg">No products available.</p>
      <?php else: ?>
        <?php foreach($all_products as $prod): ?>
          <div class="bg-white/30 backdrop-blur-md border border-white/20 shadow-lg rounded-xl overflow-hidden flex flex-col min-h-[430px] transition hover:scale-105">
            <img src="<?= htmlspecialchars($prod['image'] ?: 'https://via.placeholder.com/300x200?text=No+Image') ?>" 
                 alt="<?= htmlspecialchars($prod['name']) ?>" 
                 class="w-full h-44 object-contain p-3 bg-white/40 rounded-t-xl"
                 onerror="this.src='https://via.placeholder.com/300x200?text=No+Image';"
            >
            <div class="p-4 flex flex-col justify-between flex-grow">
              <div>
                <h3 class="font-semibold text-lg text-indigo-800 mb-2"><?= htmlspecialchars($prod['name']) ?></h3>
                <p class="text-blue-700 font-bold text-xl mb-4">Rs.<?= number_format((float)$prod['price'], 2) ?></p>
              </div>
              <?php if ($user_id): ?>
                <form method="POST" action="cart.php" class="mt-auto">
                  <input type="hidden" name="product_id" value="<?= (int)$prod['id'] ?>">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-md shadow-md transition">
                    Add to Cart
                  </button>
                </form>
              <?php else: ?>
                <a href="login.php" class="w-full text-center bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 rounded-md shadow-md">
                  Login to Add
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="text-center mt-10">
      <a href="cart.php" class="text-blue-600 hover:underline">Go to Cart →</a>
    </div>
  </div>
</section>

<!-- Back to Shop -->
<div class="text-center mt-6">
  <a href="index.php" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md shadow-md transition">
    Back to Shop
  </a>
</div>

<!-- Footer -->
<footer class="bg-white/30 backdrop-blur-md border-t border-white/20 mt-16">
  <div class="container mx-auto px-4 py-6 text-center text-sm text-gray-600">
    &copy; <?= date("Y") ?> Electronic_shop. All rights reserved.
  </div>
</footer>

<script>
// Pass PHP user login state to JS
const isLoggedIn = <?= json_encode($user_id !== null) ?>;

const searchInput = document.getElementById('searchInput');
const productsGrid = document.getElementById('productsGrid');
let debounceTimeout = null;

searchInput.addEventListener('input', () => {
  clearTimeout(debounceTimeout);
  const query = searchInput.value.trim();

  debounceTimeout = setTimeout(() => {
    if (query.length === 0) {
      // Show all products again if search is empty
      location.reload();  // simple way: reload the page to show all products
      return;
    }

    fetch(`search_products.php?search=${encodeURIComponent(query)}`)
      .then(res => res.json())
      .then(data => {
        if (data.length === 0) {
          productsGrid.innerHTML = `<p class="text-center col-span-4 text-gray-500 text-lg">No products found for "${query}".</p>`;
          return;
        }

        let html = '';
        data.forEach(prod => {
          html += `
            <div class="bg-white/30 backdrop-blur-md border border-white/20 shadow-lg rounded-xl overflow-hidden flex flex-col min-h-[430px] transition hover:scale-105">
              <img src="${prod.image ? prod.image.replace(/"/g, '&quot;') : 'https://via.placeholder.com/300x200?text=No+Image'}" 
                   alt="${prod.name.replace(/"/g, '&quot;')}" 
                   class="w-full h-44 object-contain p-3 bg-white/40 rounded-t-xl"
                   onerror="this.src='https://via.placeholder.com/300x200?text=No+Image';"
              >
              <div class="p-4 flex flex-col justify-between flex-grow">
                <div>
                  <h3 class="font-semibold text-lg text-indigo-800 mb-2">${prod.name}</h3>
                  <p class="text-blue-700 font-bold text-xl mb-4">Rs.${parseFloat(prod.price).toFixed(2)}</p>
                </div>
                ${
                  isLoggedIn
                    ? `<form method="POST" action="cart.php" class="mt-auto">
                        <input type="hidden" name="product_id" value="${prod.id}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-md shadow-md transition">
                          Add to Cart
                        </button>
                      </form>`
                    : `<a href="login.php" class="w-full text-center bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 rounded-md shadow-md">
                        Login to Add
                      </a>`
                }
              </div>
            </div>
          `;
        });
        productsGrid.innerHTML = html;
      })
      .catch(() => {
        productsGrid.innerHTML = `<p class="text-center col-span-4 text-red-600 text-lg">Error loading products. Try again later.</p>`;
      });
  }, 300); // debounce 300ms
});
</script>

</body>
</html>
