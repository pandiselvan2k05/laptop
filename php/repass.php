<?php
$host="localhost";
$user="root";
$pass=""; 
$db="laptop";
$con=mysqli_connect($host,$user,$pass,$db);
$user_name=$_POST['user_name'];
$password=$_POST['password'];
$sql="UPDATE log SET password='$password' WHERE user_name='$user_name' ";
if($con->query($sql)===TRUE){
    echo "<script>alert('Password Update successfully')</script>";
    header("Location:user/index.php");
}
?>