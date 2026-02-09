<?php 

   // $data=['reaksmey','nana','chhorvy',12,45.8,true,false];
   // for($i=0;$i<count($data)-1;$i++){
   //     echo $data[$i].'</br>';
   //}

//foreach
   //foreach($data as $datas){
   // echo $datas.'</br>';
   //}
   
   $data=[
    [
      'id'=>1,
      'name'=>'nana',
      'gender'=>'male'
    ],
    [
      'id'=>2,
      'name'=>'mama',
      'gender'=>'female'
    ],
];
foreach($data as $datas){
    foreach($datas as $user){
        echo $user.'</br>';
    }
}
   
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
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
            
            
        </tr>
        <?php foreach($data as $datas){ ?>
        <tr>
            <td><?php echo $datas['id'] ?></td>
            <td><?php echo $datas['name'] ?></td>
            <td><?php echo $datas['gender'] ?></td>
            
        </tr>
       <?php }?>
    </table>
    </div>
</body>
</html>