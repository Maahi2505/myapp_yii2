<?php
use yii\helpers\Html;

$this->title = 'File Manager';
?>
<div class="file-index">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="alert alert-info">
        <h4>File Upload System</h4>
        <p>This is where your file upload functionality will be implemented.</p>
        <p>Current user: <strong><?= Yii::$app->user->identity->username ?></strong></p>
    </div>
    
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Coming Soon Features:</h5>
            <ul>
                <li>File Upload Form</li>
                <li>File List Display</li>
                <li>Download Functionality</li>
                <li>Delete Files</li>
            </ul>
        </div>
    </div>
</div>