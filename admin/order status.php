<?php
include '../php/connection.php';
$order_id = $_POST['order_id'];
$id=$_POST['id'];
$select= mysqli_query($conn, "SELECT * FROM order_track WHERE order_id='$order_id'");
if (isset($_POST['update'])) {
    // Get form data
    $id = $_POST['id'];
    $status = $_POST['status'];
    $remark=$_POST['remark'];
    // Update order status in the database
    $sql = "INSERT INTO order_track(order_status,remark,id) VALUES('$status','$remark','$id')";

    if ($conn->query($sql) === TRUE) {
        echo "Order status updated successfully";
    } else {
        echo "Error updating order status: " . $conn->error;
    }
}

?>
<script language="javascript" type="text/javascript">
function f2()
{
window.close();
}ser
function f3()
{
window.print(); 
}
</script>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Order Status</title>
    <link rel="stylesheet" href="styles.css">
<style>
    body {
    font-family: Arial, sans-serif;
   
    background: #C33764;
      background: -webkit-linear-gradient(to right, #1D2671, #C33764);
      background: linear-gradient(to right, #1D2671, #C33764);
    margin: 0;
    padding: 0;
}

.container {
    max-width: 600px;
    margin: 50px auto;
    padding: 20px;
    background: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

form {
    display: flex;
    flex-direction: column;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

input[type="number"],
input[type="text"],
input[type="date"],
select {
    width: 70%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    padding: 10px 20px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    align-self: center;
}

button:hover {
    background-color: #0056b3;
}
</style>
</head>
<body>
    <div class="container">
        <h2>Change Order Status</h2>
        <table>
        <tr height="30">
      <td  class="fontkink1"><b>order Id:</b></td>
      <td  class="fontkink"><?php echo $order_id;?></td>
    </tr>
    <?php 
$ret = mysqli_query($conn,"SELECT * FROM order_track WHERE id='$id' and not order_status=1");
     while($r=mysqli_fetch_array($ret))
      {
     ?>
      <tr height="20">
      <td class="fontkink1" ><b>At Date:</b></td>
      <td  class="fontkink"><?php echo $r['update_date'];?></td>
    </tr>
     <tr height="20">
      <td  class="fontkink1"><b>Status:</b></td>
      <td  class="fontkink"><?php echo $r['order_status'];?></td>
    </tr>
     <tr height="20">
      <td  class="fontkink1"><b>Remark:</b></td>
      <td  class="fontkink"><?php echo $r['remark'];?></td>
    </tr>
    <tr>
      <td colspan="2"><hr /></td>
    </tr>
   <?php } ?></table>
        <form action="" method="post">
            <?php 
            while ($row = mysqli_fetch_array($select)) {
            ?>
            <div class="form-group">
                <label for="order_id">Order ID</label>
                <input type="number" id="order_id" name="order_id" readonly value="<?php echo $row['order_id'] ?>">
            </div>
            <div class="form-group">
                <label for="status">New Status</label>
                <select id="status" name="status" required>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="form-group">
                <label for="total_amount">Remark</label>
                <input type="text" name="remark" required>
            </div>
            <button type="submit" name="update">Update Status</button>
        </form>
        <?php
            }
            ?>
    </div>
</body>
</html>