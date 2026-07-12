<?php


${basename(__FILE__, '.php')} = function () {
    if ($this->get_request_method() == "POST"
        and isset($this->_request['username'])
        and isset($this->_request['email'])
        and isset($this->_request['password'])) {
        $username = $this->_request['username'];
        $email = $this->_request['email'];
        $password = $this->_request['password'];

        if (strlen($username) < 3 || strlen($username) > 20) {
            $this->response($this->json(['error' => 'Username must be between 3 and 20 characters']), 422);
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $this->response($this->json(['error' => 'Invalid email address']), 422);
        }

        if(strlen($password) < 8){
            $this->response($this->json(['error' => 'Password must be at least 8 characters']), 422);
        }

        try{
            $user = User::create($username, $email, $password);
            $auth = new Auth();
            // $tokens = $auth->loginWithPassword($username, $password);

            $data=[
                "message" => "Signup successfully",
                "user" => $user->getUsername(),
                "created_at" => $user->getCreatedAt()
                // "tokens" => $tokens
            ];
            $this->response($this->json($data), 201);
        } catch(Exception $e){
            $this->response($this->json(['error' => $e->getMessage()]), 409);
        }
    } else {
        $this->response($this->json(['error' => 'Bad Request']), 400);
    }
};