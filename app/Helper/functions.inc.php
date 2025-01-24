<?php

function dd($data){
    die(var_dump($data));
}

function env($key){
    return $_ENV[$key] ?? null; //null check operator array ka key bhj rhe
}