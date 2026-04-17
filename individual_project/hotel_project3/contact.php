<?php
// 1. Connection to Database
$conn = mysqli_connect("localhost", "root", "", "hotel");

if(isset($_POST['send_message'])){
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $message = $_POST['message'];

    // 2. SQL Query to Insert Data
    $sql = "INSERT INTO contacts (full_name, email, phone, location, message) 
            VALUES ('$name', '$email', '$phone', '$location', '$message')";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="menu.php">Menu</a>
        <a href="gallery.php">Gallery</a>
        <a href="order.php">Order</a>
        <a href="contact.php">Contact Us</a>
    </div>

    <div class="container">
        <h2>Contact Us</h2>
        <form action="contact.php" method="POST">
            <label>Full Name:</label><br>
            <input type="text" name="full_name" required><br>
            
            <label>Email:</label><br>
            <input type="email" name="email" required><br>
            
            <label>Phone:</label><br>
            <input type="text" name="phone"><br>
            
            <label>Location:</label><br>
            <input type="text" name="location" placeholder="e.g. Kigali, Nyarugenge"><br>
            
            <label>Message:</label><br>
            <textarea name="message" rows="5" required></textarea><br><br>
            
            <button type="submit" name="send_message">Send Message</button>
        </form>
    </div>
</body>
</html>