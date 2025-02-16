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

    public function forgotPassword(string $email) {
        //Validation Homework!!!
        $userObj = User::findByEmail($this->query, $email);
        if($userObj) {
          $mail = Mail::getMailer();
          $tokenObj = Token::createForgotPasswordToken($this->query, $userObj['id']);
          $url = env('APP_URL');
          $url = $url . "/reset-password.php?t={$tokenObj['token']}";
          $mail->addAddress($userObj['email'], $userObj['username']);
          $mail->Subject = "Auth - Reset Password!";
          $mail->Body = <<<MAIL
          <p?> Use the below link to reset your password. The link is only valid for next 10 Minutes!</p>
          <p><a href="$url" target="_blank">Reset Password!</a></p>
          MAIL;
  
          if($mail->send()) {
            $status['status'] = "success";
            $status['message'] = "Reset Password steps has been sent to your registered email!";
            $_SESSION['flash'] = $status;
            redirectBack();
            die();
          } else {
            $status['status'] = "error";
            $status['message'] = "Some issue with our mail server, please try again later!";
            $_SESSION['flash'] = $status;
            redirectBack();
            die();
          }
        } else {
            $status['status'] = "success";
            $status['message'] = "Reset Password steps has been sent to your registered email!";
            $_SESSION['flash'] = $status;
            redirectBack();
        }
      }
  
      public function resetPassword(array $data) {
        //Validation howework
        $userId = $data['userId'];
        $token = $data['token'];
        $newPassword = $data['newpassword'];
        $confirmPassword = $data['confirmpassword'];
  
        $tokenObj = Token::isValid($this->query, $token);
  
        if(!$tokenObj) {
          $status['status'] = "error";
            $status['message'] = "Your link has been expired! Please re-generate the Link!";
            $_SESSION['flash'] = $status;
            redirect('forgot-password.php');
            die();
        }
        if($tokenObj['user_id'] != $userId) {
          $status['status'] = "error";
          $status['message'] = "Something went wrong! Please contact Admin!";
          $_SESSION['flash'] = $status;
          redirectBack();
          die();
        }
  
        User::update($this->query, $userId, ['password' => $newPassword]);
        Token::deleteToken($this->query, $token);
        redirect('login.php');
      }
  
}