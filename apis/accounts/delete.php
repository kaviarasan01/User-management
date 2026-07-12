<?php

${basename(__FILE__, '.php')} = function () {
    if (!$this->isAuthenticated()) {
        $this->response($this->json(['error' => 'Unauthorized']), 401);
    }

    if ($this->get_request_method() != "DELETE" or !isset($this->_request['id'])) {
        $this->response($this->json(['error' => 'Bad request, "id" is required']), 400);
    }

    try {
        $user = new User($this->_request['id']);
        if ($user->delete()) {
            $this->response($this->json(['message' => 'Account deleted']), 200);
        } else {
            $this->response($this->json(['error' => 'Unable to delete account']), 400);
        }
    } catch (Exception $e) {
        $this->response($this->json(['error' => $e->getMessage()]), 404);
    }
};