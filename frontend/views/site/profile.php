<?php
use yii\helpers\Html;

$this->title = 'User Profile';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-profile">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">User Information</h5>
            <p><strong>Username:</strong> <?= Html::encode($user->username) ?></p>
            <p><strong>Email:</strong> <?= Html::encode($user->email) ?></p>
            <p><strong>Member since:</strong> <?= Yii::$app->formatter->asDatetime($user->created_at) ?></p>
        </div>
    </div>
</div>