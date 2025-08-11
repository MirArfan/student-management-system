<?php
require_once "FileManager.php";

class Student {
    public $id;
    public $name;
    public $age;
    public $email;
    public $course;


    public function __construct($name, $age, $email, $course, $id = null) {
        $this->id = $id ?? uniqid();
        $this->name = $name;
        $this->age = $age;
        $this->email = $email;
        $this->course = $course;
    }

    public static function getAll(){
        return FileManager::readJSON(__DIR__ . "/../data/students.json");
    } 


    public function save(){
        $students=self::getAll();
        $students[]=[
            'id' => $this->id,
            'name' => $this->name,
            'age' => $this->age,
            'email' => $this->email,
            'course' => $this->course
        ];
        FileManager::writeJSON(__DIR__ . "/../data/students.json", $students);
    }
    public static function delete($id) {
        $students= self::getAll();
        $students= array_filter($students, fn($s)=>$s['id']!==$id);
        FileManager::writeJSON(__DIR__ . "/../data/students.json", array_values($students)); 
    }
    public static function update($id, $name, $age, $email, $course) {
        $students = self::getAll();
        foreach ($students as &$student) {
            if ($student['id'] === $id) {
                $student['name'] = $name;
                $student['age'] = $age;
                $student['email'] = $email;
                $student['course'] = $course;
            }
        }
        FileManager::writeJSON(__DIR__ . "/../data/students.json", $students);
    }
     public static function getById($id) {
        foreach (self::getAll() as $student) {
            if ($student['id'] === $id) {
                return $student;
            }
        }
        return null;
    }

}   