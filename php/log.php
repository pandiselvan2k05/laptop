<?php
session_start();
$host="localhost";
$user="root";
$pass=""; 
$db="laptop";
$con=mysqli_connect($host,$user,$pass,$db);
$user_name=$_POST['user_name'];
$password=$_POST['password'];
$sql=mysqli_query($con,"SELECT * FROM log WHERE user_name='$user_name' AND password='$password'");
if(mysqli_num_rows($sql)>0){
    $row=mysqli_fetch_assoc($sql);
    $_SESSION['user_id']=$row['log_id'];
echo "<script>
    alert('Login successfully');
    window.location.href = '/main project/user/index.php';
</script>";
}
else{
    $sql=mysqli_query($con,"SELECT * FROM admin WHERE user_name='$user_name' AND password='$password'");
if(mysqli_num_rows($sql)>0){
    $row=mysqli_fetch_assoc($sql);
    $_SESSION['admin_id']=$row['log_id'];
    echo "<script>
    alert('Login successfully');
    window.location.href = '/main project/admin/manage-product.php';
</script>";
}
}
?>