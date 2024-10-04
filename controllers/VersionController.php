<?php

namespace app\controllers;

use app\components\SController;
use app\enums\ProjectStatus;
use app\enums\QuotationStatus;
use app\models\Customer;
use app\models\Project;
use app\models\ProjectHistory;
use app\models\Quotation;
use app\models\Version;
use DateTime;
use Yii;
use yii\web\NotFoundHttpException;


class VersionController extends SController
{




    public function actionCreate($quotation, $customer)
    {
        $model = new Version();
        $model_quotation = Quotation::findOne($quotation);
        $model->status = QuotationStatus::PENDING;
        $model->quotation_id = $quotation;

        $model->reference = $this->generateVersion($model);
        $model->created_by = yii::$app->user->identity->firstname;
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($this->checkStatus($quotation)) {

                $this->upload($model);
                if ($model->pdf_file === null) {
                    Yii::$app->session->setFlash('error', 'Failed to upload PDF file, Please Select PDF');
                } else {

                    if ($model->save()) {
                        $model_quotation->status = $model->status;
                        $model_quotation->curn_reference = $model->reference;
                        $model_quotation->amount = $model->amount;
                        $model_quotation->save();
                        if (!$model_quotation->save(false)) {
                            Yii::$app->session->setFlash('error', 'Failed to update Quotation.');
                        } else {
                            Yii::$app->session->setFlash('success', 'Your Version Quotation is Created!!,
                             <b> YOU Can Now Create YOUR PHASES </b>');

                            return $this->redirect(['view', 'id' => $model->id, 'quotation' => $quotation, 'customer' => $customer]);
                        }
                    } else {
                        Yii::$app->session->setFlash('error', 'Failed to create Quotation Version.');
                    }
                }
            } else {
                Yii::$app->session->setFlash('error', 'You cannot create a new version. Change the status to rejected.');
            }
        }
        return $this->render('create', ['model' => $model]);
    }



    public function actionUpdate($id, $quotation, $status)
    {
        $model = $this->findModel($id);
         // check before update the status of version quoataion if phase are  available or not
           $model->status = $status;
        if (empty($model->getPhase()) && $model->status == 'accepted') {
            Yii::$app->session->setFlash('error', 'Please create Phases for this quotation');
            return $this->redirect(['..\quotation\view', 'id' => $model->quotation->id, 'customer' => $model->quotation->customer_id]);
        }else {
            $model_quotation = Quotation::find()->where(['id' => $quotation])->one();
            $customer = Customer::find()->where(['id' => $model->quotation->customer_id])->one();

            $model->updated_by = yii::$app->user->identity->firstname;
            //status of version
            $model->status = $status;
            $model->save();
            // overwrite the attribute of table Quotation
            $this->updateQuotation($model_quotation, $model);
            if ($model->status == 'accepted') {
                $customer->lead = 0;
                $customer->save();
                //generate a project once the quotation is accepted
                $this->createProject($model);
            }
        }

        return $this->redirect(['quotation/view', 'id' => $quotation, 'customer' => $model->quotation->customer->id]);
    }
    private function setprojectHistory($model)
    {
        $history = new ProjectHistory();
        $history->project_id = $model->id;
        $history->phase = $model->curn_phase;
        $history->status = $model->status;
        $history->created_by = yii::$app->user->identity->firstname;
        $history->created_at = time();
        $history->save();
    }
    private function createProject($model)
    {
        $project = new Project();
        $project->status = ProjectStatus::ONHOLD->value;
        $project->quotation_id = $model->quotation_id;
        $project->customer_id = $model->quotation->customer_id;
        $project->curn_phase = $model->getPhase(); // Ensure this method returns a valid value
        $project->name = $model->quotation->customer->name;
        $project->created_by = yii::$app->user->identity->firstname;
        $project->created_at = time();
        $project->save();
        $this->setprojectHistory($project);
    }
    private function updateQuotation($quotation, $model)
    {
        $quotation->status = $model->status;
        $quotation->curn_reference = $model->reference;
        $quotation->amount = $model->amount;
        $quotation->save();
    }


    //generate version of Quotations
    private function generateVersion($version)
    {
        $highestVersion = Version::find()->where(['quotation_id' => $version->quotation_id])->count();
        $version->reference = $version->generateReference();
        $newVersion = $highestVersion + 1;
        return $version->reference . '-v' . $newVersion;
    }
    private function checkStatus($quotation)
    {
        // Check if there are any existing versions for this quotation
        $existingVersions = Version::find()->where(['quotation_id' => $quotation])->exists();
        $pendingVersion = Version::find()->where(['quotation_id' => $quotation, 'status' => 'pending'])->count();
        $acceptedVersion = Version::find()->where(['quotation_id' => $quotation, 'status' => 'accepted'])->count();

        // If there are no existing versions, allow creation
        if (!$existingVersions) {
            return true;
        } else {
            if ($pendingVersion > 0 || $acceptedVersion > 0) {
                return false;
            }
        }
        // Otherwise, only allow creation if a rejected version exists
        return Version::find()->where(['quotation_id' => $quotation])
            ->andWhere(['status' => QuotationStatus::REJECTED])
            ->exists();
    }
    private function upload($model)
    {
        $url = Yii::$app->uploader->uploadModel($model, 'file', ['quotation', date('Y'), date('m'), date('d')]);
        if ($url) {
            $model->pdf_file = $url;
            $model->save();
        }
    }
    public function actionView($id, $quotation)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
            'quotation' => $quotation
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Version::findOne(['id' => $id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
