<?php defined('SYSTEM_INIT') or die('Invalid Usage');
$slots = Labels::getLabel('LBL_NO_SLOTS_SELECTED');
$decodedJson = html_entity_decode($orders['ops_booked_slots'], ENT_QUOTES | ENT_HTML5);
$bookedSlots = json_decode($decodedJson, true);
if (!empty($bookedSlots['booked_slots'])) {
    $groupedSlots = [];

    foreach ($bookedSlots['booked_slots'] as $slot) {
        $date = $slot['opbs_date'];
        $timeRange = date('H:i', strtotime($slot['opbs_time_from'])) . ' - ' . date('H:i', strtotime($slot['opbs_time_to']));
        $groupedSlots[$date][] = $timeRange;
    }

    $slots = '';
    foreach ($groupedSlots as $date => $timeRanges) {
        $slots .= '<div class="booked-slotes-popover-item">';
        $slots .= '<span class="key">' . date('d M Y', strtotime($date)) . '</span>';
        $slots .= '<span class="value">';
        foreach ($timeRanges as $val) {
            $slots .= '<span class="time"> ' . $val . '</span>';
        }
        $slots .= '</span>';
        $slots .= '</div>';
    }
} ?>
<div class="modal-header">
    <h5 class="modal-title"><?php echo Labels::getLabel('LBL_BOOKED_SLOTS:'); ?></h5>
</div>
<div class="modal-body p-3">
    <div class="booked-slotes">
        <div class="booked-slotes-body">
            <div class="booked-slotes-popover">
                <?php echo $slots; ?>
            </div>
        </div>
    </div>
</div>