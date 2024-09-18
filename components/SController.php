<?php

namespace app\components;

use Yii;
use yii\web\Controller;

class SController extends Controller
{

   public function beforeAction($action){
    if (Yii::$app->user->isGuest){
       $this->redirect(['/site/login']);
       return null;
    }
    return parent::beforeAction($action);
   }
}
