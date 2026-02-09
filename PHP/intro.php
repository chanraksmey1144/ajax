<?php
     $id = 1;
     $name = "Jonh";
     $gender = "Male";
     echo 'ID:'.$id.'</br>';
     echo 'Name:'.$name.'</br>';
     echo 'Gender:'.$gender.'</br>';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container p-4 mt-3 shadow ">
    <table class="table table-hover text-center">
         <tr>    
            <th >ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Action</th>
        </tr>  
        <tr>
            <td><?php echo $id ?></td>
            <td><?php echo $name ?></td>
            <td><?php echo $gender ?></td>
        <td>
            <button class="btn btn-outline-danger">Delete</button>
            <button class="btn btn-outline-info">Edit</button>
        </td>
         </tr>
    </table>
   </div>
    
</body>
</html>