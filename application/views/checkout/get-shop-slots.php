<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="modal-header">
    <h5 class="modal-title"><?php echo Labels::getLabel('LBL_DELIVERY_SLOTS', $siteLangId); ?></h5>
</div>
<div class="modal-body form-edit">
    <div class="loaderContainerJs">
        <div class="pick-section">
            <div class="pickup-option">
                <div class="pickup-time">
                    <ul class="time-slot js-time-slots">
                        <?php if (!empty($timeSlots)) {
                            foreach ($timeSlots as $slot) { ?>
                                <li class="time-slot-item">
                                    <input type="radio" class="control-input" name="timeSlot" id="<?php echo $slot['tslot_id'] ?>" onclick="selectTimeSlot(this, <?php echo $shippedBy; ?>);" <?php echo ($slotId == $slot['tslot_id']) ? 'checked=checked' : ''; ?>>
                                    <label class="control-label" for="<?php echo $slot['tslot_id'] ?>">
                                        <span class="time"><?php echo date('H:i', strtotime($slot['tslot_from_time'])); ?> - <?php echo date('H:i', strtotime($slot['tslot_to_time'])); ?> </span>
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
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $displayDateformat = FatApp::getConfig('CONF_DATE_FORMAT', FatUtility::VAR_STRING, 'Y-m-d'); ?>

<script>
    var slotId = "<?php echo $slotId; ?>";
    selectTimeSlot = function(ele, shippedBy) {
        $(".js-slot-id" + shippedBy).val($(ele).attr('id'));

        var slot_time = $(ele).next().children('.time').html();
        var html = '<svg class="svg" width="20" height="20"><use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#calendar-day"></use></svg><?php echo date($displayDateformat) ?> ' + slot_time;
        $(".deliveryAddressBtnJs" + shippedBy).text(langLbl.changeDeliverySlot);
        $(".shopSlotJs" + shippedBy).html(html).addClass('alert alert-success');
        $.ykmodal.close();
    }
</script>