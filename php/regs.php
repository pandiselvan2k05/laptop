<?php
$host="localhost";
$user="root";
$pass=""; 
$db="laptop";
$con=mysqli_connect($host,$user,$pass,$db);
$full=$_POST["full"];
$gen=$_POST["gen"];
$user_name=$_POST["user_name"];
$password=$_POST["password"];
if($gen=='Male'){
$sql="INSERT INTO log (full,gen,user_name,password) VALUES('$full','$gen','$user_name','$password')";
if($con->query($sql)===true){
    header("Location:../user/index.php");
}
}
if($gen=='Female'){
    $sql="INSERT INTO log VALUES('$full','$gen','$user_name','$password')";
    $result=mysqli_query($con,$sql);
    
    if($con->query($sql)===true){
        echo "<script>alert('Register successfully')</script>";
        header("Location:../user/index.php");
    }
    }
?>