<?php
    $score1=15;
    $score2=16;
    $score3=17;
    $score4 =18;
    $score5=19;
    $average= ($score1+$score2+$score3+$score4+$score5)/5;
    
    if( $average <=20){
        $grade="A";
    }
    elseif($average <=17){
        $grade="B";
    }
    elseif($average <=15){
        $grade="C";
        
    }
    elseif($average<=13){
        $grade="D";
    }
    elseif($averge<=10){
        $grade="E";
    }else{
        $grade="F";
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
            <th>Score1</th>
            <th>Score2</th>
            <th>Score3</th>
            <th>Score4</th>
            <th>Score5</th>
            <th>Average</th>
            <th>Grade</th>
            
        </tr>
        <tr>
            <td><?php echo $score1 ?></td>
            <td><?php echo $score2 ?></td>
            <td><?php echo $score3 ?></td>
            <td><?php echo $score4 ?></td>
            <td><?php echo $score5 ?></td>
            <td><?php echo $average ?></td>
            <td><?php echo $grade ?></td>
        </tr>
    </table>
    </div>
</body>
</html>