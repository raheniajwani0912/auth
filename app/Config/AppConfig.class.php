<?php

use Dotenv\Dotenv;

class AppConfig{
    private static $instance = null;

    public string $APP_NAME ;
    public bool $APP_DEBUG;

    public string $DB_HOST;
    public string $DB_NAME;
    public string $DB_USERNAME;
    public string $DB_PASSWORD;
    public string $DB_PORT;

    public string $MAIL_MAILER;
    public string $MAIL_HOST;
    public string $MAIL_PORT;
    public string $MAIL_USERNAME;
    public string $MAIL_PASSWORD;

    private function __construct(){

    }

    public static function getInstance($path = '../'): self{
        if(self::$instance == null){
            self::$instance = new self();
        }
        self :: reloadEnv($path);
        return self::$instance;
    }

    private static function reloadEnv(string $path): void{
        $dotenv = Dotenv::createImmutable($path);
        $dotenv->load();

        self::$instance->APP_NAME = $_ENV['APP_NAME'];
        self::$instance->APP_DEBUG = $_ENV['APP_DEBUG'];
        self::$instance->DB_HOST = $_ENV['DB_HOST'];
        self::$instance->DB_NAME = $_ENV['DB_NAME'];
        self:: $instance->DB_USERNAME = $_ENV['DB_USERNAME'];
        self:: $instance->DB_PASSWORD = $_ENV['DB_PASSWORD'];
        self::$instance->DB_PORT = $_ENV['DB_PORT'];
        self::$instance->MAIL_MAILER = $_ENV['MAIL_MAILER'];
        self::$instance->MAIL_HOST = $_ENV['MAIL_HOST'];
        self::$instance->MAIL_PORT = $_ENV['MAIL_PORT'];
        self::$instance->MAIL_USERNAME = $_ENV['MAIL_USERNAME'];
        self::$instance->MAIL_PASSWORD = $_ENV['MAIL_PASSWORD'];
        
    }
}