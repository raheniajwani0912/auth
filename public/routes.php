<?php

require_once('../app/init.inc.php');

try{
    if(isset($_POST) && !empty($_POST)){
        if(isset($_POST['register'])){
            $authController = new AuthController($validator,$queryBuilder);
            $authController->register($_POST);
        }
        else if(isset($_POST['login'])){
            $authController = new AuthController($validator,$queryBuilder);
            $authController->login($_POST);
        }
        else if(isset($_POST['logout'])){
            $authController = new AuthController($validator,$queryBuilder);
            $authController->logout();
        }else if(isset($_POST['forgot_password'])) {
            $authController = new AuthController($validator, $queryBuilder);
            $authController->forgotPassword($_POST['email']);
        } else if(isset($_POST['reset_password'])) {
            $authController = new AuthController($validator, $queryBuilder);
            $authController->resetPassword($_POST);
        }
    }
}catch(Exception $ex){
    Handler :: handle($ex);
}