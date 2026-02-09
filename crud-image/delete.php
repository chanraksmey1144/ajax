<?php
include 'connention.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM tr_product WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()){
        header('Location: table.php'); 
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>