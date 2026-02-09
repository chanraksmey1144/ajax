<?php 
     class Fruit{
        private $name;
        private $color;
        public function __construct($name,$color) {
            $this->name = $name;
            $this->color = $color;
        }
        public function Intro(){
            echo 'This fruit is ' .$this->name.'</br>'. 'and color is ' .$this->color;
        }
     }
     class Apple extends Fruit{
        public function show(){
            echo 'apple';
        }
        
     }
     $apple = new Apple('apple','red');
     $apple ->Intro();
     $apple ->show();
     
?>