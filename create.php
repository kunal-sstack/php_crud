<?php
require 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Prepare statement to prevent SQL Injection
    $sql = "INSERT INTO users (name, email) VALUES (:name, :email)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(['name' => $name, 'email' => $email])) {
        $message = "User created successfully!";
    } else {
        $message = "Error creating user.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Add User</title></head>
<body>
    <h2>Add New User</h2>
    <?php if(!empty($message)) echo "<p>$message</p>"; ?>
    
    <form method="post">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <button type="submit">Save</button>
    </form>
    <br>
    <a href="index.php">Back to Home</a>
</body>
</html>