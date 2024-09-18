<?php
// Ensure you receive the services array from the controller

use yii\helpers\Json;

$services = Json::decode($services ?? "[]");
$invoiceDetails = Json::decode($invoiceDetails ?? '[]');
$selectedItems = array_column($invoiceDetails, 'item'); // Get all item names from invoiceDetails
// \var_dump($services);
// \var_dump($selectedItems);
// \var_dump($invoiceDetails);
?>
<div class='my-3'>
    <p>
        <h1>Invoice Details :</h1>
    </p>
<?php  if(!empty($project)) :?>
<div class='project-container'>
    <div class="form-check">
        <input
            class="form-check-input"
            type="checkbox"
            name="Invoice[project_name]"
            value="<?=$project->name?>"
             <?php if (in_array($project->name, $selectedItems)) echo 'checked'; ?>
        >

        <label
            class="form-check-label"
            for="service-<?= htmlspecialchars($project->id) ?>"
        >

              <?= $project->name ?> - <?= number_format($project->quotation->getLatestVersion()->amount) ?> (<?=$project->quotation->getLatestVersion()->currency->name?>)
        </label>

    </div>
</div>
<?php endif;?>



<?php if (!empty($services)) : ?>
<div class="services-container">
    <?php foreach ($services as $service) : ?>
    <div class="form-check">
        <!-- Checkbox for each service -->
        <input
            class="form-check-input"
            type="checkbox"
            name="Invoice[services][]"
            value="<?=$service['name'] ?>"
            id="service-<?= $service['id']?>"
        <?php if (in_array($service['name'] , $selectedItems)) echo 'checked'; ?>
        >
        <label
            class="form-check-label"
            for="service-<?=$service['name'] ?>"
        >
            <?= $service['name'] ?> - <?= number_format($service['price']) ?> (<?= $service['cur'] ?>)
        </label>
    </div>
    <?php endforeach; ?>
</div>
<?php else : ?>
<p>No services available for this project.</p>
<?php endif; ?>
</div>
