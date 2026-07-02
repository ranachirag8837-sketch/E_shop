<?php
// Database credentials
$host = 'localhost';
$dbname = 'electronic_shop';
$username = 'root';
$password = '';

$message = '';
$message_class = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $msg = htmlspecialchars(trim($_POST['message']));

    if ($name && $email && $msg) {
        $conn = new mysqli($host, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $msg);

        if ($stmt->execute()) {
            $message = "Message sent successfully!";
            $message_class = "success";
        } else {
            $message = "Error: " . $stmt->error;
            $message_class = "error";
        }

        $stmt->close();
        $conn->close();
    } else {
        $message = "Please fill in all fields.";
        $message_class = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Electronic Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="bg-gray-100 text-gray-800">
  
  <!-- Navbar -->
  <nav class="bg-white shadow">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
      <a href="index.php" class="text-2xl font-bold text-blue-600">Electronic_shop</a>
      <div class="space-x-4">
        <a href="products.php" class="text-gray-700 hover:text-blue-600">Products</a>
        <a href="cart.php" class="text-gray-700 hover:text-blue-600">Cart</a>
        <a href="contact_us.php" class="text-gray-700 hover:text-blue-600">Contact</a>
        <?php if (!empty($user_id)): ?>
          <a href="logout.php" class="text-gray-700 hover:text-blue-800">Logout</a>
        <?php else: ?>
          <a href="login.php" class="text-gray-700 hover:text-blue-600">Login</a>
          <a href="register.php" class="text-gray-700 hover:text-blue-600">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="bg-gradient-to-r from-blue-100 via-purple-100 to-pink-100 py-16">
    <div class="container mx-auto px-4 text-center">
      <h1 class="text-4xl md:text-5xl font-bold text-blue-800 mb-4">We’d love to hear from you!</h1>
      <p class="text-lg max-w-xl mx-auto text-gray-700">Whether you have a question, concern, or just want to say hi — we're here for you.</p>
    </div>
  </section>

  <!-- Main Contact Section -->
  <section class="container mx-auto px-4 py-16 grid grid-cols-1 md:grid-cols-2 gap-12">
    <!-- Contact Form -->
    <div>
      <h2 class="text-2xl font-semibold mb-6">Send Us a Message</h2>

      <?php if ($message): ?>
        <p class="mb-6 font-medium <?= $message_class === 'success' ? 'text-green-600' : 'text-red-600' ?>">
          <?= $message ?>
        </p>
      <?php endif; ?>

      <form method="post" class="space-y-5">
        <input type="text" name="name" placeholder="Your Name" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <input type="email" name="email" placeholder="Your Email" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <textarea name="message" rows="7" placeholder="Your Message" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium shadow">Send Message</button>
      </form>
    </div>

    <!-- Contact Info -->
    <div>
      <h2 class="text-2xl font-semibold mb-6">Contact Information</h2>
      <ul class="space-y-4 text-lg">
        <li><i class="bi bi-geo-alt-fill text-blue-600 mr-2"></i> Main Road, Tech City</li>
        <li><i class="bi bi-telephone-fill text-blue-600 mr-2"></i> +1 234 567 890</li>
        <li><i class="bi bi-envelope-fill text-blue-600 mr-2"></i> chirag@gmail.com</li>
        <li><i class="bi bi-clock-fill text-blue-600 mr-2"></i> Mon - Fri: 9 AM to 6 PM</li>
      </ul>

      <div class="mt-8">
        <h3 class="text-xl font-semibold mb-3">Find Us on the Map</h3>
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.0175310750644!2d-122.41941528468104!3d37.77492977975873!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808f7e2d7eaa4e01%3A0x4cb65df5c3e46b4f!2sSan+Francisco%2C+CA!5e0!3m2!1sen!2sus!4v1630500952897!5m2!1sen!2sus"
          width="100%"
          height="250"
          allowfullscreen=""
          loading="lazy"
          class="rounded-lg border"
        ></iframe>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="bg-white py-16">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-10">Frequently Asked Questions</h2>

      <div class="grid md:grid-cols-2 gap-8">
        <div>
          <h4 class="text-xl font-semibold mb-2">How can I track my order?</h4>
          <p class="text-gray-700">Once your order ships, you’ll receive an email with a tracking link. You can also check your order history in your account dashboard.</p>
        </div>

        <div>
          <h4 class="text-xl font-semibold mb-2">Can I return a product?</h4>
          <p class="text-gray-700">Yes, we offer a 7-day return policy on most items. Contact support to initiate the process.</p>
        </div>

        <div>
          <h4 class="text-xl font-semibold mb-2">Do you ship internationally?</h4>
          <p class="text-gray-700">Currently, we only ship within the country. International shipping will be added soon!</p>
        </div>

        <div>
          <h4 class="text-xl font-semibold mb-2">Where are you located?</h4>
          <p class="text-gray-700">We are based in Tech City, but we operate primarily online.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 py-12">
    <div class="container mx-auto px-4 text-center text-white">
      <h2 class="text-3xl font-bold mb-4">Still have questions?</h2>
      <p class="mb-6">Reach out to our team, and we’ll get back to you within 24 hours.</p>
      <a href="#contact" class="inline-block bg-white text-purple-700 px-6 py-3 rounded-full font-semibold shadow hover:bg-gray-100 transition">Contact Support</a>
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
          <a href="https://www.facebook.com/" class="hover:text-white" target="_blank"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/" class="hover:text-white" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://x.com/?lang=en" class="hover:text-white" target="_blank"><i class="bi bi-twitter"></i></a>
          <a href="#" class="hover:text-white"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>

    <div class="border-t border-gray-700 mt-8 text-center py-4 text-sm">
      &copy; <?= date("Y") ?> Electronic_shop. All rights reserved.
    </div>
  </footer>

</body>
</html>
