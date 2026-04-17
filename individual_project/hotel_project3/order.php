<!DOCTYPE html>
<html>
<head>
    <title>Order Food</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container">
        <h2>Place Your Order</h2>
        <form action="order.php" method="POST">
            Full Name: <input type="text" name="full_name" required><br>
            Email: <input type="email" name="email" required><br>
            Phone: <input type="text" name="phone" required><br>
            
            Select Menu:
            <select name="menu">
                <option value="burger">burger</option>
                <option value="wine">wine</option>
                <option value="Fresh Juice">Fresh Juice</option>
                <option value="pizza">pizza</option>
                <option value="beef meat">beef meat</option>
                
                
            </select><br>
            
            Address: <textarea name="address"></textarea><br>
            Date: <input type="date" name="order_date"><br>
            
            <button type="submit" name="submit_order">Submit Order</button>
        </form>
    </div>

    <?php
    
    if(isset($_POST['submit_order'])){
        $conn = mysqli_connect("localhost", "root", "", "hotel");
        
        $name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $menu = $_POST['menu'];
        $address = $_POST['address'];
        $date = $_POST['order_date'];

        $sql = "INSERT INTO orders (full_name, email, phone, menu, address, order_date) 
                VALUES ('$name', '$email', '$phone', '$menu', '$address', '$date')";
        
        if(mysqli_query($conn, $sql)){
            echo "<p style='color:green;'>Order sent successfully!</p>";
        }
    }
    ?>
</body>
</html>