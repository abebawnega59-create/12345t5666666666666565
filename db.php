<?php $conn=new mysqli("localhost","root","","schooldb");
if($conn->connect_error){
    die("connection_aborted".$conn->connect_error);
}
?>