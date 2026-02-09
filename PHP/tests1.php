
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body >
    <div class="container p-4 mt-4 shadow w-50">
       <form action="" method="post">
        <h1>Form</h1>
        <div class="mb-2">
            <label for="name" class="form-label">UserName</label></br>
            <input id="name" name="username" type="text" class="form-control" placeholder="Enter your name">

        </div>
        <div class="mb-2">
            <label for="gender" class="form-label">Gender</label>
            <select name="gender" id="" class="form-select" >
                <option value="" disabled selected>---other---</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
        <div class="mb-2">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter Your Email">
        </div>
        <button name="btnSubmit" class="btn btn-danger d-flex mx-auto">Submit</button>
       </form>
    </div>
    <?php 
        $username='';
        $gender='';
        $email='';
        if(isset($_POST['btnSubmit'])){
            $username=$_POST['username'];
            $gender=$_POST['gender'];
            $email=$_POST['email'];
        }
     ?>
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