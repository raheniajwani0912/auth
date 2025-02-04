<?php
class Validator{
    protected $rules = ['required','minlength','maxlength','email','unique'];
    protected $messages = [
        'required'=> 'The :field field is required!',
        'minlength'=> 'The :field field must be a minimum of :satisfier characters!',
        'maxlength'=> 'The :field field must be a maximum of :satisfier characters!',
        'email'=> 'That is not a valid email address!',
        'unique'=> 'That :field is already taken!'
    ];

    private ErrorBag $errorBag;
    public function __construct(){
        $this->errorBag = new ErrorBag();
    }

    public function check(array $data,array $rules) : bool{
        foreach ($data as $item => $valueToBeValidated) {
            if(isset($rules[$item])){
                $this->validate($item, $valueToBeValidated , $rules[$item]);
            }
        }

        return !$this->errorBag->hasErrors();
    }

    public function validate(string $field , mixed $value , array $rules) : void{
        foreach ($rules as $rule => $satisfier){
            if(in_array($rule , $this->rules) && method_exists($this, $rule)){
                if(!call_user_func_array([$this, $rule], [$field , $value , $satisfier])){
                    $message = str_replace([':field' , ':satisfier'] , [$field , $satisfier] , $this->messages[$rule]) ?? 'Invalid Validation Rule!';
                    $this->errorBag->addError($field, $message);
                }
            }
        }
    }

    public function errors():ErrorBag{
        return $this->errorBag;
    }

    private function required(string $field, mixed $value , mixed $satisfier) : bool{
        if($satisfier){
            return !empty(trim($value));
        }
        return true;
    }

    private function minlength(string $field, mixed $value , mixed $satisfier) : bool{
        return mb_strlen($value) >= $satisfier;
    } 

    private function maxLength(string $field, mixed $value , mixed $satisfier) : bool{
        return mb_strlen($value) < $satisfier;
    } 

    private function email(string $field, mixed $value , mixed $satisfier) : bool{
        return filter_var($value , FILTER_VALIDATE_EMAIL);
    } 


    private function unique(string $field, mixed $value , mixed $satisfier) : bool{
        $queryBuilder = new QueryBuilder(DatabaseConnection::getInstance()->getPdo());
        $tableName = explode(".",$satisfier)[0];
        $columnName = explode(".",$satisfier)[1];

        return !$queryBuilder->table($tableName)
                            ->where($columnName, '=' , $value)    
                            ->exists();
    } 
}