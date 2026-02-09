<?php
     require 'connection.php';
     if(isset($_POST['id'])){
        $id=$_POST['id'];
        $delete="DELETE FROM tr_student WHERE id='$id'";
        $excute=$conn->query($delete);
        if($excute){
            echo "Deleted Successfully";
        }else{
            echo "Not Success";
        }
     }
     ?>
        