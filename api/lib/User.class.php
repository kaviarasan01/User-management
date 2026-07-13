<?php 

require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/Database.class.php");

class User{
    private $db;
    private $user;

    public function __construct($identifier= null){
        $this->db = Database::getConnection();
        if ($identifier !== null) {
            $this->load($identifier);
        }
    }

    private function load($identifier){
        $id = mysqli_real_escape_string($this->db, $identifier);
        $query = "SELECT * FROM users WHERE id='$id' OR username='$id' OR email='$id' LIMIT 1";
        $result = mysqli_query($this->db, $query);
        if ($result && mysqli_num_rows($result) === 1) {
            $this->user = mysqli_fetch_assoc($result);
        } else {
            throw new Exception("User not found");
        }
    }

    //create a new account with username, email, and password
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

    public static function UserExists($db, $username){
        $u=mysqli_real_escape_string($db, $username);
        $query = "SELECT id FROM users WHERE username='$u'";
        $result = mysqli_query($db, $query);
        return  $result && mysqli_num_rows($result) > 0;
    }

     public static function emailExists($db, $email){
        $e=mysqli_real_escape_string($db, $email);
        $query = "SELECT id FROM users WHERE email='$e'";
        $result = mysqli_query($db, $query);
        return  $result && mysqli_num_rows($result) > 0;
    }

    public function getId(){
        return (int)$this->user['id'];
    }

    public function getUsername(){
        return $this->user['username'];
    }

    public function getEmail(){
        return $this->user['email'];
    }

    public function getPasswordHash(){
        return $this->user['password'];
    }

    public function isActive(){
        return (bool)$this->user['active'];
    }

    public function getCreatedAt(){
        return $this->user['created_at'];
    }

    public function getUpdatedAt(){
        return $this->user['updated_at'];
    }

    public function toArray(){
        return [
            'id'         => $this->getId(),
            'username'   => $this->getUsername(),
            'email'      => $this->getEmail(),
            'active'     => $this->isActive(),
            'created_at' => $this->getCreatedAt(),
            'updated_at' => $this->getUpdatedAt(),
        ];
    }
    
    public static function all(){
        $db= Database::getConnection();
        $result= mysqli_query($db, "SELECT id, username, email, active, created_at, updated_at FROM users ORDER BY id ASC");
        $rows = [];
        while($row = mysqli_fetch_assoc($result)){
            $rows['active'] = (bool)$row['active'];
            $rows[] = $row;
        }
        return $rows;
    }

    //delete user by id
    public function delete(){
        $query = "DELETE FROM users WHERE id=" . $this->getId();
        if(!mysqli_query($this->db, $query)){
            throw new Exception("Error deleting user: " . mysqli_error($this->db));
        }
        return mysqli_affected_rows($this->db) > 0;
    }

    public function update($fields)
    {
        $sets = [];
        if (isset($fields['username']) && $fields['username'] !== '') {
            if (strcasecmp($fields['username'], $this->getUsername()) !== 0
                && self::usernameExists($this->db, $fields['username'])) {
                throw new Exception("Username already exists");
            }
            $sets[] = "username='" . mysqli_real_escape_string($this->db, $fields['username']) . "'";
        }
        if (isset($fields['email']) && $fields['email'] !== '') {
            if (strcasecmp($fields['email'], $this->getEmail()) !== 0
                && self::emailExists($this->db, $fields['email'])) {
                throw new Exception("Email already registered");
            }
            $sets[] = "email='" . mysqli_real_escape_string($this->db, $fields['email']) . "'";
        }
        if (isset($fields['password']) && $fields['password'] !== '') {
            $hash = password_hash($fields['password'], PASSWORD_BCRYPT, ['cost' => 12]);
            $sets[] = "password='" . mysqli_real_escape_string($this->db, $hash) . "'";
        }

        if (empty($sets)) {
            return $this;
        }

        $query = "UPDATE users SET " . implode(', ', $sets) . " WHERE id=" . $this->getId();
        if (!mysqli_query($this->db, $query)) {
            throw new Exception("Unable to update account: " . mysqli_error($this->db));
        }

        $this->load($this->getId());
        return $this;
    }

}