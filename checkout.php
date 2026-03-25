<?php
session_start();
include 'db.php';
include 'navbar.php';
?>

<link rel="stylesheet" href="css/style.css">

<div class="form-container">
    <h2>💳 Checkout</h2>

    <?php
    $total = 0;
    if(!empty($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $id) {
            $result = $conn->query("SELECT * FROM products WHERE id=$id");
            $row = $result->fetch_assoc();
            $total += $row['price'];
        }
        echo "<p class='total-amount'>Total Amount: ₱$total</p>";
    } else {
        echo "<p class='empty-cart'>Your cart is empty 🌸</p>";
    }
    ?>

    <?php if(!empty($_SESSION['cart'])) { ?>
    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Address</label>
        <textarea name="address" rows="3" required></textarea>

        <button type="submit">Place Order 🌸</button>
    </form>
    <?php } ?>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];

        // Insert customer
        $conn->query("INSERT INTO customers (name, email, address) VALUES ('$name','$email','$address')");
        $customer_id = $conn->insert_id;

        // Insert order
        $conn->query("INSERT INTO orders (customer_id, total) VALUES ('$customer_id', '$total')");
        $order_id = $conn->insert_id;

        // Insert order items
        foreach($_SESSION['cart'] as $id) {
            $conn->query("INSERT INTO order_items (order_id, product_id, quantity) VALUES ('$order_id', '$id', 1)");
        }

        echo "<p class='success'>✅ Order placed successfully!</p>";

        // Clear cart
        unset($_SESSION['cart']);
    }
    ?>
</div>