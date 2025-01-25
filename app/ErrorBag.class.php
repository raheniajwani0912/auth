<?php

require_once("../app/init.inc.php");
class ErrorBag {
    protected array $errors ;

    public function __construct() {
        $this->errors = [];
    }

    public function addError(string $key, string $errorMessage) : void {
        $this->errors[$key][] = $errorMessage;
    }

    public function hasErrors() : bool {
        return count($this->errors);
    }

    public function has(string $key) : bool {
        return isset($this->errors[$key]);
    }
    public function all(string $key=null) : mixed {
        return $key === null ? $this->errors : $this->errors[$key];
    }

    public function first(string $key) : string | bool{
        return isset($this->errors[$key]) ? $this->errors[$key][0] : false;
    }

}