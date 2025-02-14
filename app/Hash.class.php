<?php

class Hash{
    public static function make(string $plain){
        return password_hash($plain, PASSWORD_BCRYPT);
    }

    public static function verify(string $plainPassword,string $hashedPassword) : bool {
        return password_verify($plainPassword,$hashedPassword);
    }

    public static function generateToken(int $userId = 0, int $type = -1): string {
        return hash('sha256', "$userId".random_bytes(10).strrev($userId).random_bytes(10).$type.random_bytes(10).strrev($type).getCurrentTimeInMillis().random_bytes(20).$userId);
    }
}