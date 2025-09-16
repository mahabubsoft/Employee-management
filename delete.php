<?php
include 'conn.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from `crud` where id = $id";
    $result=mysqli_query($conn,$sql);
    if($result){
        //echo"Delete Successfully";
        header('location:show.php');
    }else{
        die(mysqli_error($conn));
    }
    }


?>