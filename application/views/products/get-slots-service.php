<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php if (!empty($timeSlots)) {
    foreach ($timeSlots as $slot) { ?>
        <li class="time-slot-item">
            <input type="checkbox" class="control-input btn-check" name="timeSlot" id="<?php echo $slot['tslot_id'] ?>"
                onclick="selectTimeSlot(this, '<?php echo $code; ?>');" <?php echo (in_array($slot['tslot_id'], $slotId)) ? 'checked=checked' : ''; ?>>
            <label class="control-label" for="<?php echo $slot['tslot_id'] ?>">
                <span class="time"><span><?php echo date('H:i', strtotime($slot['tslot_from_time'])); ?></span> - <span><?php echo date('H:i', strtotime($slot['tslot_to_time'])); ?> </span></span>
            </label>
        </li>
    <?php }
} else { ?>
    <li class="time-slot-item">
        <label class="control-label">
            <span class="time">
                <?php echo Labels::getLabel('LBL_NO_TIME_SLOTS_AVAILABLE.', $siteLangId); ?>
            </span>
        </label>
    </li>
<?php } ?>