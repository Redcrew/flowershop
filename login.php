<?php session_start(); include 'db.php'; ?>
<link rel="stylesheet" href="css/style.css">

<?php include 'navbar.php'; ?>

<div class="form-container">
    <h2>🔐 Login to Flower Shop</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login 🌸</button>
    </form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if($result->num_rows > 0) {
        $_SESSION['user'] = $user;
        echo "<p class='success'>✅ Login successful!</p>";
        header("Refresh:1; url=index.php"); // Redirect after 1 sec
    } else {
        echo "<p class='error'>❌ Invalid username or password</p>";
    }
}
?>
</div>