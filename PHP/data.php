<?php
    if(isset($_POST['btnSubmit'])){
        $username=$_POST['username'];
        $gender=$_POST['gender'];
        $email=$_POST['email'];
    }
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
    <table class="table table-hover text-center w-75 mx-auto mt-5">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Gender</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody >
            <tr>
                <th><?=  $username ?></th>
                <th><?=  $gender ?></th>
                <th><?=  $email ?></th>
            </tr>
        </tbody>

     </table>
    
 </body>
 </html>