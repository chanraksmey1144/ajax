<?php 
     class Books{
        private $id;
        private $name;
        public function data($code,$name){
            $this->id=$code;
            $this->name=$name;
        }
        public function showData(){
            echo $this->id.'</br>';
            echo $this->name.'</br>';
        }
     }
     
     $book = new Books();
     $book->data(1,'php');
     $book->showData();

?>