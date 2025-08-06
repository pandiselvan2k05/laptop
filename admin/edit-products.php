<?php
session_start();
include_once 'header.php';
include_once '../php/connection.php';
$pro_id=$_POST['pro_id'];
$sel=mysqli_query($conn,"SELECT * FROM product WHERE pro_id='$pro_id'");
while($row = mysqli_fetch_assoc($sel)){       

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Update</title>
    <link rel="stylesheet" href="../css/edit.css">
</head>
<body>
<section id="up_con">
        <form action="change-image.php" method="post" enctype="multipart/form-data">
        <input type="text" name="pro_id" id="id" value="<?php echo $row["pro_id"] ?>">
            <input type="text" name="search" id="search" placeholder="Enter Laopto Brand Name" value="<?php echo $row["search"] ?>" required>
            <input type="text" name="laptop_name" id="product_name"  placeholder="Product Name" value="<?php echo $row["laptop_name"] ?>" required>
            <input type="text" name="ram" id="ram" placeholder="Enter laptop details" value="<?php echo $row["ram"] ?>"  required>
            <input type="text" name="price" id="price" placeholder="Enter Laptop Price" value="<?php echo $row["price"] ?>"  required>
            <input type="text" name="discount" id="discount" placeholder="Enter Laptop Orginal Price" value="<?php echo $row["discount"] ?>"  required>
            <input type="text" name="offer" id="offer" placeholder="Enter laptop offer" value="<?php echo $row["offer"] ?>" required>
            <input type="number" name="rating" id="rating" placeholder="Enter Laptop Rating" value="<?php echo $row["rating"] ?>" required>
            <br>
            <img src="<?php echo $row["laptop_image"] ?>" alt="" class="img"><br>
            <button class="update">Change Image</button>
            <br>
            <input type="submit" value="upload" name="submit">
        </form>
        <?php
}
if(isset($_POST['submit'])){
$laptop_name=$_POST["laptop_name"];
$price=$_POST["price"];
$discount=$_POST["discount"];
$ram=$_POST["ram"];
$offer=$_POST["offer"];
$rating=$_POST["rating"];
$search=$_POST["search"];
$sql="UPDATE product SET search='$search',laptop_name='$laptop_name',ram='$ram',price='$price',discount='$discount',offer='$offer',rating='$rating' WHERE pro_id='$pro_id' ";
if($conn->query($sql)===true){
echo "<script>alert('your product Update successfully!!')</script>";
        echo "<script>window.location.href='manage-product.php'</script>";

    }
    
}
?>
</section>
</body>
</html>