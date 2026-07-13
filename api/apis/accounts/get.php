<?php

${basename(__FILE__, '.php')} = function () {
// var_dump($this->_request);
// die();
    if (!$this->isAuthenticated()) {
        $this->response($this->json(['error' => 'Unauthorized']), 401);
    }

    if ($this->get_request_method() != "GET" or !isset($this->_request['id'])) {
        $this->response($this->json(['error' => 'Bad request, "id" is required']), 400);
    }

    try {
        $user = new User($this->_request['id']);
        $this->response($this->json(['account' => $user->toArray()]), 200);
    } catch (Exception $e) {
        $this->response($this->json(['error' => $e->getMessage()]), 404);
    }
};

