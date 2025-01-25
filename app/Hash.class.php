<?php

class Hash{
    public static function make(string $plain){
        return password_hash($plain, PASSWORD_BCRYPT);
    }
}