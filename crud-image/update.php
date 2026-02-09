<?php
require 'connention.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $pro_name = $_POST['pro_name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];

    // 1. Check if a new file was uploaded
    if ($_FILES['file']['name'] != "") {
        // Get old image name to delete it
        $res = $conn->query("SELECT image FROM tr_product WHERE id = '$id'");
        $old_data = $res->fetch_assoc();
        if (file_exists("image/" . $old_data['image'])) {
            unlink("image/" . $old_data['image']);
        }

        // Upload new image
        $image = time() . "_" . $_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], "image/" . $image);

        // Update query with new image
        $sql = "UPDATE tr_product SET pro_name='$pro_name', qty='$qty', price='$price', image='$image' WHERE id='$id'";
    } else {
        // Update query without changing the image
        $sql = "UPDATE tr_product SET pro_name='$pro_name', qty='$qty', price='$price' WHERE id='$id'";
    }

    if ($conn->query($sql)) {
        header("location: table.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>