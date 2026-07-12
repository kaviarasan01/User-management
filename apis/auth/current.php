<?php

${basename(__FILE__, '.php')} = function () {
    if($this->isAuthenticated()){
        $data = [
            "user"=> $this->getAuthenticatedUser()->getUsername(),
            "email"=> $this->getAuthenticatedUser()->getEmail(),
        ];
        $this->response($this->json($data), 200);
    } else {
        $this->response($this->json(['error' => 'Unauthorized']), 401);
    }
};