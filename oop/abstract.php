<?php
     abstract class Person{
        protected $name;
        protected $gender;
        public function __construct($name,$gender) {
            $this->name = $name;
            $this->gender = $gender;
        }
        abstract public function show();
     }
     class Student extends Person{
        protected $age;
        public function __construct($id,$name,$age){
             parent :: __construct($id,$name);
            $this->age = $age;
        }
        public function show(){
            echo $this->name.'</br>';
            echo $this->gender.'</br>';
            echo $this->age;
        }
     }
     
     $student = new Student('nana','male',18);
     $student->show();
?>