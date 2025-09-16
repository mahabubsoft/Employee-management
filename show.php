<?php
include'conn.php';


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
    
<div class="container">
    <button class="btn btn-primary my-5"><a href="user.php" class="text-light">Add Employee</a></button>
        <h1 style="text-align: center;">All <span style="color: tomato;"> Empolyee's  Information</span></h1>

    <table class="table">
  <thead>
    <tr>
      <th scope="col">Sl No</th>
      <th scope="col">Name</th>
      <th scope="col">E-mail</th>
      <th scope="col">Phone</th>
      <th scope="col">Designation</th>
      <th scope="col">Address</th>
      <th scope="col">Operation</th>
    </tr>
  </thead>
  <tbody>
    <?php

      $sql= "Select * from `crud`";
      $result= mysqli_query($conn,$sql);
      if($result){
        $ids = 1;
        while( $row=mysqli_fetch_assoc($result)){
          $id=$row['id'];
          $name=$row['name'];
          $email=$row['email'];
          $phone=$row['phone'];
          $designation=$row['designation'];
          $address=$row['address'];

          echo'<tr>
          <th scope="row">'.$ids.'</th>
          
          <td>'.$name.'</td>
          <td>'.$email.'</td>
          <td>'.$phone.'</td>
          <td>'.$designation.'</td>
          <td>'.$address.'</td>
          <td> <button class="btn btn-primary"><a href="update.php? updateid='.$id.'" class="text-light">Update</a></button>
          
          <button class="btn btn-danger"><a href="delete.php? deleteid='.$id.'" class="text-light">Delete</a></button></td>
          
        </tr>';
        $ids++;
        }
      }

    ?>
        

  </tbody>
</table>

    

</div>



</body>
</html>