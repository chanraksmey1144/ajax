
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container mt-4 p-4 shadow w-50">
        <h1>Information</h1>
        <form action="" method="POST"> 
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"  placeholder="Enter your email..." required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password ...">
            </div>
            <div class="mb-3">
                <label class="form-label">Repeat Password</label>
                <input type="password" name="repeatpassword" class="form-control" placeholder="Repeat Password...">
            </div>
            <div class="mb-3 mt-5">
                <p>By creating an account you agree to our <a href="#">Terms & Privacy</a></p>
            </div>
            <div class="mb-3">
                <button type="submit" name="btnSubmit" class="btn btn-warning w-100">Register</button>
            </div>
            <div class="mb-3">
                <p class="text-center mx-auto">Already have an account? <a href="#">Sign in</a></p>
            </div>
            <?php 
                 class Employee{
                    private $email;
                    private $password;
                    private $repeatpassword;
                    public function data($email,$pass,$rpass){
                        $this->email = $email;
                        $this->password = $pass;
                        $this->repeatpassword = $rpass;
                    }
                    public function getEmail(){
                        return $this->email;
                    }
                    public function getPass(){
                        return $this->password;
                    }
                    public function getRepeatpassword(){
                        return $this->repeatpassword;
                    }
                 }
                 $employee = new Employee();
                 if(isset($_POST['btnSubmit'])){
                    $employee->data($_POST['email'],$_POST['password'],$_POST['repeatpassword']);
                    if($_POST['password'] != $_POST['repeatpassword']){
                        echo '<script>
                            alert("Pleace and Repaet Password are not matchinng...!");
                        </script> ';
                        exit;
                    }
                 }
             ?>

            <table class="table table-bordered mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Repeat Password</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $employee->getEmail() ?></td>
                        <td><?= $employee->getPass() ?></td>
                        <td><?= $employee->getRepeatpassword() ?></td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
</body>
</html>