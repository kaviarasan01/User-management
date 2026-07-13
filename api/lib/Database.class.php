<?php

class Database {
    static $db;
    static $config;
    public static function getConnection() {

        $config_json = file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/../../env.json');
        // print_r($config_json);
        $config = json_decode($config_json, true);
        Database::$config = $config;
        if (Database::$db != NULL){
            return Database::$db;
        } else {
            Database::$db = mysqli_connect($config['server'], $config['username'], $config['password'], $config['database']);
            if (!Database::$db) {
                die("Connection failed: ".mysqli_connect_error());
            }else{
                return Database::$db;
            }
            
        }
    }

    public static function getJWTSecret() {
        if( Database::$config == NULL){
            Database::getConnection();
        }
        return Database::$config['jwt_secret'];
    }
    
}
