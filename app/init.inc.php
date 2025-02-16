<?php

require_once("../vendor/autoload.php");

require_once("../app/Helper/functions.inc.php");

require_once("../app/Config/AppConfig.class.php");
require_once("../app/Hash.class.php");
require_once("../app/Mail.class.php");
require_once("../app/Handler.class.php");
require_once("../app/DatabaseConnection.php");
require_once("../app/QueryBuilder.class.php");
require_once("../app/ErrorBag.class.php");
require_once("../app/Validator.class.php");

require_once("../app/Models/Auth.class.php");
require_once("../app/Models/Token.class.php");
require_once("../app/Models/User.class.php");

require_once("../app/Controllers/AuthController.class.php");

session_start();

$config = AppConfig::getInstance();
$connection = new DatabaseConnection();
$queryBuilder = new QueryBuilder($connection->getPdo());

$queryBuilder->executeDDL(User::migrate());
$queryBuilder->executeDDL(Token::migrate());

if(isset($_SESSION['validator'])){
    $validator = $_SESSION['validator'];
    $errors = $validator->errors();
}else{
    $validator = new Validator();
    $errors = new ErrorBag();
}