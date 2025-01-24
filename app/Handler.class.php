<?php

class Handler{
    public static function handle(Exception $ex,string $msg=""){
        if(env('APP_DEBUG')){
            dd($ex->getMessage());
        }
        dd($msg);
    }
}