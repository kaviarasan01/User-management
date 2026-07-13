<?php

require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/Database.class.php");
require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/AuthJWT.class.php");
require_once($_SERVER['DOCUMENT_ROOT']."/user-mgmt/lib/User.class.php");

class Auth
{
    const ACCESS_TTL = 3600; // 1 hour
    const REFRESH_TTL = 60*60*24*14; // 2 weeks or 14days

    private $user;
    private $claims;

    public function loginWithPassword($acc,$password){
        $user = new User($acc);
        if(!password_verify($password, $user->getPasswordHash())){
            throw new Exception("Invalid username/email or password");
        }
        if(!$user->isActive()){
            throw new Exception("User account is not active");
        }
        $this->user  = $user;
        return $this->issueTokenPair($user);
    }

    public function loginWithToken($accessToken){
        $secret = Database::getJWTSecret();
        $claims = AuthJWT::decode($accessToken, $secret);
        if(($claims['type'] ?? null) !== 'access'){
            throw new Exception("Invalid token type");
        }
        $this->claims=$claims;
        $this->user = new User($claims['sub']);
        return $this->user;
    }

    public function refresh($refreshToken){
        $secret = Database::getJWTSecret();
        $claims = AuthJWT::decode($refreshToken, $secret);
        if(($claims['type'] ?? null) !== 'refresh'){
            throw new Exception("Invalid token type,expected refresh token");
        }
        
        $user = new User($claims['sub']);
        $accessToken = AuthJWT::encode([
            'sub' => $user->getId(),
            'type' => 'access',
            'exp' => time() + self::ACCESS_TTL
        ], $secret);

        return [
            'access_token' => $accessToken,
            'token_type' => 'bearer',
            'expires_in' => self::ACCESS_TTL,
        ];
    }

    public function getUser(){
        return $this->user;
    }

    private function issueTokenPair(User $user){
        $secret = Database::getJWTSecret();
        $now = time();

        $accessToken = AuthJWT::encode([
            'sub' => $user->getId(),
            'type' => 'access',
            'exp' => $now + self::ACCESS_TTL
        ], $secret);

        $refreshToken = AuthJWT::encode([
            'sub' => $user->getId(),
            'type' => 'refresh',
            'exp' => $now + self::REFRESH_TTL
        ], $secret);

        return [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'bearer',
            'expires_in' => self::ACCESS_TTL,
        ];
    }
    
}

