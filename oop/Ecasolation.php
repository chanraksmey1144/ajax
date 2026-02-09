<?php 
    // class Book {
    //    private $id;
    //    private $name;
    //     public function __construct($id,$name) {
    //        $this-> id = $id;
    //        $this-> name = $name;
    //    }
    //    public function show(){
    //        echo $this->id.'</br>';
    //        echo $this->name.'</br>';
    //    }
    // }
    // $book = new Book(3,'nana');
    // $book ->show();
     
    
      class Book {
        private $id;
        private $name;
         public function __construct() {
            $this-> id = 1122;
            $this-> name = 'nana';
        }
        public function show(){
            echo $this->id.'</br>';
            echo $this->name.'</br>';
        }
     }
     $book = new Book();
     $book ->show();
?>