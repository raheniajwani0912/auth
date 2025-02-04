<?php

require_once('../app/init.inc.php');

try{
    if(isset($_POST) && !empty($_POST)){
        if(isset($_POST['register'])){
            $authController = new AuthController($validator,$queryBuilder);
            $authController->register($_POST);
        }
    }
}catch(Exception $ex){
    Handler :: handle($ex);
}