<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-4 p-5 shadow rounded-2">
        <a href="form.php" class="btn btn-primary float-end mb-2">Add New Employee</a>
        <table class="table table-hover text-center">
            <thead>
                 <tr class="table-dark">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Action</th>
                </tr>
                </tbody>
                <?php 
                include 'connecttion.php';
                $select = "SELECT * FROM tr_employee";
                $execute = mysqli_query($conn, $select);
                 while($row = mysqli_fetch_assoc($execute)){
                        echo '
                        <tr>
                                <td>'.$row['id'].'</td>
                                <td>'.$row['name'].'</td>
                                <td>'.$row['gender'].'</td>
                                <td>'.$row['email'].'</td>
                                <td>'.$row['position'].'</td>
                                <td>'.$row['salary'].'</td>
                                <td>
                                   <div class="d-flex gap-2 justify-content-center">
                                       <form action="delete.php" method="post">
                                          <input type="hidden" name="id" value='.$row['id'].'>
                                          <button name="delete" class="btn btn-outline-danger">Delete</button>
                                        </form>
                                          <button name="edit" class="btn btn-outline-warning"><a href="formedit.php?id=' .$row['id']. '" class="text-decoration-none">Edit</a></button>
                                      </div>
                                </td>
                         </tr>';
                    }
                ?>       
        </table>
    </div>
</body>
</html>