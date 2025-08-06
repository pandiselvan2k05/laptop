<?php
session_start();
include_once '../php/connection.php';
include_once 'header.php';

// Fetch all users
$query = mysqli_query($conn, "SELECT * FROM log"); // Replace 'users' with your actual user table name
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - View Users</title>
  <link rel="stylesheet" href="../css/table.css">
  <style>
    body {
      background: linear-gradient(to right, #1D2671, #C33764);
      font-family: Arial, sans-serif;
    }
    .container {
      width: 90%;
      margin: 50px auto;
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
    }
    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ccc;
    }
    th {
      background-color: #1D2671;
      color: white;
    }
    tr:hover {
      background-color: #f5f5f5;
    }
    .search-input {
      width: 200px;
      padding: 8px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>User List</h1>
    <input type="text" id="userSearch" class="search-input" onkeyup="filterUsers()" placeholder="Search by name...">

    <table id="userTable">
      <thead>
        <tr>
          <th>S.No</th>
          <th>Name</th>
          <th>User Name</th>
          <th>Mobile</th>
          <th>Address</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $cnt = 1;
        while ($row = mysqli_fetch_assoc($query)) { ?>
          <tr>
            <td><?php echo $cnt++; ?></td>
            <td><?php echo htmlentities($row['full']); ?></td>
            <td><?php echo htmlentities($row['user_name']); ?></td>
            <td><?php echo htmlentities($row['mobile']); ?></td>
            <td><?php echo htmlentities($row['address']); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script>
    function filterUsers() {
      var input, filter, table, tr, td, i, txtValue;
      input = document.getElementById("userSearch");
      filter = input.value.toUpperCase();
      table = document.getElementById("userTable");
      tr = table.getElementsByTagName("tr");

      for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[1]; // Search by username column
        if (td) {
          txtValue = td.textContent || td.innerText;
          tr[i].style.display = txtValue.toUpperCase().includes(filter) ? "" : "none";
        }
      }
    }
  </script>
</body>
</html>
