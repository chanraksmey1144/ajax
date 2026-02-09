<?php   

        include 'connecttion.php';

     if(isset($_POST['btnsubmit'])){
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $position = $_POST['position'];
        $salary = $_POST['salary'];
        $insert = "INSERT INTO tr_employee (name,gender,email,position,salary)
        VALUES ('$name', '$gender', '$email', '$position', $salary)";
        $execute = mysqli_query($conn, $insert);
        if($execute){
            header('location: table.php');
        }
   }
?>