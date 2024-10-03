<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>PDF Document</title>
        <style>
            body {
                font-family: sans-serif;
            }

            h1 {
                color: #333;
            }
        </style>
    </head>

    <body>
       <div class="container_fluid">
        <div class="row">
            <div class="col-md-6">
                <h1>C N D</h1>
            </div>
            <div class='col-md-6'>
                dnfs
            </div>

        </div>


       </div>
        <h3><?=$model->invoice_number?></h3>
        <h1><?= $model->id ?></h1>
         <h1><?= $model->invoice_date ?></h1>
          <h1><?= $model->project->name ?></h1>
          <h2><?= $model->project->customer->name?></h2>
           <h2><?=$model->invoiceSource->name?></h2>

        <p>This is a simple PDF generated using mPDF in Yii2.</p>
    </body>

</html>
