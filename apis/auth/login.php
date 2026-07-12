<?php


${basename(__FILE__, '.php')} = function () {
    if($this->get_request_method() == "POST" and isset($this->_request['username']) and isset($this->_request['password'])){
        $identifier = $this->_request['username'];
        $password = $this->_request['password'];

        try{
            $auth = new Auth();
            $tokens = $auth->loginWithPassword($identifier, $password);
            $data=[
                "message" => "Login successfully",
                "user" => $auth->getUser()->getUsername(),
                "tokens" => $tokens
            ];
            $this->response($this->json($data), 200);
        } catch(Exception $e){
            $this->response($this->json(['error' => 'Invalid username/email or password']), 401);
        }
    } else {
        $this->response($this->json(['error' => 'Bad Request']), 400);
    }
};