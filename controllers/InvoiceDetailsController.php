<?php

namespace app\controllers;

use app\models\InvoiceDetails;
use app\models\InvoiceDetailsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * InvoiceDetailsController implements the CRUD actions for InvoiceDetails model.
 */
class InvoiceDetailsController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }


    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }





    public function actionDelete($id,$invoice_id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['invoice/view','id'=>$invoice_id]);
    }


    protected function findModel($id)
    {
        if (($model = InvoiceDetails::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
