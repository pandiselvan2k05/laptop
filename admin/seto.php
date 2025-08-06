<?php
// Start session and connect to database
session_start();
include '../php/connection.php';
include 'header.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_status"])) {
    $service_id = $_POST["service_id"];
    $new_status = $_POST["status"];
    
    $update_query = "UPDATE service_requests SET status='$new_status' WHERE id='$service_id'";
    
    if ($conn->query($update_query) === TRUE) {
        echo "<script>alert('Status updated successfully!'); window.location.href='admin_panel.php';</script>";
    } else {
        echo "<script>alert('Error updating status!');</script>";
    }
}

// Fetch all service requests
$result = $conn->query("SELECT * FROM service_requests");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Service Status</title>
    <link rel="stylesheet" href="seto.css">
    <style>
        body{
            
      background: #C33764;
      background: -webkit-linear-gradient(to right, #1D2671, #C33764);
      background: linear-gradient(to right, #1D2671, #C33764);
        }
 h2 {
    color: #0044cc;
    text-align: center;
}

.table {
    padding-left: 10%;
    padding-top: 10%;
    text-align: center;
}

table {
    width: 100%;
    margin: 20px auto;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
    color: #ddd;
}

/* Table header */
th {
    background: #0044cc;
    color: white;
}

/* Buttons & Dropdown */
td select, td button {
    padding: 5px;
    font-size: 14px;
    cursor: pointer;
}

/* Update button */
td button {
    background: green;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
}

td button:hover {
    background: darkgreen;
}

    </style>
</head>
<body>
<div class="h2">
    <h2>Service Requests</h2></div>
<div class="table">
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Laptop Brand</th>
            <th>Problem</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row["id"]; ?></td>
                <td><?= $row["name"]; ?></td>
                <td><?= $row["laptop_brand"]; ?></td>
                <td><?= $row["problem"]; ?></td>
                <td><?= $row["amount"]; ?></td>
                <td><?= $row["payment_method"]; ?></td>
                <td><?= $row["status"]; ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="service_id" value="<?= $row["id"]; ?>">
                        <select name="status">
                            <option value="Pending" <?= $row["status"] == "Pending" ? "selected" : ""; ?>>Pending</option>
                            <option value="In Progress" <?= $row["status"] == "In Progress" ? "selected" : ""; ?>>In Progress</option>
                            <option value="Completed" <?= $row["status"] == "Completed" ? "selected" : ""; ?>>Completed</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    </div>

</body>
</html>

<?php $conn->close(); ?>
