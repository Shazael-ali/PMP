<?php
// Ensure you receive the services array from the controller

use yii\helpers\Json;
use app\enums\TaxValue;
use app\enums\DiscountRate;


use yii\helpers\ArrayHelper;


$services = Json::decode($services ?? "[]");

//create a variable to add each service and project in one array

$invoiceDetails = ArrayHelper::map(Json::decode($invoiceDetails ?? '[]'), 'target', fn($row) => $row);

?>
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
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($project)): ?>
                    <tr>
                        <td>
                            <!-- Checkbox for the project -->
                            <input
                                class="form-check-input checkbox"
                                oninput="calculateAmount(this)"
                                onchange="updateTotalAmount()"
                                type="checkbox"
                                name="Invoice[project][name]"
                                value="<?= $project->name ?>"
                                <?= (isset($invoiceDetails['project:' . $project->id])) ? 'checked' : ''; ?>>
                            <input
                                type="hidden"
                                name="Invoice[project][target]"
                                value="<?= $invoiceDetails['target'] ?? 'project:' . $project->id ?>">
                        </td>
                        <td>
                            <label class="form-check-label" for="service-<?= htmlspecialchars($project->id) ?>">
                                <?= htmlspecialchars($project->name) ?>
                            </label>
                        </td>
                        <td style="width: 120px">
                            <input
                                type="number"
                                id="typeNumber"
                                class="form-control qty"
                                name="Invoice[project][qty]"
                                min="1"
                                value="<?= $invoiceDetails['project:' . $project->id]['qty'] ?? $invoiceDetails['project:' . $project->id]['qty'] ?? 1 ?>"
                                oninput="calculateAmount(this)" />
                        </td>
                        <td>
                            <?= number_format($project->quotation->getLatestVersion()->amount) ?>
                            <span class="discount-value ms-2 fw-bolder fs-6 text-danger"></span>
                            <input
                                type="hidden"
                                class="rate"
                                name="Invoice[project][rate]"
                                value="<?= $project->quotation->getLatestVersion()->amount ?>" />
                        </td>
                        <td style="width:210px">
                            <div class="row">
                                <div class="d-flex">
                                    <input
                                        type="number"
                                        class="form-control discount"
                                        name="Invoice[project][discount]"
                                        value="<?= $invoiceDetails['project:' . $project->id]['discount'] ?? '' ?>"
                                        oninput="calculateAmount(this)" />

                                    <select
                                        class="form-select w-auto ms-1 unit"
                                        name="Invoice[project][discount_rate]"
                                        oninput="calculateAmount(this)">
                                        <?php

                                        $SelectedDiscountRate = $invoiceDetails['project:' . $project->id]['discount_rate'] ?? '%';

                                        foreach (DiscountRate::cases() as $rate):

                                           $value = ($rate->value == '$') ?
                                           $project->quotation->getLatestVersion()->currency->name : $rate->value;
                                           $SelectedDiscountRate = ($rate->value == '$') ?
                                           $project->quotation->getLatestVersion()->currency->name : $rate->value;
                                        ?>
                                            <option
                                                value="<?= $value ?>"
                                                <?= ($SelectedDiscountRate == $value) ? 'selected' : '' ?>>
                                                <?= $value ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                </div>
                            </div>
                        </td>
                        <td>
                            <select
                                class="form-select tax"
                                name="Invoice[project][tax]"
                                oninput="calculateAmount(this)">
                                <?php
                                $selectedTax = $invoiceDetails['project:' . $project->id]['tax'] ?? 0;
                                foreach (TaxValue::cases() as $tax): ?>

                                    <option
                                        value="<?= $tax->value ?>"
                                        <?= ($selectedTax == $tax->value) ? 'selected' : '' ?>
                                        >
                                        <?= $tax->value ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <?= htmlspecialchars($project->quotation->getLatestVersion()->currency->name) ?>
                            <input
                                type="hidden"
                                name="Invoice[project][currency]"
                                value="<?= $invoiceDetails['project:' . $project->id]['currency'] ?? $invoiceDetails['project:' . $project->id]['currency'] ?? $project->quotation->getLatestVersion()->currency->name ?>">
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
                                    name="Invoice[services][<?= $service['name'] ?>][name]"
                                    value="<?= $service['name'] ?>"
                                    oninput="calculateAmount(this)"
                                    id="service-<?= $service['id'] ?>"
                                    <?= (isset($invoiceDetails['service:' . $service['id']])) ? 'checked' : ''; ?>>
                                <input
                                    type="hidden"
                                    name="Invoice[services][<?= $service['name'] ?>][target]"
                                    value="service:<?= $service['id'] ?>">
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
                                    oninput="calculateAmount(this)" />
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
                                            class="form-control discount"
                                            name="Invoice[services][<?= $service['name'] ?>][discount]"
                                            value="<?= $invoiceDetails['service:' . $service['id']]['discount'] ?? '' ?>"
                                            oninput="calculateAmount(this)" />
                                        <select
                                            class="form-select w-auto ms-1 unit"
                                            name="Invoice[services][<?= $service['name'] ?>][discount_rate]"
                                            oninput="calculateAmount(this)">
                                            <?php
                                            $SelectedDiscountRate = $invoiceDetails['service:' . $service['id']]['discount_rate'] ?? '%';
                                            foreach (DiscountRate::cases() as $rate): ?>
                                               <?= $value = ($rate->value == '$')? $service['cur'] : $rate->value;
                                                  $SelectedDiscountRate = ($rate->value == '$')? $service['cur'] : $rate->value
                                               ?>
                                                <option
                                                    value="<?=$value ?>"
                                                    <?= ($SelectedDiscountRate == $rate->value) ? 'selected' : '' ?>>
                                                    <?= $value ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <select
                                    class="form-select tax"
                                    name="Invoice[services][<?= $service['name'] ?>][tax]"
                                    oninput="calculateAmount(this)">
                                    <?php
                                    $selectedTax = $invoiceDetails['service:' . $service['id']]['tax'] ?? 0;
                                    foreach (TaxValue::cases() as $tax): ?>
                                        <option
                                            value="<?= $tax->value ?>"
                                            <?= ($selectedTax == $tax->value) ? 'selected' : "" ?>>
                                            <?= $tax->value ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>


                            </td>
                            <td>
                                <?= htmlspecialchars($service['cur']) ?>
                                <input
                                    type="hidden"
                                    name="Invoice[services][<?= $service['name'] ?>][currency]"
                                    value="<?= $invoiceDetails['service:' . $service['id']]['currency'] ?? $invoiceDetails['service:' . $service['id']]['currency'] ?? $service['cur'] ?>">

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
