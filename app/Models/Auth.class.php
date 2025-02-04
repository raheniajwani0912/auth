<?php

define("USER_KEY","logged_in_user");

class Auth{
    public static function setLoggedInUser(array $user): void{
        $_SESSION[USER_KEY] = $user;
    }

    public static function check(): bool {
        return isset($_SESSION[USER_KEY]);
    }

    public static function user(): array | bool {
        if(self::check()){
            return $_SESSION[USER_KEY];
        }
        return false;
    }

    public static function logout(): void {
        unset($_SESSION[USER_KEY]);
    }
}