<?php

class Session
{

    public function __construct(public string $username, public string $role)
    {
    }

}

class SessionManager
{

    public static string $SECRET_KEY = "fjnljaicnuwe8nuwvo8nfulvieufksvfukenkfnelvnuf908S8US89WSYHWKSJW9SJWI";

    public static function login(string $username, string $password): bool
    {
        if ($username == "hendy" && $password == "hendy") {

            $payload = [
                "username" => $username,
                "role" => "pelanggan"
            ];

            $jwt = \Firebase\JWT\JWT::encode($payload, SessionManager::$SECRET_KEY, 'HS256');
            setcookie("X-JWT-SESSION", $jwt);

            return true;
        } else {
            return false;
        }
    }

    public static function getCurrentSession(): Session
    {
        if($_COOKIE['X-JWT-SESSION']){
            $jwt = $_COOKIE['X-JWT-SESSION'];
            try {
                $key = new \Firebase\JWT\Key(SessionManager::$SECRET_KEY, 'HS256');
                $payload = \Firebase\JWT\JWT::decode($jwt, $key);
                return new Session(username: $payload->username, role: $payload->role);
            }catch (Exception $exception){
                throw new Exception("User is not login");
            }
        }else{
            throw new Exception("User is not login");
        }
    }

}