<div class="slots-block mb-3" id="selected-slots-Js">
    <div class="slots-block-head">
        <?php echo Labels::getLabel('LBL_MANAGE_TIME_SLOT', $siteLangId); ?>
        <button type="button" class="link link-underline link-brand shopSlotJs<?php echo $product['selprod_id']; ?>"
            onclick="displaySlots(<?php echo $shopIdForDelSlots; ?>,<?php echo $product['product_type']; ?>,'<?php echo $product['selprod_id']; ?>')">
            <?php echo Labels::getLabel('LBL_ADD', $siteLangId); ?>
        </button>
    </div>

    <?php if (!empty($product['service_slots'])) { ?>
        <div class="slots" id="serviceSlotsJs">
            <?php
            $dateTimeVar = 0;
            $loopCount = 0;
            foreach ($product['service_slots'] as $slot) {
                $slotDateTime = strtotime($slot['date']);
                if ($dateTimeVar != $slotDateTime) {
                    if (0 < $loopCount) {
                        echo '</div></div>';
                    }
                    ?>
                    <div class="slots-item slotsDateJs" data-date="<?php echo $slot['date'] ?>">
                        <date class="date">
                            <?php echo $slot['date']; ?>
                        </date>
                        <div class="time-wrap">
                        <?php }
                $dateTimeVar = $slotDateTime; ?>

                        <time class="time addSlotsJS addprodSlotsJS" data-slot-id="<?php echo $slot['tslot_id'] ?>"
                            data-date="<?php echo $slot['date'] ?>" data-key="<?php echo $product['selprod_id'] ?>">
                            <span><?php echo date('H:i', strtotime($slot['tslot_from_time'])); ?></span> -
                            <span><?php echo date('H:i', strtotime($slot['tslot_to_time'])); ?></span>
                            <button type="button" class="slots-remove btn-close btn-close-white"></button>
                        </time>
                        <?php $loopCount++;
                        if ($loopCount == count($product['service_slots'])) {
                            echo '</div></div>';
                        }
            } ?>
                </div>
            <?php } ?>
        </div>


        <script>
            $(document).on('click', 'button.slots-remove', function () {
                const timeTag = $(this).closest('time');
                const timeWrap = timeTag.closest('.time-wrap');
                const li = timeTag.closest('div.slots-item');

                timeTag.remove();

                if (timeWrap.find('time').length === 0) {
                    li.remove();
                }
            });
        </script>