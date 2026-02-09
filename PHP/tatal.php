<?php
    $code ="001";
    $name ="coca";
    $qty =5;
    $price =1.25;
    $total= $price *$qty;
    $discount=0;
    if( $total <=10){
        $discount =10;
    }
    elseif($total <=2){
        $discount=20;
    }
    elseif($total<=30){
        $discount=30;
    }
    elseif($tatal<=40){
        $discount=40;
    }
    elseif($total<=50){
        $discount=50;
    }else{
        $discount=60;
    }
    $payment =$total-($total*$discount/100); 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container p-4 mt-3 shadow">
    <table class="table table-hover text-center" >
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
            <th>Dicount</th>
            <th>Payment</th>
            
        </tr>
        <tr>
            <td><?php echo $code ?></td>
            <td><?php echo $name ?></td>
            <td><?php echo $qty ?></td>
            <td><?php echo $price ?>$</td>
            <td><?php echo $total ?>$</td>
             <td><?php echo $discount ?>%</td>
            <td><?php echo $payment ?>$</td>
        </tr>
    </table>
    </div>
</body>
</html>