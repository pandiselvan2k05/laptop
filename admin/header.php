<?php
$admin_id=$_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:../user/login html.php');
}
if(isset($_GET['logout'])){
    unset($admin_id);
    session_destroy();
    header('location:../user/login html.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="../image/download.png">
</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    display: flex;
    
    background: #C33764;
      background: -webkit-linear-gradient(to right, #1D2671, #C33764);
      background: linear-gradient(to right, #1D2671, #C33764);
}

.sidebar {
    width: 250px;
    height: 100vh;
    background-color: #2c3e50;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
}

.sidebar .logo {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar .logo h2 {
    color: white;
    font-size: 24px;
}

.nav-links {
    list-style-type: none;
    padding-left: 0;
}

.nav-links li {
    padding: 15px 20px;
    margin: 5px 0;
}

.nav-links li a {
    text-decoration: none;
    color: white;
    font-size: 18px;
    display: block;
}

.nav-links li:hover {
    background-color: #34495e;
}

.nav-links li a:hover {
    color: #1abc9c;
}

/* Dropdown Styles */
.dropdown {
    position: relative;
}

.dropdown-menu {
    list-style-type: none;
    padding-left: 0;
    display: none;
    position: absolute;
    top: 0;
    left: 250px;
    background-color: #34495e;
    width: 200px;
    margin: 0;
    border-radius: 5px;
    box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.2);
}

.dropdown-menu li {
    padding: 10px 15px;
}

.dropdown-menu li a {
    color: white;
    font-size: 16px;
    display: block;
}

.dropdown:hover .dropdown-menu {
    display: block;
}

</style>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2>Admin</h2>
        </div>
        <ul class="nav-links">
            <li><a href="dash.php">Dase Board</a></li>
            <li><a href="upload.php">Insert Product</a></li>
            <li><a href="user.php">Users</a></li>
            <li class="dropdown">
                <a href="#">Order Management</a>
                <ul class="dropdown-menu">
                    <li><a href="today.php">Today's Order</a></li>
                    <li><a href="pending.php">Pending Order</a></li>
                    <li><a href="deli.php">Delivered Orders</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="seto.php">Service Management</a>
            </li>
            <li><a href="manage-product.php">Manage Product</a></li>
            <li><a href="../user/login html.php?logout=<?php echo $admin_id ?>" onclick="return confirm('Are Your Sure You Want To LogOut?')">Log out</a></li>
        </ul>
    </div>
    <div class="main-content">
        
    </div>
</body>
</html>