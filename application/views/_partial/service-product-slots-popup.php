<?php defined('SYSTEM_INIT') or die('Invalid Usage');
$slots = "";
if (!empty($product['service_slots'])) {
    foreach ($product['service_slots'] as $slot) {
        $slots .= ' <li class="list-stats-item"><span class="value">' . date('d M Y', strtotime($slot['date'])) .
            ' (' . date('H:i', strtotime($slot['tslot_from_time'])) . ' - ' . date('H:i', strtotime($slot['tslot_to_time'])) . ')</span></li>';
    }
?>
    <span
        class="d-inline-block link-dotted"
        tabindex="0"
        data-bs-toggle="popover"
        data-bs-placement="left"
        data-bs-trigger="hover focus"
        data-slot-target="#quantity-<?php echo $product['selprod_id']; ?>">
        <?php echo Labels::getLabel('LBL_BOOKED_SLOTS'); ?>
    </span>

    <div class="d-none" id="quantity-<?php echo $product['selprod_id']; ?>">
        <span class="label"><?php echo Labels::getLabel('LBL_SLOTS:'); ?></span>
        <ul class="list-stats list-stats-popover">
            <?php echo $slots; ?>
        </ul>
    </div>
<?php
} ?>