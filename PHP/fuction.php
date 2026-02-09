<?php 

    //none-returrn without parameter
    function printt(){
        echo 'Wecome to function'.'</br>';  
    }
    printt();

    //none-return with parameter
    function show($text,$number){
        echo $text.'</br>'.$number.'</br>';
    }
    show('Hello',1);

    //return without parameter
    function sum(){
        $a=10;
        $b=20;
        return $a+$b.'</br>';
    }
    echo sum();
  
    //return with parameter
    function sum1($a,$b){
        return $a+$b;
    }
    echo sum1(20,20);

?>