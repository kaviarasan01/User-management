<?php

require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/Database.class.php");
require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/REST.api.php");
require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/Auth.class.php");
require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/User.class.php");
require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/AuthJWT.class.php");

class API extends REST {

    public $data="";

    private $db= NULL;
    private $current_call;
    private $auth=null;
    private $authError=null;

    public function __construct(){
        parent::__construct();
        $this->db = Database::getConnection(); //inintialize database connection
        $this->auth();
    }

    public function auth()
    {
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            $parts = explode(' ', trim($headers['Authorization']));
            if (count($parts) === 2 && strcasecmp($parts[0], 'Bearer') === 0) {
                $this->auth = new Auth();
                try {
                    $this->auth->loginWithToken($parts[1]);
                } catch (Exception $e) {
                    $this->authError = $e;
                    $this->auth = null;
                }
            }
        }
    }

    public function processApi()
    {
        $func = strtolower(trim(str_replace("/", "", $_REQUEST['request'] ?? '')));
        if ((int) method_exists($this,$func) > 0) {
            $this->$func();
        } else {
            if(isset($_GET['namespace'])){
                $dir = $_SERVER['DOCUMENT_ROOT']."/user-mgmt/apis/".$_GET['namespace'];
                $file = $dir . '/' . $func . '.php';
                if(file_exists($file)){
                    include $file;
                    $this->current_call = Closure::bind(${$func}, $this, get_class());
                    ($this->current_call)();
                } else {
                    $this->response($this->json(array('error' => 'method_.not_found')),404);
                }
            }else{
                $this->response($this->json(array('error' => 'method_not_found')),404);
            }
        }
    }

    public function die($e){
        $data = ['error' => $e->getMessage()];
        $response_code = 400;
        if($e->getMessage()=="Expired token" || $e->getMessage()=="Invalid signature" || $e->getMessage()=="Unauthorized"){
            $response_code = 401;
        }
        if($e->getMessage()=="User not found" || $e->getMessage()=="Not found"){
            $response_code = 404;
        }
        $this->response($this->json($data),$response_code);
    }

    public function isAuthenticated()
    {
        return $this->auth !== null && $this->auth->getUser() !== null;
    }

    public function getAuthenticatedUser()
    {
        return $this->auth ? $this->auth->getUser() : null;
    }

    public function __call($method, $args)
    {
        if (is_callable($this->current_call)) {
            return call_user_func_array($this->current_call, $args);
        } else {
            $this->response($this->json(['error' => 'method_not_callable']), 404);
        }
    }

    private function test()
    {
        $this->response($this->json(getallheaders()), 200);
    }

    public function json($data){
        if(is_array($data)){
            return json_encode($data, JSON_PRETTY_PRINT);
        }
    }
}

// Initiate Library
$api = new API;
try {
    $api->processApi();
} catch (Exception $e) {
    $api->die($e);
}