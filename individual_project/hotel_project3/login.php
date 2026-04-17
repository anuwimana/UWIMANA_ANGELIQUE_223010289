<?php
session_start(); 

if (isset($_POST['login_btn'])) {
    $username = $_POST['user'];
    $password = $_POST['pass'];

    
    if ($username == "admin" && $password == "12345") {
        $_SESSION['admin_status'] = "logged_in"; 
        header("Location: view_orders.php"); 
        exit();
    } else {
        echo "<script>alert('Wrong Username or Password!');</script>";
    }
}
?>

<h2>Admin Login</h2>
<form method="POST">
    Username: <input type="text" name="user" required><br><br>
    Password: <input type="password" name="pass" required><br><br>
    <button type="submit" name="login_btn">Login</button>
</form>