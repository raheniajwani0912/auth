<?php

require_once("../app/init.inc.php");
class AuthController {
    private Validator $validator;
    private QueryBuilder $query;

    public function __construct(Validator $validator, QueryBuilder $query){
        $this->validator = $validator;
        $this->query = $query;
    }

    private function validate(array $data): bool{
        $rules =[
            "email" => [
                "required"=>true,
                "minlength" => 2,
                "maxlength" => 255,
                "unique" => "users.email",
                "email" =>true
            ],
            "username" => [
                "required"=>true,
                "minlength" => 2,
                "maxlength" => 255,
                "unique" => "users.email"

            ],
            "password" =>[
                "required"=>true,
                "minlength" => 2,
                "maxlength" => 255,
            ]
            ];

            if(!$this->validator->check($data, $rules)){
                $_SESSION['validator'] = $this->validator;
                $_SESSION['data'] = $_POST;
                redirectBack();
                return false;
            }
            return true;
    }

    public function register(array $data){
        if($this->validate($data)){
            User:: persist($this->query,$data);
        }
        redirectBack();
    }

    public function login(array $data) {
        $_SESSION['error'] = []; 
        $_SESSION['data'] = $data;
        if (empty($data['username'])) {
            $_SESSION['error']['username'] = 'Username is required!';
        }
        if (empty($data['password'])) {
            $_SESSION['error']['password'] = 'Password is required!';
        }
    
        if (!empty($_SESSION['error'])) {
            redirectBack();
            return;
        }
    
        $userData = User::findByUsername($this->query, $data['username']);
        if (!$userData) {
            $_SESSION['error']['username'] = 'Invalid username!';
            redirectBack();
            return;
        }
    
        if (!Hash::verify($data['password'], $userData['password'])) {
            $_SESSION['error']['password'] = 'Invalid password!';
            redirectBack();
            return;
        }
    
        Auth::setLoggedInUser(only($userData, ['username', 'email']));
        if(isset($data['rememberme'])){
            self::rememberMe($userData['id']);
        }
        redirect('secured-page.php');
        return;
    }

    public function rememberMe(int $userId){
        $tokenData = Token::createRememberMeToken($this->query,$userId);
        if($tokenData){
            setcookie("remember",$tokenData['token'],time()+1800);
        }
    }

    public function logout() :void{
        Auth::logout();
        setcookie("remember", '', time()-1800);
        redirect('login.php');
    }
}