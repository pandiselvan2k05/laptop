<?php
session_start();
include '../php/connection.php';
include 'header.php';
$sql = "SELECT COUNT(*) as total FROM log";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_users = $row['total'];

$today = date("Y-m-d");
$sql = "SELECT COUNT(*) as total FROM order_track WHERE DATE(update_date) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Laptop Store</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }
    .body {
      display: flex;
      min-height: 100vh;
      background-color: #f4f6f9;
      padding-left: 20%;
    
    }
    .main {
      flex: 1;
      padding: 30px;
    }
h1{
    color: white;
    text-align: center;
}
    .card {
      background-color: white;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .card h3 {
      margin-bottom: 10px;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }
  </style>
</head>
<body class="body">

  <div class="main">
    <h1>Dashboard Overview</h1>
<br><br><br>
    <div class="dashboard-grid">
      <div class="card">
        <h3>Total Number of User</h3>
        <p><?php echo $total_users; ?></p>
      </div>
      <div class="card">
        <h3>Orders Today</h3>
        <p> <?php echo $row['total']; ?></p>
      </div>
      <div class="card">
        <h3>Pending Orders</h3>
        <p><?php
        $pendingQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM order_track WHERE not order_status=1");
        $row = mysqli_fetch_assoc($pendingQuery);
        echo $row['total'];
        ?></p>
      </div>
      <div class="card">
        <h3>Services Today</h3>
        <p>        <?php
        $today = date("Y-m-d");
        $serviceQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM service_requests WHERE submitted_at = '$today'");
        $row = mysqli_fetch_assoc($serviceQuery);
        echo $row['total'];
        ?></p>
      </div>
      <div class="card">
        <h3>Pending Services</h3>
        <p>   <?php
        $pendingServiceQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM service_requests WHERE status = 'pending'");
        $row = mysqli_fetch_assoc($pendingServiceQuery);
        echo $row['total'];
        ?></p>
      </div>
    </div>
  </div>

</body>
</html>
