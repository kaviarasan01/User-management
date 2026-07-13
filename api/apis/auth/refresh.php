<?php

${basename(__FILE__, '.php')} = function () {
    if ($this->get_request_method() == "POST" and isset($this->_request['refresh_token'])) {
        try{
            $auth = new Auth();
            $tokens = $auth->refresh($this->_request['refresh_token']);
            $data=[
                "message" => "Token refreshed successfully",
                "tokens" => $tokens
            ];
            $this->response($this->json($data), 200);
        } catch(Exception $e){
            $this->response($this->json(['error' => $e->getMessage()]), 401);
        }
    } else{
        $this->response($this->json(['error' => 'Bad Request']), 400);
    }
};