<?php
// Ensure you receive the services array from the controller

use yii\helpers\Json;
use app\enums\TaxValue;

$services = Json::decode($services ?? "[]");

$invoiceDetails = Json::decode($invoiceDetails ?? '[]');
// var_dump ($invoiceDetails);
// die();
$selectedItems = array_column($invoiceDetails, 'item');
$qty = array_column($invoiceDetails, 'qty'); // Get all item names from invoiceDetails
?>

<div class='my-3'>
    <p>
    <h1>Invoice Details :</h1>
    </p>
    <div class="services-table-container">
        <table class="table">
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
                                type="checkbox"
                                name="Invoice[project][name]"
                                value="<?= $project->name ?>"
                                <?php if (in_array($project->name, $selectedItems)) echo 'checked'; ?>>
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
                                value="<?= isset($invoiceDetails['qty']) ? $invoiceDetails['qty'] : 1 ?>"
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
                        <td  style="width:180px">
                            <div class="row">
                               <div class="d-flex" >

                                     <input
                                         type="number"
                                         class="form-control discount"
                                         name="Invoice[project][discount]"

                                         value="<?= isset($invoiceDetails['discount']) ? $invoiceDetails['discount'] : '' ?>"
                                         oninput="calculateAmount(this)"
                                     />

                                     <select class="form-select w-50 ms-1 unit"  oninput="calculateAmount(this)">
                                         <option value="%">%</option>
                                         <option value="$">$</option>
                                     </select>
                                 </div>
                            </div>


                        </td>
                        <td>
                            <select
                                class="form-select tax"
                                name="Invoice[project][tax]"
                                oninput="calculateAmount(this)">
                                <?php foreach (TaxValue::cases() as $tax): ?>
                                    <option value="<?= $tax->value ?>"><?= $tax->value ?></option>
                                <?php endforeach; ?>

                            </select>

                        </td>
                        <td>
                            <?= htmlspecialchars($project->quotation->getLatestVersion()->currency->name) ?>
                        </td>
                        <td>
                            <input
                                readonly

                                class=" amount hidden_inputs  text-warning fw-bold fst-italic"
                                name="Invoice[project][amount]"
                                value="<?=
                                number_format($project->quotation->getLatestVersion()->amount)
                                ?>
                                " />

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
                                    <?php if (in_array($service['name'], $selectedItems)) echo 'checked'; ?>
                                    >
                            </td>
                            <td>
                                <label class="form-check-label" for="service-<?= htmlspecialchars($service['name']) ?>">
                                    <?= htmlspecialchars($service['name']) ?>
                                </label>
                            </td>
                            <td >
                                <input

                                    type="number"
                                    class="form-control qty"
                                    name="Invoice[services][<?= $service['name'] ?>][qty]"
                                      min="1"
                                      value="<?= isset($invoiceDetails['qty']) ? $invoiceDetails['qty'] : 1 ?>"
                                      oninput="calculateAmount(this)"


                                />
                            </td>
                            <td>
                                   <?= number_format($service['price'])  ?>
                                   <span class="discount-value ms-2 fw-bolder fs-6 text-danger"></span>
                                 <input
                                     type="hidden"
                                     class="rate"
                                     name="Invoice[services][<?= $service['name'] ?>][rate]"
                                     value="<?=  $service['price'] ?>"
                                 />


                            </td>
                            <td>
                             <div class="row">
                                 <div class="d-flex">

                                  <input
                                      type="number"
                                      class="form-control discount"
                                      name="Invoice[services][<?= $service['name'] ?>][discount]"

                                      value="<?= isset($invoiceDetails['discount']) ? $invoiceDetails['discount'] : '' ?>"
                                      oninput="calculateAmount(this)"
                                  />

                                    <select class="form-select w-50 ms-1 unit">
                                         <option value="%">%</option>
                                         <option value="$">$</option>
                                     </select>
                                </div>
                                </div>
                            </td>
                            <td>

                                <select
                                    class="form-select tax"
                                    name="Invoice[services][<?= $service['name'] ?>][tax]"
"
                                    oninput="calculateAmount(this)"
                                >
                                    <?php foreach (TaxValue::cases() as $tax): ?>
                                    <option value="<?= $tax->value ?>"><?= $tax->value ?></option>
                                    <?php endforeach; ?>
                                </select>

                            </td>
                            <td>
                                <?= htmlspecialchars($service['cur']) ?>
                            </td>
                            <td>

                                 <input
                                     readonly
                                     class=" amount hidden_inputs text-warning fw-bold fst-italic"
                                     name="Invoice[services][<?= $service['name'] ?>][amount]"
                                     value="<?=number_format($service['price'])?>"
                                 />
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
