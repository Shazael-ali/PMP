<?php

namespace app\controllers;

use app\components\SController;
use app\enums\ContentStatus;
use app\enums\ProjectStatus;
use app\enums\UserStatus;
use app\enums\QuotationStatus;
use app\models\Customer;
use app\models\Invoice;
use app\models\Project;
use app\models\Quotation;
use app\models\Service;
use Yii;

class DashboardController extends SController {

    public function actionIndex(){

         $customer = Customer::find()->where(['status' => ContentStatus::ACTIVE , 'lead' => '0'])->count();
         $lead = Customer::find()->where(['status' => ContentStatus::ACTIVE, 'lead' => '1'])->count();
         $quotation = Quotation::find()->where(['status' => QuotationStatus::ACCEPTED])->count();
         $pending = Quotation::find()->where(['status' => QuotationStatus::PENDING])->count();
         $rejected = Quotation::find()->where(['status' => QuotationStatus::REJECTED])->count();
         $startProject = Project::find()->where(['status'=> ProjectStatus::START])->count();
         $onHoldProject = Project::find()->where(['status'=> ProjectStatus::ONHOLD])->count();
         $closedProject = Project::find()->where(['status'=> ProjectStatus::CLOSED])->count();
        // $projects = Project::find()->where(['status'=> UserStatus::ACTIVE])->count();
        // $services = Service::find()->where(['status' => UserStatus::ACTIVE])->count();
        // $invoices = Invoice::find()->where(['status' => UserStatus::ACTIVE])->count();
         return $this->render('index',['customer'=> $customer,'lead' => $lead ,'quotation' => $quotation ,'pending' => $pending,'startProject'=>$startProject,'onHoldProject'=>$onHoldProject,'closedProject'=>$closedProject]);
        // return  $this->render('index',['customer'=> $customer,'lead' => $lead ,'quotation' => $quotation ,'project' => $projects,'services' => $services , 'invoices' => $invoices ,'pending' => $pending]) ;
        return $this->render('index');
    }


}
