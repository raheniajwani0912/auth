<?php

class DatabaseConnection{
    private ?PDO $pdo = null;
    //agar ? daala h toh null store krne dega qki staring m toh null store kremge
    //isko bolte h null colapase
    private AppConfig $config;
    private static ?self $conn =null;

    public static function getInstance(){
        if(self::$conn === null){
            self::$conn = new self();
        }
        return self::$conn; 
    }

    public function __construct( ){
        $this->config = AppConfig::getInstance();
        $this->connect();
    }

    private function connect(){
        try{
            $dsn = "mysql:host={$this->config->DB_HOST};dbname={$this->config->DB_NAME}; port={$this->config->DB_PORT}";
            $this->pdo = new PDO($dsn, $this->config->DB_USERNAME, $this->config->DB_PASSWORD);
        }catch(PDOException $ex){
            Handler::handle($ex,'Cannot connect to DB!');
        }
    }
    public function getPdo(): ?PDO {
        return $this->pdo;
    }
}