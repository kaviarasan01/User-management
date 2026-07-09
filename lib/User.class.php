<?php 

require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/Database.class.php");

class User{
    private $db;
    private $user;

    public function __construct($userId = null){
        $this->db = Database::getConnection();
        $this->user = $userId;
    }

    public static function create($username, $email, $password, $cost=12){
        $db = Database::getConnection();
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => $cost]);
        $u=mysqli_real_escape_string($db, $username);
        $e=mysqli_real_escape_string($db, $email);
        $h=mysqli_real_escape_string($db, $passwordHash);

        $query = "INSERT INTO users (username, email, password) VALUES ('$u', '$e', '$h')";
        if (mysqli_query($db, $query)){
            return new User(mysqli_insert_id($db));
        }else{
            throw new Exception("Error creating user: " . mysqli_error($db));
        }
    }

}