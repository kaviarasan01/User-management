<?php

class Database {
    static $db;
    public static function getConnection() {
        $config_json = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/../../../env.json');
        $config = json_decode($config_json, true);
        if (Database::$db != NULL){
            return Database::$db;
        } else {
            Database::$db = mysqli_connect($config['DB_HOST'], $config['DB_USER'], $config['DB_PASSWORD'], $config['DB_NAME']);
            if (!Database::$db) {
                die("Connection failed: " . mysqli_connect_error());
            }else{
                return Database::$db;
            }
            
        }
    }
}


