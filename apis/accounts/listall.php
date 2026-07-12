<?php

${basename(__FILE__, '.php')} = function () {
    if (!$this->isAuthenticated()) {
        $this->response($this->json(['error' => 'Unauthorized']), 401);
    }

    if ($this->get_request_method() != "GET") {
        $this->response($this->json(['error' => 'Bad request']), 400);
    }

    $data = [
        "accounts" => User::all()
    ];
    $this->response($this->json($data), 200);
};
