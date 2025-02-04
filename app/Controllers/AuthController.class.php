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

    public function login(array $data){
        //validation pending!!
        $userData = User:: findByUsername($this->query,$data['username']);
        if($userData && Hash:: verify($data['password'],$userData['password'])){
            Auth:: setLoggedInUser(only($userData,['username','email']));
            redirect('secured-page.php');
            return;
        }
        redirectBack();
    }

    public function logout() :void{
        Auth::logout();
        redirect('login.php');
    }
}