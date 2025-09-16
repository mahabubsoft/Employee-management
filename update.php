<?php
include 'conn.php';
$id = $_GET['updateid'];
$sql="Select * from `crud` where id=$id";
$result = mysqli_query($conn, $sql);
$row=mysqli_fetch_assoc($result);
$name=$row['name'];
$email=$row['email'];
$phone=$row['phone'];
$designation=$row['designation'];
$address=$row['address'];

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $designation = $_POST['designation'];
    $address = $_POST['address'];

    $sql = "update `crud` set id=$id,name='$name',email='$email',phone='$phone',designation='$designation',address='$address'
    where id=$id";
    
    $result = mysqli_query($conn, $sql);
    if ($result) {

        header('location:show.php');

        echo"Data updated successfully";
    } else {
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

    <title>CRUD OP</title>
</head>

<body>
    
    <div class="container my-5">
                    <h1 style="text-align: center;"><span style="color: tomato;">Update</span> Employee Information</h1>
        <form method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" placeholder="Enter your name" name="name" value=<?php 
                echo $name;?>>
            </div>

            <form method="post">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" placeholder="Enter your email" name="email"  value=<?php 
                echo $email;?>>
                </div>

                <form method="post">
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" class="form-control" placeholder="Enter your phone" name="phone"  value=<?php 
                echo $phone;?>>
                    </div>

                    <form method="post">
                        <div class="form-group">
                            <label>Designation</label>
                            <input type="text" class="form-control" placeholder="Enter your designation" name="designation" value=<?php 
                echo $designation;?>>
                        </div>

                        <form method="post">
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" class="form-control" placeholder="Enter your address" name="address" value=<?php 
                echo $address;?>>
                            </div>






                            <button type="submit" class="btn btn-primary" name="submit">Update</button>
                        </form>

    </div>


</body>

</html>