<style>
    body {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
    }

    .invoice-container,
    .details {
        margin: 0;
        padding: 0;
    }

    .left-column {
        float: left;
        width: 75%;
        text-align: start;
    }

    .logo {
        width: 300px;
        /* Set the desired width */
        height: 100px;
        /* Set the desired height */
    }



    .invoice-size {
        font-size: 40px;
        font-weight: 600;
    }

    .details {
        margin-top: 100px
    }

    .bill-to {
        margin-bottom: 20px;
        text-align: start;
    }

    .right {

        float: right;
        width: 30%;


    }


    table {
        border-collapse: collapse;
        width: 100%;
    }

    table .header {
        background: black;
        color: white;
    }

    table th {
        color: white;
    }

    th,
    td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .decription {
        font-size: 10px;
    }

    .note {
        border-radius: 5px;
        padding: 20px;
        width: 50%;
        background-color: #ddd;
    }
</style>


<div class="invoice-container">
    <div class="left-column">
        <?php if($image): ?>
          <img
              class="logo"
              src="<?=  $image ?>"
              alt="Logo"
          />
        <?php endif;?>

    </div>
    <div class="right-column">


        <div class='invoice-size'>INVOICE</div>
        <div>Invoice # <?=$model->invoice_number?></div>
    </div>

</div>
</div>

<div>
    <?php
  use yii\helpers\Html;
  echo nl2br(Html::encode($model->invoiceSource->address ))
?>
</div>



<div class='details'>

    <div class="right">
        <p>
            Invoice Date : <?= $model->invoice_date ?>
        </p>
        <p>
            Terms : <?= $model->terms ?>
        </p>
        <p>
            Due Date : <?= $model->due_date ?>
        </p>
    </div>

</div>
<div class='bill-to'>
    Bill to : <?= $model->project->customer->name?>
</div>

<div class='table'>
    <table>
        <tr class='header'>
            <th>#</th>
            <th>Item & Description</th>
            <th>Qty</th>
            <th>Rate</th>
            <th>Tax</th>
            <th>Amount</th>
        </tr>

        <?php $count = 0; ?>
        <?php foreach ($items as $item) { ?>
        <tr>
            <?php
                // Increment count only if the item exists
                if ($item) {
                    $count += 1;
                ?>
            <td><?php echo $count; ?></td>
            <td><?php echo $item->item ;?>
                <br>
                <div class='decription'><?php echo htmlspecialchars($item->description); ?></div>
            </td>
            <td><?php echo htmlspecialchars($item->qty); ?></td>
            <td><?php echo htmlspecialchars(number_format($item->rate)); ?></td>
            <td><?php echo htmlspecialchars(number_format($item->tax ?? 0))?></td>
            <td><?php echo htmlspecialchars(number_format($item->amount)); ?></td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>
    <div>
        <div class='right'>
            <p>Sub Total : <?php echo htmlspecialchars(number_format($model->sub_total ?? 0))  ?> (<?php echo $model->currency?>)</p>

            <p>VAT <?php  echo '('.$model->invoiceSource->tax.' % )'?> : <?php echo htmlspecialchars(number_format($model->tax?? 0)) ?> (<?php echo $model->currency?>)</p>

            <p>Discount : <?php echo htmlspecialchars(number_format($model->discount ?? 0)) ?> (<?php echo $model->currency?>)</p>
            <div>---------------------------------------</div>
            <p>Total : <?php echo htmlspecialchars(number_format($model->total_amount ?? 0 )) ?> (<?php echo $model->currency?>)</p>


        </div>
    </div>

    <?php if(!empty($model->note)) :  ?>
    <div class="note">

        <div>
            <h2>Notes :</h2>
        </div>
        <?php echo htmlspecialchars($model->note); ?>
        <?php endif; ?>
