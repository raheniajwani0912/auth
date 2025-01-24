<?php

require_once("../vendor/autoload.php");
require_once("../app/Helper/functions.inc.php");
require_once("../app/Config/AppConfig.class.php");
require_once("../app/Handler.class.php");
require_once("../app/DatabaseConnection.php");

$config = AppConfig::getInstance();
$connection = new DatabaseConnection();