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
<div class="dropdown-menu" id="selected-slots-Js-<?php echo $product['selprod_id']; ?>">
    <div class="booked-slotes">
        <div class="booked-slotes-body">
            <div class="booked-slotes-popover">
                <?php echo $slots; ?>
            </div>
        </div>
    </div>
</div>