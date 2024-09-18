<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="container mt-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <a class='dash-links' href="<?= Url::to(['customer/index', 'lead' => '0']) ?>">
                <div class="custom-div">
                    <h5>Total Customers</h5>
                    <div class="count">
                       <?= $customer ?>
                    </div>

                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a class='dash-links' href="<?= Url::to(['customer/index', 'lead' => '1']) ?>">

                <div class="custom-div">
                    <h5>Total Leads</h5>
                    <div class="count">
                     <?= $lead ?>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a
                class='dash-links'
                href="<?= Url::to(['quotation/index', 'status' => 'accepted']) ?>"
            >
                <div class="custom-div">
                    <h5>Total Quotations</h5>
                    <div class="count">
                         <?= $quotation ?>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <a class='dash-links' href="<?= Url::to(['quotation/index', 'status' => 'pending']) ?>">
                <div class="custom-div">
                    <h5>Total Pending Quotations</h5>
                    <div class="count">
                      <?= $pending?>
                    </div>
                </div>
            </a>
        </div>
         <div class="col-md-4 mb-4">
             <a
                 class='dash-links'
                 href="<?= Url::to(['project/index' ,'status' => 'onhold']) ?>"
             >
                 <div class="custom-div">
                     <h5>Total On Hold Projects</h5>
                     <div class="count">
                         <?=$onHoldProject?>
                     </div>
                 </div>
             </a>
         </div>
           <div class="col-md-4 mb-4">
               <a
                   class='dash-links'
                   href="<?= Url::to(['project/index' ,'status' => 'start']) ?>"
               >
                   <div class="custom-div">
                       <h5>Total Start Projects</h5>
                       <div class="count">
                          <?=$startProject?>
                       </div>
                   </div>
               </a>
           </div>
             <div class="col-md-4 mb-4">
                 <a
                     class='dash-links'
                     href="<?= Url::to(['project/index' ,'status' => 'closed']) ?>"
                 >
                     <div class="custom-div">
                         <h5>Total Closed Projects</h5>
                         <div class="count">
                          <?=$closedProject?>
                         </div>
                     </div>
                 </a>
             </div>
    </div>

</div>
