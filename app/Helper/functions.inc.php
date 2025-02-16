<?php

function dd($data){
    die(var_dump($data));
}

function env($key){
    return $_ENV[$key] ?? null; //null check operator array ka key bhj rhe
}

function redirect($url){
    header("Location: $url");
}

function redirectBack(){
    header("Location: {$_SERVER['HTTP_REFERER']}");
}

function only($array, $keys){
    $data=[];
    foreach($array as $key=>$value){
        if(in_array($key,$keys)){
            $data[$key]=$value;
        }
    }
    return $data;
}

function performCleanUp(){
    unset($_SESSION['data']);
    unset($_SESSION['validator']);
    unset($_SESSION['flash']);
}

function old(string $key):string{
    if(isset($_SESSION['data']) &&  $_SESSION['data'][$key]){
        return $_SESSION['data'][$key];
    }
    return '';
}

function now(){
    return date('Y-m-d H:i:s');
}

function getCurrentTimeInMillis(): int {
    return round(microtime(true)*1000);
}