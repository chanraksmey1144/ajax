<?php 
    try{
        $conn = mysqli_connect('localhost','root','', 'db_phplavel_1', 3307);
        //echo "Connection Successfully";
    } catch (Exception $e) {
        echo "Connection Failed: " . $e->getMessage();
    }
?>