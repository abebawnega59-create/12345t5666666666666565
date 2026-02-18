<?php
$user="";
$pass="";
$err="";
$con=mysqli_connect("localhost","root","","schooldb");
if(isset($_POST["submit"])){
    $user=mysqli_real_escape_string($con,$_POST['username']);
    $pass=mysqli_real_escape_string($con,$_POST['password']);
    $sq="SELECT * FROM user WHERE username='".$user."' AND password='".$pass."' LIMIT 1";
    $qr=mysqli_query($con,$sq);
    if(empty($user)){
         $err="username is required";}
        else if(empty($pass)){
             $err="password is required";
        }
        else if($qr && mysqli_num_rows($qr) === 1){
            header('Location:rooms.php');
            exit();
        }
    else{
       $err="user name or password is incorrect";
    }
}
?>
<htmL><body><form action="login.php" method="post">
	<label>username:<input type="text" name="username" required placeholder="enter your useer name"></label><br>
	<label>password<input type="text" name="password" required placeholder="enter your password"></label><br>
    <!--button><a href="home.php">login</a></button-->
	<input type="submit"name="submit"value="submit">
</form></body></html>