<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="login-container">
    <div class="login-wrapper">
        <div class="login-header text-center mb-4">
            <img src="<?= Yii::getAlias('@web/images/logo.png') ?>" alt="Codendot" class="mb-3" style="max-height: 70px;">
            <h2 class="fw-bold">Payment Manager</h2>
        </div>
        
        <div class="login-card">
            <div class="login-body">
                <h4 class="text-center mb-4">Account Login</h4>
                
                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'form-label'],
                        'inputOptions' => ['class' => 'form-control'],
                        'errorOptions' => ['class' => 'invalid-feedback'],
                    ],
                ]); ?>
                
                <div class="mb-3">
                    <div class="input-group">
                        <?= $form->field($model, 'email', [
                            'options' => ['class' => 'form-floating flex-grow-1 mb-0'],
                            'template' => "{input}\n{label}\n{error}",
                        ])->textInput([
                            'placeholder' => 'Email',
                            'autofocus' => true,
                        ]) ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="input-group">
                        <?= $form->field($model, 'password', [
                            'options' => ['class' => 'form-floating flex-grow-1 mb-0'],
                            'template' => "{input}\n{label}\n{error}",
                        ])->passwordInput([
                            'placeholder' => 'Password',
                        ]) ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <?= $form->field($model, 'rememberMe', [
                        'template' => "<div class=\"form-check\">{input} {label}</div>\n{error}",
                    ])->checkbox([
                        'class' => 'form-check-input',
                        'label' => 'Remember me',
                        'labelOptions' => [
                            'class' => 'form-check-label'
                        ],
                    ]) ?>
                </div>
                
                <div class="d-grid mb-3">
                    <?= Html::submitButton('<i class="bi bi-box-arrow-in-right me-2"></i> Login', [
                        'class' => 'btn btn-primary btn-lg',
                        'name' => 'login-button'
                    ]) ?>
                </div>
                
                <?php ActiveForm::end(); ?>
            </div>
        </div>
        
        <div class="text-center text-muted mt-3">
            <small>Powered by <a href="https://codendot.com/" class="text-decoration-none">Codendot</a> &copy; <?= date('Y') ?></small>
        </div>
    </div>
</div>

<?php
?>