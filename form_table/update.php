<?php
    include 'connecttion.php';

    if(isset($_POST['update'])){
        $id = $_POST['id'];
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $position = $_POST['position'];
        $salary = $_POST['salary'];
        $update = "UPDATE tr_employee SET name='$name', gender='$gender', email='$email', position='$position', salary='$salary' WHERE id='$id'";
        $execute =$conn->query($update);

        if($execute){
            header("location:  table.php");
        }
    }
?>