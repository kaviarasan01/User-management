<?php

${basename(__FILE__, '.php')} = function () {
    if (!$this->isAuthenticated()) {
        $this->response($this->json(['error' => 'Unauthorized']), 401);
    }

    if($this->get_request_method() != "POST" or !isset($this->_request['username']) or !isset($this->_request['email']) or !isset($this->_request['password'])){
        $this->response($this->json(['error' => 'Bad Request, "username", "email" and "password" are required']), 400);
    }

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
        $this->response($this->json(['message' => 'Account created successfully', 'account' => $user->toArray()]), 201);
    } catch(Exception $e){
        $this->response($this->json(['error' => $e->getMessage()]), 409);
    }
};