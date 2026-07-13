<?php

${basename(__FILE__, '.php')} = function () {
    if (!$this->isAuthenticated()) {
        $this->response($this->json(['error' => 'Unauthorized']), 401);
    }

    if ($this->get_request_method() != "PUT" or !isset($this->_request['id'])) {
        $this->response($this->json(['error' => 'Bad request, "id" is required']), 400);
    }

    if (isset($this->_request['email']) && $this->_request['email'] !== ''
        && !filter_var($this->_request['email'], FILTER_VALIDATE_EMAIL)) {
        $this->response($this->json(['error' => 'A valid email is required']), 422);
    }
    if (isset($this->_request['password']) && $this->_request['password'] !== ''
        && strlen($this->_request['password']) < 8) {
        $this->response($this->json(['error' => 'Password must be at least 8 characters']), 422);
    }

    try {
        $user = new User($this->_request['id']);
        $user->update($this->_request);
        $this->response($this->json(['message' => 'Account updated', 'account' => $user->toArray()]), 200);
    } catch (Exception $e) {
        $code = ($e->getMessage() === 'User not found') ? 404 : 409;
        $this->response($this->json(['error' => $e->getMessage()]), $code);
    }
};
