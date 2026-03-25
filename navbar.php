<?php session_start(); ?>

<div class="navbar">
    <h2 class="logo">🌸 Flower Shop</h2>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="add_product.php">Add Product</a>
        <a href="cart.php">Cart</a>

        <?php if(isset($_SESSION['user'])) { ?>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
        <?php } ?>
    </div>
</div>