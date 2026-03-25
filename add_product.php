<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<?php include 'db.php'; ?>

<link rel="stylesheet" href="css/style.css">
<?php include 'navbar.php'; ?>
<div class="form-container">
    <h2>🌸 Add New Flower</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Flower Name</label>
        <input type="text" name="name" required>

        <label>Price (₱)</label>
        <input type="number" name="price" required>

        <label>Upload Image</label>
        <input type="file" name="image" required>

        <button type="submit">🌷 Add Product</button>
    </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    $targetDir = "images/";

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    move_uploaded_file($temp, $targetDir . $image);

    $conn->query("INSERT INTO products (name, price, image)
                  VALUES ('$name','$price','$image')");

    echo "<p class='success'>✅ Product added successfully!</p>";
}
?>