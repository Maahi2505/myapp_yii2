<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use common\models\User;

class TestController extends Controller
{
    public function actionDbTest()
    {
        echo "<h1>Database Test</h1>";
        
        try {
            // Test 1: Check database connection
            $db = Yii::$app->db;
            echo "<p>✓ Database connection: OK</p>";
            
            // Test 2: Check if user table exists
            $tableExists = Yii::$app->db->getTableSchema('user') !== null;
            echo "<p>✓ User table exists: " . ($tableExists ? 'YES' : 'NO') . "</p>";
            
            // Test 3: Try to create a user
            $user = new User();
            $user->username = 'testuser';
            $user->email = 'test@example.com';
            $user->setPassword('123456');
            $user->generateAuthKey();
            $user->status = 10;
            
            if ($user->save()) {
                echo "<p style='color: green;'>✓ User creation: SUCCESS</p>";
                echo "<p>User ID: " . $user->id . "</p>";
            } else {
                echo "<p style='color: red;'>✗ User creation: FAILED</p>";
                echo "<pre>Errors: " . print_r($user->errors, true) . "</pre>";
            }
            
        } catch (\Exception $e) {
            echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
        }
    }
}