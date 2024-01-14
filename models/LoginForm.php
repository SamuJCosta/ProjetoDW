<?php

namespace app\models;

use Yii;
use yii\db\Query;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read user|null $user
 *
 */
class LoginForm 
{


    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login( $pass , $email)
    {       
        echo "herelogin".$email; 
        echo("dadassssssss".$pass);
        $users = Yii::$app->db->createCommand('SELECT * FROM user WHERE email = :email  and password = :password' , [':email' => $email, ':password' => $pass])->queryAll();
        echo json_encode($users); 
        if($users) return true; 
        return false;
    }

    public function create_user($pass , $email, $nome, $nome_ultimo)
    {       

        $user = Yii::$app->db->createCommand('SELECT * FROM user WHERE email = :email' , [':email' => $email])->queryAll();

        // se email nao existir então criar o user
        if(!$user)  {
            $result = Yii::$app->db->createCommand()->insert('usuario', [
                "email" => $email,
                "palavrapasse" => $pass,
                "primeironome" => $nome,
                "ultimonome" => $nome,
            ])->execute();
        } 
        return false;
    }
}
