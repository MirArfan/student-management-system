<?php
class FileManager{
    public static function readJSON($filename){
        if(!file_exists($filename)){
            return [];
        }
        $data= file_get_contents($filename);
        return json_decode($data, true)?? [];
    }

    public static function writeJSON($filename, $data){
        file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
    }
}

