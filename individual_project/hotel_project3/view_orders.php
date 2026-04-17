<?php
session_start();

if (!isset($_SESSION['admin_status'])) {
    header("Location: login.php");
    exit();
}


$conn = mysqli_connect("localhost", "root", "", "hotel");

$sql = "SELECT * FROM orders";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Welcome Admin! This is the Customer Order List.</h2>
        
        <table border="1" style="width:100%; border-collapse: collapse;">
            <tr style="background-color: #f2f2f2;">
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Menu Item</th>
                <th>Address</th>
                <th>Date</th>
            </tr>

            <?php
            
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['full_name'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['menu'] . "</td>";
                    echo "<td>" . $row['address'] . "</td>";
                    echo "<td>" . $row['order_date'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No orders found in database.</td></tr>";
            }
            ?>
        </table>

        <br>
        <a href="logout.php" style="color:red; font-weight:bold;">Logout Now</a>
    </div>
</body>
</html>