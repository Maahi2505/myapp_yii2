<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $password_repeat;

    public function rules()
    {
        return [
            [['username', 'email', 'password', 'password_repeat'], 'required'],
            ['username', 'trim'],
            ['username', 'string', 'min' => 2, 'max' => 255],
            ['email', 'trim'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['password', 'string', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password'],
        ];
    }

    public function signup()
    {
        if (!$this->validate()) {
            Yii::error('Signup validation failed: ' . print_r($this->errors, true));
            return null;
        }
        
        // Check if username already exists
        if (User::find()->where(['username' => $this->username])->exists()) {
            $this->addError('username', 'This username has already been taken.');
            return null;
        }
        
        // Check if email already exists
        if (User::find()->where(['email' => $this->email])->exists()) {
            $this->addError('email', 'This email address has already been taken.');
            return null;
        }
        
        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->status = 10; // ACTIVE
        
        if ($user->save()) {
            return $user;
        } else {
            Yii::error('User save failed: ' . print_r($user->errors, true));
            return null;
        }
    }
}