<?php
    $name = "";
    $gender = "";
    $email = "";
    $position = "";
    $salary = "";
     if(isset($_POST['btnSubmit'])){
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $position = $_POST['position'];
        $salary = $_POST['salary'];
     }
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container mt-4 p-4 shadow">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-outline-dark float-end" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Add Employee
        </button>
         <table>
            <thead class="table table-hover text-center">
                <tr>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                echo '
                <tr>
                    <td>'.$name.'</td>
                    <td>'.$gender.'</td>
                    <td>'.$email.'</td>
                    <td>'.$position.'</td>
                    <td>'.$salary.'</td>
                    <td>
                        <button class="btn btn-outline-danger">Delete</button>
                        <button class="btn btn-outline-warning">Edit</button>
                    </td>
                </tr>
                ';
                ?>
            </tbody>
         </table>
    
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
               <form action="" method="post">
               <div class="modal-body">
                 <div class="mb-2">
                        <label for="" class="form-label">Name</label>
                        <input type="text " name="name" class="form-control" placeholder="Enter your name">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Gender</label>
                        <select name="gender" id="" class="form-select">
                            <option value="" disabled selected>Other</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email">
                    </div>
                    <div class="mb-2">
                        <label for="" class="form-label">Position</label>
                        <input type="text" name="position" class="form-control" placeholder="Enter your position">
                    </div>
                     <div class="mb-2">
                        <label for="" class="form-label">Salary</label>
                        <input type="text" name="salary" class="form-control" placeholder="Enter your salary">
                    </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" name="btnSubmit" class="btn btn-primary">Save</button>
              </div>
             </form>
            </div>
          </div>
        </div>
    </div>
</body>
</html>