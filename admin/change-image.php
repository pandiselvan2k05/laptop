<?php
require_once '../php/connection.php';
if(isset($_POST["submit"])){
    $pro_id=$_POST["pro_id"];
    $upload_dir='../image/';
    $laptop_image=$upload_dir.$_FILES["imageupload"]["name"];
    $upload_dir.$_FILES["imageupload"]["name"];
    $upload_file=$upload_dir.basename($_FILES["imageupload"]["name"]);
    $imagetype=strtolower(pathinfo($upload_file,PATHINFO_EXTENSION));
    $check=$_FILES["imageupload"]["size"];
    $upload_ok=0;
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
            move_uploaded_file($_FILES["imageupload"]["tmp_name"],$upload_file);
            $sql="UPDATE  product SET laptop_image='$laptop_image' where pro_id='$pro_id'";
            if($conn->query($sql)===true){
                echo "<script>alert('your product upload successfully!!')</script>";  
            }   
    }
$query=mysqli_query($conn,"SELECT * FROM product where pro_id='$pro_id'");
while($row=mysqli_fetch_array($query))
{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/upload.css">
    <style>
        label {
            font-size: 25px;
        }
        img {
            padding-left: 20%;
            width: 350px;
            height: 200px;
        }
    </style>
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <section id="up_con">
<form action="" method="post" enctype="multipart/form-data">
<label for="">
Product Name:
</label><br>
<input type="text" name="pro_id" value="<?php echo $row['pro_id'];?>" hidden>
<input type="text" name="laptop_name" readonly value="<?php echo htmlentities($row['laptop_name']);?>"><br>
<label for="">
Current Image:
</label><br>
<img src="<?php echo htmlentities($row['laptop_image']);?>" alt=""><br>
<input type="file" name="imageupload" id="image" required>
<input type="submit" value="upload" name="submit">
</form>
</section>
    <?php
}
?>
</body>
</html>