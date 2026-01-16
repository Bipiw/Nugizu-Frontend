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

            $slots .= '<span class="time"><span>' . $timeRange . '</span>';
            $slots .= '<button type="button" class="slots-remove btn-close btn-close-white" ';
            $slots .= 'onclick="cart.removeSlot(' . $product['selprod_id'] . ', \'' . $tslotId . '|' . $slotDate . '\', \'' . $controller . '\')"></button></span>';
        }
        $slots .= '</span>';
        $slots .= '</div>';
    }
} ?>

<div class="modal-body custom-modal">
    <button type="button" class="btn-close btn-close-end ykmodalJs" data-bs-dismiss="modal" aria-label="Close"></button>
    <div class="custom-modal-body">
        <div class="d-flex justify-content-between">
            <div>
                <h5 class="title"><?php echo Labels::getLabel('LBL_BOOKED_SLOTS:'); ?></h5>
                <h6 class="desc">
                    <?php if ($controller === "checkout" || $controller === "cart") {
                        echo Labels::getLabel('LBL_BOOKED_SLOTS_DESCRIPITION:');
                    } ?>
                </h6>
            </div>
            <?php if ($controller === "checkout" || $controller === "cart") { ?>
                <div>
                    <button type="button" class="link link-underline link-brand" onclick="displaySlots(<?php echo $shopIdForDelSlots; ?>,<?php echo Product::PRODUCT_TYPE_SERVICE; ?>,'<?php echo $product['selprod_id']; ?>')"> <?php echo Labels::getLabel('LBL_ADD'); ?></button>
                </div>
            <?php } ?>
        </div>
        <div class="booked-slotes">
            <div class="booked-slotes-body">
                <div class="booked-slotes-popover">
                    <?php echo $slots; ?>
                </div>
            </div>
        </div>
    </div>
</div>