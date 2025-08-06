<?php
require_once '../php/connection.php';
session_start();
if(isset($_POST["submit"])){
    $laptop_name=$_POST["laptop_name"];
    $price=$_POST["price"];
    $discount=$_POST["discount"];
    $ram=$_POST["ram"];
    $offer=$_POST["offer"];
    $rating=$_POST["rating"];
    $search=$_POST["search"];
    $upload_dir='../image/';
    $laptop_image=$upload_dir.$_FILES["imageupload"]["name"];
    $upload_dir.$_FILES["imageupload"]["name"];
    $upload_file=$upload_dir.basename($_FILES["imageupload"]["name"]);
    $imagetype=strtolower(pathinfo($upload_file,PATHINFO_EXTENSION));
    $check=$_FILES["imageupload"]["size"];
    $upload_ok=0;
    if(file_exists($upload_file)){
        echo "<script>alert('the file is already exist')</script>";
        $upload_ok=0;
    }
    else{
        $upload_ok=1;
        if($check!==false){
            $upload_ok=1;
            if($imagetype =='jpg' || $imagetype =='png' || $imagetype=='jpeg' || $imagetype=='gif' || $imagetype =='webp'){
                $upload_ok=1;
            }else{
                echo "<script>alert('place change the file format')</script>"; 
            }
        }
        else{
            echo "<script>alert('the photo size is 0 plese change the photo')</script>";   
            $upload_ok=0;
        }
    }
    if($upload_ok == 0){
        echo "<script>alert('sorry your file is doesn\'t upload. please try again')</script>";   
    }
    else{
        if($laptop_name !="" && $price !=""){
            move_uploaded_file($_FILES["imageupload"]["tmp_name"],$upload_file);
            $sql="INSERT INTO product(search,laptop_name,ram,price,discount,offer,rating,laptop_image) 
            VALUES ('$search','$laptop_name','$ram','$price','$discount','$offer','$rating','$laptop_image')";
            if($conn->query($sql)===true){
                echo "<script>alert('your product upload successfully!!')</script>";  
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/upload.css">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <section id="up_con">
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <input type="text" name="search" id="search" placeholder="Enter Laopto Brand Name" required>
            <input type="text" name="laptop_name" id="product_name"  placeholder="Product Name" required>
            <input type="text" name="ram" id="ram" placeholder="Enter laptop details"  required>
            <input type="text" name="price" id="price" placeholder="Enter Laptop Price"  required>
            <input type="text" name="discount" id="discount" placeholder="Enter Laptop Orginal Price"  required>
            <input type="text" name="offer" id="offer" placeholder="Enter laptop offer"  required>
            <input type="number" name="rating" id="rating" placeholder="Enter Laptop Rating" required>
            <input type="file" name="imageupload" id="image"  required>
            <input type="submit" value="upload" name="submit">
        </form>
    </section>
</body>
</html>