<?php
// Ensure you receive the services array from the controller

use yii\helpers\Json;
//    use app\enums\TaxValue;
use app\enums\DiscountRate;


use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$services = Json::decode($services ?? "[]");



$invoiceDetails = ArrayHelper::map(Json::decode($invoiceDetails ?? '[]'), 'target', fn($row) => $row);


?>

<input
    type="hidden"
    class="original_tax"
    value=<?= $tax ?>>
<div class='my-3'>
    <p>
    <h1>Invoice Details :</h1>
    </p>
    <div class="services-table-container">
        <table
            class="table"
            id="invoice-table">
            <thead class="thead-light">
                <tr>
                    <th></th>
                    <th>Service/Project</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Discount %</th>
                    <th>TAX %</th>
                    <th>Currency</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($project)): ?>
                    <tr>
                        <td>
                            <!-- Checkbox for the project -->
                            <input
                                class="form-check-input checkbox"
                                oninput="calculateAmount(this.closest('tr'))"
                                onchange="updateTotalAmount()"
                                onclick="clearItem(this.closest('tr'))"
                                type="checkbox"
                                name="Invoice[project][target]"
                                value="<?= $invoiceDetails['target'] ?? 'project:' . $project->id ?>"
                                <?= (isset($invoiceDetails['project:' . $project->id])) ? 'checked' : ''; ?>>

                            <input
                                type="hidden"
                                name="Invoice[project][name]"
                                value="<?= $project->name ?>">

                        </td>
                        <td>
                            <label class="form-check-label" for="service-<?= htmlspecialchars($project->id) ?>">
                                <?= htmlspecialchars($project->name) ?>
                            </label>
                        </td>
                        <td>
                            <input
                                type="number"
                                id="typeNumber"
                                style="width: 65px;"
                                class="form-control qty"
                                name="Invoice[project][qty]"
                                min="1"
                                value="<?= $invoiceDetails['project:' . $project->id]['qty'] ?? $invoiceDetails['project:' . $project->id]['qty'] ?? 1 ?>"
                                oninput="calculateAmount(this.closest('tr'))" />
                        </td>
                        <td style="width:145px">
                            <?= number_format($project->quotation->getLatestVersion()->amount) ?>
                            <span class="discount-value ms-2 fw-bolder fs-6 text-danger"></span>
                            <input
                                type="hidden"
                                class="rate"
                                name="Invoice[project][rate]"
                                value="<?= $project->quotation->getLatestVersion()->amount ?>" />
                        </td>
                        <td>
                            <div class="row">
                                <div class="d-flex">
                                    <input
                                        type="number"
                                        class="form-control  discount"
                                        style="width: 75px;"
                                        name="Invoice[project][discount]"
                                        value="<?= $invoiceDetails['project:' . $project->id]['discount'] ?? '' ?>"
                                        oninput="calculateAmount(this.closest('tr'))" />
                                    <select
                                        class="form-select ms-1 unit"
                                        name="Invoice[project][discount_rate]"
                                        style="width: 75px;"
                                        oninput="calculateAmount(this.closest('tr'))">
                                        <?php
                                        $SelectedDiscountRate = $invoiceDetails['project:' . $project->id]['discount_rate'] ?? '%';
                                        foreach (DiscountRate::cases() as $rate): ?>
                                            <option
                                                value="<?= $rate->value ?>"
                                                <?= ($SelectedDiscountRate == $rate->value) ? 'selected' : '' ?>>
                                                <?= $rate->value ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </td>
                        <td style="padding-inline: 24px;">
                            <div class="row" style="width: 118px;">
                                <div class='col-md-6 p-0'>
                                    <input
                                        class="form-control tax"
                                        style="width: 50px;"
                                        name="Invoice[project][tax]"
                                        value="<?= $invoiceDetails['project:' . $project->id]['tax'] ?? $invoiceDetails['project:' . $project->id]['tax'] ?? $tax ?>">
                                </div>
                                <div class='col-md-6 p-0'>
                                    <?php 
                                    // if (!empty($omit_tax) || $omit_tax ==  true) : 
                                    ?>
                                        <button
                                            type="button"
                                            class="btn btn-success clear-tax-btn"
                                            onclick="clearUndoInput(this.closest('tr'))">Clear</button>
                                    <?php 
                                    // endif 
                                    ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?= htmlspecialchars($project->quotation->getLatestVersion()->currency->name) ?>
                            <input
                                type="hidden"
                                name="Invoice[project][currency]"
                                value="<?= $invoiceDetails['project:' . $project->id]['currency'] ?? $invoiceDetails['project:' . $project->id]['currency'] ?? $project->quotation->getLatestVersion()->currency->name ?>">
                        </td>
                        <td style="width: 220px">
                            <textarea
                                readonly
                                class="form-control"
                                name='Invoice[project][description]'
                                rows="2"><?= $invoiceDetails['project:' . $project->id]['description'] ?? $invoiceDetails['project:' . $project->id]['description'] ?? $project->description ?>
                        </textarea>
                        </td>
                        <td>
                            <input
                                readonly
                                class="amount hidden_inputs text-warning fw-bold fst-italic"
                                name="Invoice[project][amount]"
                                value="<?= isset($invoiceDetails['project:' . $project->id]['amount'])
                                            ? number_format($invoiceDetails['project:' . $project->id]['amount'])
                                            : number_format($project->quotation->getLatestVersion()->amount) ?>" />
                        </td>


                    </tr>
                <?php endif; ?>
                <?php if (!empty($services)) : ?>
                    <?php foreach ($services as $service) : ?>
                        <tr>
                            <td>
                                <!-- Checkbox for each service -->
                                <input
                                    class="form-check-input checkbox"
                                    type="checkbox"
                                    name="Invoice[services][<?= $service['name'] ?>][target]"
                                    value="service:<?= $service['id'] ?>"
                                    oninput="calculateAmount(this.closest('tr'))"
                                    onclick="clearItem(this.closest('tr'))"
                                    id="service-<?= $service['id'] ?>"
                                    <?= (isset($invoiceDetails['service:' . $service['id']])) ? 'checked' : ''; ?>>
                                <input
                                    type="hidden"
                                    name="Invoice[services][<?= $service['name'] ?>][name]"
                                    value="<?= $service['name'] ?>">
                            </td>
                            <td>
                                <label class="form-check-label" for="service-<?= htmlspecialchars($service['name']) ?>">
                                    <?= htmlspecialchars($service['name']) ?>
                                </label>
                            </td>
                            <td>
                                <input
                                    type="number"
                                    class="form-control qty"
                                    name="Invoice[services][<?= $service['name'] ?>][qty]"
                                    min="1"
                                    value="<?= $invoiceDetails['service:' . $service['id']]['qty'] ?? $invoiceDetails['service:' . $service['id']]['qty'] ?? 1 ?>"
                                    oninput="calculateAmount(this.closest('tr'))" />
                            </td>
                            <td>
                                <?= number_format($service['price'])  ?>
                                <span class="discount-value ms-2 fw-bolder fs-6 text-danger"></span>
                                <input
                                    type="hidden"
                                    class="rate"
                                    name="Invoice[services][<?= $service['name'] ?>][rate]"
                                    value="<?= $service['price'] ?>" />
                            </td>
                            <td>
                                <div class="row">
                                    <div class="d-flex">
                                        <input
                                            type="number"
                                            class="form-control w-50 discount"
                                            name="Invoice[services][<?= $service['name'] ?>][discount]"
                                            value="<?= $invoiceDetails['service:' . $service['id']]['discount'] ?? '' ?>"
                                            oninput="calculateAmount(this.closest('tr'))" />
                                        <select
                                            class="form-select w-50 ms-1 unit"
                                            name="Invoice[services][<?= $service['name'] ?>][discount_rate]"
                                            oninput="calculateAmount(this.closest('tr'))">
                                            <?php
                                            $SelectedDiscountRate = $invoiceDetails['service:' . $service['id']]['discount_rate'] ?? '%';
                                            foreach (DiscountRate::cases() as $rate): ?>
                                                <option
                                                    value="<?= $rate->value ?>"
                                                    <?= ($SelectedDiscountRate == $rate->value) ? 'selected' : '' ?>>
                                                    <?= $rate->value ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td style="padding-inline: 24px;">
                                <div class="row">
                                    <div class='col-md-6 p-0'>
                                        <input
                                            class="form-control tax"
                                            style="width: 50px;"
                                            name="Invoice[services][<?= $service['name'] ?>][tax]"
                                            value="<?= $invoiceDetails['service:' . $service['id']]['tax'] ?? $tax ?>">
                                    </div>
                                    <div class='col-md-6 p-0'>
                                        <?php
                                        //  if (!empty($omit_tax) || $omit_tax ==  true) : 
                                         ?>
                                            <button
                                                type="button"
                                                class="btn btn-success clear-tax-btn"
                                                onclick="clearUndoInput(this.closest('tr'))">Clear</button>
                                        <?php 
                                        // endif
                                        ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?= htmlspecialchars($service['cur']) ?>
                                <input
                                    type="hidden"
                                    name="Invoice[services][<?= $service['name'] ?>][currency]"
                                    value="<?= $invoiceDetails['service:' . $service['id']]['currency'] ?? $invoiceDetails['service:' . $service['id']]['currency'] ?? $service['cur'] ?>">

                            </td>

                            <td>
                                <textarea
                                    readonly
                                    class="form-control"
                                    name='Invoice[services][<?= $service['name'] ?>][description]'
                                    rows="2"><?= $invoiceDetails['service:' . $service['id']]['description'] ?? $invoiceDetails['service:' . $service['id']]['description'] ?? $service['description'] ?>
                        </textarea>
                            </td>
                            <td>
                                <input
                                    readonly
                                    class="amount hidden_inputs text-warning fw-bold fst-italic"
                                    name="Invoice[services][<?= $service['name'] ?>][amount]"
                                    value="<?= isset($invoiceDetails['service:' . $service['id']]['amount'])
                                                ? number_format($invoiceDetails['service:' . $service['id']]['amount'])
                                                :  number_format($service['price']) ?>" />
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>