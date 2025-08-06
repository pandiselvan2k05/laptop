<?php
if(isset($_POST["login"])){
    $host="localhost";
    $user="root";
    $pass=""; 
    $db="laptop";
    $con=mysqli_connect($host,$user,$pass,$db);
    $user_name=$_POST['user_name'];
    $password=$_POST['password'];
    $admin="SELECT * FROM admin WHERE user_name='$user_name' AND password='$password'";
    $result=mysqli_query($con,$admin);
if(mysqli_num_rows($result)>0){
    echo "<script>alert('Login successfully')</script>";
    header("Location:upload.php");

}
}
?>
<html>
    <head>
        <title>LOGIN PAGE</title>
        
        <link rel="stylesheet" href="../css/log.css">
        
    </head>
        <body>
            <div class="wrapper">
                <form action="admin login.php" method="post">
                <h1>LOGIN</h1> 
                <div class="us-name">
                    <input type="text" name="user_name" placeholder="Enter Mobile.no or Email-Id" required> 
                    <i class='bx bxs-user'></i>                
                </div>   
                <div class="us-name">
                    <input type="password" name="password" placeholder="Enter Passward" required>
                    <i class='bx bxs-lock-alt'></i> 
                </div>
                <div class="forgot">
                    <label><input type="checkbox">REMEMBER ME</label>
                </div>
                <input type="submit" class="btn" name="login">
                </form>
            </div> 
            
        </body>
</html>