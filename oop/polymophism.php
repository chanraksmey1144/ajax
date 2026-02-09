<?php 
    class Person{
        protected $id;
        protected $name;
        public function __construct($id,$name)
        {
            $this -> id = $id;
            $this -> name = $name;
        }
        public function show(){
            echo 'ID: '.$this->id.'</br>';
            echo 'Name: '.$this->name.'</br>';
        }
    }
  
    class Teacher extends Person{
        protected $gender;
        public function __construct($id,$name,$gender){
             parent :: __construct($id,$name);
            $this->gender = $gender;
        }
        public function show(){
            parent :: show();
            echo 'Gender: '.$this->gender;
        }
    }
        $teacher = new Teacher(1,'nana','female');
        $teacher -> show();   
?>