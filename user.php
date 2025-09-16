<?php
include 'conn.php';
if(isset($_POST['submit'])){

    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $designation=$_POST['designation'];
    $address=$_POST['address'];

    $sql= "insert into `crud`(name,email,phone,designation,address)
    values('$name','$email','$phone','$designation','$address')";
    $result=mysqli_query($conn,$sql);
    if($result){

        header('location:show.php');

        //echo"data inserted successfully";
    }else{
        die(mysqli_error($conn));
    }
}
?>




<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

    <title>Employee Management System</title>
</head>

<body>
    <h1></h1>
    <div class="container my-5">
            <h1 style="text-align: center;"><span style="color: tomato;">Add New </span> Emplyee Information </h1>
        <form method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" placeholder="Enter your name" name="name">
            </div>

            <form method="post">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" placeholder="Enter your email" name="email">
                </div>

                <form method="post">
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" class="form-control" placeholder="Enter your phone" name="phone">
                    </div>

                    <form method="post">
            <div class="form-group">
                <label>Designation</label>
                <input type="text" class="form-control" placeholder="Enter your designation" name="designation">
            </div>

            <form method="post">
            <div class="form-group">
                <label>Address</label>
                <input type="text" class="form-control" placeholder="Enter your address" name="address">
            </div>






                    <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                </form>

    </div>


</body>

</html>