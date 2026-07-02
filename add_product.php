<?php
session_start();
include 'db_connect.php';
$message = "";

if (!isset($_SESSION['username'])) {
    header("Location: add_product.php");
    exit;
}

// File upload config
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir); // create folder if it doesn't exist
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);

    // Image handling
    $image = '';
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $image_name = basename($_FILES["image"]["name"]);
        $image_path = $target_dir . uniqid() . "_" . $image_name;

        $file_type = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
                $image = $image_path;
            } else {
                $message = "Error uploading image!";
            }
        } else {
            $message = "Invalid image type. Only JPG, PNG, and GIF allowed.";
        }
    }

    // Insert product into DB
    if (!$message) {
        $sql = "INSERT INTO products (name, description, price, image) 
                VALUES ('$name', '$description', '$price', '$image')";

        if ($conn->query($sql) === TRUE) {
            $message = "Product added successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Electronic Shop</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Add New Product</h2>

    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="add_product.php" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Description</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Price</label>
        <input type="number" step="0.01" name="price" required>

        <label>Image</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit">Add Product</button>
    </form>
</div>

</body>
</html>
