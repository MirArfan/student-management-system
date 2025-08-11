<?php

require_once "FileManager.php";
require_once "SessionManager.php";


class User{
    private $username;
    private $password;

    public function __construct($username, $password){
        $this->username=$username;
        $this->password=$password;
    }
    public function authenticate(){
        $users=FileManager::readJSON(__DIR__ . "/../data/users.json");

        foreach($users as $user){
            if($user['username']===$this->username && $user['password']===$this->password){
                SessionManager::set('logged_in', true);
                SessionManager::set('username', $this->username);
                return true;
            }
        }
        return false;
    }
}