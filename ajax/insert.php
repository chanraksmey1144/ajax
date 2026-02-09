<?php 
      require 'connection.php';
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if(!is_dir('profile')){
            mkdir('profile',0777,true);
        }
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $file = $_FILES['profile']['name'];
        $tmp_name = $_FILES['profile']['tmp_name'];
        $path = 'profile/'.time().'-'.$file;
        move_uploaded_file($tmp_name, $path);
        $insert = "INSERT INTO tr_student (name, gender, profile)
        VALUES ('$name','$gender','$path')";
        $excute = mysqli_query($conn, $insert);
       // echo 'success';
       $select = "SELECT id FROM tr_student ORDER BY id DESC LIMIT 1";
       $rs = $conn->query ($select);
       $row =  mysqli_fetch_assoc($rs);
       echo $row ['id'];
      }
?>
