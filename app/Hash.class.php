<?php

class Hash{
    public static function make(string $plain){
        return password_hash($plain, PASSWORD_BCRYPT);
    }

    public static function verify(string $plainPassword,string $hashedPassword) : bool {
        return password_verify($plainPassword,$hashedPassword);
    }
}