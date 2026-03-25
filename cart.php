<?php
session_start();
include 'db.php';

// Initialize cart if not set
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product if form submitted
if(isset($_POST['id'])) {
    $_SESSION['cart'][] = $_POST['id'];
}
?>

<!-- HTML starts here -->
<link rel="stylesheet" href="css/style.css">
<?php include 'navbar.php'; ?>

<div class="container">
    <h2 class="cart-title">🛒 Your Cart</h2>

    <?php
    $total = 0;

    if(!empty($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $id) {
            $result = $conn->query("SELECT * FROM products WHERE id=$id");
            $row = $result->fetch_assoc();
            $total += $row['price'];
    ?>
            <div class="cart-item">
                <img src="images/<?php echo $row['image']; ?>" width="80">
                <div class="cart-details">
                    <h3><?php echo $row['name']; ?></h3>
                    <p>₱<?php echo $row['price']; ?></p>
                </div>
            </div>
    <?php
        }
    ?>
        <div class="cart-total">
            <h3>Total: ₱<?php echo $total; ?></h3>
            <a href="checkout.php"><button>Proceed to Checkout 💳</button></a>
        </div>
    <?php
    } else {
        echo "<p class='empty-cart'>Your cart is empty 🌸</p>";
    }
    ?>
</div>