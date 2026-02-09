<?php
include 'connention.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    // Use prepared statements for security!
    $stmt = $conn->prepare("DELETE FROM tr_product WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()){
        header('Location: index.php'); // Redirect back to your table
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>