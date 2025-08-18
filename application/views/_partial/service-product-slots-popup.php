<?php defined('SYSTEM_INIT') or die('Invalid Usage');
$slots = Labels::getLabel('LBL_NO_SLOTS_SELECTED');
if (!empty($product['service_slots'])) {
    $groupedSlots = [];

    foreach ($product['service_slots'] as $slot) {
        $date = $slot['date'];
        $groupedSlots[$date][] = $slot;
    }
    $slots = '';
    foreach ($groupedSlots as $date => $slotsForDate) {
        $slots .= '<div class="booked-slotes-popover-item">';
        $slots .= '<span class="key">' . date('d M Y', strtotime($date)) . '</span>';
        $slots .= '<span class="value">';
        foreach ($slotsForDate as $slot) {
            $timeRange = date('H:i', strtotime($slot['tslot_from_time'])) . ' - ' . date('H:i', strtotime($slot['tslot_to_time']));
            $tslotId = htmlspecialchars($slot['tslot_id'], ENT_QUOTES, 'UTF-8');
            $slotDate = htmlspecialchars($slot['date'], ENT_QUOTES, 'UTF-8');

            $slots .= '<span class="time addprodSlotsJS addSlotsJS" data-slot-id="' . $tslotId . '"
            data-date="' . $slotDate . '" data-key="' . $product['selprod_id'] . '"><span> (' . $timeRange . ')</span>';
            $slots .= '<button type="button" class="slots-remove btn-close btn-close-white" ';
            $slots .= 'onclick="cart.removeSlot(' . $product['selprod_id'] . ', \'' . $tslotId . '|' . $slotDate . '\', \'' . $controller . '\')"></button></span>';
        }
        $slots .= '</span>';
        $slots .= '</div>';
    }
} ?>
<button type="button" class="link link-underline link-brand" type="button" data-bs-toggle="dropdown"
    aria-expanded="false" data-bs-auto-close="outside">
    <?php echo Labels::getLabel('LBL_BOOKED_SLOTS') . ' (' . count($product['service_slots']) . ')'; ?> <svg class="svg" width="16" height="16"
        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
        <path fill="none" d="M0 0h24v24H0z"></path>
        <path
            d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z">
        </path>
    </svg>
</button>
<div class="dropdown-menu" id="selected-slots-Js-<?php echo $product['selprod_id']; ?>">
    <div class=" booked-slotes">
        <div class="booked-slotes-head">
            <h6 class="h6"><?php echo Labels::getLabel('LBL_SLOTS:'); ?></h6>
            <?php if ($controller === "checkout" || $controller === "cart") {
            ?>
                <button type="button" class="link link-underline link-brand" onclick="displaySlots(<?php echo $shopIdForDelSlots; ?>,<?php echo $product['product_type']; ?>,'<?php echo $code; ?>')"> <?php echo Labels::getLabel('LBL_ADD'); ?></button>
            <?php
            } ?>

        </div>
        <div class="booked-slotes-body">
            <div class="booked-slotes-popover">
                <?php echo $slots; ?>
            </div>
        </div>
    </div>
</div>