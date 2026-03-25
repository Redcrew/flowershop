<?php session_start(); include 'db.php'; ?>
<link rel="stylesheet" href="css/style.css">
<?php include 'navbar.php'; ?>
<header>
    <h1>🌸 Flower Shop</h1>
</header>

<div class="container">

<link rel="stylesheet" href="css/style.css">
<?php
$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()) {
?>
    <div class="product">
        <img src="images/<?php echo $row['image']; ?>" width="150"><br>
        <h3><?php echo $row['name']; ?></h3>
        <p>₱<?php echo $row['price']; ?></p>

        <form method="POST" action="cart.php">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button>Add to Cart</button>
        </form>
    </div>
<?php } ?>

</div>