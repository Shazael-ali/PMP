<?php

namespace app\controllers;

use app\components\SController;
use app\enums\ContentStatus;
use app\models\User;
use app\models\UserSearch;
use Yii;
use yii\web\NotFoundHttpException;

class UserController extends SController {

public function actionIndex(){


          $searchModel = new UserSearch();
          $dataProvider = $searchModel->search($this->request->queryParams);

          return $this->render('index', [
          'searchModel' => $searchModel,
          'dataProvider' => $dataProvider,
          ]);
}
public function actionCreate(){
        $model = new User();
        $model->setScenario('create');
        $model->status = ContentStatus::ACTIVE;
        $model->created_by =Yii::$app->user->identity->firstname;
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            //just for get password and hashed
            $model->setPassword($model->password);
            $model->generateAuthKey();
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'User Created.');
            }else{
                Yii::$app->session->setFlash('error', 'User Not Created.');
            }

            return $this->redirect(['index']);
        }
        return $this->render('create', ['model' => $model]);
    }



public function actionView($id){
        return $this->render('view', [
            'model' => $this->findModel($id)
        ]);
}
public function actionUpdate($id)
{
        $model = $this->findModel($id);
        $model->updated_at =Yii::$app->user->identity->firstname;
        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $model->updated_by =Yii::$app->user->identity->firstname;
            if($model->password){
                $model->setPassword($model->password);
            }
            if($model->save()){

                Yii::$app->session->setFlash('success', 'User updated');
            }else{
                Yii::$app->session->setFlash('error', 'User not updated');
            }
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
        ]);
}
public function actionDelete($id)
{
        if($this->findModel($id)){

        $model = User::find()->where(['id' => $id])->one();

        $model->status = ContentStatus::DELETED;
        $model->updated_at = Yii::$app->user->identity->firstname;
        $model->save();
         Yii::$app->session->setFlash('success', 'User Deleted!!');
         return $this->redirect(array('index'));
        }


}
protected function findModel($id)
{
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
