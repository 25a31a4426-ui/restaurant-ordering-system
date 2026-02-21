<?php
// order.php - Order processing page
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "your_database";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process order when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $items = $_POST['items'];
    $total = $_POST['total'];
    
    $sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, items, total_amount, order_date) 
            VALUES ('$name', '$email', '$phone', '$address', '$items', '$total', NOW())";
    
    if ($conn->query($sql) === TRUE) {
        echo "Order placed successfully!";
        // Clear cart session
        unset($_SESSION['cart']);
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Page</title>
</head>
<body>
    <h2>Place Your Order</h2>
    
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Phone:</label><br>
        <input type="text" name="phone" required><br><br>
        
        <label>Address:</label><br>
        <textarea name="address" required></textarea><br><br>
        
        <label>Items (JSON format):</label><br>
        <textarea name="items" required>[{"product":"Item1","price":10,"quantity":1}]</textarea><br><br>
        
        <label>Total Amount:</label><br>
        <input type="number" step="0.01" name="total" required><br><br>
        
        <input type="submit" value="Place Order">
    </form>
</body>
</html>