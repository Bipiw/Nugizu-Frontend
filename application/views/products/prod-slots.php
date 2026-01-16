<div class="slots-block mb-3" id="selected-slots-Js">
    <div class="slots-block-head">
        <?php echo Labels::getLabel('LBL_MANAGE_TIME_SLOT', $siteLangId); ?>
        <button type="button" class="link link-underline link-brand shopSlotJs<?php echo $product['selprod_id']; ?>"
            onclick="displaySlots(<?php echo $shopIdForDelSlots; ?>,<?php echo $product['product_type']; ?>,'<?php echo $product['selprod_id']; ?>')">
            <svg class="svg" width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                fill="currentColor">
                <path fill="none" d="M0 0h24v24H0z"></path>
                <path
                    d="M11 11V7H13V11H17V13H13V17H11V13H7V11H11ZM12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20Z">
                </path>
            </svg> <?php echo Labels::getLabel('LBL_ADD', $siteLangId); ?>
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
                           <?php echo date('l, d M Y', strtotime($slot['date'])); ?>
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
                        $(document).on('click', 'button.slots-remove', function() {
                            const timeTag = $(this).closest('time');
                            const timeWrap = timeTag.closest('.time-wrap');
                            const li = timeTag.closest('div.slots-item');

                            timeTag.remove();

                            if (timeWrap.find('time').length === 0) {
                                li.remove();
                            }

                            if ($('#serviceSlotsJs div.slotsDateJs').length === 0) {
                                $('#serviceSlotsJs').remove();
                            }
                        });
                    </script>